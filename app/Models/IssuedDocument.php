<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IssuedDocument extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'resident_id',
        'official_id',
        'owner_name',
        'document_type',
        'purpose',
        'business_name',
        'business_address'
    ];

    protected $dates = ['deleted_at'];

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function official()
    {
        return $this->belongsTo(Official::class);
    }
}
