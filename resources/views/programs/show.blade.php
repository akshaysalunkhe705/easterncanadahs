@extends('layouts.app')

@section('title', '- ' . $program->name)

@section('header')
<div class="jumbotron jumbotron-fluid page-header position-relative overlay-bottom" style="margin-bottom: 90px;">
    <div class="container text-center py-5">
        <h1 class="text-white display-1">{{ $program->name }}</h1>
        <div class="d-inline-flex text-white mb-3">
            <p class="m-0 text-uppercase"><a class="text-white" href="{{ route('home') }}">Home</a></p>
            <i class="fa fa-angle-double-right pt-1 px-3"></i>
            <p class="m-0 text-uppercase"><a class="text-white" href="{{ route('programs.index') }}">Programs</a></p>
            <i class="fa fa-angle-double-right pt-1 px-3"></i>
            <p class="m-0 text-uppercase">{{ $program->name }}</p>
        </div>
    </div>
  </div>
@endsection

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="mb-5">
                <div class="section-title position-relative mb-3">
                    <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">Program Overview</h6>
                    <h1 class="display-4">{{ $program->name }}</h1>
                </div>
                @if ($program->summary)
                    <p class="lead text-muted">{{ $program->summary }}</p>
                @endif
                @if ($program->description)
                    <div class="mt-4">
                        <div class="text-dark">
                            {!! nl2br(e($program->description)) !!}
                        </div>
                    </div>
                @endif
            </div>

            <h2 class="mb-4">Related Courses</h2>
            @if ($program->courses->isNotEmpty())
                <div class="row">
                    @foreach ($program->courses as $course)
                        <div class="col-md-6 pb-4">
                            <a class="courses-list-item position-relative d-block overflow-hidden mb-2" href="{{ route('courses.show', $course) }}">
                                <img class="img-fluid" src="{{ asset('vendor/edukate/img/courses-1.jpg') }}" alt="{{ $course->name }}">
                                <div class="courses-text">
                                    <h4 class="text-center text-white px-3">{{ $course->name }}</h4>
                                    <div class="border-top w-100 mt-3">
                                        <div class="d-flex justify-content-between p-4">
                                            <span class="text-white"><i class="fa fa-tags mr-2"></i>{{ $course->course_type }}</span>
                                            @if ($course->duration)
                                                <span class="text-white"><i class="fa fa-clock mr-2"></i>{{ $course->duration }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted">No courses available in this program yet.</p>
            @endif
        </div>
        <div class="col-lg-4 mt-5 mt-lg-0">
            <div class="bg-primary mb-4 py-3">
                <h3 class="text-white py-3 px-4 m-0">Program Facts</h3>
                <div class="d-flex justify-content-between border-bottom px-4">
                    <h6 class="text-white my-3">Courses</h6>
                    <h6 class="text-white my-3">{{ $program->courses_count }}</h6>
                </div>
                <div class="px-4 py-3 text-white-50">Learn more by exploring the courses in this pathway.</div>
            </div>
            <a href="{{ route('programs.index') }}" class="btn btn-outline-primary btn-block">← Back to Programs</a>
        </div>
    </div>
</div>
@endsection
