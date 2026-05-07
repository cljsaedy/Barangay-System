<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommitteeRecord extends Model
{
    use HasFactory;

    protected $fillable = ['committee_id', 'record_type', 'title', 'details', 'date_recorded', 'attachment_path'];

    public function committee()
    {
        return $this->belongsTo(Committee::class);
    }
}
