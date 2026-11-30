<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadSource extends Model
{
    use HasFactory;

    public const TYPES = ['manual' => 'Manual', 'enquiry' => 'Contact Enquiry', 'demo' => 'Demo Request'];

    protected $fillable = ['lead_id', 'type', 'contact_enquiry_id', 'demo_request_id'];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class)->withTrashed();
    }

    public function enquiry(): BelongsTo
    {
        return $this->belongsTo(ContactEnquiry::class, 'contact_enquiry_id')->withTrashed();
    }

    public function demo(): BelongsTo
    {
        return $this->belongsTo(DemoRequest::class, 'demo_request_id')->withTrashed();
    }
}
