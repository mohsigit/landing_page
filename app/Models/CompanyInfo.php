<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyInfo extends Model
{
    protected $fillable = [
        'company_name', 'about', 'vision', 'mission',
        'phone', 'whatsapp', 'email', 'address', 'google_maps'
    ];
}
