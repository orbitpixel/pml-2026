#!/usr/bin/env python3
"""Run against a fresh, migrated LOCAL test database and PHP dev server (never production)."""
import csv
import http.cookiejar
import json
import re
import urllib.error
import urllib.parse
import urllib.request
from pathlib import Path

BASE = "http://127.0.0.1:8000"
with (Path(__file__).resolve().parents[1] / "content/insights.csv").open(encoding="utf-8", newline="") as source:
    slugs = [row["slug"] for row in csv.DictReader(source)]
featured, regular = slugs[-1], slugs[0]


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *args, **kwargs):
        return None


class Client:
    def __init__(self):
        self.jar = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(
            urllib.request.HTTPCookieProcessor(self.jar), NoRedirect()
        )

    def request(self, path, data=None, accept="text/html"):
        body = urllib.parse.urlencode(data).encode() if data is not None else None
        request = urllib.request.Request(BASE + path, data=body, headers={"Accept": accept})
        try:
            response = self.opener.open(request, timeout=15)
        except urllib.error.HTTPError as error:
            response = error
        with response:
            return response.status, response.headers, response.read().decode("utf-8")

    def detail(self, slug):
        status, _, html = self.request("/insights/" + slug)
        assert status == 200, status
        csrf = re.search(r'name="_csrf" value="([a-f0-9]+)"', html)
        count = re.search(r'id="insight-like-count" data-like-count="(\d+)"', html)
        pressed = re.search(r'aria-label="Like this insight" aria-pressed="(true|false)"', html)
        assert csrf and count and pressed, "Missing reaction controls"
        return csrf.group(1), int(count.group(1)), pressed.group(1) == "true"

    def set(self, slug, value, csrf, expected_count, expected_liked):
        status, headers, body = self.request(
            "/insights/" + slug + "/like", {"_csrf": csrf, "liked": value}, "application/json"
        )
        assert status == 200, (status, body)
        assert "no-store" in headers["Cache-Control"]
        assert json.loads(body) == {"count": expected_count, "liked": expected_liked}, body


def listing(client, slug, expected):
    status, _, html = client.request("/insights")
    assert status == 200, status
    match = re.search(r'data-likes-slug="' + re.escape(slug) + r'" data-like-count="(\d+)"', html)
    assert match and int(match.group(1)) == expected, (slug, expected)


a, b = Client(), Client()
csrf, count, liked = a.detail(featured)
assert (count, liked) == (0, False)
assert not any(c.name == "pml_insight_reaction" for c in a.jar), "GET must not set reaction cookie"
listing(a, featured, 0)
listing(a, regular, 0)
assert a.request("/insights/" + featured + "/like", {"liked": "1"}, "application/json")[0] == 419
assert a.request("/insights/" + featured + "/like", {"_csrf[]": csrf, "liked": "1"}, "application/json")[0] == 419
assert a.request("/insights/no-such-insight/like", {"_csrf": csrf, "liked": "1"}, "application/json")[0] == 404
assert a.request("/insights/" + featured + "/like", {"_csrf": csrf, "liked": "bad"}, "application/json")[0] == 422
assert a.request("/insights/" + featured + "/like")[0] == 405
a.set(featured, "1", csrf, 1, True)
reaction_cookie = next(c for c in a.jar if c.name == "pml_insight_reaction")
assert reaction_cookie.expires is not None and reaction_cookie.has_nonstandard_attr("HttpOnly")
a.set(featured, "1", csrf, 1, True)  # replay must not increment
assert a.detail(featured)[1:] == (1, True)
listing(a, featured, 1)
listing(a, regular, 0)
bcsrf, count, liked = b.detail(featured)
assert (count, liked) == (1, False)
b.set(featured, "1", bcsrf, 2, True)
# New PHP session in the same browser must remember the existing like.
for cookie in list(a.jar):
    if cookie.name == "sms_session":
        a.jar.clear(cookie.domain, cookie.path, cookie.name)
csrf, count, liked = a.detail(featured)
assert (count, liked) == (2, True)
a.set(featured, "1", csrf, 2, True)
a.set(featured, "0", csrf, 1, False)
a.set(featured, "0", csrf, 1, False)
listing(a, featured, 1)
# Plain form submission works without JavaScript.
csrf, count, liked = a.detail(regular)
assert (count, liked) == (0, False)
status, headers, _ = a.request("/insights/" + regular + "/like", {"_csrf": csrf, "liked": "1"})
assert status == 303 and headers["Location"].endswith("/insights/" + regular)
assert a.detail(regular)[1:] == (1, True)
listing(a, regular, 1)
listing(a, featured, 1)
b.set(featured, "0", bcsrf, 0, False)
a.set(regular, "0", csrf, 0, False)
listing(a, featured, 0)
listing(a, regular, 0)
print("Insight likes: CSRF, input validation, distinct browsers, idempotency, persistence, unlike, featured/regular counts and no-JS form passed.")
