<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $courses = Course:: where('title','like',"%$search%") ->get();

        return view('courses.index', compact('courses','search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated= $request->validate([
            'title'=> 'required|string|max:255',
            'description'=> 'required|string|max:5000',
            'status'=> 'required|in:Draft,Published',
        ]);

           $course= Course::create([
            'user_id'=>$request->user()->id,
            'title'=>$validated['title'],
            'description'=>$validated['description'],
            'status'=>$validated['status'],
           ]);
    
           return redirect() ->route('courses.create') ->with('success', 'course has succesfully been created!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    { 
        $course = Course::findOrFail($id);

    if ($course->status != 'published' && (!auth()->check() || auth()->user()->role != 'admin')) {
    abort(403);
}

    $lessons = $course->lessons;

    return view('courses.show', compact('course', 'lessons'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
     $course= Course:: findOrFail($id);

     return view('courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([

        'title'=>'required|string|max:255',
         'description'=>'required|string|max:5000',
         'status'=>'required|in:draft,published',

        ]);

        $course= Course::findOrFail($id);

        $course->update([
        'title'=>$request->title,
         'description'=>$request->description,
         'status'=>$request->status,

        ]);

        return redirect() ->route('courses.index') ->with('success', 'course updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $course= Course::findOrFail($id);

        $course->delete();
    }
}
