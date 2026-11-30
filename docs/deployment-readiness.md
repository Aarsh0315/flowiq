# FlowIQ deployment and recovery

## Environment

Build a release from the reviewed Git checkpoint. Keep the web root at `public/`; PHP, `.env`, storage, and the database belong outside that web root. Run PHP with the extensions required by Composer, including PDO SQLite. Set these production values through the deployment environment or an owner-readable environment file:

| Setting | Production value |
|---|---|
| `APP_ENV`, `APP_DEBUG` | `production`, `false` |
| `APP_URL` | The canonical HTTPS origin. Host validation uses this origin’s host. |
| `APP_KEY` | A persistent key in the secrets store. Create it once per installation. |
| `SESSION_DRIVER`, `SESSION_SECURE_COOKIE`, `SESSION_HTTP_ONLY`, `SESSION_SAME_SITE` | `database`, `true`, `true`, `lax` |
| `SESSION_DOMAIN` | Leave unset for a host-only cookie unless sharing is explicitly required. |
| `DB_CONNECTION`, `DB_DATABASE`, `DB_FOREIGN_KEYS` | `sqlite`, an absolute persistent path outside the release, `true` |
| `QUEUE_CONNECTION`, `DB_QUEUE_RETRY_AFTER`, `QUEUE_FAILED_DRIVER` | `database`, `90`, `database-uuids` |
| `MAIL_MAILER` | `log` for synthetic QA, or the explicitly configured production transport in the [email guide](transactional-email.md). |

Restrict inbound hosts to the canonical host, redirect HTTP at the edge, and configure trusted proxy addresses and forwarded headers when TLS terminates upstream. Confirm that the app recognizes HTTPS before enabling traffic. Laravel emits HSTS on secure production requests and protects framing, MIME sniffing, form targets and base URLs. Its CSP is a baseline policy because current theme bootstrapping and visual components use inline code. Keep indexing disabled until public release approval.

Generate the first administrator interactively with `php artisan admin:create`; pass credentials through the protected prompt. Limit account access to approved administrators. Use a dedicated service account for PHP, worker and scheduler, with write access restricted to storage, cache and the SQLite directory. Database files, API keys and backups must stay outside Git.

## Build and release

1. Run `composer install --no-dev --prefer-dist --optimize-autoloader`, `npm ci`, and `npm run build` in a release/build directory. Deploy the complete Vite manifest and hashed assets, and use long immutable caching only for hashed assets.
2. Put the previous release in maintenance mode and stop workers and the scheduler for the migration window. Take and verify a backup before changing the database.
3. Run `php artisan migrate --force`, then `php artisan optimize:clear` followed by `php artisan optimize` against the final environment. Keep the prior release and its assets available for rollback. The database must be writable by application and worker processes.
4. Switch the release, run `php artisan queue:restart`, restart the supervised services, and run `php artisan up`. Smoke-test login and logout, protected routes, contact/demo submissions, public products, the worker and scheduler, and response headers. Confirm no stale Vite hot file is active.
5. Supervise `php artisan queue:work database --queue=emails --timeout=30 --sleep=1`. Schedule `php artisan schedule:run` every minute on one host. Check `php artisan schedule:list`, `php artisan queue:failed` and Email Logs. Confirm the email outbox and jobs use the same SQLite connection. Authenticate/configure any live mail transport separately and keep email preferences off until approved.

## Backups, restore and retention

Use an SQLite online backup (e.g. `sqlite3 /persistent/database.sqlite ".backup '/secure/backup/flowiq.sqlite'"`) or stop every writer before taking a filesystem snapshot. Never copy a live main database file alone when journaling sidecars may contain committed changes. Encrypt backups off-host, restrict access, and record the checkpoint and migration batch. Run `PRAGMA integrity_check;` and `PRAGMA foreign_key_check;` against the backup, and regularly test a restore using a separate path with the mail transport forced to `log` on synthetic records or with workers stopped.

To roll back application code, stop workers and writes first. Switch back only when the prior code is compatible with the current schema. For incompatible changes, restore the verified matching backup into a replacement file after order-of-writes and data loss impact review. Keep a backup of the current state, preserve the application key, and reconcile post-backup records and transport outcomes before resuming workers. Retrying old outbox jobs after recovery can resend messages that previously reached the transport.

Assign an owner to approve retention periods for customer records, CRM notes, audit metadata, email recipient metadata, exports, application logs, sessions and encrypted backups. Archive is an operational state, not erasure. Avoid downloading exports to shared computers, restrict access to approved personnel, and dispose of temporary export copies according to the agreed schedule. Restrict production logs and avoid the log mailer for real customer traffic because it records rendered emails. No automatic deletion policy is installed.

## Future MySQL migration

Preserve IDs, slugs, source uniqueness, email event keys, UTC timestamps and migration order. Rewrite the SQLite product and lead-source triggers using MySQL triggers or constraints. Replace SQLite-specific name concatenation and search escaping, and verify date grouping, collation, case-insensitive email uniqueness, boolean/JSON types and foreign-key deletion behavior. Replace SQLite BUSY retries with MySQL-compatible transaction/row locking, especially for sliding-window submission deduplication, lead conversion and outbox publication. Reconcile all source relationships and reference counts, verify query plans, and test rollback, concurrent submissions and worker failure on a rehearsed copy before any cutover.
