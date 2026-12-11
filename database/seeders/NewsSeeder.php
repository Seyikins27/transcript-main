<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Babcock University Launches Upgraded Digital Transcript & Alumni Verification Portal',
                'slug' => 'upgraded-digital-transcript-alumni-verification-portal',
                'category' => 'Transcript Notice',
                'summary' => 'Graduates and current students can now register, submit academic and career profiles for Registrar verification, and track transcript deliveries in real time.',
                'content' => '<p>The Office of the Registrar at Babcock University is pleased to announce the launch of the upgraded Transcript &amp; Academic Records Portal. The platform streamlines record verification for both current students and alumni worldwide.</p><p>Upon registration, applicants provide their basic, academic, and career details for verification by the Registrar\'s office. Once confirmed as a bonafide student or alumnus, requesters receive instant confirmation notifications and gain full access to electronic and courier transcript applications, live tracking, and direct Registry correspondence.</p>',
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Guidelines for WES, ECE & International Credential Evaluation Transcripts',
                'slug' => 'guidelines-for-wes-ece-international-credential-evaluation-transcripts',
                'category' => 'University Update',
                'summary' => 'Important instructions for alumni sending official electronic or courier transcripts to foreign credential evaluation agencies.',
                'content' => '<p>Alumni applying to international universities or credential evaluation agencies such as World Education Services (WES) and Educational Credential Evaluators (ECE) are advised to include their agency reference number alongside the destination institution name when submitting a request.</p><p>Electronic transcripts are dispatched securely from the Registry upon final Registrar approval, while physical hardcopies are shipped via partner courier providers with end-to-end tracking numbers.</p>',
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => '2026/2027 Academic Calendar & Convocation Clearance Schedule',
                'slug' => '2026-2027-academic-calendar-convocation-clearance-schedule',
                'category' => 'Academic Calendar',
                'summary' => 'Key dates for final-year clearance, academic record verification, and upcoming convocation ceremonies.',
                'content' => '<p>All graduating students and returning undergraduates are encouraged to review their academic records on the portal ahead of the upcoming convocation and semester milestones. Please ensure your department, program, and matriculation number are accurately captured during registration.</p><p>For inquiries regarding clearance or transcript timelines, use the built-in Registry messaging center after submitting your request.</p>',
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(9),
            ],
        ];

        foreach ($articles as $article) {
            News::updateOrCreate(['slug' => $article['slug']], $article);
        }
    }
}
