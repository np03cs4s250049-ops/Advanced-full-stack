<!DOCTYPE html>
<html>
<head><title>Create Student</title></head>
<body>
@include('partials.nav')
<h1>Create Student</h1>

@include('partials.errors')

<form action="{{ route('students.store') }}" method="POST">
    @csrf
    @include('student._form')
    <button type="submit">Create Student</button>
</form>
<br>
<a href="{{ route('students.index') }}">Back to Students</a>
</body>
</html>
