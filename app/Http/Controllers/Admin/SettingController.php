<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'hero_name' => SiteSetting::get('hero_name', 'Ahmad Ludfi Ikhwana'),
            'hero_titles' => implode(', ', json_decode(SiteSetting::get('hero_titles', '["Software Engineer", "Backend Developer", "IT Graduate"]'), true)),
            'hero_summary' => SiteSetting::get('hero_summary', ''),
            'about_bio' => SiteSetting::get('about_bio', ''),
            'career_objective' => SiteSetting::get('career_objective', ''),
            'email' => SiteSetting::get('email', 'ahmadludfi.ikhwana@gmail.com'),
            'phone' => SiteSetting::get('phone', ''),
            'location' => SiteSetting::get('location', 'Indonesia'),
            'github_url' => SiteSetting::get('github_url', ''),
            'linkedin_url' => SiteSetting::get('linkedin_url', ''),
            'instagram_url' => SiteSetting::get('instagram_url', ''),
            'resume_pdf' => SiteSetting::get('resume_pdf', ''),
            'seo_title' => SiteSetting::get('seo_title', ''),
            'seo_description' => SiteSetting::get('seo_description', ''),
            'seo_keywords' => SiteSetting::get('seo_keywords', ''),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'hero_name' => 'required|string|max:255',
            'hero_titles' => 'required|string',
            'hero_summary' => 'required|string',
            'about_bio' => 'required|string',
            'career_objective' => 'nullable|string',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'github_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string',
            'resume_file' => 'nullable|mimes:pdf|max:10240',
        ]);

        // Process hero titles
        $titlesArray = array_values(array_filter(array_map('trim', explode(',', $validated['hero_titles']))));
        SiteSetting::set('hero_titles', json_encode($titlesArray));

        unset($validated['hero_titles']);

        // Handle CV upload
        if ($request->hasFile('resume_file')) {
            $filename = 'cv_ahmad_ludfi_ikhwana_' . time() . '.pdf';
            $request->file('resume_file')->storeAs('', $filename, 'public');
            SiteSetting::set('resume_pdf', $filename);
        }

        foreach ($validated as $key => $value) {
            if ($key !== 'resume_file') {
                SiteSetting::set($key, $value);
            }
        }

        return back()->with('success', 'Site settings updated successfully!');
    }
}
