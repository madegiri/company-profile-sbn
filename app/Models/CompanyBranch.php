<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyBranch extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'branch_name', 'branch_address', 'branch_phone', 'branch_pic_name', 'branch_pic_position',
        'branch_email', 'branch_map_link', 'branch_photo',
    ];

    public function getWhatsappNumberAttribute(): ?string
    {
        $first = preg_split('/[,;\/]/', (string) $this->branch_phone)[0] ?? '';
        $num = preg_replace('/\D+/', '', $first);

        if ($num === '') {
            return null;
        }

        if (str_starts_with($num, '0')) {
            $num = '62' . substr($num, 1);
        } elseif (str_starts_with($num, '8')) {
            $num = '62' . $num;
        }

        return strlen($num) >= 10 ? $num : null;
    }
}
