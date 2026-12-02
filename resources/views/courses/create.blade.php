
<!DOCTYPE html>
<html>
<head>
 <title>Create Course</title>
</head>
<body>

@if (session('success'))
  <p> {{ session('success') }}</p>
  @endif

<h1> Create Course!</h1>

<form action= "{{route('courses.store')}}" method="POST">
@csrf
<div>
<label for="title">Course Title</label>
<input type="text"name="title"id="title" required>
</div>
<div>
<label for="description">Description</label>
<textarea name="description"id="description" required></textarea>
</div>
<div>
<label for="status">Status</label>
<select name="status"id="status" required>
<option value="Draft">Draft</option>
<option value="Published">Published</option>
</select>
</div>

<button type="submit">Create Course!</button>

</form>
</body>
</html>
