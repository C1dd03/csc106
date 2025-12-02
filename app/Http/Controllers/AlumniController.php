<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Announcement;
use App\Models\EventParticipant;
use App\Models\ActivityLog;
use App\Models\Organization;
use App\Models\EventSponsorship;
use App\Models\AlumniProfile;
use App\Models\WorkHistory;
use App\Models\Certification;
use App\Models\AlumniSkill;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AlumniController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        $stats = [
            'total_events' => $user->eventParticipations()->count(),
            'organizations_following' => 1, // Based on organization membership
            'profile_completion' => $this->calculateProfileCompletion($user),
            'unread_announcements' => 3, // Implement notification tracking
        ];

        $upcomingEvents = Event::where('status', 'approved')
            ->where('event_date', '>', now())
            ->latest()
            ->take(5)
            ->get();

        $announcements = Announcement::where('status', 'active')
            ->whereIn('type', ['global', 'organization'])
            ->latest()
            ->take(5)
            ->get();

        return view('alumni.dashboard', compact('stats', 'upcomingEvents', 'announcements'));
    }

    // Profile Management
    public function profile()
    {
        $user = Auth::user();
        
        return view('alumni.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'employer' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'employment_status' => 'nullable|string',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        // Update full name
        $validated['name'] = trim("{$validated['first_name']} {$validated['middle_name']} {$validated['last_name']}");

        $user->update($validated);
        
        ActivityLog::log('update_profile', "Updated personal profile");
        
        return back()->with('success', 'Profile updated successfully.');
    }

    // My Events
    public function myEvents()
    {
        $user = Auth::user();
        $registeredEvents = $user->eventParticipations()
            ->with(['event' => function($query) {
                // Fetch fresh event data with all fields
                $query->select('*');
            }])
            ->where('status', 'registered')
            ->latest()
            ->paginate(15);

        return view('alumni.my_events', compact('registeredEvents'));
    }

    // Event History
    public function eventHistory()
    {
        $user = Auth::user();
        $pastEvents = $user->eventParticipations()
            ->with('event')
            ->whereIn('status', ['attended', 'absent'])
            ->latest()
            ->paginate(15);

        return view('alumni.event_history', compact('pastEvents'));
    }

    // Browse and Register for Events
    public function browseEvents(Request $request)
    {
        $query = Event::where('status', 'approved')
            ->where('event_date', '>', now())
            ->whereIn('type', ['university', 'organization'])
            ->with('organization');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('event_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('event_date', '<=', $request->end_date);
        }

        $events = $query->latest()->paginate(15)->withQueryString();

        $organizations = Organization::orderBy('name')->get();

        return view('alumni.browse_events', compact('events', 'organizations'));
    }

    public function registerForEvent($id)
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        // Only allow registration for approved upcoming events (including today)
        if ($event->status !== 'approved' || $event->event_date->startOfDay() < now()->startOfDay()) {
            return back()->with('error', 'This event is not available for registration.');
        }

        // Check if already registered
        if ($user->eventParticipations()->where('event_id', $id)->exists()) {
            return back()->with('error', 'You are already registered for this event.');
        }

        // Check maximum participants limit
        if ($event->max_participants) {
            $currentParticipants = $event->participants()->whereIn('status', ['registered', 'attended'])->count();
            if ($currentParticipants >= $event->max_participants) {
                return back()->with('error', 'Sorry, this event has reached maximum capacity.');
            }
        }

        EventParticipant::create([
            'event_id' => $id,
            'user_id' => $user->id,
            'status' => 'registered',
            'registered_at' => now(),
        ]);

        ActivityLog::log('register_event', "Registered for event: {$event->title}", 'Event', $event->id);

        return back()->with('success', 'Successfully registered for the event.');
    }

    public function cancelRegistration($id)
    {
        $participant = EventParticipant::where('event_id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $participant->update(['status' => 'cancelled']);

        ActivityLog::log('cancel_event', "Cancelled event registration", 'EventParticipant', $participant->id);

        return back()->with('success', 'Event registration cancelled.');
    }

    // Announcements
    public function announcements()
    {
        $announcements = Announcement::where('status', 'active')
            ->whereIn('type', ['global', 'organization'])
            ->latest()
            ->paginate(15);

        return view('alumni.announcements', compact('announcements'));
    }

    // Sponsorships
    public function sponsorships(Request $request)
    {
        // Get events available for sponsorship
        $query = Event::where('status', 'approved')
            ->where('event_date', '>', now())
            ->whereIn('type', ['university', 'organization'])
            ->with('organization');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('event_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('event_date', '<=', $request->end_date);
        }

        $events = $query->latest()->get();

        // Get user's donations
        $donations = EventSponsorship::where('user_id', Auth::id())
            ->with(['event', 'event.organization'])
            ->latest()
            ->get();

        $organizations = Organization::orderBy('name')->get();

        return view('alumni.sponsorships', compact('events', 'donations', 'organizations'));
    }

    public function storeSponsorship(Request $request, $eventId)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'message' => 'nullable|string|max:1000',
            'proof_of_payment' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $event = Event::findOrFail($eventId);
        $user = Auth::user();

        // Only allow sponsorship for approved upcoming events (including today)
        if ($event->status !== 'approved' || $event->event_date->startOfDay() < now()->startOfDay()) {
            return back()->with('error', 'This event is not available for sponsorship.');
        }

        // Handle proof of payment upload
        $proofPath = null;
        if ($request->hasFile('proof_of_payment')) {
            $proofPath = $request->file('proof_of_payment')->store('sponsorship_proofs', 'public');
        }

        // Determine sponsorship type based on proof of payment
        $type = $proofPath ? 'qr_code' : 'cash';

        // Create sponsorship record
        $sponsorship = EventSponsorship::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'sponsor_name' => $user->full_name,
            'sponsor_email' => $user->email,
            'sponsor_phone' => $user->contact_number,
            'amount' => $validated['amount'],
            'type' => $type,
            'status' => 'pending',
            'notes' => $validated['message'] ?? null,
            'proof_of_payment' => $proofPath,
            'donated_at' => now(),
        ]);

        // Log activity
        ActivityLog::log(
            'event_sponsorship', 
            "Sponsored event '{$event->title}' with amount: ₱" . number_format($validated['amount'], 2),
            'EventSponsorship',
            $sponsorship->id
        );

        return back()->with('success', 'Thank you for your sponsorship! Your donation has been submitted and is pending review by the organization.');
    }

    // Helper: Calculate profile completion
    private function calculateProfileCompletion($user)
    {
        $fields = [
            'first_name', 'last_name', 'email', 'contact_number',
            'address', 'course', 'batch_year', 'employer', 'position'
        ];

        $filled = 0;
        foreach ($fields as $field) {
            if (!empty($user->$field)) {
                $filled++;
            }
        }

        return round(($filled / count($fields)) * 100);
    }

    // Change Password
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $user->update(['password' => Hash::make($validated['password'])]);
        
        ActivityLog::log('change_password', 'Changed own password');
        
        return back()->with('success', 'Password changed successfully.');
    }

    // =====================================================
    // COMPREHENSIVE ALUMNI PROFILE MANAGEMENT
    // =====================================================

    /**
     * Career Profile - Extended profile with all alumni data
     */
    public function careerProfile()
    {
        $user = Auth::user();
        $profile = $user->alumniProfile ?? new AlumniProfile();
        $workHistories = $user->workHistories;
        $certifications = $user->certifications;
        $skills = $user->skills;
        $trainings = $user->trainings;

        // Calculate profile completion
        $profileCompletion = $profile->exists ? $profile->calculateProfileCompletion() : 0;

        return view('alumni.career-profile', compact(
            'user', 'profile', 'workHistories', 'certifications', 
            'skills', 'trainings', 'profileCompletion'
        ));
    }

    /**
     * Update Personal Information
     */
    public function updatePersonalInfo(Request $request)
    {
        $validated = $request->validate([
            'sex' => 'nullable|in:male,female,other',
            'birthdate' => 'nullable|date|before:today',
            'civil_status' => 'nullable|in:single,married,widowed,separated,divorced',
            'complete_address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
        ]);

        $user = Auth::user();
        
        // Calculate age from birthdate
        if (!empty($validated['birthdate'])) {
            $validated['age'] = \Carbon\Carbon::parse($validated['birthdate'])->age;
        }

        $profile = AlumniProfile::updateOrCreate(
            ['user_id' => $user->id],
            array_merge($validated, ['last_updated' => now()])
        );

        // Update profile completion
        $profile->update(['profile_completion' => $profile->calculateProfileCompletion()]);

        ActivityLog::log('update_profile', 'Updated personal information');

        return back()->with('success', 'Personal information updated successfully.');
    }

    /**
     * Update Academic Information
     */
    public function updateAcademicInfo(Request $request)
    {
        $validated = $request->validate([
            'course' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'year_graduated' => 'nullable|integer|min:1950|max:' . date('Y'),
            'academic_awards' => 'nullable|string|max:1000',
            'internship_company' => 'nullable|string|max:255',
            'skills_learned' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();

        $profile = AlumniProfile::updateOrCreate(
            ['user_id' => $user->id],
            array_merge($validated, ['last_updated' => now()])
        );

        $profile->update(['profile_completion' => $profile->calculateProfileCompletion()]);

        ActivityLog::log('update_profile', 'Updated academic information');

        return back()->with('success', 'Academic information updated successfully.');
    }

    /**
     * Update Employment Information
     */
    public function updateEmploymentInfo(Request $request)
    {
        $validated = $request->validate([
            'employment_status' => 'nullable|in:employed,unemployed,self_employed,freelance,overseas,student',
            'current_job_title' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string|max:500',
            'company_city' => 'nullable|string|max:100',
            'company_country' => 'nullable|string|max:100',
            'industry_type' => 'nullable|string|max:50',
            'employment_level' => 'nullable|in:entry,mid_level,senior,managerial,executive',
            'salary_range' => 'nullable|string|max:50',
            'date_hired' => 'nullable|date',
            'work_related_to_course' => 'nullable|boolean',
            'skills_used_in_job' => 'nullable|string|max:1000',
            'work_environment' => 'nullable|in:onsite,hybrid,remote',
            // Overseas fields
            'overseas_country' => 'nullable|string|max:100',
            'overseas_position' => 'nullable|string|max:255',
            'overseas_salary_bracket' => 'nullable|string|max:100',
        ]);

        $user = Auth::user();

        $profile = AlumniProfile::updateOrCreate(
            ['user_id' => $user->id],
            array_merge($validated, ['last_updated' => now()])
        );

        $profile->update(['profile_completion' => $profile->calculateProfileCompletion()]);

        ActivityLog::log('update_profile', 'Updated employment information');

        return back()->with('success', 'Employment information updated successfully.');
    }

    /**
     * Update Soft Skills Rating
     */
    public function updateSoftSkills(Request $request)
    {
        $validated = $request->validate([
            'communication_skills' => 'nullable|integer|min:1|max:5',
            'teamwork_skills' => 'nullable|integer|min:1|max:5',
            'leadership_skills' => 'nullable|integer|min:1|max:5',
            'problem_solving_skills' => 'nullable|integer|min:1|max:5',
        ]);

        $user = Auth::user();

        AlumniProfile::updateOrCreate(
            ['user_id' => $user->id],
            array_merge($validated, ['last_updated' => now()])
        );

        ActivityLog::log('update_profile', 'Updated soft skills rating');

        return back()->with('success', 'Soft skills rating updated successfully.');
    }

    // =====================================================
    // WORK HISTORY MANAGEMENT
    // =====================================================

    public function storeWorkHistory(Request $request)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'company_address' => 'nullable|string|max:500',
            'industry_type' => 'nullable|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_current' => 'nullable|boolean',
            'reason_for_leaving' => 'nullable|string|max:50',
            'related_to_course' => 'nullable|boolean',
            'job_description' => 'nullable|string|max:1000',
            'salary_range' => 'nullable|string|max:50',
        ]);

        $user = Auth::user();

        // If this is marked as current job, unmark others
        if (!empty($validated['is_current'])) {
            WorkHistory::where('user_id', $user->id)->update(['is_current' => false]);
            $validated['end_date'] = null;
        }

        WorkHistory::create(array_merge($validated, ['user_id' => $user->id]));

        ActivityLog::log('add_work_history', "Added work history: {$validated['job_title']} at {$validated['company_name']}");

        return back()->with('success', 'Work history added successfully.');
    }

    public function updateWorkHistory(Request $request, $id)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'company_address' => 'nullable|string|max:500',
            'industry_type' => 'nullable|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_current' => 'nullable|boolean',
            'reason_for_leaving' => 'nullable|string|max:50',
            'related_to_course' => 'nullable|boolean',
            'job_description' => 'nullable|string|max:1000',
            'salary_range' => 'nullable|string|max:50',
        ]);

        $workHistory = WorkHistory::where('user_id', Auth::id())->findOrFail($id);

        if (!empty($validated['is_current'])) {
            WorkHistory::where('user_id', Auth::id())->where('id', '!=', $id)->update(['is_current' => false]);
            $validated['end_date'] = null;
        }

        $workHistory->update($validated);

        ActivityLog::log('update_work_history', "Updated work history: {$validated['job_title']}");

        return back()->with('success', 'Work history updated successfully.');
    }

    public function deleteWorkHistory($id)
    {
        $workHistory = WorkHistory::where('user_id', Auth::id())->findOrFail($id);
        $title = $workHistory->job_title;
        $workHistory->delete();

        ActivityLog::log('delete_work_history', "Deleted work history: {$title}");

        return back()->with('success', 'Work history deleted successfully.');
    }

    // =====================================================
    // CERTIFICATIONS MANAGEMENT
    // =====================================================

    public function storeCertification(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'issuing_organization' => 'required|string|max:255',
            'date_obtained' => 'required|date',
            'expiry_date' => 'nullable|date|after:date_obtained',
            'is_professional_license' => 'nullable|boolean',
            'license_number' => 'nullable|string|max:100',
            'credential_url' => 'nullable|url|max:500',
            'category' => 'nullable|string|max:50',
        ]);

        Certification::create(array_merge($validated, ['user_id' => Auth::id()]));

        ActivityLog::log('add_certification', "Added certification: {$validated['name']}");

        return back()->with('success', 'Certification added successfully.');
    }

    public function updateCertification(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'issuing_organization' => 'required|string|max:255',
            'date_obtained' => 'required|date',
            'expiry_date' => 'nullable|date|after:date_obtained',
            'is_professional_license' => 'nullable|boolean',
            'license_number' => 'nullable|string|max:100',
            'credential_url' => 'nullable|url|max:500',
            'category' => 'nullable|string|max:50',
        ]);

        $cert = Certification::where('user_id', Auth::id())->findOrFail($id);
        $cert->update($validated);

        ActivityLog::log('update_certification', "Updated certification: {$validated['name']}");

        return back()->with('success', 'Certification updated successfully.');
    }

    public function deleteCertification($id)
    {
        $cert = Certification::where('user_id', Auth::id())->findOrFail($id);
        $name = $cert->name;
        $cert->delete();

        ActivityLog::log('delete_certification', "Deleted certification: {$name}");

        return back()->with('success', 'Certification deleted successfully.');
    }

    // =====================================================
    // SKILLS MANAGEMENT
    // =====================================================

    public function storeSkill(Request $request)
    {
        $validated = $request->validate([
            'skill_name' => 'required|string|max:100',
            'skill_type' => 'required|in:technical,soft,language,tool,other',
            'proficiency_level' => 'required|in:beginner,intermediate,advanced,expert',
            'is_primary' => 'nullable|boolean',
            'used_in_current_job' => 'nullable|boolean',
        ]);

        AlumniSkill::create(array_merge($validated, ['user_id' => Auth::id()]));

        ActivityLog::log('add_skill', "Added skill: {$validated['skill_name']}");

        return back()->with('success', 'Skill added successfully.');
    }

    public function updateSkill(Request $request, $id)
    {
        $validated = $request->validate([
            'skill_name' => 'required|string|max:100',
            'skill_type' => 'required|in:technical,soft,language,tool,other',
            'proficiency_level' => 'required|in:beginner,intermediate,advanced,expert',
            'is_primary' => 'nullable|boolean',
            'used_in_current_job' => 'nullable|boolean',
        ]);

        $skill = AlumniSkill::where('user_id', Auth::id())->findOrFail($id);
        $skill->update($validated);

        ActivityLog::log('update_skill', "Updated skill: {$validated['skill_name']}");

        return back()->with('success', 'Skill updated successfully.');
    }

    public function deleteSkill($id)
    {
        $skill = AlumniSkill::where('user_id', Auth::id())->findOrFail($id);
        $name = $skill->skill_name;
        $skill->delete();

        ActivityLog::log('delete_skill', "Deleted skill: {$name}");

        return back()->with('success', 'Skill deleted successfully.');
    }

    // =====================================================
    // TRAININGS MANAGEMENT
    // =====================================================

    public function storeTraining(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'date_attended' => 'required|date',
            'duration_hours' => 'nullable|integer|min:1',
            'type' => 'nullable|in:seminar,workshop,conference,bootcamp,online_course,company_training,other',
            'description' => 'nullable|string|max:1000',
            'skills_gained' => 'nullable|string|max:500',
        ]);

        Training::create(array_merge($validated, ['user_id' => Auth::id()]));

        ActivityLog::log('add_training', "Added training: {$validated['title']}");

        return back()->with('success', 'Training added successfully.');
    }

    public function updateTraining(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'date_attended' => 'required|date',
            'duration_hours' => 'nullable|integer|min:1',
            'type' => 'nullable|in:seminar,workshop,conference,bootcamp,online_course,company_training,other',
            'description' => 'nullable|string|max:1000',
            'skills_gained' => 'nullable|string|max:500',
        ]);

        $training = Training::where('user_id', Auth::id())->findOrFail($id);
        $training->update($validated);

        ActivityLog::log('update_training', "Updated training: {$validated['title']}");

        return back()->with('success', 'Training updated successfully.');
    }

    public function deleteTraining($id)
    {
        $training = Training::where('user_id', Auth::id())->findOrFail($id);
        $title = $training->title;
        $training->delete();

        ActivityLog::log('delete_training', "Deleted training: {$title}");

        return back()->with('success', 'Training deleted successfully.');
    }
}
