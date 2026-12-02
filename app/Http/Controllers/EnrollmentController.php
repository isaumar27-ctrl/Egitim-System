<?php

namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enrollments = Enrollment::where('user_id', Auth::id())->get();

       return view('enrollments.index', compact('enrollments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $request->validate([
        'course_id'=>'required|exists:courses,id',
      ]);
      //This retrieves the course from the database using the submitted course ID.
        $course = Course::find($request->course_id);

    if ($course->status != 'published') {
    return redirect()->back()->with('error', 'You can only enroll in published courses!');
     }

     //This prevents students from enrolling in the same course more than once.

     $alreadyEnrolled = Enrollment::where('user_id', Auth::id())
    ->where('course_id', $request->course_id)
    ->exists();

     if ($alreadyEnrolled) {
    return redirect()->back()->with('error', 'You are already enrolled in this course!');
}
       Enrollment::create([
        'user_id'=> Auth::id(),
         'course_id'=> $request->course_id,
       ]);
         return redirect()->back()->with('success', 'You have successfully enrolled in this course!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Enrollment $enrollment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Enrollment $enrollment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enrollment $enrollment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enrollment $enrollment)
    {
        //
    }
}
