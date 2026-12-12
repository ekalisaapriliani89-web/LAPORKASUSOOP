<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Lapor Kasus Sekolah' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --crimson: #5c0606;
            --crimson-dark: #3f0404;
            --crimson-light: #f8ecec;
            --gold: #d4af37;
            --bg-body: #f4f6f9;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: #1e293b;
        }
        .bg-crimson { background-color: var(--crimson) !important; }
        .text-crimson { color: var(--crimson) !important; }
        .btn-crimson {
            background: linear-gradient(135deg, var(--crimson), #7a0909);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.25s ease;
        }
        .btn-crimson:hover {
            background: linear-gradient(135deg, var(--crimson-dark), var(--crimson));
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(92, 6, 6, 0.25);
        }
        .card-premium {
            border: none;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.05);
        }
        .sidebar-premium {
            width: 265px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--crimson) 0%, #2d0202 100%);
            color: #fff;
        }
        .sidebar-premium .nav-link {
            color: rgba(255,255,255,0.78);
            border-radius: 12px;
            padding: 11px 16px;
            margin-bottom: 4px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .sidebar-premium .nav-link:hover, .sidebar-premium .nav-link.active {
            background: rgba(255,255,255,0.14);
            color: #fff;
            font-weight: 600;
        }
        .table thead th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 2px solid #e2e8f0;
        }
    </style>
</head>
<body>