<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsMetric;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;

class CvDownloadController extends Controller
{
    public function download()
    {
        // Increment CV download counter metric
        AnalyticsMetric::incrementMetric('cv_download_count');

        $resumeFilename = SiteSetting::get('resume_pdf', 'cv_ahmad_ludfi_ikhwana.pdf');
        $filePath = storage_path('app/public/' . $resumeFilename);

        // Check if custom uploaded file exists
        if (file_exists($filePath)) {
            return response()->download($filePath, 'CV_Ahmad_Ludfi_Ikhwana.pdf');
        }

        // Return inline dummy PDF or downloadable summary text response if file not physically present
        $content = "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n4 0 obj << /Length 120 >> stream\nBT /F1 24 Tf 50 700 Td (Ahmad Ludfi Ikhwana - Software Engineer CV) Tj ET\nendstream\nendobj\n5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\nxref\n0 6\n0000000000 65535 f \n0000000010 00000 n \n0000000060 00000 n \n0000000117 00000 n \n0000000255 00000 n \n0000000425 00000 n \ntrailer << /Size 6 /Root 1 0 R >>\nstartxref\n510\n%%EOF";
        
        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="CV_Ahmad_Ludfi_Ikhwana.pdf"',
        ]);
    }
}
