@extends('admin.layouts.master')

@section('content')

<style>
    .gl-table-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }

    .gl-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .gl-table-title h4 {
        margin: 0;
        font-weight: 700;
        color: #1f2937;
    }

    .gl-table-title p {
        margin: 5px 0 0;
        color: #6b7280;
        font-size: 14px;
    }

    .gl-create-btn {
        border-radius: 10px;
        padding: 10px 18px;
        font-weight: 600;
        box-shadow: 0 5px 15px rgba(0,123,255,0.25);
    }

    .table-responsive {
        border-radius: 14px;
        overflow: hidden;
    }

    #student-datatable {
        width: 100% !important;
        border-collapse: separate !important;
        border-spacing: 0;
        margin-bottom: 0;
    }

    #student-datatable thead th {
        background: #f8fafc;
        color: #374151;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-bottom: 1px solid #e5e7eb !important;
        padding: 14px 12px;
        white-space: nowrap;
    }

    #student-datatable tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        color: #374151;
        border-color: #eef2f7 !important;
        font-size: 14px;
    }

    #student-datatable tbody tr {
        transition: 0.2s ease;
    }

    #student-datatable tbody tr:hover {
        background: #f9fbff;
    }

    .student-name {
        font-weight: 700;
        color: #111827;
    }

    .student-email {
        color: #6b7280;
        font-size: 13px;
    }

    .referral-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 30px;
        background: #eef6ff;
        color: #2563eb;
        font-weight: 600;
        font-size: 12px;
    }

    .login-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 12px;
    }

    .login-yes {
        background: #ecfdf3;
        color: #15803d;
    }

    .login-no {
        background: #fef2f2;
        color: #dc2626;
    }

    .action-btns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .action-btns .btn {
        border-radius: 8px;
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 600;
    }

    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #d1d5db;
        border-radius: 10px;
        padding: 6px 10px;
        outline: none;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 8px !important;
        margin: 0 2px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #2563eb !important;
        color: #fff !important;
        border: none !important;
    }

    @media (max-width: 768px) {
        .gl-table-header {
            align-items: flex-start;
        }

        .gl-create-btn {
            width: 100%;
            text-align: center;
        }

        #student-datatable thead th,
        #student-datatable tbody td {
            font-size: 12px;
            padding: 10px 8px;
        }
    }

    body.dark-mode .gl-table-card,
    body.dark-mode .card {
        background: #111827;
        color: #e5e7eb;
    }

    body.dark-mode .gl-table-title h4,
    body.dark-mode .student-name {
        color: #f9fafb;
    }

    body.dark-mode .gl-table-title p,
    body.dark-mode .student-email,
    body.dark-mode #student-datatable tbody td {
        color: #d1d5db;
    }

    body.dark-mode #student-datatable thead th {
        background: #1f2937;
        color: #f9fafb;
        border-color: #374151 !important;
    }

    body.dark-mode #student-datatable tbody td {
        border-color: #374151 !important;
    }

    body.dark-mode #student-datatable tbody tr:hover {
        background: #1f2937;
    }

    body.dark-mode .dataTables_wrapper,
    body.dark-mode .dataTables_info,
    body.dark-mode .dataTables_length,
    body.dark-mode .dataTables_filter {
        color: #e5e7eb !important;
    }

    body.dark-mode .dataTables_wrapper .dataTables_filter input,
    body.dark-mode .dataTables_wrapper .dataTables_length select {
        background: #1f2937;
        color: #fff;
        border-color: #374151;
    }
</style>

<div class="page-header d-xl-flex d-block">
    <div class="page-leftheader">
        <h4 class="page-title">Manage Student</h4>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card gl-table-card">
            <div class="card-body">

                <div class="gl-table-header">
                    <div class="gl-table-title">
                        <h4>Students List</h4>
                        <p>Manage registered students, login access, and student records.</p>
                    </div>

                    <a href="{{ admin_url('students/setup') }}" class="btn btn-primary gl-create-btn">
                        + Create Student
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="student-datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Referral Code</th>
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
                                <th>Referral Code</th>
                                <th>Allowed Login?</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
