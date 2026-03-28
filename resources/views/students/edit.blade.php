<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h1>Edit Student</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('students.update', $student) }}" method="POST">
    @csrf
    @method('PUT')
    <p><label>First name <input type="text" name="first_name" value="{{ old('first_name', $student->first_name) }}" required></label></p>
    <p><label>Last name <input type="text" name="last_name" value="{{ old('last_name', $student->last_name) }}" required></label></p>
    <p><label>Middle name <input type="text" name="middle_name" value="{{ old('middle_name', $student->middle_name) }}"></label></p>
    <p><label>Email <input type="email" name="email" value="{{ old('email', $student->email) }}" required></label></p>
    <p><label>Phone <input type="text" name="phone_number" value="{{ old('phone_number', $student->phone_number) }}"></label></p>
    <p><label>Date of birth <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"></label></p>
    <p><label>Gender <input type="text" name="gender" value="{{ old('gender', $student->gender) }}"></label></p>
    <p><label>Course <input type="text" name="course" value="{{ old('course', $student->course) }}"></label></p>
    <p><label>Year level <input type="number" name="year_level" value="{{ old('year_level', $student->year_level) }}"></label></p>
    <p><label>Address <textarea name="address">{{ old('address', $student->address) }}</textarea></label></p>
    <p><button type="submit">Update</button> <a href="{{ route('students.index') }}">Cancel</a></p>
</form>

</body>
</html>
