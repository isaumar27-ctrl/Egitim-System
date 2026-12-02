@extends('layouts.course')

@section('content')


<p> Course Details!</p>

    <h2> Title: {{$course->title}}</h2>

    <p><strong>Description:</strong> {{$course->description}}</p>

    <p><strong>Status:</strong> {{$course->status}}</p>

    <h3>Course Lessons</h3>

   @foreach ($lessons as $lesson)

    <h4>{{ $lesson->title }}</h4>
    
    <a href="{{ route('lessons.show', $lesson->id) }}">  View Lesson</a>

   @endforeach

    <form action="{{ route('enrollments.store') }}" method="POST">

    @csrf

    <input type="hidden" name="course_id" value="{{ $course->id }}">

    <button type="submit">Enroll in this Course</button>

</form>
     <hr>
  @if (session('success'))

    <p>{{ session('success') }}</p>

@endif

@if ( session('error'))
<p> {{ session('error')}}</p>
@endif

   <a href="{{ route('courses.index') }}">Back to Courses</a>


   @endsection