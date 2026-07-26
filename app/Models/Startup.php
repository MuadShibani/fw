<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Startup extends Model
{
    protected $table = 'startups';

    protected $fillable = [
        'name', 'name_ar', 'sector', 'sector_ar',
        'description_en', 'description_ar',
        'logo_url', 'stage', 'stage_ar', 'founder_name', 'founder_name_ar',
    ];
}
