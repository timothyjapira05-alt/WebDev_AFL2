<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerLogo extends Model
{
    protected $table = 'partner_logos';

    protected $fillable = [
        'company_name',
        'category',
        'logo',
        'website_url',
    ];
}
