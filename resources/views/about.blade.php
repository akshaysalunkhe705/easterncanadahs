@extends('layouts.app')

@section('title', '- About Us')

@section('header')
    <div class="jumbotron jumbotron-fluid page-header position-relative overlay-bottom mb-5">
        <div class="container text-center py-5">
            <h1 class="text-white display-1 fw-bold">About Us</h1>
            <div class="d-inline-flex text-white">
                <p class="m-0 text-uppercase">
                    <a class="text-white text-decoration-none" href="{{ route('home') }}">Home</a>
                </p>
                <i class="fa fa-angle-double-right pt-1 px-3"></i>
                <p class="m-0 text-uppercase">About</p>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="container py-5">

        {{-- ================= WHO WE ARE ================= --}}
        <div class="row justify-content-center mb-5">
            <div class="col-lg-12">
                <div class="bg-white p-5 rounded shadow-sm">
                    <div class="section-title position-relative mb-4 text-center">
                        <h6 class="text-secondary text-uppercase pb-2">Who We Are</h6>
                    </div>
                    <p class="fs-5 text-justify">
                        <strong>Eastern Canada High School (ECHS)</strong>,
                        <span class="text-muted fw-semibold">BSID #882251</span>,
                        is a private, non-profit secondary school dedicated to academic excellence
                        and student success. We provide flexible learning pathways that allow students
                        to earn <strong>Ontario Secondary School Diploma (OSSD)</strong> credits through
                        day school, evening classes, and online learning.
                    </p>

                    <p class="fs-5 text-justify">
                        Students may enroll as <strong>full-time or part-time learners</strong>, earn additional credits
                        to catch up, or take courses not offered at their home school—all while continuing their
                        regular semester studies in a safe, healthy, and fully supervised environment.
                    </p>

                    <p class="fs-5 text-justify mb-0">
                        With <strong>small class sizes</strong> and highly qualified teachers, students receive
                        individualized attention and strong academic mentorship. Our graduates consistently achieve
                        high acceptance rates to universities and colleges and continue to succeed in post-secondary
                        education.
                    </p>
                </div>
            </div>
        </div>

        {{-- ================= VISION & MISSION ================= --}}
        <div class="row g-4 align-items-stretch mb-5">

            {{-- VISION --}}
            <div class="col-md-6 d-flex">
                <div class="bg-light p-5 rounded shadow-sm w-100">
                    <div class="section-title position-relative mb-4 text-center">
                        <h6 class="text-secondary text-uppercase pb-2">Our Vision</h6>
                    </div>

                    <p class="fs-5 text-justify mb-0">
                        To be a leading secondary school recognized for academic excellence, personalized learning,
                        and student achievement. We strive to empower learners to become confident, responsible,
                        and adaptable individuals who thrive in a global and multicultural society.
                    </p>
                </div>
            </div>

            {{-- MISSION --}}
            <div class="col-md-6 d-flex">
                <div class="bg-light p-5 rounded shadow-sm w-100">
                    <div class="section-title position-relative mb-4 text-center">
                        <h6 class="text-secondary text-uppercase pb-2">Our Mission</h6>
                    </div>

                    <p class="fs-5 text-justify mb-0">
                        Eastern Canada High School is committed to delivering high-quality education that promotes
                        academic excellence, lifelong learning, and intellectual curiosity. We provide a supportive
                        and inclusive environment that respects diversity and prepares students to become responsible,
                        adaptable citizens in a rapidly changing world.
                    </p>
                </div>
            </div>

        </div>

        {{-- ================= ATTENDANCE POLICY ================= --}}
        <div class="row justify-content-center mb-4">
            <div class="col-lg-12">
                <div class="bg-white p-5 rounded shadow-sm">
                    <div class="section-title position-relative mb-4 text-center">
                        <h6 class="text-secondary text-uppercase pb-2">Student Attendance Policy</h6>
                    </div>

                    <p class="fs-5 text-justify">
                        Eastern Canada High School places strong emphasis on regular attendance, as it is a critical
                        component of student learning, academic achievement, and evaluation in accordance with
                        Ministry of Education guidelines.
                    </p>

                    <p class="fs-5 text-justify mb-0">
                        Attendance and punctuality are compulsory for all classes, except in cases of documented illness.
                        Consistent participation ensures students meet course expectations and benefit from continuous
                        instruction.
                    </p>
                </div>
            </div>
        </div>

        {{-- ATTENDANCE EXPECTATIONS --}}
        <div class="row justify-content-center mb-4">
            <div class="col-lg-12">
                <div class="bg-light p-5 rounded shadow-sm">
                    <div class="section-title position-relative mb-4 text-center">
                        <h6 class="text-secondary text-uppercase pb-2">Attendance Expectations</h6>
                    </div>

                    <p class="fs-5 text-justify">
                        Teachers maintain daily attendance records, including late arrivals, at the beginning of each class.
                        Parents or students must inform the school office in advance of any absence. Unreported absences
                        will be followed up by the school.
                    </p>

                    <p class="fs-5 text-justify mb-0">
                        Students are encouraged to schedule appointments outside regular school hours whenever possible.
                    </p>
                </div>
            </div>
        </div>

        {{-- ATTENDANCE REVIEW --}}
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="bg-white p-5 rounded shadow-sm">
                    <div class="section-title position-relative mb-4 text-center">
                        <h6 class="text-secondary text-uppercase pb-2">Attendance Review & Assessment</h6>
                    </div>

                    <ul class="fs-5 ps-3 mb-0">
                        <li class="mb-3">
                            <strong>Mid-Semester:</strong> Missing five (5) classes may result in a
                            <strong>“No Mark”</strong> if progress cannot be assessed.
                        </li>
                        <li>
                            <strong>End of Semester:</strong> Missing ten (10) classes may result in a
                            <strong>“No Mark”</strong> and may require additional classes to earn course credit.
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
@endsection
