<?php

namespace App\Models;

use Database\Factories\DemoRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DemoRequest extends Model
{
    /** @use HasFactory<DemoRequestFactory> */
    use HasFactory, SoftDeletes;

    public const STATUS_NEW = 'new';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    /**
     * Canonical demo request statuses and display labels.
     *
     * @var array<string, string>
     */
    public const STATUS_LABELS = [
        self::STATUS_NEW => 'New',
        self::STATUS_CONTACTED => 'Contacted',
        self::STATUS_SCHEDULED => 'Scheduled',
        self::STATUS_COMPLETED => 'Completed',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    /**
     * Valid status transitions enforcing review/scheduling before completion.
     *
     * @var array<string, list<string>>
     */
    public const ALLOWED_TRANSITIONS = [
        self::STATUS_NEW => [
            self::STATUS_NEW,
            self::STATUS_CONTACTED,
            self::STATUS_SCHEDULED,
            self::STATUS_CANCELLED,
        ],
        self::STATUS_CONTACTED => [
            self::STATUS_CONTACTED,
            self::STATUS_NEW,
            self::STATUS_SCHEDULED,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLED,
        ],
        self::STATUS_SCHEDULED => [
            self::STATUS_SCHEDULED,
            self::STATUS_CONTACTED,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLED,
        ],
        self::STATUS_COMPLETED => [
            self::STATUS_COMPLETED,
            self::STATUS_CONTACTED,
            self::STATUS_SCHEDULED,
        ],
        self::STATUS_CANCELLED => [
            self::STATUS_CANCELLED,
            self::STATUS_NEW,
            self::STATUS_CONTACTED,
            self::STATUS_SCHEDULED,
        ],
    ];

    /**
     * Supported preferred contact methods.
     *
     * @var array<string, string>
     */
    public const CONTACT_METHODS = [
        'email' => 'Business Email',
        'video' => 'Video Walkthrough',
        'phone' => 'Phone Call',
        'whatsapp' => 'WhatsApp',
    ];

    /**
     * Common IANA timezones surfaced in the admin scheduling interface.
     *
     * @var array<string, string>
     */
    public const COMMON_TIMEZONES = [
        'Asia/Kolkata' => 'Asia/Kolkata (IST · UTC+05:30)',
        'UTC' => 'UTC (Coordinated Universal Time)',
        'Europe/London' => 'Europe/London (GMT / BST)',
        'Asia/Dubai' => 'Asia/Dubai (GST · UTC+04:00)',
        'Asia/Singapore' => 'Asia/Singapore (SGT · UTC+08:00)',
        'America/New_York' => 'America/New_York (ET)',
        'America/Chicago' => 'America/Chicago (CT)',
        'America/Los_Angeles' => 'America/Los_Angeles (PT)',
        'Australia/Sydney' => 'Australia/Sydney (AEST / AEDT)',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'reference',
        'first_name',
        'last_name',
        'business_email',
        'company_name',
        'interested_product',
        'business_requirements',
        'preferred_contact_method',
        'country_code',
        'phone_number',
        'country',
        'preferred_language',
        'privacy_consent',
        'status',
        'scheduled_at',
        'scheduled_timezone',
        'meeting_link',
        'internal_notes',
        'notes_updated_at',
        'notes_updated_by',
        'read_at',
        'submission_hash',
        'ip_address',
        'user_agent',
        'submitted_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'privacy_consent' => 'boolean',
            'scheduled_at' => 'datetime',
            'notes_updated_at' => 'datetime',
            'read_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (DemoRequest $demo): void {
            if (empty($demo->reference)) {
                $demo->reference = self::generateUniqueReference();
            }

            if (empty($demo->submitted_at)) {
                $demo->submitted_at = now();
            }

            if (empty($demo->status)) {
                $demo->status = self::STATUS_NEW;
            }

            if (empty($demo->preferred_contact_method)) {
                $demo->preferred_contact_method = 'email';
            }

            if (empty($demo->submission_hash)) {
                $demo->submission_hash = self::computeSubmissionHash(
                    (string) $demo->business_email,
                    (string) $demo->company_name,
                    (string) $demo->interested_product,
                    (string) $demo->business_requirements
                );
            }
        });
    }

    public static function generateUniqueReference(): string
    {
        do {
            $candidate = 'DEMO-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
        } while (self::withTrashed()->where('reference', $candidate)->exists());

        return $candidate;
    }

    public static function computeSubmissionHash(
        string $email,
        string $company,
        string $product,
        string $requirements
    ): string {
        $normalizedReq = preg_replace('/\s+/u', ' ', Str::lower(trim($requirements))) ?? '';

        return hash('sha256', implode('|', [
            Str::lower(trim($email)),
            Str::lower(trim($company)),
            Str::lower(trim($product)),
            $normalizedReq,
        ]));
    }

    /**
     * @return list<string>
     */
    public static function validStatuses(): array
    {
        return array_keys(self::STATUS_LABELS);
    }

    public function canTransitionTo(string $nextStatus): bool
    {
        $allowed = self::ALLOWED_TRANSITIONS[$this->status] ?? [];

        return in_array($nextStatus, $allowed, true);
    }

    public function fullName(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    public function contactMethodLabel(): string
    {
        return self::CONTACT_METHODS[$this->preferred_contact_method] ?? ucfirst((string) $this->preferred_contact_method);
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    public function markAsRead(): void
    {
        if ($this->read_at === null) {
            $this->forceFill(['read_at' => now()])->save();
        }
    }

    public function markAsUnread(): void
    {
        if ($this->read_at !== null) {
            $this->forceFill(['read_at' => null])->save();
        }
    }

    /**
     * Returns the scheduled Carbon instance converted to the stored timezone (or UTC).
     */
    public function scheduledInLocalTimezone(): ?Carbon
    {
        if (! $this->scheduled_at) {
            return null;
        }

        $tz = $this->scheduled_timezone && in_array($this->scheduled_timezone, timezone_identifiers_list(), true)
            ? $this->scheduled_timezone
            : 'UTC';

        return $this->scheduled_at->copy()->setTimezone($tz);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function notesAuthor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'notes_updated_by');
    }

    public function leadSource(): HasOne
    {
        return $this->hasOne(LeadSource::class, 'demo_request_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'interested_product', 'slug');
    }
}
