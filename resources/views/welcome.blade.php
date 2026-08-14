<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Díaz Frontado S.A.</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 420px;
            width: 100%;
            padding: 20px;
        }

        .card-minimal {
            background: white;
            border-radius: 32px;
            padding: 48px 40px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04);
            text-align: center;
        }

        /* Logo - sin cuadro verde */
        .logo {
            margin-bottom: 24px;
        }

        .logo img {
            width: 300px;
            height: 70px;
            object-fit: contain;
        }

        .logo i {
            font-size: 56px;
            color: #1a4a3a;
        }

        h1 {
            font-size: 22px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 32px;
        }

        .btn-login {
            background: #1a4a3a;
            color: white;
            border: none;
            border-radius: 60px;
            padding: 14px 24px;
            font-weight: 500;
            font-size: 15px;
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-login:hover {
            background: #0f3327;
            transform: translateY(-2px);
            color: white;
        }

        .divider {
            margin: 28px 0;
            height: 1px;
            background: #e2e8f0;
        }

        .badge-interno {
            font-size: 12px;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .badge-interno i {
            font-size: 10px;
            color: #1a4a3a;
        }

        .footer {
            text-align: center;
            margin-top: 24px;
            font-size: 11px;
            color: #94a3b8;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-minimal {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card-minimal">
            <!-- Logo - sin cuadro verde -->
            <div class="logo">
                <img src="{{ asset('img/logo_df.jpg') }}" alt="Díaz Frontado" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-conveyor-belt\'></i>'">
            </div>

            <h1>Díaz Frontado S.A.</h1>
            <p class="subtitle">Sistema de Gestión de Inventario</p>

            <a href="{{ route('login') }}" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
            </a>

            <div class="divider"></div>

            <div class="badge-interno">
                <i class="fas fa-lock"></i>
                <span>Acceso exclusivo para personal autorizado</span>
            </div>
        </div>

        <div class="footer">
            © {{ date('Y') }} Díaz Frontado S.A.
        </div>
    </div>
</body>
</html>