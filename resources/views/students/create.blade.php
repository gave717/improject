<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

<h1>Add Student</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <p><label>First name <input type="text" name="first_name" value="{{ old('first_name') }}" required></label></p>
    <p><label>Last name <input type="text" name="last_name" value="{{ old('last_name') }}" required></label></p>
    <p><label>Middle name <input type="text" name="middle_name" value="{{ old('middle_name') }}"></label></p>
    <p><label>Email <input type="email" name="email" value="{{ old('email') }}" required></label></p>
    <p><label>Phone <input type="text" name="phone_number" value="{{ old('phone_number') }}"></label></p>
    <p><label>Date of birth <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"></label></p>
    <p><label>Gender <input type="text" name="gender" value="{{ old('gender') }}"></label></p>
    <p><label>Course <input type="text" name="course" value="{{ old('course') }}"></label></p>
    <p><label>Year level <input type="number" name="year_level" value="{{ old('year_level') }}"></label></p>
    <p><label>Address <textarea name="address">{{ old('address') }}</textarea></label></p>
    <p><button type="submit">Save</button> <a href="{{ route('students.index') }}">Cancel</a></p>
</form>

</body>
</html>
