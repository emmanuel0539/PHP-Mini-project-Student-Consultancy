@extends('admin.layouts.master')

@section('content')

<style>
    .gl-dashboard-hero {
        background: linear-gradient(135deg, #002147 0%, #123f75 55%, #729a44 100%);
        border-radius: 22px;
        padding: 32px;
        color: #fff;
        margin-bottom: 28px;
        box-shadow: 0 18px 45px rgba(0, 33, 71, 0.25);
    }

    .gl-dashboard-hero h2 {
        color: #fff;
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .gl-dashboard-hero p {
        max-width: 760px;
        opacity: .92;
        font-size: 15px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .gl-stat-card {
        background: #fff;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 12px 35px rgba(0,0,0,.06);
        border: 1px solid #eef0f5;
        height: 100%;
        transition: .3s;
    }

    .gl-stat-card:hover {
        transform: translateY(-5px);
    }

    .gl-stat-card .icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: #eef5ff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #002147;
        font-size: 22px;
        margin-bottom: 18px;
    }

    .gl-stat-card h5 {
        color: #667085;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .gl-stat-card h3 {
        color: #002147;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 0;
    }

    .gl-panel {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 12px 35px rgba(0,0,0,.06);
        border: 1px solid #eef0f5;
        height: 100%;
    }

    .gl-panel h4 {
        color: #002147;
        font-weight: 800;
        margin-bottom: 16px;
    }

    .gl-quick-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8fbff;
        border: 1px solid #eef0f5;
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 12px;
        color: #002147;
        font-weight: 700;
        transition: .3s;
    }

    .gl-quick-link:hover {
        background: #002147;
        color: #fff;
        transform: translateX(5px);
    }

    .gl-note {
        background: #fff8e6;
        border-left: 5px solid #fbc518;
        border-radius: 16px;
        padding: 20px;
        color: #5f4b00;
    }
</style>

<div class="gl-dashboard-hero">
    <h2>Welcome Back, {{ $login_user->firstname ?? 'Admin' }} 👋</h2>
    <p>
        Manage GlobalPath students, agents, scholarships, homepage content, system settings,
        and website updates from one clean admin workspace.
    </p>
</div>

<div class="row mb-4">



    <div class="col-lg-3 col-md-6 mb-3">
    <div class="gl-stat-card">
        <div class="icon">
            <i class="fa fa-envelope"></i>
        </div>

        <h5>Subscribers</h5>

        <h3>{{ $total_subscribers }}</h3>
    </div>
    </div>


    <div class="col-lg-3 col-md-6 mb-3">
        <div class="gl-stat-card">
            <div class="icon"><i class="fa fa-users"></i></div>
            <h5>Students</h5>
            <h3>{{ $total_students }}</h3>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="gl-stat-card">
            <div class="icon"><i class="fa fa-user"></i></div>
            <h5>Agents</h5>
            <h3>{{ $total_agents }}</h3>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="gl-stat-card">
            <div class="icon"><i class="fa fa-graduation-cap"></i></div>
            <h5>Scholarships</h5>
            <h3>{{ $total_scholarships }}</h3>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="gl-stat-card">
            <div class="icon"><i class="fa fa-image"></i></div>
            <h5>Homepage Sliders</h5>
            <h3>{{ $total_sliders }}</h3>
        </div>
    </div>
</div>


<div class="row mb-4">

    <div class="col-lg-4 mb-4">
    <div class="gl-panel">
        <h4>System Overview</h4>


        <div class="d-flex justify-content-between mt-3">
            <span>Email Subscribers</span>
            <strong style="color:#ff7a00;">
                {{ $total_subscribers }}
            </strong>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <span>Total Students</span>
            <strong class="text-primary">{{ $total_students }}</strong>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <span>Total Agents</span>
            <strong class="text-success">{{ $total_agents }}</strong>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <span>Scholarships Posted</span>
            <strong class="text-warning">{{ $total_scholarships }}</strong>
        </div>

        <div class="d-flex justify-content-between">
            <span>Homepage Sliders</span>
            <strong class="text-danger">{{ $total_sliders }}</strong>
        </div>
    </div>
</div>


    <div class="col-lg-4 mb-4">
        <div class="gl-panel">
            <h4>Recent Activities</h4>

            <div class="mb-3">
                <strong>✔ New student registration</strong>
                <p class="text-muted mb-0">Student application was submitted recently.</p>
            </div>

            <div class="mb-3">
                <strong>✔ Homepage updated</strong>
                <p class="text-muted mb-0">Homepage sliders were modified.</p>
            </div>

            <div>
                <strong>✔ Scholarship section edited</strong>
                <p class="text-muted mb-0">Latest scholarship content updated.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
    <div class="gl-panel">
        <h4>Study Destinations</h4>

        @if(isset($dashboard_destinations) && count($dashboard_destinations) > 0)
            @foreach($dashboard_destinations as $destination)
                <div class="mb-2">
                    🌍 {{ $destination->title }}
                </div>
            @endforeach
        @else
            <p class="text-muted mb-0">No study destinations uploaded yet.</p>
        @endif
    </div>
</div>

</div>



<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="gl-panel">
            <h4>Quick Actions</h4>

            <a href="{{ admin_url('students') }}" class="gl-quick-link">
                <span><i class="fa fa-users mr-2"></i> Manage Students</span>
                <i class="fa fa-arrow-right"></i>
            </a>

            <a href="{{ admin_url('agent') }}" class="gl-quick-link">
                <span><i class="fa fa-user mr-2"></i> Manage Agents</span>
                <i class="fa fa-arrow-right"></i>
            </a>

            <a href="{{ admin_url('setting/scholarship') }}" class="gl-quick-link">
                <span><i class="fa fa-graduation-cap mr-2"></i> Manage Scholarships</span>
                <i class="fa fa-arrow-right"></i>
            </a>

            <a href="{{ route('home-sliders.index') }}" class="gl-quick-link">
                <span><i class="fa fa-image mr-2"></i> Manage Homepage Sliders</span>
                <i class="fa fa-arrow-right"></i>
            </a>
        </div>
    </div>

<div class="row">

    <div class="col-lg-8 mb-4">
        <div class="gl-panel">
            <h4>Platform Management Tips</h4>

            <ul class="mb-0" style="line-height: 2;">
                <li>Always compress large images before uploading.</li>
                <li>Use high-quality scholarship flyers for better conversion.</li>
                <li>Regularly update scholarship deadlines.</li>
                <li>Verify student information before approval.</li>
                <li>Keep homepage sliders professional and mobile-friendly.</li>
                <li>Test website changes locally before editing live server.</li>
            </ul>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="gl-panel">
            <h4>GlobalPath Status</h4>

            <div class="text-center mt-4">
                <h1 style="font-size: 50px;">🚀</h1>

                <h5 class="mt-3 text-success">
                    System Running Smoothly
                </h5>

                <p class="text-muted">
                    Admin panel and homepage systems are active.
                </p>
            </div>
        </div>
    </div>

</div>


    <div class="col-lg-5 mb-4">
        <div class="gl-panel">
            <h4>Admin Reminder</h4>

            <div class="gl-note">
                <strong>Important:</strong>
                After updating homepage content, sliders, images, or settings, refresh the website and clear cache if changes do not appear immediately.
            </div>

            <hr>

            <p class="text-muted mb-0">
                Keep student data accurate, upload clear images, and avoid editing live pages without testing locally first.
            </p>
        </div>
    </div>
</div>

@endsection
