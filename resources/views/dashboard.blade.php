@extends('layouts.course')

@section('content')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
<h3>Course and Lesson Statistics</h3>

<div class="stats-container">

<div class="stat-card">
<h3>Total Courses: </h3>
<p>{{ $totalCourses }}</p>
</div>

<div class="stat-card">
<h3>Published Courses: </h3> 
<p>{{ $publishedCourses }}</p>
</div>

<div class="stat-card">
<h3>Draft Courses:</h3> 
<p>{{ $draftCourses }}</p>
</div>
<div class="stat-card">
<h3>Lessons: </h3> 
<p>{{ $totalLessons }}</p> 
</div>

<div class="stat-card">
<h3> Enrollments:</h3> 
<p>{{ $totalEnrollments }} </p>
</div>

</div>

<hr>

<h3>Dashboard Navigation</h3>

<div class="navigation-section">

<a href="{{ route('courses.index') }}">Manage Courses</a>

<a href="{{ route('lessons.index') }}">Manage Lessons</a>

<a href="{{ route('enrollments.index') }}">View Enrollments</a>

<a href="{{ route('courses.create') }}">Create New Courses</a>

<a href="{{ route('lessons.create') }}">Create Lesson</a>
                </div>
            </div>
        </div>
    </div>

   

@endsection


