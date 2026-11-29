@extends('admin.layouts.master')

@section('content')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h4>Edit Home Slider</h4>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('home-sliders.update', $slider->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label>Current Image</label><br>
                    <img src="{{ $slider->image_path }}"
                         width="180"
                         class="img-fluid rounded mb-2">
                </div>

                <div class="mb-3">
                    <label>Change Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Subtitle</label>
                    <input type="text"
                           name="subtitle"
                           value="{{ $slider->subtitle }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Heading</label>
                    <input type="text"
                           name="heading"
                           value="{{ $slider->heading }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Paragraph 1</label>
                    <textarea name="para1"
                              class="form-control"
                              rows="4">{{ $slider->para1 }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Paragraph 2</label>
                    <textarea name="para2"
                              class="form-control"
                              rows="4">{{ $slider->para2 }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Button Text</label>
                    <input type="text"
                           name="button_text"
                           value="{{ $slider->button_text }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Button Link</label>
                    <input type="text"
                           name="button_link"
                           value="{{ $slider->button_link }}"
                           class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Slider
                </button>

                <a href="{{ route('home-sliders.index') }}" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
