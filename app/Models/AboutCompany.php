<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AboutCompany extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'company_name', 'company_logo', 'company_gallery', 'company_history', 'company_achievements',
        'company_vision', 'company_mission', 'company_value',
        'company_employees', 'company_contact',
    ];

    protected function casts(): array
    {
        return [
            'company_gallery' => 'array',
            'company_employees' => 'array',
            'company_contact' => 'array',
            'company_achievements' => 'array',
        ];
    }
}
