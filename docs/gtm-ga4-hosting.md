# Paper Mug Lab: GTM/GA4 hosting conversion rollout

## Audit and scope

- Existing production config: GA4 Measurement ID `G-1L6296CN7E`. GA4 report property `532670542` is connected; the web stream-to-property association still requires confirmation in Analytics Admin (Data streams).
- Requested container: `GTM-WTGDZMPV`. Container workspace access and published tags were not available at audit time. No container changes or publication were performed.
- Root application is deployed from the main branch; the legacy folder copy is untouched. No checkout, auth, pricing, or payment behavior is changed.
- Existing consent is tab-scoped (sessionStorage, 24 hours maximum). Only affirmative consent initializes analytics; rejection/expiry clears optional cookies and reloads if a tag was initialized. No iframe/noscript GTM fallback.
- Existing private-route exclusion (admin, account, auth, login, register, checkout, pay, payment, password reset) remains. Spark trial remains direct consent-gated GA4, with no GTM or Clarity.

## Activation (after separate approval)

1. Verify property 532670542 has the web stream for papermuglab.com with Measurement ID G-1L6296CN7E. If different, resolve before proceeding.
2. Inspect the actual GTM container version for existing Google tags, duplicate GA4 events, advertising, auto-click and form listeners, custom HTML, or recording tags. Do not enable an unreviewed container.
3. In a GTM workspace, configure exactly one Google tag for the verified ID. Trigger it on custom event `pml_analytics_consent` only, set `send_page_view=false`, `cookie_expires=0`, `cookie_update=false`, `allow_google_signals=false`, `allow_ad_personalization_signals=false`. Require analytics consent; ad storage, ad personalization and ad user data remain denied. Configure sanitized page_location, page_referrer and page_title using the corresponding data layer values. Configure one explicit GA4 page_view on the same custom event (Google tag must run first, e.g. tag sequencing). Do not also fire on All Pages or history change.
4. Configure a GA4 event tag for each allowlisted custom event below, with the corresponding GA4 name and only the documented safe parameters. Disable automatic/enhanced measurement for any feature that can send raw URLs, link URLs or form information; review existing stream settings before changing them. Do not read form input, checkout references, authentication tokens, email, phone, domain names or identities. Do not enable Clarity through GTM; existing separate consent-gated Clarity behavior is unchanged.
5. Test GTM Preview against a non-production test configuration with explicit test IDs, and GA4 DebugView. On fresh/declined consent no tag requests; after accept exactly one GA4 page view, an expected hosting page event, and one event per distinct selected plan. Test rejection, expiry, reload, private routes, and trial isolation. Confirm campaign/referrer sanitization and that no raw URL query or form data is transmitted. No real purchase is needed.
6. Only after approval publish the reviewed GTM version, then set `GTM_CONTAINER_ID_PRODUCTION=GTM-WTGDZMPV` and `GTM_ENABLED_PRODUCTION=true` in server configuration. Default is false; without explicit enablement direct GA4 continues as before. To roll back, set GTM_ENABLED_PRODUCTION=false. Never use both independent Google tags on the same page. Setting GA_MEASUREMENT_ID_PRODUCTION=off disables both loaders.

## Event contract

| Data layer custom event | GA4 event | Meaning |
|---|---|---|
| pml_analytics_consent | page_view | One sanitized page view when consented |
| pml_hosting_page_view | hosting_page_view | Eligible hosting page viewed |
| pml_hosting_cta_click | hosting_cta_click | Compare hosting plans |
| pml_hosting_plan_click | hosting_plan_click | Public shared plan selection, not checkout success |
| pml_hosting_enquiry_click | hosting_enquiry_click | Cloud/dedicated enquiry CTA |
| pml_generate_lead | generate_lead | Existing server-confirmed public enquiry marker, only with existing consent |
| pml_tool_usage | tool_usage | Existing tool action |
| pml_article_to_service_click | article_to_service_click | Existing article-to-service link |
| pml_contact_click | contact_click | Existing contact action |
| pml_article_share_click | article_share_click | Existing article share action |

Event parameters: `pml_category` (fixed allowlist), `pml_plan_id` (public numeric catalog ID only for hosting_plan_click), sanitized `page_location` (origin + path), `page_referrer` (origin only), and allowlisted campaign values where present. Configure GTM to read plan ID only on the plan event (data layer values can persist). Direct GA4 uses the same event names without the pml_ prefix. Spark trial events continue to go directly to GA4; saved application is not hosting activation.

Mark only confirmed lead events as key events initially, after review in GA4. Plan selection and CTA clicks are funnel steps, not sales. Registration, checkout completion and purchase events are intentionally not added to private routes; a separate, consent-aware server-confirmed conversion architecture with transaction deduplication is required before counting revenue. Never infer a completed purchase from clicking a plan.

## Tests

- `node --check public/assets/cookie-consent.js`
- `node tests/clarity-consent.test.js`
- `php tests/ga4-config.test.php`
- Hosting landing workflow runs PHP and Node tests on the PR.
- Live GTM Preview / GA4 DebugView remains an approval and access-dependent verification step.
