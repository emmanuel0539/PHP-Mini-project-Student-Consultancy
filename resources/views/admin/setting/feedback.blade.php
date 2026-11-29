@extends('admin.layouts.master')

@section('content')

<style>
    .video-box {
        background: #fff;
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,33,71,0.08);
        border-left: 5px solid #002147;
    }

    .video-box h3 {
        color: #002147;
        font-weight: 800;
        margin-bottom: 25px;
    }

    .video-box .form-label {
        color: #002147 !important;
        font-weight: 700;
    }

    .video-box input.form-control {
        color: #000 !important;
        background: #fff !important;
        border: 1px solid #dbe2ea !important;
    }

    .card {
        border-radius: 22px !important;
        overflow: hidden;
    }
</style>

<div class="page-header d-xl-flex d-block">
    <div class="page-leftheader">
        <h4 class="page-title">Featured Student Videos</h4>
    </div>
</div>

<div class="row">
    <div class="col-xl-12 col-md-12 col-lg-12">
        <div class="card">

            <form class="form" method="post" action="{{ admin_url('setting/commit-feedback') }}" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="feedback_id" value="{{ (isset($feedback->id) && $feedback->id != '') ? encreptIt($feedback->id) : '' }}" />

                <div class="card-body">

                    <div class="video-box">
                        <h3>Featured Student Video 1</h3>

                        <div class="row">
                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Thumbnail</label>
                                    <input type="file"
                                           class="dropify"
                                           name="video1_img"
                                           data-default-file="{{ isset($feedback->video1_img) && $feedback->video1_img != '' ? $feedback->video1_img_path : '' }}"
                                           data-height="180" />
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Video Link</label>
                                    <input type="text"
                                           class="form-control"
                                           name="video1_link"
                                           placeholder="Paste YouTube or video link"
                                           value="{{ isset($feedback->video1_link) ? $feedback->video1_link : '' }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="video-box">
                        <h3>Featured Student Video 2</h3>

                        <div class="row">
                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Thumbnail</label>
                                    <input type="file"
                                           class="dropify"
                                           name="video2_img"
                                           data-default-file="{{ isset($feedback->video2_img) && $feedback->video2_img != '' ? $feedback->video2_img_path : '' }}"
                                           data-height="180" />
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Video Link</label>
                                    <input type="text"
                                           class="form-control"
                                           name="video2_link"
                                           placeholder="Paste YouTube or video link"
                                           value="{{ isset($feedback->video2_link) ? $feedback->video2_link : '' }}">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card-footer text-center">
                    <button type="submit" class="btn btn-primary">
                        Update Featured Videos
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
