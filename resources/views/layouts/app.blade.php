<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top left, rgba(56, 139, 253, 0.18), transparent 25%), linear-gradient(180deg, #f8fbff 0%, #eef5fc 100%);
            min-height: 100vh;
            color: #1f2937;
        }
        .page-header {
            padding: 28px 30px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.88);
            box-shadow: 0 22px 60px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(148, 163, 184, 0.15);
        }
        .metric-card {
            border-radius: 24px;
            min-height: 145px;
        }
        .metric-card .card-body {
            padding: 28px 24px;
        }
        .section-card {
            border-radius: 24px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            border: none;
        }
        .table thead th {
            border-bottom: 2px solid #e2e8f0;
            color: #475569;
            font-weight: 600;
        }
        .table tbody tr:hover {
            background-color: rgba(59, 130, 246, 0.05);
        }
        .badge-soft-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: #b91c1c;
        }
        .badge-soft-success {
            background-color: rgba(34, 197, 94, 0.12);
            color: #166534;
        }
        .form-control {
            border-radius: 14px;
            border: 1px solid #d1d5db;
        }
        .btn-primary {
            border-radius: 14px;
            padding: 12px 20px;
        }
        .btn-outline-primary {
            border-radius: 14px;
        }
        .layout-container {
            padding: 40px 0;
        }
    </style>
</head>
<body>
    <div class="container layout-container">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm rounded-4 mb-5 border border-white">
            <div class="container-fluid px-3">
                <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">Inventory</a>
            </div>
        </nav>

        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
