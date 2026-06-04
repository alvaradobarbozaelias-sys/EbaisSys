@extends('layouts.app')

@section('content')

    @if(session('error'))
        <div id="alertError" class="mensajeError position-relative text-center">
            <span>
                {{ session('error') }}
            </span>
            <button id="closeAlert" class="btn-cerrar position-absolute top-0 end-0 m-2">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @elseif(session('success'))
        <div id="alertError" class="mensajeSuccess position-relative text-center">
            <span>
                {{ session('success') }}
            </span>
            <button id="closeAlert" class="btn-cerrar position-absolute top-0 end-0 m-2">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    <div class="container container-full">
        
        <div class="row gx-5 justify-content-center align-items-center">
            <div class="col-md-6">
                <div id="carouselLogin" class="carousel slide card-carrousel" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselLogin" data-bs-slide-to="0" class="active"></button>
                        <button type="button" data-bs-target="#carouselLogin" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#carouselLogin" data-bs-slide-to="2"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="/storage/carrousel/login/car1.png" class="d-block w-100" alt="slide 1">
                        </div>
                        <div class="carousel-item">
                            <img src="/storage/carrousel/login/car2.png" class="d-block w-100" alt="slide 2">
                        </div>
                        <div class="carousel-item">
                            <img src="/storage/carrousel/login/car3.png" class="d-block w-100" alt="slide 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselLogin" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselLogin" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-login">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">HealthSys</h3>
                        <p class="text-muted-custom mb-0">Acceso al sistema</p>
                    </div>
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Usuario</label>
                            <input type="text" name="username" class="form-control form-control-custom" placeholder="Ingrese su usuario" required>
                        </div>

                        <!-- Contraseña -->
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>

                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control form-control-custom" placeholder="Ingrese su contraseña" required>
                                <span id="toggleBtn" class="input-group-text bg-white" style="cursor: pointer;">
                                    <i class="bi bi-eye" id="iconEye"></i>
                                </span>
                            </div>
                        </div>

                        <!-- Opciones -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="rememberLogin" id="rememberMe">
                                <label class="form-check-label small">
                                    Recordarme
                                </label>
                            </div>

                            <a href="#" class="small link">¿Olvidó su contraseña?</a>
                        </div>

                        <!-- Botón -->
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary-custom py-2">Iniciar sesión</button>
                        </div>
                    </form>

                    <!-- Divider -->
                    <div class="text-center my-3">
                        <small class="text-muted-custom">o</small>
                    </div>

                    <!-- Registro -->
                    <div class="text-center">
                        <small class="text-muted-custom"> ¿No tienes cuenta?
                            <a href="{{ route('paciente.create') }}" class="link">Registrar paciente</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection