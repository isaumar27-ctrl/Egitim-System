<!DOCTYPE html>
<html>
<head>
    <title>Edit Lesson</title>
</head>
<body>

    <h1>Edit Lesson Here!</h1>

    @if (session('success'))
    <p> {{ session('success')}} </p>
    @endif

    <hr>

    <form action="{{ route('lessons.update', $lesson->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Course</label>
    <select name="course_id" id="course_id" required>

 @foreach ($courses as $course)
<option value="{{ $course->id }}"
{{ $lesson->course_id == $course->id ? 'selected' : '' }}>
{{ $course->title }}
</option>
@endforeach

</select>

<br><br>
<label>Lesson Title:</label>
<input type="text" name="title" value="{{ $lesson->title }}">

<br><br>

<label>Lesson Content:</label>
<textarea name="content">{{ $lesson->content }}</textarea>

<br><br>

<label>Status:</label>
<select name="status">
<option value="draft" {{ $lesson->status == 'draft' ? 'selected' : '' }}>Draft</option>
<option value="published" {{ $lesson->status == 'published' ? 'selected' : '' }}>Published</option>
</select>

<br><br>

<button type="submit">Update Lesson</button>

</form>

</body>
</html>
    
