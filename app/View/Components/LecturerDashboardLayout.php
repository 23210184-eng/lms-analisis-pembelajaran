<?php

namespace App\View\Components;

use App\Models\Course;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class LecturerDashboardLayout extends Component
{
    public function __construct(public ?Course $navCourse = null) {}

    public function render(): View|Closure|string
    {
        return view('layouts.lecturer-dashboard');
    }
}
