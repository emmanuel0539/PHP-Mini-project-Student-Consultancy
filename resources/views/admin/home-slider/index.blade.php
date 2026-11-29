@extends('admin.layouts.master')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Home Sliders</h4>

            <a href="{{ route('home-sliders.create') }}"
               class="btn btn-primary">
                Add Slider
            </a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Heading</th>
                            <th>Subtitle</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($sliders as $slider)

                            <tr>

                                <td width="150">
                                    <img src="{{ $slider->image_path }}"
                                         width="120"
                                         class="img-fluid rounded">
                                </td>

                                <td>
                                    {{ $slider->heading }}
                                </td>

                                <td>
                                    {{ $slider->subtitle }}
                                </td>

                                <td width="120">

                                    <form action="{{ route('home-sliders.destroy', $slider->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <a href="{{ route('home-sliders.edit', $slider->id) }}"
                                            class="btn btn-primary btn-sm">
                                                    Edit
                                                        </a>
                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this slider?')">

                                            Delete

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center">
                                    No sliders found
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
