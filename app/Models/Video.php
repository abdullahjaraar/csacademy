<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    public function sections() {
        return $this->belongsTo(Section::class);
    }

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    public function course() {
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }

    public function students() {
        return $this->belongsToMany(User::class, 'video_lesson')
        ->withPivot('video_id')
        ->withTimestamps();
    }
}
