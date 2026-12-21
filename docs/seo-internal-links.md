# Internal linking audit (December 21, 2026)

Reviewed 28 active CSV article rows, 31 store view files, registered routes, the shared layout, article repository and generated sitemap. The article listing already exposes all 28 articles (featured + category listings); the five subpages are linked from the main hosting catalog. No missing static route or curated article slug was found in the checked source. Dedicated servers had no existing article recommendation because the repository lacked a service mapping. PaaS had no article-recommendation section. Fixed both and replaced the five child pages' fixed recommendations with the common curated/recent mechanism. Live production status is not inferred from source; the CI graph test checks the rendered sitemap on an isolated server.

- 22 articles receive 28 contextual service links; the other six retain suitable non-hosting service/related-article links rather than forcing commercial hosting links into irrelevant topics.
- Inline links are exact editorial phrases, server-rendered, HTML-escaped, routed through the existing URL helper and analytics taxonomy. Each destination is linked once per article; combined inline + service footer cap is three. Related article links retain the existing two-item limit, with the six-guide performance pillar exception.
- Each hosting landing (including PaaS) recommends two evergreen articles and up to one recent contextual match. Related article slugs are resolved against the active CSV. Existing HTML/CSS branding, width, forms, metadata and sitemap generation are unchanged.
- Editorial additions explain specific hosting decisions (starter, dedicated, PHP, startup, etc.) rather than repeating keyword-stuffed calls to action.

## Hosting recommendation map

- /web-hosting: shared-hosting-vs-cloud-hosting, website-performance-why-slow
- /web-hosting/wordpress-hosting: wordpress-speed-optimization, wordpress-backup-restore-guide
- /web-hosting/starter-hosting: shared-hosting-vs-cloud-hosting, ai-powered-web-hosting
- /web-hosting/small-business-hosting: website-security-tips-small-businesses, dns-migration-checklist
- /web-hosting/php-hosting: php-mysql-performance-optimization, reduce-server-response-time-ttfb
- /web-hosting/startup-hosting: cloud-cost-optimization-small-businesses, saas-onboarding-user-activation
- /cloud: cloud-cost-optimization-small-businesses, aws-azure-cloud-access-security
- /dedicated-server: shared-hosting-vs-cloud-hosting, reduce-server-response-time-ttfb
- /paas: react-website-performance-optimization, saas-onboarding-user-activation

## Future article workflow
Inspect the current CSV and canonical routes. Add a CONTEXTUAL entry in InsightsRepository.php with one or two exact natural body phrases mapped to real relevant service routes, only when relevant. Add a CLUSTERS entry with related existing article slugs and relevant service paths. Never use arbitrary HTML/URLs, tracked parameters, self-links, duplicate destinations or forced hosting links. The existing common recommendations will surface a recent relevant article automatically. Run link graph and hosting tests before manual review. No merge/deployment or social publication automatically.
