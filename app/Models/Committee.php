<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Committee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'chairperson_id',
        'description',
        'icon',
        'color'
    ];

    public function chairperson()
    {
        return $this->belongsTo(Official::class, 'chairperson_id');
    }

    public function records()
    {
        return $this->hasMany(CommitteeRecord::class);
    }
}
