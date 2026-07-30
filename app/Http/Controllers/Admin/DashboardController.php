<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\AnalyticsMetric;
use App\Models\VisitorLog;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_projects' => Project::count(),
            'total_skills' => Skill::count(),
            'total_experiences' => Experience::count(),
            'total_certificates' => Certificate::count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
            'total_visitors' => AnalyticsMetric::getValue('total_visitors', 0),
            'cv_downloads' => AnalyticsMetric::getValue('cv_download_count', 0),
        ];

        $recentMessages = ContactMessage::orderBy('created_at', 'desc')->take(5)->get();
        $recentVisitors = VisitorLog::orderBy('created_at', 'desc')->take(8)->get();
        $recentProjects = Project::orderBy('updated_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentMessages', 'recentVisitors', 'recentProjects'));
    }
}
