<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Certificate;
use App\Models\SiteSetting;
use App\Models\VisitorLog;
use App\Models\AnalyticsMetric;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Log Visitor & Increment Metric
        try {
            VisitorLog::create([
                'ip_address' => $request->ip(),
                'page_url' => $request->fullUrl(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
            ]);
            AnalyticsMetric::incrementMetric('total_visitors');
        } catch (\Exception $e) {
            // Silently handle log issues
        }

        // 2. Fetch Featured & All Projects
        $projects = Project::with('images')->orderBy('order', 'asc')->get();

        // 3. Fetch Skills grouped by Category
        $skills = Skill::orderBy('order', 'asc')->get()->groupBy('category');

        // 4. Fetch Experiences (Work & Education)
        $workExperiences = Experience::where('type', 'work')->orderBy('order', 'asc')->get();
        $educationExperiences = Experience::where('type', 'education')->orderBy('order', 'asc')->get();

        // 5. Fetch Certificates
        $certificates = Certificate::orderBy('order', 'asc')->get();

        // 6. Site Settings
        $heroName = SiteSetting::get('hero_name', 'Ahmad Ludfi Ikhwana');
        $heroTitles = json_decode(SiteSetting::get('hero_titles', '["Software Engineer", "Backend Developer", "IT Graduate"]'), true);
        $heroSummary = SiteSetting::get('hero_summary', '');
        $aboutBio = SiteSetting::get('about_bio', '');
        $careerObjective = SiteSetting::get('career_objective', '');
        $email = SiteSetting::get('email', 'ahmadludfi.ikhwana@gmail.com');
        $phone = SiteSetting::get('phone', '');
        $location = SiteSetting::get('location', 'Indonesia');
        $githubUrl = SiteSetting::get('github_url', 'https://github.com/ahmadludfi');
        $linkedinUrl = SiteSetting::get('linkedin_url', 'https://linkedin.com/in/ahmadludfi');
        $instagramUrl = SiteSetting::get('instagram_url', 'https://instagram.com/ahmadludfi');

        // 7. Stats Metrics
        $stats = [
            'total_projects' => Project::count(),
            'total_visitors' => AnalyticsMetric::getValue('total_visitors', 1890),
            'cv_downloads' => AnalyticsMetric::getValue('cv_download_count', 142),
            'years_experience' => 3,
            'total_skills' => Skill::count(),
        ];

        return view('home', compact(
            'projects',
            'skills',
            'workExperiences',
            'educationExperiences',
            'certificates',
            'heroName',
            'heroTitles',
            'heroSummary',
            'aboutBio',
            'careerObjective',
            'email',
            'phone',
            'location',
            'githubUrl',
            'linkedinUrl',
            'instagramUrl',
            'stats'
        ));
    }
}
