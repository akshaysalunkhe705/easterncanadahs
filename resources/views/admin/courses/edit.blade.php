@extends('admin.layouts.app')

@section('header')
    <h1>Edit Course</h1>
@endsection

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 700px;">
    <div class="card-body">
        <form action="{{ route('admin.courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')

            
            <div class="mb-3">
                <label for="name" class="form-label">Course Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $course->name) }}" required class="form-control @error('name') is-invalid @enderror">
                @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="course_code" class="form-label">Course Code</label>
                    <input type="text" name="course_code" id="course_code" value="{{ old('course_code', $course->course_code) }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="duration" class="form-label">Duration</label>
                    <input type="text" name="duration" id="duration" value="{{ old('duration', $course->duration) }}" class="form-control">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="grade" class="form-label">Grade</label>
                    <input type="text" name="grade" id="grade" value="{{ old('grade', $course->grade) }}" class="form-control @error('grade') is-invalid @enderror">
                    @error('grade')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="credit_value" class="form-label">Credit Value</label>
                    <input type="text" name="credit_value" id="credit_value" value="{{ old('credit_value', $course->credit_value) }}" class="form-control @error('credit_value') is-invalid @enderror">
                @error('credit_value')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
           
            </div>

            <div class="mb-3">
                <label for="course_type" class="form-label">Course Type <span class="text-danger">*</span></label>
                <select name="course_type" id="course_type" required class="form-select @error('course_type') is-invalid @enderror">
                    <option value="">Select course type</option>
                    <option value="University Preparation" {{ old('course_type', $course->course_type) == 'University Preparation' ? 'selected' : '' }}>University Preparation</option>
                    <option value="College Preparation" {{ old('course_type', $course->course_type) == 'College Preparation' ? 'selected' : '' }}>College Preparation</option>
                    <option value="General" {{ old('course_type', $course->course_type) == 'General' ? 'selected' : '' }}>General</option>
                </select>
                @error('course_type')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" rows="6" class="form-control">{{ old('description', $course->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="prerequisite" class="form-label">Prerequisites</label>
                <textarea name="prerequisite" id="prerequisite" rows="3" class="form-control">{{ old('prerequisite', $course->prerequisite) }}</textarea>
            </div>

            
            <div class="mb-3">
                <label for="display_order" class="form-label">Display Order</label>
                <input type="number" name="display_order" id="display_order" value="{{ old('display_order', $course->display_order) }}" min="0" class="form-control">
            </div>

            <div class="form-check form-switch pt-2 mb-3">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $course->is_active) ? 'checked' : '' }} class="form-check-input" id="is_active">
                <label class="form-check-label" for="is_active">Active</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i> Update Course
                </button>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
