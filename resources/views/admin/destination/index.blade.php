@extends('admin.layouts.master')

@section('content')

<div class="page-header d-xl-flex d-block">
    <div class="page-leftheader">
        <h4 class="page-title">Study Destinations</h4>
    </div>

    <div class="page-rightheader ml-md-auto">
        <a href="{{ route('destinations.create') }}" class="btn btn-primary">
            Add Destination
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-body table-responsive">

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th width="70">No</th>
                    <th width="140">Image</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th width="100">Status</th>
                    <th width="180">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($destinations as $key => $destination)
                    <tr>
                        <td>{{ $key + 1 }}</td>

                        <td>
                            @if($destination->image)
                                <img src="{{ $destination->image_path }}"
                                     width="100"
                                     style="border-radius: 10px;">
                            @endif
                        </td>

                        <td>{{ $destination->title }}</td>

                        <td>{{ $destination->description }}</td>

                        <td>
                            @if($destination->status == 1)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('destinations.edit', $destination->id) }}"
                               class="btn btn-primary btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('destinations.destroy', $destination->id) }}"
                                  method="POST"
                                  style="display:inline-block;"
                                  onsubmit="return confirm('Delete this destination?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            No destinations added yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
