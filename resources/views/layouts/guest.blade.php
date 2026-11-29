<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HappyTime Cloud SaaS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            background: radial-gradient(1200px 600px at 10% -10%, #d8b4fe 0%, transparent 50%),
                        radial-gradient(900px 500px at 110% 10%, #a78bfa 0%, transparent 45%),
                        #f3eefc;
            color: #2b2440;
        }
        .auth-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }
        .auth-card {
            width: 100%;
            max-width: @yield('card_width', '460px');
            background: #fff;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 20px 50px rgba(90, 60, 140, .12);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 1.25rem;
            margin-bottom: 8px;
        }
        .brand .mark {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, #a78bfa, #7c3aed);
            color: #fff; display: flex; align-items: center; justify-content: center;
        }
        .saas-badge {
            font-size: .68rem;
            font-weight: 700;
            background: #f3eefc;
            color: #7c3aed;
            padding: 3px 9px;
            border-radius: 999px;
            letter-spacing: .04em;
        }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 10px 14px;
            border-color: #eee7f8;
            background: #fbf9ff;
        }
        .form-control:focus, .form-select:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, .14);
            background: #fff;
        }
        .btn-auth {
            width: 100%;
            background: linear-gradient(90deg, #8b5cf6, #7c3aed);
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 12px;
            font-weight: 700;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .btn-auth:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(124, 58, 237, .28);
            color: #fff;
        }
        .auth-mode-switch {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            background: #f6f2fc;
            padding: 5px;
            border-radius: 14px;
            margin-bottom: 20px;
        }
        .auth-mode-switch a {
            text-align: center;
            padding: 8px 10px;
            border-radius: 10px;
            font-size: .82rem;
            font-weight: 700;
            color: #6b647c;
            text-decoration: none;
            transition: .15s;
        }
        .auth-mode-switch a.active {
            background: #fff;
            color: #7c3aed;
            box-shadow: 0 4px 12px rgba(90, 60, 140, .08);
        }
        .muted { color: #8b8499; }
        a { color: #7c3aed; font-weight: 600; text-decoration: none; }
    </style>
    @yield('styles')
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        @yield('content')
    </div>
</div>
</body>
</html>
