@extends('admin.layouts.master')

@section('content')

<style>
    .gl-admin-header {
        background: linear-gradient(135deg, #002147, #729a44);
        border-radius: 18px;
        padding: 28px;
        color: #fff;
        margin-bottom: 25px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }

    .gl-admin-header h4 {
        color: #fff;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .gl-admin-header p {
        margin-bottom: 0;
        opacity: .9;
    }

    .gl-stat-card {
        background: #fff;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.06);
        border: 1px solid #eef0f5;
        height: 100%;
    }

    .gl-stat-card h5 {
        font-size: 15px;
        color: #667085;
        margin-bottom: 10px;
    }

    .gl-stat-card h2 {
        font-size: 32px;
        color: #002147;
        font-weight: 800;
        margin-bottom: 0;
    }

    .gl-table-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.06);
        border: 1px solid #eef0f5;
        overflow: hidden;
    }

    .gl-table-card .card-header {
        background: #fff;
        padding: 22px 25px;
        border-bottom: 1px solid #eef0f5;
    }

    .gl-table-card .card-header h4 {
        margin-bottom: 0;
        color: #002147;
        font-weight: 800;
    }

    .gl-action-btn {
        border-radius: 12px;
        padding: 11px 18px;
        font-weight: 700;
    }
</style>

<div class="gl-admin-header d-xl-flex d-block align-items-center justify-content-between">
    <div>
        <h4>Master Admin</h4>
        <p>Manage platform administrators, permissions, and account access.</p>
    </div>

    <div class="mt-3 mt-xl-0">
        <a href="{{ admin_url('admin/setup') }}" class="btn btn-light gl-action-btn">
            + Create Admin
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="gl-stat-card">
            <h5>Total Admin Users</h5>
            <h2>Manage</h2>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 mb-3">
        <div class="gl-stat-card">
            <h5>Access Control</h5>
            <h2>Secure</h2>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 mb-3">
        <div class="gl-stat-card">
            <h5>Admin Status</h5>
            <h2>Active</h2>
        </div>
    </div>
</div>

<div class="gl-table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Admin Accounts</h4>

        <a href="{{ admin_url('admin/setup') }}" class="btn btn-primary gl-action-btn">
            Add New
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-hover" id="datatables-ajax">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Allowed Login?</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody></tbody>

            <tfoot>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Allowed Login?</th>
                    <th>Action</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@endsection
