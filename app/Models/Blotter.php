<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blotter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'complainant',
        'respondent',
        'incident_type',
        'location',
        'incident_date',
        'incident_time',
        'details',
        'status',
        'evidence_file',
        'official_id'
    ];

    protected $dates = ['deleted_at'];

    public function official() {
        return $this->belongsTo(Official::class);
    }
}
