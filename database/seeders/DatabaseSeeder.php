<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Certificate;
use App\Models\SiteSetting;
use App\Models\AnalyticsMetric;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Default Admin User
        User::updateOrCreate(
            ['email' => 'admin@ludfi.com'],
            [
                'name' => 'Ahmad Ludfi Ikhwana',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Site Settings
        $settings = [
            'hero_name' => 'Ahmad Ludfi Ikhwana',
            'hero_titles' => json_encode(['Software Engineer', 'Backend Developer', 'IT Graduate']),
            'hero_summary' => 'Passionate Software Engineer specializing in robust backend architectures, modern web applications, and Machine Learning solutions. Dedicated to building scalable, high-performance systems with sleek user experiences.',
            'about_bio' => 'I am a Software Engineer and IT Graduate with strong technical expertise in backend engineering, cloud systems, and applied machine learning. With a solid foundation in computer science and modern frameworks like Laravel, Django, and FastAPI, I craft clean, maintainable code that solves real-world challenges.',
            'career_objective' => 'Seeking a challenging Backend or Software Engineering role where I can apply my deep expertise in API design, microservices, and Machine Learning integration to build innovative, high-scale products.',
            'email' => 'ahmadludfi.ikhwana@gmail.com',
            'phone' => '+62 812 3456 7890',
            'location' => 'Indonesia',
            'github_url' => 'https://github.com/ahmadludfi',
            'linkedin_url' => 'https://linkedin.com/in/ahmadludfi',
            'instagram_url' => 'https://instagram.com/ahmadludfi',
            'resume_pdf' => 'cv_ahmad_ludfi_ikhwana.pdf',
            'seo_title' => 'Ahmad Ludfi Ikhwana | Senior Software Engineer & Backend Developer',
            'seo_description' => 'Portfolio of Ahmad Ludfi Ikhwana - Software Engineer specializing in Laravel, Python, FastAPI, Django, and Machine Learning.',
            'seo_keywords' => 'Ahmad Ludfi Ikhwana, Software Engineer, Backend Developer, Laravel Developer, Python, Machine Learning, Indonesia',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::set($key, $value);
        }

        // Initialize Analytics Metrics
        AnalyticsMetric::updateOrCreate(['key' => 'cv_download_count'], ['value' => 142]);
        AnalyticsMetric::updateOrCreate(['key' => 'total_visitors'], ['value' => 1890]);

        // 3. Seed Skills
        $skillsData = [
            // Programming
            ['name' => 'PHP 8.4+', 'category' => 'Programming', 'proficiency' => 95, 'order' => 1],
            ['name' => 'Python', 'category' => 'Programming', 'proficiency' => 90, 'order' => 2],
            ['name' => 'JavaScript (ES6+)', 'category' => 'Programming', 'proficiency' => 88, 'order' => 3],
            ['name' => 'TypeScript', 'category' => 'Programming', 'proficiency' => 82, 'order' => 4],
            ['name' => 'SQL', 'category' => 'Programming', 'proficiency' => 92, 'order' => 5],

            // Framework
            ['name' => 'Laravel 12', 'category' => 'Framework', 'proficiency' => 96, 'order' => 1],
            ['name' => 'Django', 'category' => 'Framework', 'proficiency' => 88, 'order' => 2],
            ['name' => 'FastAPI', 'category' => 'Framework', 'proficiency' => 85, 'order' => 3],
            ['name' => 'Alpine.js', 'category' => 'Framework', 'proficiency' => 86, 'order' => 4],
            ['name' => 'Tailwind CSS v4', 'category' => 'Framework', 'proficiency' => 92, 'order' => 5],

            // Database
            ['name' => 'MySQL', 'category' => 'Database', 'proficiency' => 94, 'order' => 1],
            ['name' => 'PostgreSQL', 'category' => 'Database', 'proficiency' => 89, 'order' => 2],
            ['name' => 'Redis', 'category' => 'Database', 'proficiency' => 80, 'order' => 3],

            // Machine Learning
            ['name' => 'TensorFlow / Keras', 'category' => 'Machine Learning', 'proficiency' => 85, 'order' => 1],
            ['name' => 'Scikit-Learn', 'category' => 'Machine Learning', 'proficiency' => 88, 'order' => 2],
            ['name' => 'Pandas & NumPy', 'category' => 'Machine Learning', 'proficiency' => 92, 'order' => 3],
            ['name' => 'LSTM & Attention Models', 'category' => 'Machine Learning', 'proficiency' => 86, 'order' => 4],

            // Tools
            ['name' => 'Git & GitHub', 'category' => 'Tools', 'proficiency' => 95, 'order' => 1],
            ['name' => 'Docker', 'category' => 'Tools', 'proficiency' => 82, 'order' => 2],
            ['name' => 'Postman / REST Client', 'category' => 'Tools', 'proficiency' => 94, 'order' => 3],
            ['name' => 'VS Code', 'category' => 'Tools', 'proficiency' => 96, 'order' => 4],
            ['name' => 'Figma', 'category' => 'Tools', 'proficiency' => 84, 'order' => 5],
        ];

        foreach ($skillsData as $skill) {
            Skill::updateOrCreate(['name' => $skill['name']], $skill);
        }

        // 4. Seed Experiences & Education
        $experiencesData = [
            [
                'position' => 'Software Engineer (Backend)',
                'company' => 'Tech Solutions Corp',
                'company_logo' => 'company_tech.png',
                'location' => 'Jakarta, Indonesia',
                'start_date' => '2024',
                'end_date' => 'Present',
                'is_current' => true,
                'type' => 'work',
                'description' => [
                    'Architected and implemented high-throughput RESTful APIs using Laravel and FastAPI for enterprise clients.',
                    'Optimized MySQL database query execution times by 40% using strategic indexing, view caching, and eager loading.',
                    'Integrated Machine Learning inference microservices for automated time-series forecasting and fraud detection.',
                    'Collaborated with cross-functional frontend and DevOps teams under Agile/Scrum methodology.'
                ],
                'order' => 1
            ],
            [
                'position' => 'Full-Stack Developer Intern',
                'company' => 'Innovate Digital Studio',
                'company_logo' => 'company_studio.png',
                'location' => 'Bandung, Indonesia',
                'start_date' => '2023',
                'end_date' => '2024',
                'is_current' => false,
                'type' => 'work',
                'description' => [
                    'Developed custom web applications using Laravel, Alpine.js, and Tailwind CSS with glassmorphic UI elements.',
                    'Engineered secure user authentication, role-based permissions, and automated email notifications.',
                    'Built reusable Blade component libraries and integrated third-party payment gateways.'
                ],
                'order' => 2
            ],
            [
                'position' => 'Bachelor of Computer Science (S.Kom)',
                'company' => 'State University of Informatics',
                'company_logo' => 'univ_logo.png',
                'location' => 'Indonesia',
                'start_date' => '2020',
                'end_date' => '2024',
                'is_current' => false,
                'type' => 'education',
                'description' => [
                    'Graduated with Honors / High Distinction (GPA: 3.85 / 4.00).',
                    'Specialized in Artificial Intelligence, Deep Learning, and Distributed Database Architecture.',
                    'Undergraduate Thesis: "Deep Learning Time-Series Forecasting for BBCA Stock Prices using Hybrid LSTM-Attention Neural Networks".',
                    'Lead Coordinator for Information Technology Student Association.'
                ],
                'order' => 3
            ]
        ];

        foreach ($experiencesData as $exp) {
            Experience::updateOrCreate(['position' => $exp['position'], 'company' => $exp['company']], $exp);
        }

        // 5. Seed Projects
        $projectsData = [
            [
                'title' => 'BBCA Stock Price Prediction using LSTM, BiLSTM, and LSTM-Attention',
                'slug' => 'bbca-stock-price-prediction-lstm-bilstm-attention',
                'category' => 'Machine Learning',
                'status' => 'Completed',
                'completion_date' => 'May 2025',
                'is_featured' => true,
                'views_count' => 542,
                'summary' => 'Deep learning time-series forecasting system comparing standard LSTM, Bidirectional LSTM, and Attention-enhanced LSTM architectures on Bank Central Asia (BBCA) financial market data.',
                'description' => 'A state-of-the-art financial AI model trained on historical BBCA stock prices. It features interactive web visualization, real-time prediction pipeline, error metric comparisons (RMSE, MAE, MAPE), and model performance benchmarking.',
                'overview' => 'Predicting stock prices in volatile markets requires capturing complex sequential patterns. This project evaluates multiple recurrent neural network architectures to forecast BBCA daily close prices. By integrating a self-attention mechanism, the model dynamically assigns higher weights to critical historical price fluctuations, yielding superior directional accuracy.',
                'problem' => 'Traditional financial models (ARIMA, GARCH) often fail to capture non-linear relationships and temporal dependencies in financial market data. Standard LSTMs can struggle with long-sequence information degradation when modeling long-term market trends.',
                'solution' => 'Built a modular Python Deep Learning framework with TensorFlow/Keras that preprocesses financial data, handles missing values, applies MinMaxScaler normalization, and trains hybrid LSTM-Attention models. Created an interactive Flask/FastAPI web interface powered by Chart.js for real-time visualization of model predictions vs actual stock prices.',
                'features' => [
                    'Comparative model evaluation (LSTM vs BiLSTM vs LSTM-Attention)',
                    'Automated Yahoo Finance data pipeline ingestion & feature engineering',
                    'Interactive candlestick & predictions forecasting charts',
                    'Quantitative performance metrics table (RMSE: 14.2, MAE: 9.8, MAPE: 1.12%)',
                    'Customizable lookback window slider (10 to 60 days historical context)',
                    'Exportable forecast reports in PDF and CSV format'
                ],
                'tech_stack' => ['Python 3.11', 'TensorFlow', 'Keras', 'Scikit-Learn', 'Pandas', 'NumPy', 'FastAPI', 'Chart.js', 'Tailwind CSS'],
                'architecture_details' => 'The system follows an ETL & Inference pipeline architecture: Raw financial time-series data -> Data Preprocessing & Rolling Window Transformation -> Model Inference (LSTM-Attention Layer) -> JSON REST API -> Interactive Web Dashboard.',
                'development_process' => 'Iterative ML lifecycle: 1. Collected 5 years of daily BBCA market data. 2. Performed hyperparameter tuning (batch size, dropout rates, learning rates). 3. Implemented custom Attention Layer class in Keras. 4. Deployed REST inference endpoint with response latency under 45ms.',
                'challenges' => 'Overfitting on noisy market spikes and managing tensor input shapes for the custom Attention mechanism during batch inference.',
                'lessons_learned' => 'Feature engineering (technical indicators like RSI, MACD, Moving Averages) combined with Attention mechanisms drastically improves model stability during market volatility.',
                'github_url' => 'https://github.com/ahmadludfi/bbca-lstm-attention-prediction',
                'demo_url' => 'https://bbca-stock-ai.demo.ludfi.com',
                'thumbnail' => 'project_bbca_thumb.svg',
                'order' => 1
            ],
            [
                'title' => 'GOR Management System (Django)',
                'slug' => 'gor-management-system-django',
                'category' => 'Web App',
                'status' => 'In Production',
                'completion_date' => 'March 2025',
                'is_featured' => true,
                'views_count' => 418,
                'summary' => 'Comprehensive multi-venue sports hall (GOR) reservation, field scheduling, automated pricing, and online payment processing platform built with Django.',
                'description' => 'Enterprise-grade venue booking management web application designed for sports facility operators and customers. Features real-time schedule conflict prevention, automated invoice generation, slot booking, and financial reporting.',
                'overview' => 'Managing sports centers manually leads to double bookings, delayed payments, and lost revenue. GOR Management System digitizes venue operations into a centralized, seamless cloud platform.',
                'problem' => 'Sports hall managers struggled with manual paper logbooks, leading to double-booked badminton/futsal courts, unverified manual transfer payments, and lack of monthly revenue analytics.',
                'solution' => 'Engineered a Django-powered web system with PostgreSQL database. Implemented dynamic court availability calendars, atomic database transactions for booking locks, automated Midtrans payment gateway Webhooks, and an intuitive Admin dashboard.',
                'features' => [
                    'Real-time court availability calendar with time slot grid',
                    'Atomic booking locking to prevent double-booking concurrency',
                    'Integrated Online Payment Gateway (QRIS, Bank Transfer, E-Wallet)',
                    'Dynamic hourly rate calculation (peak hour weekend surcharges)',
                    'User booking history & digital ticket QR code scanner for check-in',
                    'Comprehensive Admin financial dashboard & monthly PDF revenue reports'
                ],
                'tech_stack' => ['Python', 'Django 5.0', 'PostgreSQL', 'Alpine.js', 'Tailwind CSS', 'Redis', 'Midtrans API', 'Celery'],
                'architecture_details' => 'Django MVC architecture with PostgreSQL relational schema. Uses Celery + Redis background task queue for sending booking reminder emails and auto-expiring unpaid reservations after 30 minutes.',
                'development_process' => 'Designed user journeys for 3 key personas: Customers, Field Operators, and Business Owners. Built clean REST endpoints and server-rendered views with Alpine.js reactivity.',
                'challenges' => 'Handling race conditions during high-demand weekend slot booking spikes.',
                'lessons_learned' => 'Using database SELECT FOR UPDATE row locking guarantees absolute transaction integrity during concurrent reservations.',
                'github_url' => 'https://github.com/ahmadludfi/gor-django-management-system',
                'demo_url' => 'https://gor-booking.demo.ludfi.com',
                'thumbnail' => 'project_gor_thumb.svg',
                'order' => 2
            ],
            [
                'title' => 'Laravel E-Book Management System',
                'slug' => 'laravel-ebook-management-system',
                'category' => 'Web App',
                'status' => 'Completed',
                'completion_date' => 'January 2025',
                'is_featured' => true,
                'views_count' => 389,
                'summary' => 'Full-stack digital bookstore and e-library platform featuring secure digital DRM PDF reading preview, category filtering, bookmarking, and admin catalog controls.',
                'description' => 'A modern e-commerce and digital library platform built with Laravel 12, MySQL, and Tailwind CSS. Provides readers with instant online chapter previews, user reviews, shopping cart checkout, and digital download protection.',
                'overview' => 'Designed to deliver an exceptional reading and digital publishing experience. The application allows users to discover, purchase, read, and rate digital books while granting admins granular inventory control.',
                'problem' => 'Traditional PDF distribution lacks digital access control, responsive reader views, and integrated purchasing workflows.',
                'solution' => 'Built a clean Laravel application with modular Blade components, custom PDF viewer canvas integration, secure signed file stream URLs, role-based authorization gates, and fast search indexing.',
                'features' => [
                    'Interactive web-based PDF reader preview with page zoom & night mode',
                    'Secure signed URLs for file stream access to prevent direct URL sharing',
                    'Advanced search by title, author, ISBN, and multi-category filters',
                    'Shopping cart checkout with instant download link generation',
                    'User rating & review moderation system',
                    'Admin catalog management with bulk cover image uploader'
                ],
                'tech_stack' => ['PHP 8.4', 'Laravel 12', 'MySQL', 'Blade Templates', 'Tailwind CSS', 'Alpine.js', 'Vite'],
                'architecture_details' => 'Clean Laravel MVC structure with Repository & Service layer pattern. Utilizes Laravel Storage disk drivers for protected file streaming.',
                'development_process' => 'Iterative development: Database schema design -> Authentication & Spatie Roles -> Blade Component UI design -> Storage streaming integration.',
                'challenges' => 'Preventing unauthorized file downloading while embedding PDF previews in the web browser.',
                'lessons_learned' => 'Using temporary signed URLs coupled with Canvas PDF rendering protects digital assets effectively while delivering high UX performance.',
                'github_url' => 'https://github.com/ahmadludfi/laravel-ebook-system',
                'demo_url' => 'https://ebook-store.demo.ludfi.com',
                'thumbnail' => 'project_ebook_thumb.svg',
                'order' => 3
            ],
            [
                'title' => 'FastAPI High-Performance Microservice',
                'slug' => 'fastapi-high-performance-microservice',
                'category' => 'Backend API',
                'status' => 'Completed',
                'completion_date' => 'November 2024',
                'is_featured' => false,
                'views_count' => 295,
                'summary' => 'Asynchronous RESTful microservice engine for real-time data processing, OAuth2 JWT security, token rate limiting, and background queue integration.',
                'description' => 'A lightweight, high-performance API service built with Python FastAPI and Pydantic. Achieves sub-15ms response latency under heavy load tests using async event loops.',
                'overview' => 'Engineered to handle high-frequency data ingestion and background task delegation for cloud-native web platforms.',
                'problem' => 'Legacy synchronous API services suffered from bottlenecked CPU-bound tasks and high memory usage during peak traffic.',
                'solution' => 'Re-architected API endpoints using FastAPI async event loops, Pydantic type validation, Redis caching, and Gunicorn/Uvicorn worker pools.',
                'features' => [
                    'Asynchronous non-blocking route handlers with async/await',
                    'Strict payload validation using Pydantic V2 schemas',
                    'OAuth2 Bearer Token authentication & RBAC middleware',
                    'Rate-limiting middleware (Redis Token Bucket algorithm)',
                    'Automatic OpenAPI (Swagger UI) & ReDoc interactive documentation',
                    'Structured JSON logger & Prometheus telemetry metrics'
                ],
                'tech_stack' => ['Python 3.12', 'FastAPI', 'Pydantic', 'PostgreSQL', 'Redis', 'Uvicorn', 'Docker', 'Swagger'],
                'architecture_details' => 'Microservice architecture with Asyncpg PostgreSQL driver, Redis cache layer, and OpenAPI endpoints containerized with Docker.',
                'development_process' => 'Implemented TDD (Test Driven Development) using PyTest, benchmarked API routes with Locust load generator.',
                'challenges' => 'Ensuring zero race conditions on Redis counter locks during high concurrency rate-limit checks.',
                'lessons_learned' => 'Asynchronous Python when coupled with Redis delivers node-like throughput with Python machine learning ecosystem compatibility.',
                'github_url' => 'https://github.com/ahmadludfi/fastapi-microservice-core',
                'demo_url' => 'https://api-service.demo.ludfi.com/docs',
                'thumbnail' => 'project_fastapi_thumb.svg',
                'order' => 4
            ],
            [
                'title' => 'Personal Portfolio Website (Laravel 12 & Alpine)',
                'slug' => 'personal-portfolio-website-laravel-alpine',
                'category' => 'Web App',
                'status' => 'In Production',
                'completion_date' => 'July 2026',
                'is_featured' => true,
                'views_count' => 610,
                'summary' => 'State-of-the-art glassmorphic dark-themed portfolio web application built with Laravel 12, Blade, Tailwind CSS v4, Alpine.js, and MySQL.',
                'description' => 'The website you are currently exploring! Crafted with Apple, Vercel, and Linear aesthetic inspirations. Features interactive Aurora glow backgrounds, mouse parallax, dynamic search, and an authentication-protected Admin Panel.',
                'overview' => 'Built to showcase engineering projects, technical skills, career milestones, and research publications with zero-compromise design and performance standards.',
                'problem' => 'Standard template portfolios lack dynamic content management, detailed technical project breakdowns, and modern interactive visual fidelity.',
                'solution' => 'Developed a custom Laravel 12 platform with complete Admin CRUD management, rich Blade components, Alpine.js reactive states, custom 404 page, and sitemap generation.',
                'features' => [
                    'Aurora animated mesh glow background & mouse parallax effects',
                    'Dynamic job title typing animation switcher',
                    'Interactive project live search and category multi-filter',
                    'Dedicated project detail architecture view with gallery lightbox',
                    'Protected Admin Dashboard for complete content management',
                    'Visitor analytics logger & CV download counter tracker'
                ],
                'tech_stack' => ['PHP 8.4', 'Laravel 12', 'MySQL', 'Blade Components', 'Tailwind CSS v4', 'Alpine.js', 'Vite'],
                'architecture_details' => 'Laravel 12 application with MySQL relational storage, custom Blade view components, Alpine.js reactive components, and optimized CSS asset bundling via Vite.',
                'development_process' => 'Designed glassmorphism design tokens -> Built responsive layout -> Integrated database models & seeders -> Created Admin CRUD controllers.',
                'challenges' => 'Achieving 60fps smooth glassmorphic blur animations without causing GPU layout repaint degradation on mobile devices.',
                'lessons_learned' => 'Combining Tailwind CSS utility layers with Alpine.js micro-state management produces ultra-fast, dependency-light web experiences.',
                'github_url' => 'https://github.com/ahmadludfi/portfolio-laravel12',
                'demo_url' => 'https://ludfi.com',
                'thumbnail' => 'project_portfolio_thumb.svg',
                'order' => 5
            ]
        ];

        foreach ($projectsData as $projData) {
            $project = Project::updateOrCreate(['slug' => $projData['slug']], $projData);

            // Create sample gallery images for each project (4 gallery images minimum)
            $galleryCaptions = [
                'Main Interactive Analytics & Operations Dashboard',
                'User Input Form & Parameter Configuration Modal',
                'Data Processing Table with Real-time Filtering & Search',
                'Results Metrics, Prediction Chart & Mobile View'
            ];

            foreach ($galleryCaptions as $idx => $caption) {
                ProjectImage::updateOrCreate(
                    [
                        'project_id' => $project->id,
                        'order' => $idx + 1
                    ],
                    [
                        'image_path' => "project_{$project->id}_gallery_" . ($idx + 1) . ".svg",
                        'caption' => $caption,
                    ]
                );
            }
        }

        // 6. Seed Certificates
        $certificatesData = [
            [
                'title' => 'Machine Learning & Deep Learning Specialization',
                'issuer' => 'DeepLearning.AI / Coursera',
                'issue_year' => '2025',
                'image' => 'cert_ml_specialization.svg',
                'credential_url' => 'https://coursera.org/verify/specialization/ML123456',
                'order' => 1
            ],
            [
                'title' => 'Backend Web Developer Expert (Laravel & Python)',
                'issuer' => 'Dicoding Indonesia',
                'issue_year' => '2024',
                'image' => 'cert_dicoding_backend.svg',
                'credential_url' => 'https://dicoding.com/certificates/DEV789012',
                'order' => 2
            ],
            [
                'title' => 'Database Design & SQL Optimization Masterclass',
                'issuer' => 'Oracle Academy / Kaggle',
                'issue_year' => '2024',
                'image' => 'cert_sql_master.svg',
                'credential_url' => 'https://kaggle.com/learn/certification/sql-pro',
                'order' => 3
            ],
            [
                'title' => 'AWS Certified Cloud Practitioner',
                'issuer' => 'Amazon Web Services (AWS)',
                'issue_year' => '2024',
                'image' => 'cert_aws_cloud.svg',
                'credential_url' => 'https://aws.amazon.com/verification/AWS987654',
                'order' => 4
            ]
        ];

        foreach ($certificatesData as $cert) {
            Certificate::updateOrCreate(['title' => $cert['title']], $cert);
        }
    }
}
