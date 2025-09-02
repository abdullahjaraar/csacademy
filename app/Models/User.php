<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    public function course() {
        return $this->belongsToMany(Course::class, 'enrollments', 'user_id', 'course_id')
        ->using(Enrollment::class)
        ->withTimestamps()
        ->withPivot('enrolls');
    }

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    public function courses() {
        return $this->hasMany(Course::class, 'teacher_id', 'id');
    }

    public function lessons() {
        return $this->belongsToMany(Course::class, 'lesson_student');
    }

    public function videoLessons() {
        return $this->belongsToMany(Video::class, 'video_lesson')
        ->withPivot('video_id');
    }
}
