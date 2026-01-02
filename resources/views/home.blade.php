@extends('layouts.app')

@section('title', '- Home')

@section('header')
    <div class="jumbotron jumbotron-fluid position-relative overlay-bottom" style="margin-bottom: 90px;">
        <div class="container text-center my-5 py-5">
            <h1 class="text-white mt-4 mb-3">{{ config('app.name') }}</h1>
            <h2 class="text-white display-4 mb-4">Education Courses</h2>
            <div class="mx-auto mb-4" style="width: 100%; max-width: 700px;">
                <div class="d-flex justify-content-center text-white-50">
                    {{-- <div class="px-3">Featured Courses: <strong
                            class="text-white">{{ $featuredCourses->count() }}</strong></div> --}}
                </div>
            </div>
            <div>
                <a href="#contact" class="btn btn-outline-light px-4 py-2 ml-2">Contact Us</a>
                <a href="/courses" class="btn btn-light px-4 py-2 ml-2">Courses</a>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div style="width: 75%; margin: 0 auto; padding: 3rem 1rem;">
        <!-- Hero -->
        <div class="container-fluid mb-5">
            <div class="row">
                <div class="col-lg-5 mb-5 mb-lg-0" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100" src="img/about.jpg" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="section-title position-relative mb-4">
                        <h3 class="text-primary display-4">Achieve More. Learn Smarter. Graduate Stronger.</h3>
                    </div>
                    <p style="font-size: 1.1rem; align-items: center;"><strong> Welcome to Eastern Canada High School
                            (ECHS)</strong>, where your educational journey is our top priority.
                        Eastern Canada High School (ECHS) is a private, non-profit secondary school offering on-demand
                        tutoring and Ontario Secondary School Diploma (OSSD) credit courses for students in Grades 9 through
                        12.
                        Open six days a week, ECHS is committed to academic excellence, life-long learning, and helping
                        every student reach their full potential. Our supportive learning environment, small class sizes,
                        and highly qualified teachers foster confidence, self-esteem, and strong academic outcomes preparing
                        students for success in post-secondary education.</p>
                    <div class="row pt-3 mx-0">
                        <div class="col-3 px-0">
                            <div class="bg-success text-center p-4">
                                {{-- <h1 class="text-white" data-toggle="counter-up">123</h1> --}}
                                <h5 class="text-uppercase text-white">Available<span class="d-block">Subjects</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-3 px-0">
                            <div class="bg-primary text-center p-4">
                                {{-- <h1 class="text-white" data-toggle="counter-up">1234</h1> --}}
                                <h5 class="text-uppercase text-white">Online<span class="d-block">Courses</span></h5>
                            </div>
                        </div>
                        <div class="col-3 px-0">
                            <div class="bg-secondary text-center p-4">
                                {{-- <h1 class="text-white" data-toggle="counter-up">123</h1> --}}
                                <h5 class="text-uppercase text-white">Skilled<span class="d-block">Instructors</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-3 px-0">
                            <div class="bg-warning text-center p-4">
                                {{-- <h1 class="text-white" data-toggle="counter-up">1234</h1> --}}
                                <h5 class="text-uppercase text-white">Happy<span class="d-block">Students</span></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="mt-10 bottom-border">
            <div style="text-align: left;">
                <h2 class="text-primary text-3xl font-bold" style="color: var(--primary);">Why Choose Us !</h2>
            </div>
            <h4>Flexible Learning & Academic Support</h4>
            <p class="text-justify">
                At ECHS, we offer flexible learning options designed to meet each student’s needs, including
                <strong> full-time or part-time studies, day and night school, summer school,</strong> and mature
                student programs. Our personalized approach allows students to learn at their own pace with the
                support they need to succeed.
                Students can also get ahead or catch up through our Reach-Ahead and Credit Recovery programs.
            </p>
            <h4>Your Path to Success Starts Here</h4>
            <p>Eastern Canada High School is committed to helping students achieve academic success and reach their
                goals in a caring, structured, and supportive environment.</p>

            <div class="row text-center my-4">
                <div class="col-md-3 p-2">
                    <div class="display-4 p-4 bg-success text-uppercase text-white my-40">Grade 9</div>
                </div>
                <div class="col-md-3 p-2">
                    <div class="display-4 p-4 bg-primary text-uppercase text-white my-40">Grade 10</div>
                </div>
                <div class="col-md-3 p-2">
                    <div class="display-4 p-4 bg-secondary text-uppercase text-white my-40">Grade 11</div>
                </div>
                <div class="col-md-3 p-2">
                    <div class="display-4 p-4 bg-warning text-uppercase text-white my-40">Grade 12</div>
                </div>
            </div>

        </section>

        <!-- Featured Courses -->
        <section class="pb-20 mb-16 mt-10 bottom-border">
            <h2 class="text-primary text-3xl font-bold">Featured Courses</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($featuredCourses->filter() as $course)
                    @if ($course && $course->id)
                        <a class="courses-list-item position-relative d-block overflow-hidden mb-2"
                            href="{{ route('courses.show', $course) }}">
                            <img class="img-fluid" src="{{ asset('vendor/edukate/img/courses-1.jpg') }}"
                                alt="{{ $course->name }}">
                            <div class="courses-text">
                                <h4 class="text-center text-white px-3">{{ $course->name }}</h4>
                                <div class="border-top w-100 mt-3">
                                    <div class="d-flex justify-content-between p-4">
                                        <span class="text-white"><i
                                                class="fa fa-tags mr-2"></i>{{ $course->course_type }}</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                        {{-- <div class="card-surface overflow-hidden">
                        <div class="h-32 flex items-center justify-between px-6" style="background: linear-gradient(135deg, rgba(117,0,20,0.9), rgba(117,0,20,0.72)); color:#fff;">
                            <span class="text-sm opacity-85">{{ $course->course_type }}</span>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-2">{{ $course->name }}</h3>
                            @if ($course->duration)
                                <p class="text-sm text-gray-600 mb-2">Duration: {{ $course->duration }}</p>
                            @endif
                            <p class="text-sm text-gray-600 mb-4">Type: {{ $course->course_type }}</p>
                            <a href="{{ route('courses.show', $course->id) }}" class="link-accent font-semibold">
                                View Details →
                            </a>
                        </div>
                    </div> --}}
                    @endif
                @empty
                    <p class="col-span-3 text-gray-500 text-center py-8">No courses available yet.</p>
                @endforelse
            </div>
        </section>


        <!-- Contact Form -->
        <section id="contact" class="card-surface">
            <h2 class="text-primary text-3xl font-bold mb-4">Get in Touch</h2>
            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="name" class="block font-semibold mb-2">Name</label>
                        <input type="text" name="name" id="name" required
                            class="w-full border-color-primary px-4 py-2 border border-gray-300 rounded-lg @error('name') border-red-500 @enderror">
                        @error('name')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="email" class="block font-semibold mb-2">Email</label>
                        <input type="email" name="email" id="email" required
                            class="w-full border-color-primary px-4 py-2 border border-gray-300 rounded-lg @error('email') border-red-500 @enderror">
                        @error('email')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="phone" class="block font-semibold mb-2">Phone (optional)</label>
                        <input type="tel" name="phone" id="phone"
                            class="w-full border-color-primary px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label for="subject" class="block font-semibold mb-2">Subject (optional)</label>
                        <input type="text" name="subject" id="subject"
                            class="w-full border-color-primary px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
                <div class="mb-6">
                    <label for="message" class="block font-semibold mb-2">Message</label>
                    <textarea name="message" id="message" rows="5" required
                        class="w-full border-color-primary px-4 py-2 border border-gray-300 rounded-lg @error('message') border-red-500 @enderror"></textarea>
                    @error('message')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit" class="bg-color-primary text-white  primary-btn px-8 py-3 rounded-lg">
                    Send Message
                </button>
            </form>
        </section>
    </div>
@endsection
