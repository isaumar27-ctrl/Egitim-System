<!DOCTYPE html>
<html>
<head>
    <title>My Enrolled Courses</title>
</head>
<body>

    <h1>My Enrolled Courses</h1>

    <hr>
    @if ($enrollments->count() > 0)

    @foreach ($enrollments as $enrollment)

        <h2>{{ $enrollment->course->title }}</h2>

        <p>{{ $enrollment->course->description }}</p>

        <a href="{{ route('courses.show', $enrollment->course->id) }}">
     View Course </a>

        <hr>

    @endforeach

@else

    <p>You have not enrolled in any courses yet.</p>

@endif

</body>
</html>