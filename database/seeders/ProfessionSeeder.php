<?php

namespace Database\Seeders;

use App\Models\Profession;
use App\Models\ProfessionCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Engineering & Architecture' => [
                'Civil Engineer',
                'Structural Engineer',
                'Mechanical Engineer',
                'Electrical & Electronics Engineer',
                'Chemical Engineer',
                'Petroleum / Oil & Gas Engineer',
                'Mechatronics & Robotics Engineer',
                'Agricultural & Biosystems Engineer',
                'Architect',
                'Urban & Regional Planner',
                'Quantity Surveyor',
                'Geotechnical / Mining Engineer',
                'Aeronautical / Aerospace Engineer',
            ],
            'Information Technology & Software' => [
                'Software Engineer / Full Stack Developer',
                'Frontend Developer',
                'Backend Developer',
                'Mobile App Developer (iOS / Android / React Native)',
                'DevOps & Cloud Engineer',
                'Data Scientist / Machine Learning Engineer',
                'Cybersecurity Analyst / Ethical Hacker',
                'Database Administrator (DBA)',
                'UI/UX Product Designer',
                'Network & Systems Engineer',
                'Quality Assurance (QA) / Test Engineer',
                'IT Support / Systems Administrator',
            ],
            'Accounting, Banking & Finance' => [
                'Chartered Accountant (ACA / ACCA)',
                'Auditor (Internal / External)',
                'Tax Consultant / Specialist',
                'Financial Analyst / Investment Analyst',
                'Investment Banker',
                'Risk Management Analyst',
                'Forensic Accountant',
                'Credit / Loan Analyst',
                'Actuary / Actuarial Analyst',
                'Treasurer / Cash Flow Manager',
                'Bookkeeper / Accounts Clerk',
            ],
            'Medical & Healthcare Services' => [
                'General Medical Practitioner / Physician',
                'Surgeon',
                'Registered Nurse / Midwife',
                'Pharmacist / Clinical Pharmacist',
                'Medical Laboratory Scientist',
                'Dentist / Dental Surgeon',
                'Physiotherapist',
                'Radiographer / Sonographer',
                'Optometrist / Ophthalmologist',
                'Psychiatrist / Clinical Psychologist',
                'Public Health Specialist / Epidemiologist',
                'Nutritionist / Dietitian',
            ],
            'Law, Legal & Compliance' => [
                'Barrister / Litigation Lawyer',
                'Corporate & Commercial Lawyer',
                'Legal Advisor / In-House Counsel',
                'Compliance Officer / Regulatory Manager',
                'Intellectual Property (IP) Attorney',
                'Arbitrator / Mediator',
                'Paralegal / Legal Assistant',
            ],
            'Education, Training & Research' => [
                'Primary / Elementary School Teacher',
                'Secondary / High School Teacher',
                'University Lecturer / Assistant Lecturer',
                'Professor / Academic Researcher',
                'Special Needs Educator',
                'Curriculum Developer / Instructional Designer',
                'School Administrator / Principal',
                'Educational Guidance Counselor',
            ],
            'Business Management & Administration' => [
                'Operations Manager',
                'Project Manager (PMP / Scrum Master)',
                'Business Analyst',
                'Management Consultant',
                'Supply Chain & Procurement Specialist',
                'General Manager / Executive Director',
                'Administrative Officer / Office Manager',
            ],
            'Marketing, Advertising & PR' => [
                'Digital Marketing Specialist / SEO Specialist',
                'Brand Strategist / Brand Manager',
                'Public Relations (PR) Officer',
                'Content Creator / Copywriter',
                'Social Media Manager',
                'Market Research Analyst',
                'Media Planner / Buyer',
            ],
            'Human Resources & Recruitment' => [
                'HR Generalist',
                'Talent Acquisition Specialist / Recruiter',
                'Compensation & Benefits Analyst',
                'Learning & Development Coordinator',
                'Employee Relations Manager',
                'HR Operations / HRIS Analyst',
            ],
            'Creative Arts, Design & Media' => [
                'Graphic Designer / Visual Artist',
                'Motion Graphics Designer / Animator',
                'Video Editor / Videographer',
                'Photographer',
                'Creative Director',
                'Journalist / News Reporter',
                'Music Producer / Sound Engineer',
                'Interior Designer',
                'Fashion Designer',
            ],
            'Science, Research & Biotechnology' => [
                'Microbiologist',
                'Biochemist',
                'Chemist / Industrial Chemist',
                'Physicist',
                'Geologist / Geophysicist',
                'Environmental Scientist',
                'Biotechnologist / Geneticist',
                'Laboratory Technician',
            ],
            'Agriculture & Environmental Science' => [
                'Agronomist / Crop Scientist',
                'Animal Husbandry / Livestock Specialist',
                'Soil Scientist',
                'Fisheries & Aquaculture Specialist',
                'Agricultural Economist',
                'Horticulturist',
                'Forestry & Wildlife Officer',
            ],
            'Aviation, Transport & Logistics' => [
                'Commercial Pilot',
                'Aircraft Maintenance Engineer',
                'Air Traffic Controller',
                'Logistics & Distribution Coordinator',
                'Fleet Manager',
                'Marine Captain / Navigational Officer',
                'Freight Forwarding Specialist',
            ],
            'Public Sector, Government & Defense' => [
                'Civil Servant / Public Administrator',
                'Diplomat / Foreign Affairs Officer',
                'Immigration / Customs Officer',
                'Law Enforcement / Police Detective',
                'Military Officer',
                'Policy Analyst / Intelligence Analyst',
            ],
            'Hospitality, Tourism & Culinary' => [
                'Hotel Operations Manager',
                'Executive Chef / Culinary Specialist',
                'Pastry Chef / Baker',
                'Event Planner / Coordinator',
                'Travel Consultant / Tour Guide',
                'Food & Beverage Supervisor',
            ],
            'Skilled Trades & Technical Services' => [
                'Licensed Electrician',
                'Plumber & Pipefitter',
                'HVAC Technician (Heating & Cooling)',
                'Welder & Metal Fabricator',
                'Carpenter / Woodworker',
                'Automotive Mechanic / Auto Electrician',
            ],
        ];

        foreach ($data as $categoryName => $professions) {
            $category = ProfessionCategory::firstOrCreate(
                ['name' => $categoryName],
                ['active' => true]
            );

            foreach ($professions as $professionName) {
                Profession::firstOrCreate([
                    'profession_category_id' => $category->id,
                    'name' => $professionName,
                ], [
                    'active' => true,
                ]);
            }
        }
    }
    
}
