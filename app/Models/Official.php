<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Official extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name', 'middle_initial', 'last_name', 'position', 'term_start', 'term_end', 'status'
    ];

    protected $dates = ['deleted_at'];

    public function getFullNameAttribute()
    {
        $title = 'Hon.';
        switch ($this->position) {
            case 'Barangay Kagawad': $title = 'Kgd.'; break;
            case 'Barangay Secretary': $title = 'Sec.'; break;
            case 'Barangay Treasurer': $title = 'Treas.'; break;
            case 'SK Chairperson': $title = 'SK Chm.'; break;
            case 'Punong Barangay': $title = 'Hon.'; break;
        }

        return "{$title} {$this->first_name} " . ($this->middle_initial ? $this->middle_initial . '. ' : '') . $this->last_name;
    }
}
