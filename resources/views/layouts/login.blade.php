@extends('layouts.guest')

@section('titulo', 'Iniciar Sesión')
@section('contenido')
<div class="min-vh-100 d-flex align-items-center" style="background: linear-gradient(135deg, #1e4a3d 0%, #0f2f26 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-lg" style="border-radius: 20px;">
                    <div class="card-header bg-transparent text-center pt-4 border-0">
                        <div class="mb-3">
                            <div style="width: 80px; height: 80px; background: rgba(30,74,61,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                <i class="fas fa-conveyor-belt fa-3x" style="color: #1e4a3d;"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold" style="color: #1e4a3d;">Díaz Frontado S.A.</h3>
                        <p class="text-muted">Ingresa tus credenciales</p>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            <div class="d-grid gap-2">
                                <button type="submit" class="btn" style="background: #1e4a3d; color: white; border-radius: 30px; padding: 12px; font-weight: 600;">
                                    <i class="fas fa-sign-in-alt me-2"></i>Ingresar
                                </button>
                            </div>

                            @if (Route::has('password.request'))
                                <div class="text-center mt-3">
                                    <a href="{{ route('password.request') }}" style="color: #1e4a3d; text-decoration: none;">
                                        ¿Olvidaste tu contraseña?
                                    </a>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection