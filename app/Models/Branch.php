<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $primaryKey = 'kode_branch';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'kode_branch',
        'city',
    ];

    public function dpos()
    {
        return $this->hasMany(Dpo::class, 'kode_branch', 'kode_branch');
    }
}