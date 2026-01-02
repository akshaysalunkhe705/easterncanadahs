@extends('layouts.app')

@section('title', '- Contact')

@section('header')
    <div class="jumbotron jumbotron-fluid page-header position-relative overlay-bottom mb-5">
        <div class="container text-center py-5">
            <h1 class="text-white display-1 fw-bold">Contact Us</h1>
            <div class="d-inline-flex text-white">
                <p class="m-0 text-uppercase">
                    <a class="text-white text-decoration-none" href="{{ route('home') }}">Home</a>
                </p>
                <i class="fa fa-angle-double-right pt-1 px-3"></i>
                <p class="m-0 text-uppercase">Contact</p>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="container">
        {{-- ================= CONTACT DETAILS ================= --}}
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-light p-5 rounded shadow-sm">
                    <div class="section-title position-relative mb-4 text-center">
                        <h4 class="text-secondary text-uppercase pb-2">Contact Details</h4>
                    </div>

                    <div class="row text-center fs-5">
                        <div class="col-md-12">
                            <i class="fa fa-map-marker-alt text-primary fa-2x mb-2"></i>
                            <div class="text-uppercase text-white bg-primary text-center p-4">
                                {{ config('school.address', '2141 Kipling Ave Unit 206, Etobicoke, ON M9W 4K8') }}<br>
                                {{ config('school.city', 'Canada') }}
                            </div>
                        </div>
                        <div class="col-md-6 mt-4">
                            <i class="fa fa-phone text-primary fa-2x mb-2"></i>
                            <div class="text-uppercase text-white bg-primary text-center p-4">
                                {{ config('school.phone', '(416) 567-4404') }}
                            </div>
                        </div>
                        <div class="col-md-6 mt-4">
                            <i class="fa fa-envelope text-primary fa-2x mb-2"></i>
                            <div class="text-uppercase text-white bg-primary text-center p-4">
                                {{ config('school.email', 'info@easterncanada.edu') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= CONTACT FORM ================= --}}
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                <div class="bg-white p-5 rounded shadow-sm">
                    <div class="section-title position-relative mb-4 text-center">
                        <h6 class="text-secondary text-uppercase pb-2">Get In Touch</h6>
                    </div>

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="form-group col-md-6 mb-3">
                                <label class="fw-semibold" for="name">Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6 mb-3">
                                <label class="fw-semibold" for="email">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6 mb-3">
                                <label class="fw-semibold" for="phone">Phone (optional)</label>
                                <input type="tel" class="form-control" id="phone" name="phone">
                            </div>

                            <div class="form-group col-md-6 mb-3">
                                <label class="fw-semibold" for="subject">Subject (optional)</label>
                                <input type="text" class="form-control" id="subject" name="subject">
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="fw-semibold" for="message">Message</label>
                            <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="5"
                                required></textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary px-5 py-2">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= MAP ================= --}}
    <div class="row justify-content-center">
        <div class="col-lg-10 border border-secondary p-0 mb-5">
            <div class="rounded shadow-sm overflow-hidden">
                <iframe
                    src="https://www.google.com/maps?q=2141%20Kipling%20Ave%20Unit%20206%2C%20Etobicoke%2C%20ON%20M9W%204K8&output=embed"
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>

    </div>
@endsection
