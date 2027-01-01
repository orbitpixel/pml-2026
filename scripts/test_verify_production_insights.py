import base64
import hashlib
import json
import unittest
import subprocess
import tempfile
from pathlib import Path
from unittest.mock import patch
from verify_production_insights import compare_article, download, evidence_log, verify_rows

URL = "https://papermuglab.com/insights/example"
ROW = {"title": "Example Article", "content": "First & second.\n\nMore text."}


def fixture(canonical=URL, title=ROW["title"], body="<p>First &amp; second.</p><p>More text.</p>"):
    return f"""<!doctype html><html><head><title>{title}</title>
    <link rel="canonical" href="{canonical}"><meta property="og:title" content="{title}">
    </head><body><article class="insight-detail"><h1>{title}</h1>
    <div class="insight-detail-content"><section><p>Share this page</p></section>
    {body}<p>Explore relevant services</p></div></article></body></html>"""


class CompareArticleTests(unittest.TestCase):
    def test_exact_content(self):
        checks, count = compare_article(fixture(), ROW, URL)
        self.assertTrue(all(checks.values()), checks)
        self.assertEqual(count, 2)

    def test_wrong_canonical(self):
        checks, _ = compare_article(fixture(canonical=URL + "-other"), ROW, URL)
        self.assertFalse(checks["canonical"])

    def test_challenge(self):
        checks, _ = compare_article("<title>Just a moment...</title>", ROW, URL)
        self.assertFalse(any(checks.values()))

    def test_stale_body(self):
        checks, _ = compare_article(fixture(body="<p>First &amp; second.</p><p>Old text.</p>"), ROW, URL)
        self.assertFalse(checks["body"])

    def test_wrong_title(self):
        checks, _ = compare_article(fixture(title="Other article"), ROW, URL)
        self.assertFalse(checks["title"])
        self.assertFalse(checks["h1"])
        self.assertFalse(checks["og_title"])

    def test_duplicate_canonical(self):
        html = fixture().replace("</head>", f'<link rel="canonical" href="{URL}"></head>')
        checks, _ = compare_article(html, ROW, URL)
        self.assertFalse(checks["canonical"])

class DownloadTests(unittest.TestCase):
    def test_retry_transient_only(self):
        transient = subprocess.CompletedProcess([], 28, "", "Connection timed out")
        good = subprocess.CompletedProcess([], 0, f"200\\n{URL}\\ntext/html", "")
        with tempfile.TemporaryDirectory() as path, patch("verify_production_insights.subprocess.run", side_effect=[transient, good]) as run, patch("verify_production_insights.time.sleep") as sleep:
            _, mime = download(URL, Path(path), "article")
            self.assertEqual(mime, "text/html")
            self.assertEqual(run.call_count, 2)
            sleep.assert_called_once_with(2)

    def test_exhausted_retry_fails(self):
        transient = subprocess.CompletedProcess([], 28, "", "Connection timed out")
        with tempfile.TemporaryDirectory() as path, patch("verify_production_insights.subprocess.run", return_value=transient) as run, patch("verify_production_insights.time.sleep"):
            with self.assertRaisesRegex(ValueError, "after 2 attempt"):
                download(URL, Path(path), "article")
            self.assertEqual(run.call_count, 2)

    def test_http_denial_not_retried(self):
        denied = subprocess.CompletedProcess([], 0, f"403\\n{URL}\\ntext/html", "")
        with tempfile.TemporaryDirectory() as path, patch("verify_production_insights.subprocess.run", return_value=denied) as run:
            with self.assertRaisesRegex(ValueError, "got 403"):
                download(URL, Path(path), "article")
            run.assert_called_once()

    def test_certificate_failure_not_retried(self):
        denied = subprocess.CompletedProcess([], 60, "", "Certificate verification failed")
        with tempfile.TemporaryDirectory() as path, patch("verify_production_insights.subprocess.run", return_value=denied) as run:
            with self.assertRaisesRegex(ValueError, "curl exit 60"):
                download(URL, Path(path), "article")
            run.assert_called_once()


class EvidenceTests(unittest.TestCase):
    def test_rows_use_distinct_paths_and_preserve_order(self):
        rows = [{"slug": str(i)} for i in range(9)]
        paths = []

        def fake_verify(row, root, directory):
            self.assertTrue(directory.is_dir())
            paths.append(directory)
            return row

        with patch("verify_production_insights.verify_row", side_effect=fake_verify):
            result = list(verify_rows(rows, Path(".")))
        self.assertEqual(result, rows)
        self.assertEqual(len(set(paths)), len(rows))
        self.assertTrue(all(not p.exists() for p in paths))

    def test_worker_error_is_not_success(self):
        with patch("verify_production_insights.verify_row", side_effect=ValueError("bad row")):
            with self.assertRaises(ValueError):
                list(verify_rows([{"slug": "bad"}], Path(".")))

    def test_log_round_trip_and_digest(self):
        report = json.dumps({"articles": ["test"] * 700}).encode()
        manifest, *lines = evidence_log(report)
        _, _, digest, count = manifest.split()
        self.assertEqual(int(count), len(lines))
        self.assertGreater(len(lines), 1)
        for i, line in enumerate(lines, 1):
            self.assertEqual(line.split()[2], f"{i}/{count}")
        restored = base64.b64decode("".join(line.split()[3] for line in lines), validate=True)
        self.assertEqual(restored, report)
        self.assertEqual(hashlib.sha256(restored).hexdigest(), digest)


if __name__ == "__main__":
    unittest.main()
