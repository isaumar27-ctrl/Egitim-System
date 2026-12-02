<!DOCTYPE html>
<html>
<head>
<title>Create Lesson Here!</title>
</head><body>

    @if (session('success'))
    <p> {{ session('success') }} </p>
    @endif

    @if ($errors->any())
    <p>{{ $errors->first() }}</p>
    @endif
    
<form action="{{ route('lessons.store') }}"method="POST" enctype="multipart/form-data">
   @csrf
<div>
<label for="title-">Title:</label>
<input type= "text"name="title" id="title" required>
</div>

<div>
<label for="content">Content:</label>
<textarea name= "content" id="content" required></textarea>
</div>

<div>
<label for="file">Upload Lesson File:</label>
<input type="file" name="file" id="file" accept=".pdf,.doc,.docx">
</div>

<div>
<label for= "course_id">Course</label>
<select name= "course_id" id="course_id" required>
<option value="">Select a course</option>

    @foreach ($courses as $course)
    <option value= "{{ $course->id}}">
        {{ $course->title}}
    </option>
    @endforeach
</select>
</div>

  <div>
  <label for="status">Status</label>
   <select name="status" id="status" required>
    <option value="">Select Status</option>
    <option value="draft">Draft</option>
    <option value="published">Published</option>
   </select>
</div>


  <button type="submit">Create Lesson</button>
</form>

</body>
</html>