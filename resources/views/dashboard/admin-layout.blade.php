<!DOCTYPE html>
<html lang="en">

<head>
    <title>School Dashboard</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @livewireStyles
    <style>
        /* Sidebar premium styling */
        .sidebar {
            height: 100vh;
            width: 260px;
            position: fixed;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-y: auto;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            z-index: 1000;
        }

        /* Sidebar header */
        .sidebar-header {
            padding: 1.5rem 1rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 1rem;
        }

        .sidebar-header h3 {
            margin: 0;
            font-weight: 600;
            font-size: 1.5rem;
            letter-spacing: 1px;
        }

        .sidebar-header h3 i {
            margin-right: 10px;
            color: #ffd700;
        }

        .sidebar-header p {
            margin: 5px 0 0;
            font-size: 0.85rem;
            opacity: 0.8;
        }

        /* Main links */
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            font-size: 15px;
            transition: all 0.3s;
            border-left: 4px solid transparent;
            margin: 4px 0;
        }

        .sidebar a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.15);
            border-left: 4px solid #ffd700;
            transform: translateX(5px);
        }

        /* Accordion toggle */
        .accordion-toggle {
            position: relative;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .accordion-toggle::after {
            content: "\f107";
            font-family: "bootstrap-icons";
            font-size: 1rem;
            transition: transform 0.3s;
        }

        .accordion-toggle.active::after {
            transform: rotate(180deg);
        }

        /* Accordion menu */
        .accordion-menu {
            display: none;
            background: rgba(0, 0, 0, 0.2);
            margin: 2px 0 8px 0;
            border-radius: 8px;
            overflow: hidden;
        }

        .accordion-menu a {
            padding: 0.6rem 1.5rem 0.6rem 3rem;
            font-size: 14px;
            background: transparent;
            border-left: 4px solid transparent;
        }

        .accordion-menu a i {
            margin-right: 8px;
            font-size: 12px;
        }

        .accordion-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
            border-left: 4px solid #ffd700;
        }

        /* Logout special */
        .sidebar a:last-child {
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 15px;
        }

        .sidebar a:last-child:hover {
            background: rgba(220, 53, 69, 0.3);
            border-left: 4px solid #dc3545;
        }

        /* Content area */
        .content {
            margin-left: 267px;
            padding: 2rem;
            background: #f8f9fa;
            min-height: 100vh;
        }

        /* Scrollbar styling */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="bi bi-mortarboard-fill"></i>School MS</h3>
            <p>Management System</p>
        </div>
         <a href="{{ route('admin-dashb') }}"><i class="bi bi-book-fill"></i> Dashboard</a>
        <a href="classes"><i class="bi bi-book-fill"></i> Classes</a>
        <a href="teacher"><i class="bi bi-person-badge-fill"></i> Teachers</a>
        <a href="subject"><i class="bi bi-journal-bookmark-fill"></i> Subjects</a>

        <!-- Assignment Accordion -->
        <a href="#" class="accordion-toggle" onclick="toggleAccordion(event)">
            <span><i class="bi bi-pencil-square"></i> Assignment</span>
        </a>
        <div class="accordion-menu">
            <a href="assign"><i class="bi bi-plus-circle"></i> Assign Subjects & Teachers</a>
            <a href="view-Assign"><i class="bi bi-eye-fill"></i> View Assignments</a>
        </div>

        <!-- Timetable Accordion -->
        <a href="#" class="accordion-toggle" onclick="toggleAccordion(event)">
            <span><i class="bi bi-calendar-week-fill"></i> Timetable</span>
        </a>
        <div class="accordion-menu">
            <a href="days"><i class="bi bi-sun-fill"></i> Days</a>
            <a href="periods"><i class="bi bi-clock-fill"></i> Periods</a>
            <a href="generate"><i class="bi bi-gear-fill"></i> Generate</a>
            <a href="view-timetable"><i class="bi bi-table"></i> View Timetable</a>
        </div>

        <!-- Students Accordion -->
        <a href="#" class="accordion-toggle" onclick="toggleAccordion(event)">
            <span><i class="bi bi-people-fill"></i> Students</span>
        </a>
        <div class="accordion-menu">
            <a href="add-students"><i class="bi bi-person-plus-fill"></i> Add Students</a>
            <a href="view-students"><i class="bi bi-list-ul"></i> View Students</a>
        </div>
        <a href="logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        @yield('content')
    </div>

    @livewireScripts

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Modal events (tumhara bilkul same code)
        Livewire.on('Openmodal', () => {
            let modal = document.getElementById('modalshow');
            var msg = new bootstrap.Modal(modal);
            msg.show();
        });

        Livewire.on('closemodal', () => {
            let modal = document.getElementById('modalshow');
            var msg = bootstrap.Modal.getInstance(modal);
            if (msg) {
                msg.hide();
            }
        });

        Livewire.on('openteacher', () => {
            let modal = document.getElementById('modalteacher');
            var msg = new bootstrap.Modal(modal);
            msg.show();
        });

        Livewire.on('closeteacher', () => {
            let modal = document.getElementById('modalteacher');
            var msg = bootstrap.Modal.getInstance(modal);
            if (msg) {
                msg.hide();
            }
        });

        Livewire.on('opensubject', () => {
            let modal = document.getElementById('modalsubject');
            var msg = new bootstrap.Modal(modal);
            msg.show();
        });

        Livewire.on('closesubject', () => {
            let modal = document.getElementById('modalsubject');
            var msg = bootstrap.Modal.getInstance(modal);
            if (msg) {
                msg.hide();
            }
        });

        Livewire.on('assignmodal', () => {
            let modal = document.getElementById('assignshow');
            var msg = new bootstrap.Modal(modal);
            msg.show();
        });

        Livewire.on('closeassign', () => {
            let modal = document.getElementById('assignshow');
            var msg = bootstrap.Modal.getInstance(modal);
            if (msg) {
                msg.hide();
            }
        });

        Livewire.on('openday', () => {
            let modal = document.getElementById('addday');
            var msg = new bootstrap.Modal(modal);
            msg.show();
        });

        Livewire.on('closeday', () => {
            let modal = document.getElementById('addday');
            var msg = bootstrap.Modal.getInstance(modal);
            if (msg) {
                msg.hide();
            }
        });

        Livewire.on('openperiod', () => {
            let modal = document.getElementById('addperiod');
            var msg = new bootstrap.Modal(modal);
            msg.show();
        });

        Livewire.on('closeperiod', () => {
            let modal = document.getElementById('addperiod');
            var msg = bootstrap.Modal.getInstance(modal);
            if (msg) {
                msg.hide();
            }
        });

        Livewire.on('opentimetable', () => {
            let modal = document.getElementById('timetable');
            var msg = new bootstrap.Modal(modal);
            msg.show();
        });

        Livewire.on('closetimetable', () => {
            let modal = document.getElementById('timetable');
            var msg = bootstrap.Modal.getInstance(modal);
            if (msg) {
                msg.hide();
            }
        });

        Livewire.on('viewtimetable', () => {
            let modal = document.getElementById('showtimetable');
            var msg = new bootstrap.Modal(modal);
            msg.show();
        });

        Livewire.on('modalassignsubject', () => {
            let modal = document.getElementById('modalassing');
            var msg = new bootstrap.Modal(modal);
            msg.show();
        });

        Livewire.on('Openstudent', () => {
            let modal = document.getElementById('studentopen');
            var msg = new bootstrap.Modal(modal);
            msg.show();
        });

        Livewire.on('closestudent', () => {
            let modal = document.getElementById('studentopen');
            var msg = bootstrap.Modal.getInstance(modal);
            if (msg) {
                msg.hide();
            }
        });

        function printTimetable() {
            window.print();
        }

        // ✅ Improved accordion function (tumhara code improved)
        function toggleAccordion(event) {
            event.preventDefault();
            const toggle = event.currentTarget;
            const menu = toggle.nextElementSibling;
            
            // Toggle active class
            toggle.classList.toggle('active');
            
            // Toggle menu visibility
            if (menu.style.display === 'block') {
                menu.style.display = 'none';
            } else {
                menu.style.display = 'block';
            }
        }
    </script>

</body>

</html>