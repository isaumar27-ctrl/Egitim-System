<h2>Contact Admin</h2>
@if (session('success'))
<p> {{ session('success') }} </p>
@endif

@error('subject')
    {{ $message }}
@enderror

@error('message')
    {{ $message }}
@enderror

<form action="{{ route('contact.store') }}" method="POST">

    @csrf

    <label>Subject:</label>
    <input type="text" name="subject">

    <br><br>

    <label>Message:</label>
    <textarea name="message"></textarea>

    <br><br>

    <button type="submit">Send Message</button>

</form>