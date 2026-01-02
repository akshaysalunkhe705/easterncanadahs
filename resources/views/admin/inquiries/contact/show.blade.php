@extends('admin.layouts.app')

@section('header')
    <div class="d-flex justify-content-between">
        <h1>Contact Inquiry</h1>
        <a href="{{ route('admin.inquiries.contact.index') }}" class="btn btn-outline-secondary" style="margin-left: 600px !important;">
            <i class="fas fa-arrow-left me-2"></i> Back
        </a>
    </div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0">{{ $inquiry->name }}</h5>
                <small class="text-muted">Received: {{ $inquiry->created_at->format('M d, Y H:i') }}</small>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <label class="form-label text-muted">Email</label>
                    <p class="fw-semibold"><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></p>
                </div>

                @if ($inquiry->phone)
                    <div class="mb-4">
                        <label class="form-label text-muted">Phone</label>
                        <p class="fw-semibold">{{ $inquiry->phone }}</p>
                    </div>
                @endif

                @if ($inquiry->subject)
                    <div class="mb-4">
                        <label class="form-label text-muted">Subject</label>
                        <p class="fw-semibold">{{ $inquiry->subject }}</p>
                    </div>
                @endif

                <div class="mb-4">
                    <label class="form-label text-muted">Message</label>
                    <div class="alert alert-light border p-3">
                        {!! nl2br(e($inquiry->message)) !!}
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="mailto:{{ $inquiry->email }}" class="btn btn-primary">
                        <i class="fas fa-envelope me-2"></i> Reply via Email
                    </a>
                    <form action="{{ route('admin.inquiries.contact.destroy', $inquiry) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
