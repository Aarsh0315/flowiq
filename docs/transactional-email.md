# FlowIQ transactional email

## Local development

Keep `MAIL_MAILER=log` and `QUEUE_CONNECTION=database` in your local `.env`. The log mailer writes rendered messages to the Laravel log, so use synthetic records when testing. Automated tests use Laravel's in-memory mail transport or a mocked mail channel.

```sh
php artisan migrate
php artisan queue:work database --queue=emails --timeout=30 --sleep=1
```

In a second terminal:

```sh
php artisan schedule:work
```

For a one-off check:

```sh
php artisan flowiq:follow-up-reminders
php artisan flowiq:queue-emails
php artisan queue:work database --queue=emails --once
php artisan queue:failed
```

Open **Website Settings → Email Preferences** to opt in. Customer acknowledgements, administrator alerts, demo appointment changes, and follow-up reminders are initially disabled. In-app preferences are separate. Enter the administrator recipients as a list. Follow-up reminders go to the active assignee or fall back to that list.

## Production configuration

Run the migration before enabling email. Set `APP_URL` to the deployed HTTPS origin so queued admin and public links point to the right site. Use the same SQLite connection for the database queue and the outbox so queue publication is atomic. Keep the queue's `retry_after` above the worker timeout. The default is 90 seconds.

Configure a supervised worker for the `emails` queue and invoke Laravel's scheduler every minute with `php artisan schedule:run`. Restart long-running workers after deploying code or updating mail configuration using `php artisan queue:restart`.

For [Resend SMTP](https://resend.com/docs/send-with-smtp), set `MAIL_MAILER=resend_smtp`, provide `RESEND_API_KEY` through the environment, and set `MAIL_FROM_ADDRESS` to an address on your verified sender domain. The named transport uses implicit TLS on port 465 and requires no extra Composer package. Keep the key out of the repository and admin settings. The optional reply-to address uses the business email in Website Settings.

## Send states and retries

The submission and its email intents commit together. The queue is populated after that commit. The recovery command republishes intents that remain pending. Unique event keys prevent duplicate intents for the same record, recipient and event version. Repeated follow-up scans are safe, and the worker skips messages whose schedule, recipient or preferences have become obsolete.

The worker makes up to three attempts, with delays of 15 and 60 seconds. Terminal failures also appear in Laravel's failed jobs. Retry a failed email via **Email Logs** to create a new job generation and audit entry. When the worker stops before recording a transport result, check the transport before retrying because the message may have been accepted already.

**Sent to transport** means the configured mailer accepted the message, including the local log mailer. SMTP cannot guarantee exactly-once acceptance after an ambiguous network failure. Inbox delivery is unverified until a future provider delivery event is recorded.
