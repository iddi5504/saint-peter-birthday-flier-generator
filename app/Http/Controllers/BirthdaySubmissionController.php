<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBirthdaySubmissionRequest;
use App\Http\Requests\UpdateBirthdaySubmissionRequest;
use App\Models\BirthdaySubmission;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class BirthdaySubmissionController extends Controller
{
    /**
     * Display a listing of submissions (admin only).
     */
    public function index()
    {
        // $this->authorize('viewAny', BirthdaySubmission::class);

        $submissions = BirthdaySubmission::where('user_id', request()->user()->id)
            ->orderBy('date_of_birth')
            ->paginate(10);

        return Inertia::render('BirthdaySubmissions/Index', [
            'submissions' => $submissions,
        ]);
    }

    /**
     * Show the form for creating a new submission (public form).
     */
    public function create()
    {
        return Inertia::render('BirthdaySubmissions/Create');
    }

    /**
     * Store a newly created submission in storage.
     * This accepts unauthenticated requests from students.
     */
    public function store(StoreBirthdaySubmissionRequest $request)
    {

        
        $validated = $request->validated();
    
        // Handle image upload to R2
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('birthday-submissions', 'r2');
            $validated['image_path'] = $path;
        }
        
        $submission = BirthdaySubmission::create($validated);

        return redirect()->route('birthday-submissions.success', $submission);
    }

    /**
     * Display the specified submission (admin view).
     */
    public function show(BirthdaySubmission $birthdaySubmission)
    {
        // $this->authorize('view', $birthdaySubmission);

        return Inertia::render('BirthdaySubmissions/Show', [
            'submission' => $birthdaySubmission,
        ]);
    }

    /**
     * Display success page after student submission.
     */
    public function successPage(BirthdaySubmission $birthdaySubmission)
    {
        return Inertia::render('BirthdaySubmissions/Success', [
            'submission' => $birthdaySubmission,
        ]);
    }

    /**
     * Show the form for editing a submission (admin only).
     */
    public function edit(BirthdaySubmission $birthdaySubmission)
    {
        // $this->authorize('update', $birthdaySubmission);

        return Inertia::render('BirthdaySubmissions/Edit', [
            'submission' => $birthdaySubmission,
        ]);
    }

    /**
     * Update the specified submission in storage (admin only).
     */
    public function update(UpdateBirthdaySubmissionRequest $request, BirthdaySubmission $birthdaySubmission)
    {
        // $this->authorize('update', $birthdaySubmission);

        $validated = $request->validated();

        // Handle image upload if provided
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($birthdaySubmission->image_path) {
                Storage::disk('r2')->delete($birthdaySubmission->image_path);
            }

            $path = $request->file('image')->store('birthday-submissions', 'r2');
            $validated['image_path'] = $path;
        }

        $birthdaySubmission->update($validated);

        return redirect()->route('birthday-submissions.index')
            ->with('success', 'Submission updated successfully!');
    }

    /**
     * Remove the specified submission from storage (admin only).
     */
    public function destroy(BirthdaySubmission $birthdaySubmission)
    {
        // $this->authorize('delete', $birthdaySubmission);

        // Delete image from R2 if exists
        if ($birthdaySubmission->image_path) {
            Storage::disk('r2')->delete($birthdaySubmission->image_path);
        }

        $birthdaySubmission->delete();

        return redirect()->route('birthday-submissions.index')
            ->with('success', 'Submission deleted successfully!');
    }
}
