<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SmsCampaign extends Model
{
    protected $fillable = [
        'title',
        'message',
        'target_audience',
        'sms_group_id',
        'school_id',
        'status',
        'total_count',
        'success_count',
        'failed_count',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    public function school(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(SmsLog::class, 'campaign_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(SmsGroup::class, 'sms_group_id');
    }

    /**
     * Başarı oranını hesapla (yüzde)
     */
    public function getSuccessRateAttribute(): float
    {
        if ($this->total_count === 0) {
            return 0;
        }

        return round(($this->success_count / $this->total_count) * 100, 2);
    }
}
