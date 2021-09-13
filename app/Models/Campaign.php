<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;
    protected $guarded = [];


    /**
     * Get all of the comments for the Campaign
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function userCampaign()
    {
        return $this->hasMany(CampaignUser::class, 'campaign_id', 'id');
    }
}
