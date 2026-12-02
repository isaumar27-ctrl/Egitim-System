@extends('layouts.course')

@section('content')

<div class="home-layout">

    <aside>

    <h3>Quick Links</h3>

    <ul>
        <li><a href="/">Home</a></li>
        <li><a href="/courses">All Courses</a></li>
        <li><a href="/lessons">Lessons</a></li>
        <li><a href="/enrollments">My Enrollments</a></li>
        <li><a href="/contact/create">Contact Us</a></li>
    </ul>

</aside>

    <div class="home-content">

    <section>

        <h2>Welcome to Egitim-System</h2>

        <p>
            Learn new skills and improve your knowledge
            through our online courses.
        </p>

    </section>

    <section>

    <h2>Available Courses</h2>

    @foreach($courses as $course)

        <div>

            <h3>{{ $course->title }}</h3>

            <p>{{ $course->description }}</p>

            <a href="{{ route('courses.show', $course->id) }}">View Course</a>

        </div>

    @endforeach

</section>


    </div>

</div>

@endsection
