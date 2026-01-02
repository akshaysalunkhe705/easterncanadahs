@extends('layouts.app')

@section('title', '- Courses')

@section('header')
<div class="jumbotron jumbotron-fluid page-header position-relative overlay-bottom" style="margin-bottom: 90px;">
    <div class="container text-center py-5">
        <h1 class="text-white display-1">Courses</h1>
        <div class="d-inline-flex text-white mb-3">
            <p class="m-0 text-uppercase"><a class="text-white" href="{{ route('home') }}">Home</a></p>
            <i class="fa fa-angle-double-right pt-1 px-3"></i>
            <p class="m-0 text-uppercase">Courses</p>
        </div>
    </div>
  </div>
@endsection

@section('content')
<div class="container py-5">
    <div class="row mx-0 justify-content-center">
        <div class="col-lg-10">
            <div class="section-title text-center position-relative mb-5">
                <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">Our Courses</h6>
                <h3 class="display-4">Explore Courses Across Programs</h3>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse ($courses as $course)
            <div class="col-lg-4 col-md-6 pb-4">
                <a class="courses-list-item position-relative d-block overflow-hidden mb-2" href="{{ route('courses.show', $course) }}">
                    <img class="img-fluid" src="{{ asset('vendor/edukate/img/courses-1.jpg') }}" alt="{{ $course->name }}">
                    <div class="courses-text">
                        <h4 class="text-center text-white px-3">{{ $course->name }}</h4>
                        <div class="border-top w-100 mt-3">
                            <div class="d-flex justify-content-between p-4">
                                <span class="text-white"><i class="fa fa-tags mr-2"></i>{{ $course->course_type }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted lead">No courses available right now.</p>
            </div>
        @endforelse
    </div>

    @if ($courses->hasPages())
        <div class="d-flex justify-content-end mt-4">
            <nav aria-label="Courses pagination">
                <div class="d-flex align-items-center">
                    <small class="text-muted mr-3">
                        Showing {{ $courses->firstItem() }} to {{ $courses->lastItem() }} of {{ $courses->total() }} results
                    </small>

                    <ul class="pagination mb-0">
                        @if ($courses->onFirstPage())
                            <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $courses->previousPageUrl() }}" rel="prev">&laquo;</a></li>
                        @endif

                        @foreach (range(1, $courses->lastPage()) as $page)
                            <li class="page-item{{ $page == $courses->currentPage() ? ' active' : '' }}">
                                <a class="page-link" href="{{ $courses->url($page) }}">{{ $page }}</a>
                            </li>
                        @endforeach

                        @if ($courses->hasMorePages())
                            <li class="page-item"><a class="page-link" href="{{ $courses->nextPageUrl() }}" rel="next">&raquo;</a></li>
                        @else
                            <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                        @endif
                    </ul>
                </div>
            </nav>
        </div>
    @endif
</div>
@endsection
