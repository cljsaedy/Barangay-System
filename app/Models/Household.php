<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Household extends Model
{
    use HasFactory;

    protected $fillable = [
        'household_number', 'purok_name', 'head_of_family_id', 'purok_leader'
    ];

    public function headOfFamily() {
        return $this->belongsTo(Resident::class, 'head_of_family_id');
    }

    public function members() {
        return $this->hasMany(Resident::class, 'household_id');
    }
}
