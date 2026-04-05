<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassmeetEvent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'classmeet_id',
        'title',
        'description',
        'event_date',
        'start_time',
        'end_time',
        'registration_start_date',
        'registration_end_date',
        'location',
        'status',
        'is_mandatory',
        'min_members',
        'max_members',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_mandatory' => 'boolean',
        ];
    }

    public function classmeet()
    {
        return $this->belongsTo(Classmeet::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations()
    {
        return $this->hasMany(ClassmeetRegistration::class, 'event_id');
    }
}
