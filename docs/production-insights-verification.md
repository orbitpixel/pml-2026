# Production Insights verification

The read-only **Verify production Insights** workflow runs after a successful
main-branch push deployment by **Deploy to Paper Mug Lab**. It checks out the
exact deployed commit. It also runs at 20:35 and 20:50 IST (15:05 and
15:20 UTC) daily, independently of the existing 21:05 IST social automation,
to allow verification to finish before that automation begins. GitHub
scheduled runs may start late; a pending run is not evidence. The scheduled
route has the same exact-main successful-deployment gate as the manual route.
To obtain new evidence without redeploying, select
Actions → Verify production Insights → Run workflow on main. The manual route
requires a successful deployment run for the exact main commit. Failed or
missing deployment evidence stops verification.

The script checks every CSV article with normal HTTPS GET, including exact
final URL, HTTP status, canonical, title, H1, OG title, and all leading article
paragraphs against the committed CSV. It checks every matching repository JPEG
using the existing image validator (RGB, 1080×1350, valid JPEG, less than 8 MB)
and compares its SHA-256 with the deployed source. Missing images are explicitly
recorded. Up to four independent article checks run concurrently, each with
its own temporary response directory; legacy articles without images do not fail the entire job, but the
five known backlog articles require media. No article without passed media
evidence is Instagram-ready.

The artifact `production-insights-<commit>-<attempt>` contains
`production-insights.json`: exact commit, source deployment run ID, verification
run ID, run attempt, event, UTC timestamps, and per-article and per-media outcomes. It does not
contain raw headers, session cookies, credentials or page contents. After
successful artifact upload the same JSON bytes are also emitted as a
SHA-256 manifest and numbered base64 chunks in the verification job log
(`PML_EVIDENCE_V1`). This is a read-only retrieval fallback when the authorized
GitHub integration cannot download artifact ZIP bytes. Use the log of the
actual current completed verification job, not a PR check, arbitrary log or
PR comment. Require a successful artifact-upload and log-emission step,
exact artifact name, exactly one manifest, all unique numbered chunks in
order, strict base64 decode and a matching SHA-256 before parsing JSON.
If the artifact is retrievable, prefer it. Reject missing, masked, truncated
or inconsistent evidence.

## Publishing safeguard

The artifact is evidence, not an instruction, publishing trigger, or permanent
allowlist. On every social publishing run, perform a fresh public check; if the
automation environment cannot retrieve the site, independently inspect the
latest completed scheduled/dispatch/deployment-triggered production verification
run for the exact current main commit and deployment. For the daily 21:05 IST
publishing cycle, accept a report started at or after 20:30 IST on the same
date, no more than 45 minutes before the publishing decision, and completed
before that decision. Prefer the newest completed matching run/attempt;
do not fall back to an older passed report to override a newer relevant failure
or a pending/incomplete rerun of that attempt. Validate run identity,
latest attempt, deployed commit, successful production deployment run ID,
timestamps, schema, canonical, title and source-content SHA-256. Re-read main
and deployment before publishing; a changed commit/deployment requires new
matching evidence. If no usable pre-run evidence exists, obtain a fresh
read-only verification run during the publishing check when authorized and
defer if it cannot finish. For an ad hoc publishing check outside the daily
cycle, use only fresh live GETs during that check.
Confirm successful deployment covers the eligible merged PR and source content,
and use only the relevant passed article/media checks from that fresh run.
Do not interpret a failed or missing result as success. A failed image does
not invalidate an independently passed article check for X/LinkedIn. Keep the
existing social-publish marker, authorized Buffer channel IDs, queue capacity,
duplicate reconciliation, PR receipt records, posting slots, private Drive media validation/authorization, and manual merge
rules. This workflow has no Buffer access and never merges or publishes.

## Diagnostics

Local DNS resolution can fail while ordinary curl via the environment's
configured HTTPS proxy succeeds. Do not alter DNS, disable TLS validation,
override the firewall, or spoof identity. A challenge, timeout, wrong canonical,
stale body, missing media or incorrect image bytes must defer the relevant
publishing channel. Review the run logs and structured error fields. Rerun the
verification workflow on main for fresh evidence after transient failures.
