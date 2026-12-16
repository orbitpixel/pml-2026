# Production Insights verification

The read-only **Verify production Insights** workflow runs after a successful
main-branch push deployment by **Deploy to Paper Mug Lab**. It checks out the
exact deployed commit. To obtain new evidence without redeploying, select
Actions → Verify production Insights → Run workflow on main. The manual route
requires a successful deployment run for the exact main commit. Failed or
missing deployment evidence stops verification.

The script checks every CSV article with normal HTTPS GET, including exact
final URL, HTTP status, canonical, title, H1, OG title, and all leading article
paragraphs against the committed CSV. It checks every matching repository JPEG
using the existing image validator (RGB, 1080×1350, valid JPEG, less than 8 MB)
and compares its SHA-256 with the deployed source. Missing images are explicitly
recorded; legacy articles without images do not fail the entire job, but the
five known backlog articles require media. No article without passed media
evidence is Instagram-ready.

The artifact `production-insights-<commit>-<attempt>` contains
`production-insights.json`: exact commit, source deployment run ID, verification
run ID, UTC timestamps, and per-article and per-media outcomes. It does not
contain raw headers, session cookies, credentials or page contents.

## Publishing safeguard

The artifact is evidence, not an instruction, publishing trigger, or permanent
allowlist. On every social publishing run, perform a fresh public check; if the
automation environment cannot retrieve the site, obtain a fresh production
verification run on main and inspect the actual run and artifact from GitHub.
Confirm successful deployment covers the eligible merged PR and source content,
and use only the relevant passed article/media checks from that fresh run.
Do not interpret a failed or missing result as success. A failed image does
not invalidate an independently passed article check for X/LinkedIn. Keep the
existing social-publish marker, authorized Buffer channel IDs, queue capacity,
duplicate reconciliation, PR receipt records, posting slots, and manual merge
rules. This workflow has no Buffer access and never merges or publishes.

## Diagnostics

Local DNS resolution can fail while ordinary curl via the environment's
configured HTTPS proxy succeeds. Do not alter DNS, disable TLS validation,
override the firewall, or spoof identity. A challenge, timeout, wrong canonical,
stale body, missing media or incorrect image bytes must defer the relevant
publishing channel. Review the run logs and structured error fields. Rerun the
verification workflow on main for fresh evidence after transient failures.
