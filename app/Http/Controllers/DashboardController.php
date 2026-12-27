<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\ProcessStep;
use App\Models\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'unreadCount' => Message::query()->where('is_read', false)->count(),
            'messageCount' => Message::query()->count(),
            'projectCount' => Project::query()->count(),
            'publishedCount' => Project::published()->count(),
            'stepCount' => ProcessStep::query()->count(),
            'latestMessages' => Message::query()->latest()->limit(5)->get(),
        ]);
    }
}
