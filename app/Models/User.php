<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'username',
        'name',
        'email',
        'phone_number',
        'profile_picture',
        'class_id',
        'role_id',
        'level',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function registrations()
    {
        return $this->hasMany(ClassmeetRegistration::class, 'student_id');
    }

    public function homeroomClasses()
    {
        return $this->belongsToMany(SchoolClass::class, 'homeroom_teachers', 'teacher_id', 'class_id');
    }

    public function hasRole(string $slug): bool
    {
        return optional($this->role)->slug === $slug;
    }
}
