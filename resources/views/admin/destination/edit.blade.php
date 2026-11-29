@extends('admin.layouts.master')

@section('content')

<div class="page-header d-xl-flex d-block">
    <div class="page-leftheader">
        <h4 class="page-title">Edit Destination</h4>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>There were errors:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">

        <form action="{{ route('destinations.update', $destination->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                <div class="col-md-12 mb-4">
                    <label>Current Image</label><br>
                    <img src="{{ $destination->image_path }}"
                         width="180"
                         style="border-radius: 12px;">
                </div>

                <div class="col-md-6 mb-4">
                    <label>Destination Title</label>
                    <input type="text"
                           name="title"
                           value="{{ $destination->title }}"
                           class="form-control">
                </div>

                <div class="col-md-6 mb-4">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ $destination->status == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ $destination->status == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-md-12 mb-4">
                    <label>Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="5">{{ $destination->description }}</textarea>
                </div>

                <div class="col-md-12 mb-4">
                    <label>Change Image</label>
                    <input type="file"
                           name="image"
                           class="form-control">
                </div>

                <div class="col-md-12">
                    <button class="btn btn-primary">
                        Update Destination
                    </button>

                    <a href="{{ route('destinations.index') }}" class="btn btn-secondary">
                        Back
                    </a>
                </div>

            </div>

        </form>

    </div>
</div>

@endsection
