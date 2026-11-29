@extends('web.layouts.master')

@section('content')

<section class="padding-tb">
    <div class="container">

        <div class="section-header text-center">
            <span class="subtitle">STUDENT TESTIMONIAL</span>
            <h2 class="title">Share Your Experience With GlobalPath</h2>

            <p>
                Your journey can inspire future students around the world.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card shadow border-0 rounded-4">
                    <div class="card-body p-5">

                        <form method="POST"
                              action="{{ route('visitor-feedback.store') }}"
                              enctype="multipart/form-data">

                            @csrf

                            <div class="row">

                                <div class="col-md-6 mb-4">
                                    <label>Your Name</label>

                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           placeholder="Enter your name">
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label>Country</label>

                                    <input type="text"
                                           name="country"
                                           class="form-control"
                                           placeholder="Example: Nigeria">
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label>University</label>

                                    <input type="text"
                                           name="university"
                                           class="form-control"
                                           placeholder="Your university">
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label>Course</label>

                                    <input type="text"
                                           name="course"
                                           class="form-control"
                                           placeholder="Your course">
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label>Your Photo</label>

                                    <input type="file"
                                           name="image"
                                           class="form-control">
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label>Your Review</label>

                                    <textarea name="message"
                                              rows="6"
                                              class="form-control"
                                              placeholder="Tell future students about your experience"></textarea>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label>Rating</label>

                                    <select name="rating" class="form-control">
                                        <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                                        <option value="4">⭐⭐⭐⭐ Very Good</option>
                                        <option value="3">⭐⭐⭐ Good</option>
                                        <option value="2">⭐⭐ Fair</option>
                                        <option value="1">⭐ Poor</option>
                                    </select>
                                </div>

                                <div class="col-md-12 text-center">
                                    <button class="lab-btn">
                                        <span>Submit Feedback</span>
                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
