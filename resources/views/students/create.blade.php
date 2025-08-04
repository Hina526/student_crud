@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Enter New Student</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('students.store') }}" method="POST">
                @include('students.form')
            </form>
        </div>
    </div>
@endsection
