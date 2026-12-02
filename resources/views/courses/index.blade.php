@extends('layouts.course')

@section('content')

<form action="{{ route('courses.index') }}" method="GET">

    <input type="text" name="search" value="{{ $search }}" placeholder="Search courses...">

    <button type="submit">Search</button>

</form>

<p class="center-text">View Course Listings Here!</p>
  
  @if (session('success'))
    <p>{{ session('success') }}</p>
@endif

    @forelse($courses as $course)

      <div class="course-card">

    <h2> Title: {{$course->title}}</h2>

    <p><strong>Description:</strong> {{$course->description}}</p>

    <p><strong>Status:</strong> {{$course->status}}</p>

    <a class="course-btn" href="{{ route('courses.show', $course->id) }}">View Details</a>
    
    <a class="course-btn" href="{{ route('courses.edit', $course->id) }}">Edit Course</a>

    <form action="{{ route('courses.destroy', $course->id) }}"method="POST" onsubmit="return confirm('Are you sure you want to delete this course?');">
        @csrf
        @method('DELETE')

        <button class="course-btn" type="submit">Delete Course!</button>
    </form>

    </div>


    @empty 
    <p> No Courses Found!</p>

    @endforelse

@endsection

   