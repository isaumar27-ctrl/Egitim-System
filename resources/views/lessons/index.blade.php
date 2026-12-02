<!DOCTYPE html>
<html>
  <form action="{{ route('lessons.index') }}" method="GET">

    <input type="text" name="search" value="{{ $search }}" placeholder="Search lessons...">

    <button type="submit">Search</button>

</form>
<head>
<title> Find Your Lesson Listings Here!</title>
</head><body>

<h1> Your Lessons!</h1>

<a href="{{ route('lessons.create') }}">Create New Lesson</a>

<hr>

@foreach($lessons as $lesson)

<h2>Title: {{ $lesson->title}}</h2>

<a href="{{ route('lessons.show', $lesson->id) }}">View Your Lesson</a>

<p>Content: {{ $lesson->content }} </p>

<p>Status: {{ $lesson->status}} </p>

<form action="{{ route('lessons.destroy', $lesson->id) }}" method="POST"
      onsubmit="return confirm('Are you sure you want to delete this lesson?')">

    @csrf
    @method('DELETE')

    <button type="submit">Delete Lesson</button>

</form>

@endforeach

</body>
</html>