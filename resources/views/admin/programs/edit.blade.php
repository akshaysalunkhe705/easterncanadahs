@extends('admin.layouts.app')

@section('header')
    <h1>Edit Program</h1>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">Program Information</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.programs.update', $program) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="form-label fw-semibold">Program Name *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $program->name) }}" required class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="summary" class="form-label fw-semibold">Summary</label>
                        <input type="text" name="summary" id="summary" value="{{ old('summary', $program->summary) }}" class="form-control @error('summary') is-invalid @enderror" placeholder="Brief description of the program">
                        @error('summary')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror" placeholder="Detailed program description">{{ old('description', $program->description) }}</textarea>
                        @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="display_order" class="form-label fw-semibold">Display Order</label>
                            <input type="number" name="display_order" id="display_order" value="{{ old('display_order', $program->display_order) }}" min="0" class="form-control @error('display_order') is-invalid @enderror">
                            @error('display_order')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Status</label>
                            <div class="form-check form-switch pt-2">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $program->is_active) ? 'checked' : '' }} class="form-check-input">
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update Program
                        </button>
                        <a href="{{ route('admin.programs.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
