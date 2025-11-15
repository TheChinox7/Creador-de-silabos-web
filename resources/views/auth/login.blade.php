@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <style>
        @media (min-width: 200px) {
            .gradient-form {
                height: 100vh !important;
            }
        }

        @media (max-width: 991px) {
            .imglogin {
                display: none;
            }
        }
    </style>
    <section class=" gradient-form">
        <div class="container h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-xl-10">
                    <div class="card rounded-3 text-black">
                        <div class="row g-0">
                            <div class="col-lg-6">
                                <div class="card-body p-md-5 mx-md-4">

                                    <div class="text-center">
                                        <img src="https://www.itstena.edu.ec/img/itstena.png" alt="logo">
                                        {{-- <img src="" style="width: 185px;" alt=""> --}}
                                        <h4 class="mt-1 mb-3 pb-1">Sistema para la Elaboración de Syllabus y Planes de clase</h4>
                                    </div>

                                    <form method="POST" action="{{ route('login') }}">
                                        @csrf
                                        <div class="form-outline mb-4">
                                            <label class="form-label @error('email') is-invalid @enderror"
                                                for="email">Email</label>
                                            <input type="email" id="email" name="email" class="form-control"
                                                placeholder="" value="{{ old('email') }}" required />
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="form-outline mb-4">
                                            <label class="form-label @error('password') is-invalid @enderror"
                                                for="password">Contraseña</label>
                                            <input type="password" id="password" name="password" class="form-control"
                                                required />
                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="form-outline mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="remember"
                                                    id="remember" {{ old('remember') ? 'checked' : '' }}>

                                                <label class="form-check-label" for="remember">
                                                    Recordar Credenciales
                                                </label>
                                            </div>
                                        </div>

                                        <div class="text-center pt-1 mb-4 pb-1">
                                            <button class="btn btn-outline-primary" type="submit">Ingresar</button>
                                        </div>
                                        {{-- <div class="text-center pt-1 mb-3 pb-1">
                                            <a class="text-muted" href="{{ route('password.request') }}">Olvide mi
                                                contraseña</a>

                                        </div> --}}


                                        <div class="d-flex align-items-center justify-content-center pb-0">
                                            <p class="mb-0 me-2">Soporte!</p>
                                            <a class="btn btn-outline-success" href="mailto:hola@gmail.com">Contactar</a>
                                        </div>

                                    </form>

                                </div>
                            </div>
                            <div class="col-lg-6 align-items-center imglogin"
                                style="background-image: url({{ asset('images/4portada.png') }}); background-repeat: no-repeat; background-size: cover; border-radius: .3rem;">
                                <div class="text-white px-3 py-4 p-md-5 mx-md-4">
                                    <h4 class="mb-4"></h4>
                                    <p class="small mb-0"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
