<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Request extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_no',
        'category_id',
        'buyer_specialist_id',
        'user_name',
        'user_position',
        'user_area',
        'user_phone',
        'user_email',
        'user_key_account',
        'project_name',
        'project_scope',
        'project_location',
        'request_type',
        'budget',
        'has_competitor',
        'competitor_details',
        'has_reference_vendor',
        'reference_vendor_name',
        'reference_vendor_pic',
        'reference_vendor_phone',
        'reference_vendor_email',
        'quotation_count',
        'coverage_area',
        'volume',
        'volume_unit',
        'decimal',
        'has_boq',
        'boq_file',
        'has_sla',
        'sla_client',
        'survey_address',
        'survey_contact_name',
        'survey_contact_phone',
        'survey_date',
        'due_date',
        'project_city',
        'high_risk_works',
        'special_license',
        'timeframe',
        'attachment_path',
        'status',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'coverage_area' => 'decimal:2',
        'volume' => 'decimal:2',
        'decimal' => 'decimal:2',
        'has_competitor' => 'boolean',
        'has_reference_vendor' => 'boolean',
        'has_boq' => 'boolean',
        'has_sla' => 'boolean',
        'survey_date' => 'date',
        'due_date' => 'date',
        'high_risk_works' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function buyerSpecialist(): BelongsTo
    {
        return $this->belongsTo(BuyerSpecialist::class);
    }

    public function solutions(): HasMany
    {
        return $this->hasMany(RequestSolution::class);
    }

    public static function generateRequestNo(): string
    {
        $date = now()->format('Ymd');
        $lastRequest = self::whereDate('created_at', today())->orderBy('id', 'desc')->first();

        $sequence = $lastRequest ? (int) substr($lastRequest->request_no, -4) + 1 : 1;

        return 'REQ-'.$date.'-'.str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function __toString(): string
    {
        return $this->request_no ?? (string) $this->id;
    }
}
