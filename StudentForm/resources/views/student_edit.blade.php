@extends('layout')

@section('content')
<h2>Edit Student</h2>

@if(session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ route('student.update', $index) }}" method="POST">
  @csrf
  <div class="mb-3">
    <label>Student ID</label>
    <input type="text" name="id" class="form-control" value="{{ old('id', $student['id']) }}" required>
  </div>
  <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $student['name']) }}" required>
  </div>
  <div class="mb-3">
    <label>Course & Year</label>
    <input type="text" name="courseyear" class="form-control" value="{{ old('courseyear', $student['courseyear']) }}" required>
  </div>
  <button type="submit" class="btn btn-success">Update</button>
  <a href="{{ route('student.list') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
