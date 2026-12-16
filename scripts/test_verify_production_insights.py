import unittest
from verify_production_insights import compare_article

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


if __name__ == "__main__":
    unittest.main()
