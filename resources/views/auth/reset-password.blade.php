<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña - Díaz Frontado S.A.</title>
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

        .card-reset {
            background: white;
            border-radius: 32px;
            padding: 48px 40px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04);
        }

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

        .description {
            text-align: center;
            font-size: 14px;
            color: #475569;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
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

        .btn-reset {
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

        .btn-reset:hover {
            background: #0f3327;
            transform: translateY(-2px);
        }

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
        }

        .back-link a:hover {
            color: #1a4a3a;
        }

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

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 16px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #dc2626;
            display: flex;
            align-items: center;
            gap: 10px;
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

        .card-reset {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card-reset">
            <div class="logo">
                <img src="{{ asset('img/logo_df.jpg') }}" alt="Díaz Frontado" onerror="this.style.display='none'; this.parentElement.innerHTML='<h2 style=\'font-size: 24px;\'>DF</h2>'">
                <h2>Nueva Contraseña</h2>
                <p>Ingresa tu nueva contraseña</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>
                        @php $errorMsg = $errors->first(); @endphp
                        @if($errorMsg == 'This password reset token is invalid.')
                            El token de restablecimiento de contraseña es inválido.
                        @elseif($errorMsg == 'The password field is required.')
                            El campo contraseña es obligatorio.
                        @elseif($errorMsg == 'The password confirmation does not match.')
                            La confirmación de la contraseña no coincide.
                        @elseif($errorMsg == 'The password must be at least 8 characters.')
                            La contraseña debe tener al menos 8 caracteres.
                        @else
                            {{ $errorMsg }}
                        @endif
                    </span>
                </div>
            @endif
            
            @if (session('status'))
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>
                        @if(session('status') == 'Your password has been reset!')
                            ¡Tu contraseña ha sido restablecida!
                        @else
                            {{ session('status') }}
                        @endif
                    </span>
                </div>
            @endif
            <div class="description">
                Crea una contraseña segura para tu cuenta.
            </div>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="form-group">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $request->email) }}" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">Nueva contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn-reset">
                    <i class="fas fa-check-circle"></i> Restablecer contraseña
                </button>
            </form>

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