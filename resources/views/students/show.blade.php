<!-- resources/views/students/show.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Student Details</h2>
    <ul class="list-group">
        <li class="list-group-item"><strong>Name:</strong> {{ $student->name }}</li>
        <li class="list-group-item"><strong>Father's Name:</strong> {{ $student->father_name }}</li>
        <li class="list-group-item"><strong>CNIC:</strong> {{ $student->cnic }}</li>
        <li class="list-group-item"><strong>Gender:</strong> {{ $student->gender }}</li>
    </ul>
    <a href="{{ route('students.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection
