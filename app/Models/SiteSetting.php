<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['site_name', 'logo_path', 'tagline', 'contact_email', 'contact_phone', 'contact_address'];
}
