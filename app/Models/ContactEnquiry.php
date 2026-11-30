<?php

namespace App\Models;

use Database\Factories\ContactEnquiryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ContactEnquiry extends Model
{
    /** @use HasFactory<ContactEnquiryFactory> */
    use HasFactory, SoftDeletes;

    public const STATUS_NEW = 'new';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_RESOLVED = 'resolved';

    public const STATUS_CLOSED = 'closed';

    /**
     * Canonical enquiry workflow statuses and display labels.
     *
     * @var array<string, string>
     */
    public const STATUS_LABELS = [
        self::STATUS_NEW => 'New',
        self::STATUS_IN_PROGRESS => 'In Progress',
        self::STATUS_CONTACTED => 'Contacted',
        self::STATUS_RESOLVED => 'Resolved',
        self::STATUS_CLOSED => 'Closed',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'reference',
        'full_name',
        'business_email',
        'company_name',
        'enquiry_type',
        'related_product',
        'message',
        'privacy_consent',
        'status',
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
            'read_at' => 'datetime',
            'notes_updated_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ContactEnquiry $enquiry): void {
            if (empty($enquiry->reference)) {
                $enquiry->reference = self::generateUniqueReference();
            }

            if (empty($enquiry->submitted_at)) {
                $enquiry->submitted_at = now();
            }

            if (empty($enquiry->status)) {
                $enquiry->status = self::STATUS_NEW;
            }

            if (empty($enquiry->submission_hash)) {
                $enquiry->submission_hash = self::computeSubmissionHash(
                    (string) $enquiry->business_email,
                    (string) $enquiry->company_name,
                    (string) $enquiry->enquiry_type,
                    $enquiry->related_product,
                    (string) $enquiry->message
                );
            }
        });
    }

    public static function generateUniqueReference(): string
    {
        do {
            $candidate = 'ENQ-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
        } while (self::withTrashed()->where('reference', $candidate)->exists());

        return $candidate;
    }

    public static function computeSubmissionHash(
        string $email,
        string $company,
        string $enquiryType,
        ?string $relatedProduct,
        string $message
    ): string {
        $normalizedMessage = preg_replace('/\s+/u', ' ', Str::lower(trim($message))) ?? '';

        return hash('sha256', implode('|', [
            Str::lower(trim($email)),
            Str::lower(trim($company)),
            Str::lower(trim($enquiryType)),
            Str::lower(trim((string) $relatedProduct)),
            $normalizedMessage,
        ]));
    }

    /**
     * @return list<string>
     */
    public static function validStatuses(): array
    {
        return array_keys(self::STATUS_LABELS);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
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
     * @return BelongsTo<User, $this>
     */
    public function notesAuthor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'notes_updated_by');
    }

    public function leadSource(): HasOne
    {
        return $this->hasOne(LeadSource::class, 'contact_enquiry_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'related_product', 'slug');
    }
}
