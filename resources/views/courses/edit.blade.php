
<h1>Edit Course</h1>

@if (session('success'))
<p>{{ session('success')}}</p>
@endif

<form action="{{ route('courses.update', $course->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div>
        <label>Course Title</label>
        <input type="text" name="title" value="{{ $course->title }}">
</div>

<div>
<label>Description</label>
<textarea name="description">{{ $course->description }}</textarea>
</div>

<div>
<label>Status</label>
<select name="status">
<option value="draft" {{ $course->status == 'draft' ? 'selected' : '' }}>
Draft
</option>

<option value="published" {{ $course->status == 'published' ? 'selected' : '' }}>
Published
</option>
</select>
</div>

    <button type="submit">Update Course</button>

</form>