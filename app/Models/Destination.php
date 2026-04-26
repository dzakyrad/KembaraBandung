<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'description',
        'address',
        'contact',
        'latitude',
        'longitude',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(DestinationImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(DestinationImage::class)
                    ->where('is_primary', true);
    }

    public function aiEvaluation()
    {
        return $this->hasOne(AiEvaluation::class);
    }
}
