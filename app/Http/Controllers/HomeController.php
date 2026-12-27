<?php

namespace App\Http\Controllers;

use App\Models\ProcessStep;
use App\Models\Project;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'whatsapp' => Setting::get('whatsapp'),
            'email' => Setting::get('email'),
            'projects' => Project::published()->ordered()->get(),
            'processSteps' => ProcessStep::ordered()->get(),
        ]);
    }
}
