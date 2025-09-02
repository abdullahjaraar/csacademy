<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    use HasFactory;

    public function quizzes() {
        return $this->hasMany(Quizze::class);
    }

    public function section() {
        return $this->belongsTo(Section::class, 'section_id', 'sec_id');
    }
}
