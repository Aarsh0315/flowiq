# FlowIQ Phase F8 audit

Scope: F1–F7 on the `backend` branch, starting at `3a07ac7`. The audit used the existing SQLite workspace and an isolated synthetic QA database. Transport checks used Laravel's in-memory or log mailers. No deployment or external email was performed.

## Findings and disposition

| Severity | Finding | Disposition |
|---|---|---|
| Critical | No critical issue confirmed in the reviewed scope. | No change. |
| High | A password change regenerated the current session but left previously signed-in database sessions active. | Added Laravel's session authentication middleware, revoked existing database sessions during rotation, and throttled current-password attempts. Tested stale-session rejection and sign-in flows. |
| Medium | Public enquiry and demo duplicate detection ran before the write transaction, so simultaneous valid submissions could both pass it. | Moved the check into the write transaction, reused bounded SQLite contention retries, and indexed the hash/time lookup. Two concurrent contact writers produced one record. |
| Medium | The throttled Contact response flashed unfiltered request input. Non-scalar input could reach the next form render. | Both public forms now flash only supported scalar fields with bounded size. Tested the throttled redirect and subsequent render. |
| Medium | Login used an unrestricted intended URL and the application lacked an explicit production host policy. | Constrained intended redirects to same-origin admin paths and enabled trusted-host validation using the canonical application URL. Internal deep links still work. |
| Medium | Browser security headers and secure-cookie defaults were incomplete. | Added framing, MIME, referrer and CSP protections, private admin caching, HSTS on HTTPS production requests, and a secure-cookie production default. Verified an HTTPS production-mode response and cookie flags. |
| Medium | Some whitespace and control prefixes were not covered by CSV neutralization, and Contact used PHP's legacy CSV escaping mode. | Hardened the common sanitizer and used explicit standard CSV escaping in Contact exports. |
| Medium | SQLite validated lead-source foreign keys and uniqueness, but did not validate that the selected source type matched the populated foreign key. | Added insert and update guards. Existing records were preserved. The integrity scan found no invalid links. |
| Low | Overlay controls could retain keyboard access to background or offscreen content. | Added confirmation-dialog focus containment and return, and made the closed mobile sidebar inert. Verified keyboard opening, Tab cycling and Escape. |
| Low | Audit observers assumed an HTTP request was bound even in standalone maintenance processes. | Skip HTTP-only auditing when no request is bound. |
| Low | Local SQLite sidecars and environment variants lacked a repository-wide ignore rule. | Added ignore patterns. Tracked file and history name checks found only the public `.env.example` among environment/database/key-file candidates. A targeted current-tree credential-marker scan returned no matches. |

## Coverage and results

- **Authentication, authorization and privacy:** All 48 protected admin route definitions were checked for guest and non-administrator denial. Existing tests cover inactive accounts, login throttling, session regeneration, profile privilege boundaries, foreign-lead follow-up rejection, and authorized CSV and email retries. The application uses one administrative workspace. Active administrators share access to CRM, notes and communication logs by design.
- **Request and output review:** Reviewed CSRF middleware on web mutations, validated write payloads, model allowlists, SQL parameter binding, escaped Blade output and embedded JSON, HTTPS URL validation, rate limiting, honeypots and CSV neutralization. Empty tokenless POST requests to Contact, Book a Demo and admin sign-in returned HTTP 419 in the isolated browser server. The review added regression tests for the confirmed gaps. Credential values and customer messages are excluded from audit and email activity summaries; recipient addresses in Email Logs and CRM exports are deliberately admin-only.
- **Data and reliability:** Workspace SQLite, synthetic QA SQLite and a restored QA backup passed `integrity_check` and returned no foreign-key violations. There were zero invalid lead sources, unknown product references or duplicate email event keys in the checked databases. The public duplicate lookup used its covering index. Two concurrent lead conversions returned the same lead and produced one source link. Existing feature tests cover archives, DST handling, notification recovery and retry, ambiguous transport outcomes, reminder deduplication and post-commit queue publication.
- **Dependency checks:** Composer and npm audits reported zero known advisories at the time of the run.
- **Browser:** Headless Chrome checked 40 public/admin views plus the login screen at each of 320, 390, 768, 1440 and 1920 px in both themes (410 checks). No page-level horizontal overflow, clipped form controls or uncaught JavaScript errors were observed. Additional checks covered keyboard navigation, public form validation, confirmation focus, preview playback, sitemap, robots, health and hidden-product routing.
- **Automated suite:** 97 tests passed with 1,729 assertions. The production Vite build passed.

## Measurements

Same machine and isolated fixture database with 500 Contact Enquiries, 300 Demo Requests and 200 Leads at baseline. Each route was handled seven times in-process with Laravel's query log enabled, array sessions, and a fresh request scope. Values are median wall time without network or browser rendering. These are local observations and are unsuitable as production latency targets.

| Route | SQL statements before → after | Median ms before → after |
|---|---:|---:|
| Homepage | 4 → 3 | 4.12 → 4.03 |
| Products | 4 → 3 | 2.65 → 2.47 |
| WhatsApp product | 4 → 3 | 2.00 → 2.27 |
| Contact | 5 → 3 | 1.67 → 1.64 |
| Book a Demo | 4 → 3 | 1.47 → 1.57 |
| Dashboard | 35 → 30 | 19.48 → 8.60 |
| Lead list | 21 → 19 | 4.62 → 4.27 |
| Admin product list | 15 → 15 | 5.46 → 5.63 |

Catalogue rows are reused within a request and invalidated on product writes. Settings already used a scoped cache invalidated on saves. The dashboard computes daily activity in SQL and reuses up to 30 daily buckets from each module for the 7- and 30-day views. Existing paginated, eager-loaded views were retained where review found no degree-dependent query growth worth changing.

Vite's shared public JavaScript entry decreased from 47.75 kB to 33.07 kB minified and from 14.31 kB to 10.33 kB gzip. Page-specific previews now load on pages containing their controls. The existing optional Three.js engine remained 432.84 kB minified / 115.35 kB gzip and is loaded conditionally. Sizes are Vite output, not measured production network transfer.

## Remaining verification and risks

- **Medium, deployment verification pending:** Validate HTTPS, trusted proxy configuration, host allowlisting, cookie flags, worker supervision and scheduler execution on the actual deployment. The production-mode HTTPS check exercised Laravel directly, without an edge proxy.
- **Low, CSP hardening:** The enforced baseline covers framing, forms, base URLs and objects. A strict script/style policy needs a separate rollout because current theme bootstrapping and visual components use inline code. No XSS was confirmed in the reviewed render paths.
- **Low, provider and compatibility verification:** Live Resend hand-off, provider inbox-delivery events, full assistive-technology audits, Safari/Firefox device testing and sustained production load were outside this run.
- **Low, operational decisions:** Retention periods require business approval. SQLite remains in use; a future MySQL cutover requires the rehearsal and compatibility work in the [deployment guide](deployment-readiness.md).

The [deployment and recovery guide](deployment-readiness.md) records environment, build, release, backup, restore, retention and rollback steps. No existing customer record was deleted.
