<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'room_id',
        'task_id',
        'user_id',
        'start_time',
        'end_time',
        'checked_off',
        'notes',
        'gps_confirmed',
        'image_path',
    ];

    protected $casts = [
        'checked_off' => 'boolean',
        'gps_confirmed' => 'boolean',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
