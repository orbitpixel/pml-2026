"""Offline smoke test; never sends authorization requests to a real provider."""
import http.cookiejar
import os
import re
import urllib.error
import urllib.parse
import urllib.request

BASE = os.environ.get("APP_URL", "http://127.0.0.1:8000")
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None

opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()), NoRedirect())
def call(path, data=None):
    req = urllib.request.Request(BASE + path, data=urllib.parse.urlencode(data).encode() if data is not None else None)
    try:
        response = opener.open(req, timeout=10)
    except urllib.error.HTTPError as exc:
        response = exc
    with response:
        return response.status, response.headers, response.read().decode()

for path in ("/register", "/login"):
    status, headers, html = call(path)
    assert status == 200 and "Continue with Google" in html and "Continue with LinkedIn" in html
    assert 'name="password"' in html and "noindex" in html
    assert "Continue with Instagram" not in html
    assert 'name="_csrf"' in html
token = re.search(r'name="_csrf" value="([^"]+)"', html).group(1)
assert call("/auth/social/google/start", {})[0] == 419
for provider, host in (("google", "accounts.google.com"), ("linkedin", "www.linkedin.com")):
    status, headers, _ = call("/auth/social/" + provider + "/start", {"_csrf": token})
    assert status == 302 and headers["Cache-Control"] == "no-store"
    target = urllib.parse.urlsplit(headers["Location"])
    assert target.hostname == host
    values = urllib.parse.parse_qs(target.query)
    assert values["state"] and values["redirect_uri"] == [BASE + "/auth/social/" + provider + "/callback"]
    status, headers, _ = call("/auth/social/" + provider + "/callback?state=wrong&code=fake")
    assert status == 302 and headers["Location"].endswith("/login")
    assert headers["Referrer-Policy"] == "no-referrer"
    assert headers["X-Robots-Tag"] == "noindex, nofollow"
    # The incorrect callback consumes the attempt; replay cannot exchange the fake code.
    status, headers, _ = call("/auth/social/" + provider + "/callback?" + urllib.parse.urlencode({"state": values["state"][0], "code": "fake"}))
    assert status == 302 and headers["Location"].endswith("/login")
assert call("/auth/social/instagram/start", {"_csrf": token})[1]["Location"].endswith("/login")
assert call("/auth/social/complete")[1]["Location"].endswith("/login")
print("PASS social forms, CSRF, provider redirects, invalid state, replay and completion gate")
