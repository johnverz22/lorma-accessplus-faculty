<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Subject;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share faculty subjects with admin layout
        View::composer('layouts.admin', function ($view) {
            $facultySubjects = collect();
            
            if (auth('faculty')->check()) {
                $facultySubjects = Subject::where('faculty_id', auth('faculty')->id())
                    ->orderBy('updated_at', 'desc')
                    ->limit(5)
                    ->get();
            }
            
            $view->with('facultySubjects', $facultySubjects);
        });
    }
}
