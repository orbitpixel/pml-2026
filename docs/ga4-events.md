# Public GA4 engagement and conversions

Direct GA4 uses existing consent-managed tag. GTM mode emits pml_ prefixed dataLayer events instead; configure one GA4 event tag per event (strip prefix), requiring analytics_storage consent. Do not configure both modes. Disable enhanced measurement automatic outbound clicks, form interactions and other automatic URL-bearing events if they could collect sensitive URLs; review tag configuration and redaction before launch.

Events: generate_lead (saved cloud/dedicated enquiry or successful partner/project enquiry), hosting_plan_click (checkout link intent, not begin_checkout), tool_usage (completed tool operation), article_to_service_click, contact_click, article_share_click. All use pml_category with fixed enumerated values. No input, destination URL, order ID or contact details are passed by custom events. Page location excludes query and fragment; referrer reduced to origin. Mark generate_lead as key event in GA4; register pml_category as event-scoped custom dimension. Do not mark engagement as sales.

Private checkout, account and payment pages remain excluded. Purchase and revenue tracking require a separate consent-aware verified payment design with transaction deduplication; do not infer purchase from clicks. Lead marker is consumed on next rendered page, never replayed after refresh; rejected consent discards marker. No guarantee of delivery if browser blocks analytics or navigation interrupts it.

Manual QA: clean session reject -> no GA requests; accept -> one page_view; click hosting plan -> one hosting_plan_click; submit invalid enquiry -> no lead; submit valid enquiry -> one generate_lead, refresh -> none; tool success -> tool_usage without input; tool failure -> none; inspect payload for sensitive fields; expire or revoke -> no new custom events; verify private routes do not load tags; GTM mode verify one mapped event and no direct tag. Verify in GA4 DebugView/Realtime and network panel. Tests not yet run.


## Seasonal Spark campaigns

The shared starter landing URL remains canonical. Its creative uses the IST event window (20 days before through 3 days after); a currently active tagged campaign can select its own creative during an overlap. Actual offer availability and checkout are unchanged. The allowlist in HostingLandingPages and cookie-consent.js must be updated together when adding campaign IDs.

On starter-hosting and lets-discuss, only the exact known campaign ID with instagram / organic_social is added to consent-authorized page and existing click/lead events as pml_campaign, campaign_name, campaign_source and campaign_medium. Raw query strings, unknown IDs and other query parameters are not forwarded; private page exclusions and Clarity's query/referrer protections are unchanged. The existing Let's Discuss form carries a validated non-personal campaign code across its redirects (including validation failure); the existing successful project lead marker is still the sole lead event. No form fields, message text or contact information are passed to analytics. No new tracking cookies, no payment/revenue claims.

Register pml_campaign as an event-scoped custom dimension; in GTM mode map the allowlisted campaign fields on page_view, hosting_cta_click, hosting_plan_click, contact_click and generate_lead (and use the existing consent requirement). Inspect GA4 DebugView with a tagged URL only after acceptance; verify one successful project enquiry event, no invalid-form or refresh event, and that unknown/array tags never appear. Do not send a live test enquiry without authorisation.

Christmas 2026 (`spark_christmas_2026`): 5–28 December IST inclusive. New Year remains selectable in the overlap; Christmas-tagged visitors see Christmas until December 28. These windows are creative only, not a price deadline.
