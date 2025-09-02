<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Course; 
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $content_courses = Course::where('isContent', 1)->where('isPashto', 0)->get();
        view()->share('content_courses', $content_courses);
        // pashto courses
        $content_pashtoCourses = Course::where('isContent', 1)->where('isPashto', 1)->get();
        view()->share('content_pashtoCourses', $content_pashtoCourses);
    }
}
