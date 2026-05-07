<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Added
use Carbon\Carbon;

class Resident extends Model
{
    use HasFactory, SoftDeletes; // Added SoftDeletes

    protected $fillable = [
        'first_name', 'middle_initial', 'last_name', 'birth_date', 'gender', 'civil_status', 'address', 'status', 'is_voter'
    ];

    protected $dates = ['deleted_at']; // Treat deleted_at as a date

    public function getAgeAttribute()
    {
        return Carbon::parse($this->birth_date)->age;
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} " . ($this->middle_initial ? $this->middle_initial . '. ' : '') . $this->last_name;
    }
}
