"""Read-only public-site link graph check, against the isolated PHP CI server."""
import os
import csv
from collections import deque, Counter
from html.parser import HTMLParser
from urllib.parse import urljoin, urlsplit
from urllib.request import urlopen
from xml.etree import ElementTree

BASE = os.environ.get("APP_URL", "http://127.0.0.1:8000").rstrip("/")
HOSTING = {"/web-hosting", "/cloud", "/dedicated-server", "/paas", *(
    "/web-hosting/" + x for x in ("wordpress-hosting", "starter-hosting",
                                 "small-business-hosting", "php-hosting", "startup-hosting"))}
# Match the explicitly approved canonical editorial service destinations.
SERVICES = HOSTING | {"/website-maintenance-support", "/saas", "/website-deployment", "/ai-development"}
class Page(HTMLParser):
    def __init__(self):
        super().__init__()
        self.links = []
        self.contextual = []
        self.services = []
        self.recommendations = []
        self.in_recommendations = False
    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == "section" and a.get("aria-label") == "Helpful insights":
            self.in_recommendations = True
        if tag == "a" and a.get("href"):
            href = a["href"]
            self.links.append(href)
            if self.in_recommendations:
                self.recommendations.append(href)
            if "data-pml-service" in a:
                self.services.append(href)
            if "data-pml-contextual" in a:
                self.contextual.append(href)
    def handle_endtag(self, tag):
        if tag == "section":
            self.in_recommendations = False

def read(url):
    with urlopen(url, timeout=15) as response:
        assert response.status == 200, url
        return response.read().decode("utf-8")
def path_for(href, source):
    url = urlsplit(urljoin(BASE + source, href))
    if (url.scheme, url.netloc) != (urlsplit(BASE).scheme, urlsplit(BASE).netloc):
        return None
    return url.path.rstrip("/") or "/"
def local_links(links, source):
    return {p for link in links if (p := path_for(link, source)) is not None}

xml = ElementTree.fromstring(read(BASE + "/sitemap.xml"))
paths = {urlsplit(el.text).path.rstrip("/") or "/" for el in xml.findall(".//{*}loc")}
with open("content/insights.csv", encoding="utf-8", newline="") as file:
    articles = {"/insights/" + row["slug"] for row in csv.DictReader(file)}
assert articles | HOSTING <= paths, "missing sitemap URL"
graph, contextual_targets, links_to_check = {}, set(), set()
total = 0
for path in sorted(paths):
    page = Page()
    page.feed(read(BASE + path))
    targets = local_links(page.links, path)
    graph[path] = targets & paths
    links_to_check |= targets - paths
    if path in HOSTING:
        recommendations = local_links(page.recommendations, path)
        assert 2 <= len(recommendations) <= 3 and recommendations <= articles, (path, recommendations)
    if path in articles:
        contextual = local_links(page.contextual, path)
        services = local_links(page.services, path)
        assert len(page.services) == len(services) <= 3, (path, "duplicate/excess service links")
        assert contextual <= SERVICES and contextual <= paths and len(page.contextual) == len(contextual) <= 3 and services <= paths, (path, "invalid service destination")
        contextual_targets |= contextual
        total += len(page.contextual)
assert HOSTING <= contextual_targets, ("hosting pages without contextual inbound links", HOSTING - contextual_targets)
assert articles <= graph["/insights"], "article missing from Insights listing"
seen, queue = set(), deque(["/"])
while queue:
    p = queue.popleft()
    if p in seen:
        continue
    seen.add(p)
    queue.extend(graph[p] - seen)
assert paths <= seen, ("orphan sitemap routes", paths - seen)
# Do not follow authenticated, payment or action endpoints. All remaining
# same-origin outbound anchor paths must resolve through a safe GET.
skip = ("/admin", "/account", "/checkout", "/pay", "/payment", "/logout",
        "/login", "/register", "/forgot-password", "/reset-password")
for path in sorted(links_to_check):
    if any(path == x or path.startswith(x + "/") for x in skip):
        continue
    read(BASE + path)
print(f"PASS: {len(paths)} sitemap routes reachable, {len(articles)} articles, "
      f"{len(HOSTING)} hosting pages, {total} contextual links, no broken checked links")
