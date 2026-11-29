@extends('admin.layouts.master')

@section('content')

<div class="page-header d-xl-flex d-block">
    <div class="page-leftheader">
        <h4 class="page-title">Visitor Feedback</h4>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-body table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead>
                <tr>
                    <th width="60">#</th>
                    <th width="100">Photo</th>
                    <th>Name</th>
                    <th>Country</th>
                    <th>University</th>
                    <th>Course</th>
                    <th>Rating</th>
                    <th>Message</th>
                    <th width="100">Status</th>
                    <th width="250">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($feedbacks as $key => $feedback)

                    <tr>

                        <td>{{ $key + 1 }}</td>

                        <td>
                            <img src="{{ $feedback->image_path }}"
                                 width="70"
                                 height="70"
                                 style="object-fit: cover; border-radius: 50%;">
                        </td>

                        <td>{{ $feedback->name }}</td>

                        <td>{{ $feedback->country }}</td>

                        <td>{{ $feedback->university }}</td>

                        <td>{{ $feedback->course }}</td>

                        <td>
                            @for($i = 1; $i <= $feedback->rating; $i++)
                                ⭐
                            @endfor
                        </td>

                        <td style="max-width:300px;">
                            {{ $feedback->message }}
                        </td>

                        <td>
                            @if($feedback->status == 1)
                                <span class="badge bg-success">
                                    Approved
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>
                            @endif
                        </td>

                        <td>

                            @if($feedback->status == 0)

                                <form action="{{ route('visitor-feedback.approve', $feedback->id) }}"
                                      method="POST"
                                      style="display:inline-block;">
                                    @csrf

                                    <button class="btn btn-success btn-sm">
                                        Approve
                                    </button>
                                </form>

                            @else

                                <form action="{{ route('visitor-feedback.reject', $feedback->id) }}"
                                      method="POST"
                                      style="display:inline-block;">
                                    @csrf

                                    <button class="btn btn-warning btn-sm">
                                        Move To Pending
                                    </button>
                                </form>

                            @endif

                            <form action="{{ route('visitor-feedback.destroy', $feedback->id) }}"
                                  method="POST"
                                  style="display:inline-block;"
                                  onsubmit="return confirm('Delete this feedback?')">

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
                        <td colspan="10" class="text-center">
                            No visitor feedback yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection
