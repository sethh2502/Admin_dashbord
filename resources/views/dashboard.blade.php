<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Midterm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #f8f9fc;
            font-size: 14px;
        }

        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid #eee;
            flex-shrink: 0;
        }

        .brand {
            background: #2f6bef;
            color: #fff;
            border-radius: 6px;
            padding: 8px;
            text-align: center;
            font-weight: 700;
        }

        .sidebar .nav-link {
            color: #6b7080;
            border-radius: 8px;
            padding: 11px 12px;
            font-weight: 500;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background: #eeecfb;
            color: #5549c4;
        }

        .btn-purple {
            background: #5b50c6;
            color: #fff;
        }

        .btn-purple:hover {
            background: #4a40ad;
            color: #fff;
        }

        .topline {
            border-bottom: 2px dashed #3b2fa8;
        }

        .banner {
            background: linear-gradient(90deg, #5b50c6, #8276e0);
            color: #fff;
            border-radius: 12px;
        }

        .card {
            border: 0;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .04);
        }

        .icon-box {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: grid;
            place-items: center;
        }

        .table thead th {
            background: #d3e2fb;
        }
    </style>
</head>

<body>
    <div class="d-flex flex-column flex-md-row">

        <aside class="sidebar d-flex flex-column p-3">
            <div class="brand mb-2">Staff Management System</div>
            <nav class="nav flex-column gap-1">
                <a class="nav-link active" href="{{ route('dashboard') }}"><i class="bi bi-columns-gap me-2"></i>Dashboard</a>
                <a class="nav-link" href="{{ url('/manage-staff') }}"><i class="bi bi-person-vcard me-2"></i>Manage Staff</a>
                <a class="nav-link" href="{{ url('/departments') }}"><i class="bi bi-diagram-3 me-2"></i>Departments</a>
                <a class="nav-link" href="{{ url('/salary') }}"><i class="bi bi-cash-coin me-2"></i>Salary</a>
                <a class="nav-link" href="{{ url('/leave-request') }}"><i class="bi bi-pencil-square me-2"></i>Leave Request</a>
                <a class="nav-link" href="{{ url('/attendance') }}"><i class="bi bi-calendar-check me-2"></i>Attendance</a>
                <a class="nav-link" href="{{ url('/reports') }}"><i class="bi bi-bar-chart me-2"></i>Reports</a>
                <a class="nav-link" href="{{ url('/profile') }}"><i class="bi bi-person-lines-fill me-2"></i>Profile</a>
            </nav>
            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                <div><strong>Admin User</strong><br><small class="text-muted">Administrator</small></div>
                <i class="bi bi-three-dots"></i>
            </div>
        </aside>

        <main class="flex-grow-1 p-4" style="min-width:0">
            <header class="d-flex justify-content-between align-items-center pb-3 mb-3 topline">
                <h5 class="fw-bold mb-0">Staff dashboard</h5>
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-calendar3"></i>
                    <i class="bi bi-bell"></i>
                    <a href="{{ url('/logout') }}" class="btn btn-purple btn-sm px-3">Logout</a>
                </div>
            </header>

            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="banner p-4 mb-3 shadow-sm">
                <h5 class="fw-bold mb-0">{{ $greeting }}, Admin!</h5>
            </div>

            <div class="row g-3 mb-4">
                @foreach ([
                ['Total staff', $total, 'people', 'primary'],
                ['Active staff', $active, 'person-check', 'success'],
                ['Inactive', $inactive, 'diagram-3', 'warning'],
                ['On leave', $onLeave, 'calendar2-minus', 'info'],
                ] as [$label, $count, $icon, $color])
                <div class="col-sm-6 col-xl-3">
                    <div class="card p-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">{{ $label }}</span>
                            <span class="icon-box bg-{{ $color }}-subtle text-{{ $color }}"><i class="bi bi-{{ $icon }}"></i></span>
                        </div>
                        <h4 class="fw-bold mb-0">{{ $count }}</h4>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold mb-0">Staff Management</h6>
                    <small class="text-muted">View and manage your organization's employees.</small>
                </div>
                <button class="btn btn-purple btn-sm" data-bs-toggle="modal" data-bs-target="#addStaff">
                    <i class="bi bi-plus-lg me-1"></i>Add staff member
                </button>
            </div>

            <form method="GET" action="{{ route('dashboard') }}" class="card p-2 mb-3">
                <div class="row g-2">
                    <div class="col-lg">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, email or staff ID...">
                        </div>
                    </div>
                    <div class="col-lg-auto">
                        <select name="department" class="form-select">
                            <option value="">All departments</option>
                            @foreach ($departments as $d)
                            <option @selected(request('department')===$d)>{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-auto">
                        <select name="status" class="form-select">
                            <option value="">All statuses</option>
                            @foreach ($statuses as $s)
                            <option @selected(request('status')===$s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-auto"><button class="btn btn-outline-secondary w-100">Search</button></div>
                </div>
            </form>

            <div class="card">
                <div class="card-header bg-white">
                    <h6 class="mb-0">Staff Information</h6>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Full Name</th>
                                <th>Staff ID</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Department</th>
                                <th>Position</th>
                                <th>Join Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row['name'] }}</td>
                                <td>{{ $row['staff_id'] }}</td>
                                <td>{{ $row['email'] }}</td>
                                <td>{{ $row['phone'] }}</td>
                                <td>{{ $row['department'] }}</td>
                                <td>{{ $row['position'] }}</td>
                                <td>{{ $row['join_date'] }}</td>
                                <td>{{ $row['status'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">No staff found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <footer class="d-flex justify-content-between text-muted small mt-4">
                <span>Staff Management System</span><span>Laravel Midterm</span>
            </footer>
        </main>
    </div>

    <div class="modal fade" id="addStaff" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('staff.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Add staff member</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif
                    <div class="row g-3">
                        @foreach (['name' => ['Full name:', 'text'], 'staff_id' => ['ID:', 'text'], 'email' => ['Email:', 'email'], 'phone' => ['Phone:', 'text']] as $field => [$label, $type])
                        <div class="col-sm-6">
                            <label class="form-label">{{ $label }}</label>
                            <input type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" class="form-control" required>
                        </div>
                        @endforeach
                        <div class="col-sm-6">
                            <label class="form-label">Department:</label>
                            <select name="department" class="form-select" required>
                                <option value="">Choose department</option>
                                @foreach ($departments as $d)
                                <option @selected(old('department')===$d)>{{ $d }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Position:</label>
                            <select name="position" class="form-select" required>
                                <option value="">Choose Position</option>
                                @foreach ($positions as $p)
                                <option @selected(old('position')===$p)>{{ $p }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Start date</label>
                            <input type="date" name="join_date" value="{{ old('join_date') }}" class="form-control" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                @foreach ($statuses as $s)
                                <option @selected(old('status', 'Active' )===$s)>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-purple"><i class="bi bi-check-lg me-1"></i>Save</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @if ($errors->any())
    <script>
        new bootstrap.Modal('#addStaff').show();
    </script>
    @endif
</body>

</html>