#!/usr/bin/env python3
"""Read-only production evidence for an exact deployed Git commit."""
import argparse
import base64
import csv
import hashlib
import json
import os
import re
import subprocess
import tempfile
import time
from concurrent.futures import ThreadPoolExecutor
from datetime import datetime, timezone
from html.parser import HTMLParser
from pathlib import Path

from insights_media import validate

ORIGIN = "https://papermuglab.com"
BACKLOG = {
    "cloud-cost-optimization-small-businesses",
    "wordpress-backup-restore-guide",
    "aws-azure-cloud-access-security",
    "saas-onboarding-user-activation",
    "utm-tracking-small-business-guide",
}
MAX_WORKERS = 3  # Bounded concurrency; ease load on shared hosting.
TRANSIENT_CURL_CODES = {6, 7, 28, 56}  # DNS, connection, timeout, receive errors only.
VOID = set("area base br col embed hr img input link meta param source track wbr".split())


def norm(text):
    return " ".join(text.split())


def sha(data):
    return hashlib.sha256(data).hexdigest()


class ArticleParser(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.stack = []
        self.canonical = []
        self.og = []
        self.title = []
        self.h1 = []
        self.paragraphs = []

    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        classes = attrs.get("class", "").split()
        if tag == "link" and "canonical" in attrs.get("rel", "").lower().split():
            self.canonical.append(attrs.get("href"))
        if tag == "meta" and attrs.get("property") == "og:title":
            self.og.append(attrs.get("content"))
        if tag in VOID:
            return
        parent = self.stack[-1] if self.stack else None
        article = any(t == "article" and "insight-detail" in c for t, c, _ in self.stack)
        target = None
        if tag == "title":
            target = []
            self.title.append(target)
        elif tag == "h1" and article:
            target = []
            self.h1.append(target)
        elif tag == "p" and article and parent and "insight-detail-content" in parent[1]:
            target = []
            self.paragraphs.append(target)
        self.stack.append((tag, classes, target))

    def handle_endtag(self, tag):
        for i in range(len(self.stack) - 1, -1, -1):
            if self.stack[i][0] == tag:
                del self.stack[i:]
                break

    def handle_data(self, data):
        for _, _, target in self.stack:
            if target is not None:
                target.append(data)


def compare_article(html, row, url):
    parser = ArticleParser()
    parser.feed(html)
    title = norm(row["title"])
    expected = [norm(p) for p in re.split(r"\n\s*\n", row["content"]) if norm(p)]
    actual = [norm("".join(p)) for p in parser.paragraphs]
    checks = {
        "canonical": parser.canonical == [url],
        "title": [norm("".join(t)) for t in parser.title] == [title],
        "h1": [norm("".join(t)) for t in parser.h1] == [title],
        "og_title": parser.og == [row["title"]],
        "body": bool(expected) and actual[:len(expected)] == expected,
    }
    return checks, len(expected)


def download(url, directory, name):
    body = directory / (name + ".body")
    headers = directory / (name + ".headers")
    # Normal HTTPS, environment proxy if configured, default certificate validation.
    # One delayed retry for transient transport errors only; never retry a challenge,
    # verification mismatch, certificate error or non-200 HTTP response.
    command = [
        "curl", "--silent", "--show-error", "--location", "--max-redirs", "4",
        "--proto", "=https", "--proto-redir", "=https", "--connect-timeout", "10",
        "--max-time", "30", "--max-filesize", "8000000", "--output", str(body),
        "--dump-header", str(headers), "--write-out", "%{http_code}\\n%{url_effective}\\n%{content_type}",
        url,
    ]
    for attempt in range(2):
        # Never reuse a partial response from a prior attempt.
        body.unlink(missing_ok=True)
        headers.unlink(missing_ok=True)
        proc = subprocess.run(command, capture_output=True, text=True, timeout=35)
        if not proc.returncode:
            break
        if attempt == 0 and proc.returncode in TRANSIENT_CURL_CODES:
            print(f"Transient curl exit {proc.returncode} for {url}; retrying once", flush=True)
            time.sleep(2)
            continue
        raise ValueError(f"curl exit {proc.returncode} after {attempt + 1} attempt(s): {proc.stderr.strip()[:300]}")
    status, final, content_type = proc.stdout.split("\\n", 2)
    if status != "200" or final != url:
        raise ValueError(f"Expected HTTP 200 at exact URL; got {status}, final URL match={final == url}")
    return body, content_type.split(";")[0].strip().lower()

def verify_row(row, root, directory):
    slug = row["slug"]
    if not re.fullmatch(r"[a-z0-9]+(?:-[a-z0-9]+)*", slug):
        raise ValueError("Invalid CSV slug")
    url = f"{ORIGIN}/insights/{slug}"
    result = {"slug": slug, "canonical_url": url, "title": row["title"],
              "source_content_sha256": sha(row["content"].encode("utf-8")),
              "article": {"status": "failed"}, "instagram": {"status": "missing"}}
    try:
        body, mime = download(url, directory, "article")
        if mime != "text/html":
            raise ValueError(f"Unexpected article MIME: {mime}")
        checks, paragraphs = compare_article(body.read_text(encoding="utf-8"), row, url)
        result["article"].update(checks=checks, expected_paragraphs=paragraphs,
                                 status="passed" if all(checks.values()) else "failed")
    except (OSError, ValueError, subprocess.SubprocessError) as exc:
        result["article"]["error"] = str(exc)[:500]
    local = root / "public/assets/insights" / (slug + ".jpg")
    if local.is_file():
        media = f"{ORIGIN}/assets/insights/{slug}.jpg"
        result["instagram"] = {"status": "failed", "url": media}
        try:
            expected = validate(local)
            body, mime = download(media, directory, "media")
            if mime != "image/jpeg":
                raise ValueError(f"Unexpected image MIME: {mime}")
            actual = validate(body)
            if actual["sha256"] != expected["sha256"]:
                raise ValueError("Public JPEG SHA-256 differs from deployed source")
            result["instagram"].update(status="passed", **actual)
        except (OSError, ValueError, subprocess.SubprocessError) as exc:
            result["instagram"]["error"] = str(exc)[:500]
    return result

def verify_rows(rows, root):
    # Each row owns its response paths, so concurrent GETs cannot mix evidence.
    def check(row):
        with tempfile.TemporaryDirectory() as directory:
            return verify_row(row, root, Path(directory))
    with ThreadPoolExecutor(max_workers=MAX_WORKERS) as pool:
        yield from pool.map(check, rows)


def evidence_log(report_bytes):
    """Losslessly encode the uploaded JSON for authorized GitHub log readers.

    A digest and indexed chunks make missing/truncated/masked log data fail closed.
    No raw HTTP responses or private media are included in the report.
    """
    encoded = base64.b64encode(report_bytes).decode("ascii")
    chunks = [encoded[i:i + 1024] for i in range(0, len(encoded), 1024)]
    yield f"PML_EVIDENCE_V1 SHA256 {sha(report_bytes)} {len(chunks)}"
    for index, chunk in enumerate(chunks, 1):
        yield f"PML_EVIDENCE_V1 CHUNK {index}/{len(chunks)} {chunk}"


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--commit", required=True)
    parser.add_argument("--deployment-run", required=True)
    parser.add_argument("--output", type=Path, required=True)
    parser.add_argument("--root", type=Path, default=Path(__file__).resolve().parents[1])
    parser.add_argument("--slug", action="append", help="Optional targeted local diagnostic")
    args = parser.parse_args()
    if not re.fullmatch(r"[a-f0-9]{40}", args.commit) or not args.deployment_run.isdigit():
        parser.error("Expected full commit SHA and numeric deployment run ID")
    with (args.root / "content/insights.csv").open(encoding="utf-8-sig", newline="") as csv_file:
        rows = list(csv.DictReader(csv_file))
    if not rows or len({r["slug"] for r in rows}) != len(rows):
        raise ValueError("Empty CSV or duplicate slug")
    if args.slug:
        rows = [r for r in rows if r["slug"] in args.slug]
        if {r["slug"] for r in rows} != set(args.slug):
            raise ValueError("Requested slug is missing")
    elif not BACKLOG.issubset({r["slug"] for r in rows}):
        raise ValueError("Backlog source rows missing")
    report = {"schema_version": 1, "deployed_commit": args.commit,
              "deployment_run_id": args.deployment_run,
              "verification_run_id": os.environ.get("GITHUB_RUN_ID"),
              "verification_run_attempt": os.environ.get("GITHUB_RUN_ATTEMPT"),
              "verification_event": os.environ.get("GITHUB_EVENT_NAME"),
              "started_at": datetime.now(timezone.utc).isoformat(), "articles": []}
    # Only structured evidence leaves the temporary directory: never upload headers,
    # cookies, raw HTML, credentials, or public response instructions.
    for result in verify_rows(rows, args.root):
        report["articles"].append(result)
        print(f"{result['slug']}: article={result['article']['status']} "
              f"instagram={result['instagram']['status']}", flush=True)
    report["completed_at"] = datetime.now(timezone.utc).isoformat()
    args.output.parent.mkdir(parents=True, exist_ok=True)
    args.output.write_text(json.dumps(report, indent=2) + "\n", encoding="utf-8")
    article_failures = [r["slug"] for r in report["articles"] if r["article"]["status"] != "passed"]
    media_failures = [r["slug"] for r in report["articles"] if r["instagram"]["status"] == "failed" or
                      (r["slug"] in BACKLOG and r["instagram"]["status"] != "passed")]
    print(f"Article verification: {len(report['articles']) - len(article_failures)}/{len(report['articles'])} passed; "
          f"failed: {', '.join(article_failures) or 'none'}", flush=True)
    print(f"Media verification failures (separate gate): {', '.join(media_failures) or 'none'}", flush=True)
    failed = any(r["article"]["status"] != "passed" or
                 r["instagram"]["status"] == "failed" or
                 (r["slug"] in BACKLOG and r["instagram"]["status"] != "passed")
                 for r in report["articles"])
    return int(failed)


if __name__ == "__main__":
    raise SystemExit(main())
