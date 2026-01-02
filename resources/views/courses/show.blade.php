@extends('layouts.app')

@section('title', '- ' . $course->name)

@section('header')
    <div class="jumbotron jumbotron-fluid page-header position-relative overlay-bottom mb-5">
        <div class="container text-center py-5">
            <h1 class="text-white display-1 fw-bold">{{ $course->name }}</h1>
            <div class="d-inline-flex text-white">
                <p class="m-0 text-uppercase">
                    <a class="text-white text-decoration-none" href="{{ route('home') }}">Home</a>
                </p>
                <i class="fa fa-angle-double-right pt-1 px-3"></i>
                <p class="m-0 text-uppercase">Course</p>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="container py-5">
        <div class="row g-5">

            {{-- ================= MAIN CONTENT ================= --}}
            <div class="col-lg-8">

                {{-- COURSE OVERVIEW --}}
                <div class="mb-5">
                    <div class="section-title position-relative mb-4">
                        <h1 class="display-5 text-primary fw-bold">{{ $course->name }}</h1>
                        <h6 class="text-secondary text-uppercase pb-2">Course Overview</h6>
                    </div>

                    <img class="img-fluid rounded shadow-sm mb-4" src="{{ asset('vendor/edukate/img/header.jpg') }}"
                        alt="{{ $course->name }}">

                    {{-- COURSE FACTS --}}
                    <div class="row g-3 mb-5">

                        <div class="col-md-6">
                            <div class="border border-secondary rounded p-3 h-100 d-flex justify-content-between">
                                <span class="text-muted">Course Code</span>
                                <strong>{{ $course->course_code }}</strong>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border border-secondary rounded p-3 h-100 d-flex justify-content-between">
                                <span class="text-muted">Duration</span>
                                <strong>{{ $course->duration }}</strong>
                            </div>
                        </div>

                        {{-- <div class="col-md-6">
                            <div class="border border-secondary rounded p-3 h-100 d-flex justify-content-between">
                                <span class="text-muted">Course Type</span>
                                <strong>{{ $course->course_type }}</strong>
                            </div>
                        </div> --}}

                        <div class="col-md-6">
                            <div class="border border-secondary rounded p-3 h-100 d-flex justify-content-between">
                                <span class="text-muted">Grade Level</span>
                                <strong>{{ $course->grade }}</strong>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border border-secondary rounded p-3 h-100 d-flex justify-content-between">
                                <span class="text-muted">Credit Value</span>
                                <strong>{{ $course->credit_value }}</strong>
                            </div>
                        </div>
                    </div>

                    {{-- DESCRIPTION --}}
                    @if ($course->description)
                        <div class="mb-5">
                            <h3 class="mb-3">Course Description</h3>
                            <div class="fs-5 text-dark">
                                {!! nl2br(e($course->description)) !!}
                            </div>
                        </div>
                    @endif

                    {{-- PREREQUISITES --}}
                    @if ($course->prerequisite)
                        <div class="bg-light border rounded">
                            <h4 class="mb-2">Prerequisites</h4>
                            <div class="fs-5 text-dark">
                                {!! nl2br(e($course->prerequisite)) !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ================= SIDEBAR ================= --}}
            <div class="col-lg-4">
                <div class="position-sticky" style="top: 100px;">
                    <button type="" class="btn text-uppercase btn-success w-100 py-2 mb-2">
                        Purchase Course
                    </button>

                    {{-- CTA HEADER --}}
                    <div class="bg-primary rounded-top">
                        <h3 class="text-white py-3 px-4 m-0 text-center">Interested in this Course?</h3>
                    </div>

                    {{-- FORM --}}
                    <div class="border rounded-bottom p-4 shadow-sm bg-white">
                        <p class="text-muted mb-4 text-center">
                            Send us an inquiry and our admissions team will contact you shortly.
                        </p>

                        <form action="{{ route('course-inquiries.store', $course) }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label class="fw-semibold">Name *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    name="name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-semibold">Email *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-semibold">Phone</label>
                                <input type="tel" class="form-control" name="phone">
                            </div>

                            <div class="form-group mb-4">
                                <label class="fw-semibold">Message *</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" name="message" rows="4" required></textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2">
                                Inquire Now
                            </button>
                            <hr>
                            <button type="" class="btn text-uppercase btn-success w-100 py-2">
                                Purchase Course
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
