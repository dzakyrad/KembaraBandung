<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiEvaluation extends Model
{
    protected $fillable = [
        'destination_id',
        'ai_category',
        'ai_score',
        'ai_summary',
        'ai_details',
    ];

    protected $casts = [
        'ai_details' => 'array',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}