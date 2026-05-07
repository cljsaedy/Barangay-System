<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusinessPermit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'permit_number', 'business_name', 'owner_name',
        'business_type', 'issue_date', 'expiry_date', 'status', 'official_id'
    ];

    protected $dates = ['deleted_at'];

    public function official() {
        return $this->belongsTo(Official::class);
    }
}
