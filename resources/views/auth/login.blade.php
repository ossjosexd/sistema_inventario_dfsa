<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Díaz Frontado S.A.</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

</head>
<body>
    <div class="container">
        <div class="card-login">
            <!-- Logo -->
            <div class="logo">
                <img src="{{ asset('img/logo_df.jpg') }}" alt="Díaz Frontado" onerror="this.style.display='none'; this.parentElement.innerHTML='<h2 style=\'font-size: 24px;\'>DF</h2>'">
                <h2>Díaz Frontado S.A.</h2>
                <p>Iniciar Sesión</p>
            </div>

            <!-- Mostrar errores de sesión -->
            @if ($errors->any())
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>
                        @if($errors->first() == 'These credentials do not match our records.')
                            Estas credenciales no coinciden con nuestros registros.
                        @elseif($errors->first() == 'The email field is required.')
                            El campo correo electrónico es obligatorio.
                        @elseif($errors->first() == 'The password field is required.')
                            El campo contraseña es obligatorio.
                        @else
                            {{ $errors->first() }}
                        @endif
                    </span>
                </div>
            @endif

            @if (session('status'))
                <div class="alert-success" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 16px; padding: 12px 16px; margin-bottom: 20px; font-size: 13px; color: #16a34a; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Formulario de login -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <!-- <div class="checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember"> Recordarme
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">¿Olvidaste tu contraseña?</a>
                    @endif
                </div> -->

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Ingresar
                </button>
            </form>

            <div class="internal-badge">
                <i class="fas fa-lock"></i>
                <span>Sistema interno - Acceso autorizado</span>
            </div>
        </div>
    </div>
</body>
</html>