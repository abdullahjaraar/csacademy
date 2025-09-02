<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    use HasFactory;

    // the relationship between course and sections
    public function sections() {
        return $this->hasMany(Section::class, 'course_id', 'id');
    }

    // the relationship between courses and user
    public function users() {
        
        return $this->belongsToMany(User::class, 'enrollments', 'course_id', 'user_id')
        ->using(Enrollment::class)
        ->withTimestamps()
        ->withPivot('enrolls');

    }

    public function user() {
        return $this->belongsTo(User::class, 'teacher_id', 'id');
    }

    public function certificate() {
        return $this->hasOne(Certificate::class);
    }

    public function videos() {
        return $this->hasMany(Video::class, 'course_id', 'id');
    }

    public function students() {
        return $this->belongsToMany(User::class, 'lesson_student')
            ->withTimestamps();
    }
}
