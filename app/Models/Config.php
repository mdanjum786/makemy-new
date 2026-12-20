<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Config extends Model
{
    use HasFactory;

    protected $fillable = [
        'banner_image',
        'logo',
        'footer_logo',
        'fav_icon',
        'email',
        'phone_no',
        'whatsapp_no',
        'address',
        'about_us',
        'about_us_footer',
        'site_name',
        'razorpay_key_id',
        'razorpay_key_secret',
    ];

    public function getRazorpayKeyId(): string
    {
        $keyId = $this->razorpay_key_id ?? config('services.razorpay.key_id', '');
        return trim($keyId);
    }

    public function getRazorpayKeySecret(): string
    {
        $keySecret = $this->razorpay_key_secret ?? config('services.razorpay.key_secret', '');
        return trim($keySecret);
    }
}
