<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AlumniProfile;
use App\Models\WorkHistory;
use App\Models\Certification;
use App\Models\AlumniSkill;
use App\Models\Training;
use Faker\Factory as Faker;

class AlumniDataSeeder extends Seeder
{
    /**
     * Run the database seeds to generate sample alumni data for analytics testing.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $courses = [
            'BS Information Technology',
            'BS Computer Science',
            'BS Business Administration',
            'BS Accountancy',
            'BS Nursing',
            'BS Civil Engineering',
            'BS Mechanical Engineering',
            'BS Education',
            'BS Hotel and Restaurant Management',
            'BS Criminology',
        ];

        $industries = [
            'information_technology',
            'healthcare',
            'business',
            'education',
            'engineering',
            'finance',
            'manufacturing',
            'retail',
            'government',
            'hospitality',
        ];

        $companies = [
            'Accenture Philippines',
            'IBM Philippines',
            'Globe Telecom',
            'PLDT',
            'BDO Unibank',
            'SM Investments',
            'Ayala Corporation',
            'Jollibee Foods Corporation',
            'San Miguel Corporation',
            'Manila Water Company',
            'Meralco',
            'Philippine Airlines',
            'ABS-CBN',
            'GMA Network',
            'Converge ICT',
        ];

        $technicalSkills = [
            'JavaScript', 'Python', 'Java', 'PHP', 'React', 'Node.js',
            'SQL', 'AWS', 'Docker', 'Git', 'Data Analysis', 'Excel',
            'AutoCAD', 'Financial Analysis', 'Project Management',
            'Digital Marketing', 'Graphic Design', 'Video Editing',
        ];

        $softSkills = [
            'Communication', 'Leadership', 'Teamwork', 'Problem Solving',
            'Critical Thinking', 'Time Management', 'Adaptability',
            'Creativity', 'Emotional Intelligence', 'Negotiation',
        ];

        $certifications = [
            ['name' => 'AWS Certified Solutions Architect', 'org' => 'Amazon Web Services', 'cat' => 'technical'],
            ['name' => 'Certified Public Accountant', 'org' => 'PRC', 'cat' => 'professional'],
            ['name' => 'Project Management Professional', 'org' => 'PMI', 'cat' => 'professional'],
            ['name' => 'Google Analytics Certified', 'org' => 'Google', 'cat' => 'technical'],
            ['name' => 'Cisco Certified Network Associate', 'org' => 'Cisco', 'cat' => 'technical'],
            ['name' => 'Licensed Civil Engineer', 'org' => 'PRC', 'cat' => 'professional'],
            ['name' => 'Registered Nurse', 'org' => 'PRC', 'cat' => 'professional'],
            ['name' => 'Microsoft Azure Fundamentals', 'org' => 'Microsoft', 'cat' => 'technical'],
            ['name' => 'TESDA NC II', 'org' => 'TESDA', 'cat' => 'government'],
            ['name' => 'IELTS', 'org' => 'British Council', 'cat' => 'language'],
        ];

        // Get active alumni users
        $alumni = User::where('role', 'alumni')->where('status', 'active')->get();

        if ($alumni->isEmpty()) {
            $this->command->info('No active alumni found. Creating sample alumni...');
            
            for ($i = 1; $i <= 50; $i++) {
                $alumni[] = User::create([
                    'name' => $faker->name,
                    'first_name' => $faker->firstName,
                    'middle_name' => $faker->lastName,
                    'last_name' => $faker->lastName,
                    'email' => $faker->unique()->email,
                    'password' => bcrypt('password123'),
                    'role' => 'alumni',
                    'status' => 'active',
                    'contact_number' => $faker->phoneNumber,
                    'address' => $faker->address,
                    'course' => $faker->randomElement($courses),
                    'batch_year' => $faker->numberBetween(2015, 2024),
                ]);
            }
            $alumni = User::where('role', 'alumni')->where('status', 'active')->get();
        }

        foreach ($alumni as $user) {
            // Create Alumni Profile
            $employmentStatus = $faker->randomElement(['employed', 'employed', 'employed', 'self_employed', 'freelance', 'unemployed', 'overseas']);
            $isEmployed = in_array($employmentStatus, ['employed', 'self_employed', 'freelance', 'overseas']);
            
            $profile = AlumniProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'sex' => $faker->randomElement(['male', 'female']),
                    'birthdate' => $faker->dateTimeBetween('-40 years', '-22 years'),
                    'civil_status' => $faker->randomElement(['single', 'single', 'married', 'married']),
                    'complete_address' => $faker->address,
                    'city' => $faker->city,
                    'province' => $faker->state,
                    'country' => 'Philippines',
                    'course' => $user->course ?? $faker->randomElement($courses),
                    'specialization' => $faker->optional()->word,
                    'year_graduated' => $user->batch_year ?? $faker->numberBetween(2015, 2024),
                    'academic_awards' => $faker->optional(0.3)->randomElement(['Cum Laude', 'Dean\'s Lister', 'With Honors']),
                    'internship_company' => $faker->optional()->company,
                    'employment_status' => $employmentStatus,
                    'current_job_title' => $isEmployed ? $faker->jobTitle : null,
                    'company_name' => $isEmployed ? $faker->randomElement($companies) : null,
                    'company_address' => $isEmployed ? $faker->address : null,
                    'company_city' => $isEmployed ? $faker->city : null,
                    'company_country' => $employmentStatus == 'overseas' ? $faker->randomElement(['Singapore', 'UAE', 'USA', 'Canada', 'Australia', 'Japan']) : 'Philippines',
                    'industry_type' => $isEmployed ? $faker->randomElement($industries) : null,
                    'employment_level' => $isEmployed ? $faker->randomElement(['entry', 'mid_level', 'senior', 'managerial']) : null,
                    'salary_range' => $isEmployed ? $faker->randomElement(['10000_20000', '20001_30000', '30001_50000', '50001_75000', '75001_100000']) : null,
                    'date_hired' => $isEmployed ? $faker->dateTimeBetween('-5 years', 'now') : null,
                    'work_related_to_course' => $isEmployed ? $faker->boolean(70) : null,
                    'work_environment' => $isEmployed ? $faker->randomElement(['onsite', 'hybrid', 'remote']) : null,
                    'communication_skills' => $faker->numberBetween(3, 5),
                    'teamwork_skills' => $faker->numberBetween(3, 5),
                    'leadership_skills' => $faker->numberBetween(2, 5),
                    'problem_solving_skills' => $faker->numberBetween(3, 5),
                    'overseas_country' => $employmentStatus == 'overseas' ? $faker->randomElement(['Singapore', 'UAE', 'USA', 'Canada']) : null,
                    'overseas_position' => $employmentStatus == 'overseas' ? $faker->jobTitle : null,
                    'profile_completion' => $faker->numberBetween(60, 100),
                ]
            );

            // Create Work History (1-4 jobs)
            $numJobs = $faker->numberBetween(1, 4);
            $startYear = $profile->year_graduated ?? 2020;
            
            for ($j = 0; $j < $numJobs; $j++) {
                $isCurrent = ($j === 0 && $isEmployed);
                $startDate = $faker->dateTimeBetween("{$startYear}-01-01", 'now');
                
                WorkHistory::create([
                    'user_id' => $user->id,
                    'job_title' => $faker->jobTitle,
                    'company_name' => $faker->randomElement($companies),
                    'company_address' => $faker->city,
                    'industry_type' => $faker->randomElement($industries),
                    'start_date' => $startDate,
                    'end_date' => $isCurrent ? null : $faker->dateTimeBetween($startDate, 'now'),
                    'is_current' => $isCurrent,
                    'reason_for_leaving' => $isCurrent ? null : $faker->randomElement(['better_opportunity', 'career_change', 'salary', 'personal']),
                    'related_to_course' => $faker->boolean(65),
                ]);
            }

            // Create Skills (3-8 skills)
            $numSkills = $faker->numberBetween(3, 8);
            $selectedTech = $faker->randomElements($technicalSkills, min($numSkills - 2, count($technicalSkills)));
            $selectedSoft = $faker->randomElements($softSkills, min(2, count($softSkills)));
            
            foreach ($selectedTech as $skill) {
                AlumniSkill::create([
                    'user_id' => $user->id,
                    'skill_name' => $skill,
                    'skill_type' => 'technical',
                    'proficiency_level' => $faker->randomElement(['intermediate', 'advanced', 'expert']),
                    'is_primary' => $faker->boolean(30),
                    'used_in_current_job' => $faker->boolean(60),
                ]);
            }
            
            foreach ($selectedSoft as $skill) {
                AlumniSkill::create([
                    'user_id' => $user->id,
                    'skill_name' => $skill,
                    'skill_type' => 'soft',
                    'proficiency_level' => $faker->randomElement(['intermediate', 'advanced', 'expert']),
                    'is_primary' => false,
                    'used_in_current_job' => $faker->boolean(80),
                ]);
            }

            // Create Certifications (0-3)
            $numCerts = $faker->numberBetween(0, 3);
            $selectedCerts = $faker->randomElements($certifications, $numCerts);
            
            foreach ($selectedCerts as $cert) {
                Certification::create([
                    'user_id' => $user->id,
                    'name' => $cert['name'],
                    'issuing_organization' => $cert['org'],
                    'date_obtained' => $faker->dateTimeBetween('-5 years', 'now'),
                    'expiry_date' => $faker->optional()->dateTimeBetween('now', '+3 years'),
                    'is_professional_license' => $cert['cat'] === 'professional',
                    'category' => $cert['cat'],
                ]);
            }

            // Create Trainings (0-4)
            $numTrainings = $faker->numberBetween(0, 4);
            for ($t = 0; $t < $numTrainings; $t++) {
                Training::create([
                    'user_id' => $user->id,
                    'title' => $faker->sentence(4),
                    'organizer' => $faker->company,
                    'date_attended' => $faker->dateTimeBetween('-3 years', 'now'),
                    'duration_hours' => $faker->randomElement([4, 8, 16, 24, 40]),
                    'type' => $faker->randomElement(['seminar', 'workshop', 'conference', 'online_course', 'company_training']),
                    'skills_gained' => implode(', ', $faker->randomElements($technicalSkills, 2)),
                ]);
            }
        }

        $this->command->info('Alumni data seeded successfully! Created profiles for ' . $alumni->count() . ' alumni.');
    }
}
