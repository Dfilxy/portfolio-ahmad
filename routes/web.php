<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectShowController;
use App\Http\Controllers\CvDownloadController;
use App\Http\Controllers\ContactSubmitController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\SkillController as AdminSkillController;
use App\Http\Controllers\Admin\ExperienceController as AdminExperienceController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/projects/{slug}', [ProjectShowController::class, 'show'])->name('projects.show');
Route::get('/download-cv', [CvDownloadController::class, 'download'])->name('cv.download');
Route::post('/contact', [ContactSubmitController::class, 'submit'])->name('contact.submit');

// Sitemap & Robots
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// Admin Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Protected Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Project CRUD
    Route::resource('projects', AdminProjectController::class)->except(['show']);
    Route::delete('/projects/images/{image}', [AdminProjectController::class, 'destroyImage'])->name('projects.images.destroy');

    // Skill CRUD
    Route::resource('skills', AdminSkillController::class)->except(['create', 'edit', 'show']);

    // Experience CRUD
    Route::resource('experiences', AdminExperienceController::class)->except(['create', 'edit', 'show']);

    // Certificate CRUD
    Route::resource('certificates', AdminCertificateController::class)->except(['create', 'edit', 'show']);

    // Messages
    Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
    Route::patch('/messages/{message}/read', [AdminMessageController::class, 'markAsRead'])->name('messages.read');
    Route::delete('/messages/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');

    // Site Settings (Hero, About, CV, Social, SEO)
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
});
