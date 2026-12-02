<!DOCTYPE html>
<html>
<head>
<title>view Lesson Here!</title>
</head><body>

    <h1> View Your Lesson Here!</h1>
  <hr>
    <h2> {{ $lesson->title }} </h2>

    <p>Course:{{ $lesson->course->title }} </p>

   <a href="{{ route('lessons.edit', $lesson->id) }}">Edit Lesson</a>

    <p>Content: {{ $lesson->content}} </p>
    
    <p>Status: {{ $lesson->status }} </p>

    @if ($lesson->file_path)
    <p>Lesson Material:</p>

    <a href="{{ asset('storage/' . $lesson->file_path) }}" download>
        Download Lesson File
    </a>
@endif

<a href="{{ route('lessons.index') }}">Back To Lessons</a>

</body>
</html>