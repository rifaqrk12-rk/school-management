@extends('dashboard.admin-layout')

@section('content')
<h2 class="section-title">Welcome to School Dashboard</h2>

<div class="row g-4">
    <!-- Students Card -->
    <div class="col-md-4">
        <div class="card dashboard-card card-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Students</h6>
                        <h2 class="card-title mb-0">{{ $totalstudent }}</h2>
                        <small class="text-success"><i class="fas fa-arrow-up"></i> +12%</small>
                    </div>
                    <div class="icon-shape">
                        <i class="fas fa-user-graduate fa-2x"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-primary" style="width:{{$percentage}}"></div>
                    </div>
                    <small class="text-muted">{{ $availibleseats}} Students capacity</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Teachers Card -->
    <div class="col-md-4">
        <div class="card dashboard-card card-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Teachers</h6>
                        @if ($totalteacher)
                        <h2 class="card-title mb-0">{{ $totalteacher }}</h2>
                        @endif
                        <small class="text-success"><i class="fas fa-arrow-up"></i> +3</small>
                    </div>
                    <div class="icon-shape">
                        <i class="fas fa-chalkboard-teacher fa-2x"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="badge bg-success me-2">Full Time: 42</span>
                    <span class="badge bg-warning">Part Time: 6</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Classes Card -->
    <div class="col-md-4">
        <div class="card dashboard-card card-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Classes</h6>
                        <h2 class="card-title mb-0">{{ $totalclass }}</h2>
                        <small class="text-primary">Nursery - 10th</small>
                    </div>
                    <div class="icon-shape">
                        <i class="fas fa-school fa-2x"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between text-muted small">
                        <span>Primary: 5</span>
                        <span>Middle: 4</span>
                        <span>High: 3</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Subjects Card -->
    <div class="col-md-4">
        <div class="card dashboard-card card-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Subjects</h6>
                        <h2 class="card-title mb-0">{{ $totalsubject }}</h2>
                        <small class="text-muted">Core & Elective</small>
                    </div>
                    <div class="icon-shape">
                        <i class="fas fa-book-open fa-2x"></i>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        <style>

        /* Dashboard Cards Styling */
        .dashboard-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        /* Card Colors with Gradients */
        .card-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .card-success {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }

        .card-info {
            background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
            color: white;
        }

        .card-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        /* Icon Shape */
        .icon-shape {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
        }

        .dashboard-card:hover .icon-shape {
            transform: scale(1.1) rotate(5deg);
            background: rgba(255, 255, 255, 0.3);
        }

        /* Card Body */
        .dashboard-card .card-body {
            padding: 1.8rem 1.5rem;
        }

        .dashboard-card .card-subtitle {
            font-size: 0.9rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .dashboard-card .card-title {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 0.2rem !important;
        }

        /* Text Styles */
        .dashboard-card small {
            font-size: 0.8rem;
            opacity: 0.9;
        }

        .dashboard-card .text-success {
            color: rgba(255, 255, 255, 0.9) !important;
            background: rgba(0, 0, 0, 0.1);
            padding: 2px 8px;
            border-radius: 12px;
            display: inline-block;
        }

        /* Progress Bar */
        .dashboard-card .progress {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            margin: 10px 0 5px 0;
        }

        .dashboard-card .progress-bar {
            background: white !important;
            border-radius: 10px;
        }

        /* Badges */
        .dashboard-card .badge {
            background: rgba(255, 255, 255, 0.2) !important;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .dashboard-card .bg-success {
            background: rgba(46, 204, 113, 0.3) !important;
        }

        .dashboard-card .bg-warning {
            background: rgba(241, 196, 15, 0.3) !important;
        }

        /* Small Text in Cards */
        .dashboard-card .text-muted {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        .dashboard-card .text-primary {
            color: white !important;
            opacity: 0.9;
        }

        /* Class Distribution */
        .dashboard-card .d-flex span {
            background: rgba(255, 255, 255, 0.1);
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
        }

        /* Section Title */
        .section-title {
            font-size: 2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 3px solid #667eea;
            display: inline-block;
        }

        /* Row Gap */
        .row.g-4 {
            --bs-gutter-y: 1.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-card .card-title {
                font-size: 2rem;
            }

            .icon-shape {
                width: 50px;
                height: 50px;
            }

            .icon-shape i {
                font-size: 1.5rem !important;
            }

            .section-title {
                font-size: 1.5rem;
            }
        }

        /* Animations */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .dashboard-card:hover .icon-shape {
            animation: pulse 1s infinite;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
    </style>

    <!-- Font Awesome (add in head if not already) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    </style>


</div>
@endsection