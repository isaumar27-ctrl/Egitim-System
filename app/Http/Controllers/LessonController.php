<?php

namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

    $lessons = Lesson::where('title', 'like', "%$search%")->get();

    return view('lessons.index', compact('lessons', 'search'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses= Course::all();

        return view('lessons.create', compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated= $request->validate([
               'course_id'=> 'required|exists:courses,id',
               'title'=> 'required|string|max:255',
               'content'=> 'required|string|max:5000',
               'status'=>  'required|in:draft,published',
               'file'=> 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);
            $filePath = null;
            
            if ($request->hasFile('file')) 
                {
              $file = $request->file('file');
          $filePath = $file->store('lessons', 'public');
               }
             Lesson::create([
             'course_id'=> $validated['course_id'],   
            'user_id'=> $request->user()->id,
            'title'=> $validated['title'],
             'content'=> $validated['content'],
             'status'=> $validated['status'],
             'file_path'=> $filePath,
        ]);

        return redirect() ->route('lessons.create') ->with('success', 'lesson saved successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
      
    $lesson = Lesson::findOrFail($id);

     if (auth()->user()->role != 'admin' && $lesson->status != 'published') {
        abort(403);
    }

    return view('lessons.show', compact('lesson'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $lesson= Lesson::findOrFail($id);

        $courses= Course::all();

        return view('lessons.edit', compact('lesson','courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'course_id'=> 'required|exists:courses,id',
            'title'=> 'required|string|max:255',
            'content'=> 'required|string|max:5000',
            'status'=> 'required|in:draft,published',
        ]);

        $lesson= Lesson::findOrFail($id);

        $lesson->update([
            'course_id'=> $request->course_id,
            'title'=> $request->title,
            'content'=> $request->content,
            'status'=> $request->status,
        ]);

        return redirect() ->back() ->with('success', 'lesson updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $lesson= Lesson::findOrFail($id);

        $lesson->delete();

        return redirect() ->back()->with('success','Lesson deleted successfully!');
    }
}
