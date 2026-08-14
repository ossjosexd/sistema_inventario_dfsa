<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - Díaz Frontado S.A.</title>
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
            max-width: 450px;
            width: 100%;
            padding: 20px;
        }

        .card-recovery {
            background: white;
            border-radius: 32px;
            padding: 48px 40px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04);
        }

        /* Logo */
        .logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo img {
            width: 200px;
            height: 60px;
            object-fit: contain;
            margin-bottom: 16px;
        }

        .logo h2 {
            font-size: 20px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .logo p {
            font-size: 13px;
            color: #64748b;
            margin: 0;
        }

        /* Descripción */
        .description {
            text-align: center;
            font-size: 14px;
            color: #475569;
            line-height: 1.5;
            margin-bottom: 28px;
            padding: 0 8px;
        }

        /* Formulario */
        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 6px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            font-size: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
        }

        .form-control:focus {
            outline: none;
            border-color: #1a4a3a;
            box-shadow: 0 0 0 3px rgba(26, 74, 58, 0.1);
        }

        /* Botón */
        .btn-recovery {
            background: #1a4a3a;
            color: white;
            border: none;
            border-radius: 60px;
            padding: 14px 24px;
            font-weight: 600;
            font-size: 15px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-recovery:hover {
            background: #0f3327;
            transform: translateY(-2px);
        }

        /* Enlace volver */
        .back-link {
            text-align: center;
            margin-top: 24px;
        }

        .back-link a {
            font-size: 13px;
            color: #64748b;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s;
        }

        .back-link a:hover {
            color: #1a4a3a;
        }

        /* Badge interno */
        .internal-badge {
            text-align: center;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            font-size: 11px;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .internal-badge i {
            font-size: 10px;
            color: #1a4a3a;
        }

        /* Alertas */
        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 16px;
            padding: 14px 16px;
            margin-bottom: 24px;
            font-size: 13px;
            color: #16a34a;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 16px;
            padding: 14px 16px;
            margin-bottom: 24px;
            font-size: 13px;
            color: #dc2626;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Animación */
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

        .card-recovery {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card-recovery">
            <!-- Logo -->
            <div class="logo">
                <img src="{{ asset('img/logo_df.jpg') }}" alt="Díaz Frontado" onerror="this.style.display='none'; this.parentElement.innerHTML='<h2 style=\'font-size: 24px;\'>DF</h2>'">
                <h2>Recuperar Contraseña</h2>
                <p>Te enviaremos un enlace para restablecerla</p>
            </div>

            <!-- Mensaje de éxito -->
            @if (session('status'))
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>
                        @if(session('status') == 'We have emailed your password reset link.')
                            ¡Te hemos enviado un enlace para restablecer tu contraseña!
                        @else
                            {{ session('status') }}
                        @endif
                    </span>
                </div>
            @endif

            @error('email')
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>
                        @if($message == 'We can\'t find a user with that email address.')
                            No podemos encontrar un usuario con esa dirección de correo electrónico. Por favor, verifica e intenta nuevamente.
                        @else
                            {{ $message }}
                        @endif
                    </span>
                </div>
            @enderror



            <!-- Descripción -->
            <div class="description">
                ¿Olvidaste tu contraseña? Ingresa tu correo electrónico y te enviaremos un enlace para crear una nueva.
            </div>

            <!-- Formulario -->
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>

                <button type="submit" class="btn-recovery">
                    <i class="fas fa-paper-plane"></i> Enviar enlace de recuperación
                </button>
            </form>

            <!-- Enlace para volver al login -->
            <div class="back-link">
                <a href="{{ route('login') }}">
                    <i class="fas fa-arrow-left"></i> Volver al inicio de sesión
                </a>
            </div>

            <div class="internal-badge">
                <i class="fas fa-lock"></i>
                <span>Sistema interno - Acceso autorizado</span>
            </div>
        </div>
    </div>
</body>
</html>