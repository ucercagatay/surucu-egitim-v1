<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SmsGroup extends Model
{
    protected $fillable = [
        'title',
    ];

    public function members(): HasMany
    {
        return $this->hasMany(SmsGroupMember::class, 'sms_group_id');
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(SmsCampaign::class, 'sms_group_id');
    }
}
