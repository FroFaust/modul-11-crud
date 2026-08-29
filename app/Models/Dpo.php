<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;

class Dpo extends Model
{
    protected $primaryKey = 'kode_drop_point';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'kode_drop_point',
        'kode_branch',
        'name_drop_point',
        'address_drop_point',
        'google_maps_drop_point',
    ];

    public function branch()
    {
        return $this->belongsTo(
            Branch::class,
            'kode_branch',
            'kode_branch'
        );
    }
}
