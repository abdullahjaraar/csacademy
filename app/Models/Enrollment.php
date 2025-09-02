<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Enrollment extends Pivot
{
    use HasFactory;

    protected $table = 'enrollments'; 

    public static function boot() {
        parent::boot();

        static::created(function ($item){
            redirect();
        });
        static::deleted(function ($item){
            
        });
    }
}
