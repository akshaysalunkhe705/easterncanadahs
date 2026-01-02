@extends('admin.layouts.app')

@section('header')
    <h1>Dashboard</h1>
@endsection

@section('content')
<div class="row mb-4">
    
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Courses</p>
                        <h2 class="mb-0">{{ $courseCount }}</h2>
                    </div>
                    <div style="font-size: 2.5rem; color: #667eea; opacity: 0.2;">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Contact Inquiries</p>
                        <h2 class="mb-0">{{ $contactCount }}</h2>
                    </div>
                    <div style="font-size: 2.5rem; color: #667eea; opacity: 0.2;">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Course Inquiries</p>
                        <h2 class="mb-0">{{ $courseInquiryCount }}</h2>
                    </div>
                    <div style="font-size: 2.5rem; color: #667eea; opacity: 0.2;">
                        <i class="fas fa-comments"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Contact Inquiries -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">
                    <i class="fas fa-envelope me-2 text-primary"></i> Recent Contact Inquiries
                </h5>
            </div>
            <div class="card-body p-0">
                @forelse ($recentContactInquiries as $inquiry)
                    <div class="p-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="fw-semibold mb-1">{{ $inquiry->name }}</p>
                                <p class="text-muted small mb-1">{{ $inquiry->email }}</p>
                                <p class="text-muted small">{{ $inquiry->created_at->diffForHumans() }}</p>
                            </div>
                            <a href="{{ route('admin.inquiries.contact.show', $inquiry) }}" class="btn btn-sm btn-outline-primary">
                                View
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-inbox me-2"></i> No inquiries yet
                    </div>
                @endforelse
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('admin.inquiries.contact.index') }}" class="btn btn-sm btn-outline-primary w-100">
                    <i class="fas fa-arrow-right me-1"></i> View All
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Course Inquiries -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">
                    <i class="fas fa-comments me-2 text-success"></i> Recent Course Inquiries
                </h5>
            </div>
            <div class="card-body p-0">
                @forelse ($recentCourseInquiries as $inquiry)
                    <div class="p-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="fw-semibold mb-1">{{ $inquiry->name }}</p>
                                <p class="text-muted small mb-1">{{ $inquiry->course->name }}</p>
                                <p class="text-muted small">{{ $inquiry->created_at->diffForHumans() }}</p>
                            </div>
                            <a href="{{ route('admin.inquiries.course.show', $inquiry) }}" class="btn btn-sm btn-outline-success">
                                View
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-inbox me-2"></i> No inquiries yet
                    </div>
                @endforelse
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('admin.inquiries.course.index') }}" class="btn btn-sm btn-outline-success w-100">
                    <i class="fas fa-arrow-right me-1"></i> View All
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
