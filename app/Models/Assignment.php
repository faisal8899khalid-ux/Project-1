<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'housekeeper_id',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function housekeeper()
    {
        return $this->belongsTo(User::class, 'housekeeper_id');
    }
}
