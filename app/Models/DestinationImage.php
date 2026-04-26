<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DestinationImage extends Model
{

    protected $table = 'destinations_images';
    
    protected $fillable = [
        'destination_id',
        'image_path',
        'is_primary',
        'sort_order',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}
