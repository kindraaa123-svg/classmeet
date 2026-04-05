<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolClass extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'classes';

    protected $fillable = ['name', 'grade_level'];

    public function students()
    {
        return $this->hasMany(User::class, 'class_id');
    }

    public function homeroomTeachers()
    {
        return $this->belongsToMany(User::class, 'homeroom_teachers', 'class_id', 'teacher_id');
    }
}
