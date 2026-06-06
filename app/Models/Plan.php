<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'title',
        'price',
        'duration',
        'resolution',
        'max_devices'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }


}
