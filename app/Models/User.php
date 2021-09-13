<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'address',
        'city',
        'state',
        'pincode',
        'profile',
        'email',
        'password',
        'account_number',
        'account_holder_name',
        'bank_name',
        'ifsc_code',
        'license_no',
        'vehicle_id',
        'district',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];




    /**
     * Get all of the comments for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function vehicleType()
    {
        return $this->hasMany(UserVehicleType::class, 'user_id', 'id');
    }

    /**
     * The roles that belong to the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function vehicleTypeWithName()
    {
        return $this->belongsToMany(VehicleType::class, 'user_vehicle_types', 'user_id', 'vehicle_type_id')->withPivot('vehicle_number');
    }


    /**
     * The getAssingedCamplaignList that belong to the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function getAssingedCamplaignList()
    {
        return $this->belongsToMany(Campaign::class, 'campaign_users', 'user_id', 'campaign_id')->withPivot('amount', 'vehicle_req');
    }


    /**
     * Get all of the comments for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function getCampaignFileList()
    {
        return $this->hasMany(CampaignImage::class, 'user_id', 'id')->orderBy('campaign_images.clicked_date', 'desc');
    }


    public function getCampaignPaymentList()
    {
        return $this->hasMany(Payment::class, 'user_id', 'id')->orderBy('payments.created_at', 'desc');
    }
}
