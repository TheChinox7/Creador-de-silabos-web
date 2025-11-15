@extends('layouts.app')

@section('title', 'Registro')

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
                                        <img src="https://www.itstena.edu.ec/img/itstena.png" style="width: 185px;"
                                            alt="logo">
                                        <img src="https://www.itstena.edu.ec/img/carrera/DS.png" style="width: 185px;"
                                            alt="logo">
                                        <h4 class="mt-1 mb-5 pb-1">Sistema De Silabos</h4>
                                    </div>

                                    <form method="POST" action="{{ route('register') }}">
                                        @csrf
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-outline mb-4">
                                                    <label class="form-label @error('name') is-invalid @enderror"
                                                        for="name">Nombre</label>
                                                    <input type="text" id="name" name="name" class="form-control"
                                                        placeholder="" value="{{ old('name') }}" required />
                                                    @error('name')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-outline mb-4">
                                                    <label class="form-label @error('lastname') is-invalid @enderror"
                                                        for="lastname">Apellido</label>
                                                    <input type="text" id="lastname" name="lastname" class="form-control"
                                                        placeholder="" value="{{ old('lastname') }}" required />
                                                    @error('lastname')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-outline mb-4">
                                                    <label class="form-label @error('document') is-invalid @enderror"
                                                        for="document">Documento (CC)</label>
                                                    <input type="text" id="document" name="document" class="form-control"
                                                        placeholder="" value="{{ old('document') }}" required />
                                                    @error('document')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col">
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
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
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
                                            </div>
                                            <div class="col">
                                                <div class="form-outline mb-4">
                                                    <label class="form-label"
                                                        for="password"> Confirmar Contraseña</label>
                                                    <input type="password" id="password-confirm" name="password_confirmation" class="form-control"
                                                        required />
                                                </div>
                                            </div>
                                        </div>
                                        
                                    

                                        <div class="text-center pt-1 mb-5 pb-1">
                                            <button class="btn btn-outline-primary" type="submit">Ingresar</button>
                                        </div>


                                        <div class="d-flex align-items-center justify-content-center pb-4">
                                            <p class="mb-0 me-2">Ya Tengo Una Cuenta!</p>
                                            <a class="btn btn-outline-success" href="{{ route('login') }}">Ingresar</a>
                                        </div>

                                    </form>

                                </div>
                            </div>
                            <div class="col-lg-6 align-items-center imglogin"
                                style="background-image: url({{ asset('images/practicas1.png') }}); background-repeat: no-repeat; background-size: cover; border-radius: .3rem;">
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



    <!--<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Register') }}</div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="row mb-3">
                                <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                                <div class="col-md-6">
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                    @error('name')
        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                                <div class="col-md-6">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                    @error('email')
        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                                <div class="col-md-6">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                    @error('password')
        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                                <div class="col-md-6">
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                </div>
                            </div>

                            <div class="row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('Register') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>-->
@endsection
