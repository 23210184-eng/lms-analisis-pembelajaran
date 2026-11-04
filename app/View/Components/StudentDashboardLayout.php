<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class StudentDashboardLayout extends Component
{
    public function render(): View
    {
        return view('layouts.student-dashboard');
    }
}
