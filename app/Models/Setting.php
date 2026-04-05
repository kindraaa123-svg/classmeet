<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'website_name',
        'website_tagline',
        'website_logo',
        'address',
        'contact_phone',
        'contact_email',
        'support_info',
        'login_ribbon_text',
        'login_welcome_title',
        'login_welcome_description',
        'login_form_lead',
    ];
}
