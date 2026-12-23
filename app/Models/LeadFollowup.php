<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadFollowup extends Model
{
    protected $fillable = [
        'lead_id',
        'mobile',
        'lead_date',
        'day_number',
        'template',
        'status',
        'message_id',
        'error',
    ];
}
