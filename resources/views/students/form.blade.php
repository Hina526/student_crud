@csrf

<div class="mb-3">
    <label for="name" class="form-label">Student Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $student->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="father_name" class="form-label">Father's Name</label>
    <input type="text" name="father_name" class="form-control" value="{{ old('father_name', $student->father_name ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="cnic" class="form-label">CNIC</label>
    <input type="text" name="cnic" class="form-control" value="{{ old('cnic', $student->cnic ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="gender" class="form-label">Gender</label>
    <select name="gender" class="form-select" required>
        <option value="">-- Select Gender --</option>
        <option value="Male" {{ (old('gender', $student->gender ?? '') == 'Male') ? 'selected' : '' }}>Male</option>
        <option value="Female" {{ (old('gender', $student->gender ?? '') == 'Female') ? 'selected' : '' }}>Female</option>
    </select>
</div>

<button type="submit" class="btn btn-primary">Submit</button>
<a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
