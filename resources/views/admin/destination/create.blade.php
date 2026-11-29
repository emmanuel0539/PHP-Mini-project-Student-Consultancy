@extends('admin.layouts.master')

@section('content')

<div class="page-header d-xl-flex d-block">
    <div class="page-leftheader">
        <h4 class="page-title">Add Destination</h4>
    </div>
</div>

<div class="card">
    <div class="card-body">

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

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

        <form action="{{ route('destinations.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-4">
                    <label>Destination Title</label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           placeholder="Example: Study In Canada">
                </div>

                <div class="col-md-6 mb-4">
                    <label>Status</label>

                    <select name="status" class="form-control">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="col-md-12 mb-4">
                    <label>Description</label>

                    <textarea name="description"
                              class="form-control"
                              rows="5"
                              placeholder="Write short description"></textarea>
                </div>

                <div class="col-md-12 mb-4">
                    <label>Destination Image</label>

                    <input type="file"
                           name="image"
                           class="form-control">
                </div>

                <div class="col-md-12">
                    <button class="btn btn-primary">
                        Save Destination
                    </button>
                </div>

            </div>

        </form>

    </div>
</div>

@endsection
