@extends('layouts.panel')

@section('title', 'Silabos')

@section('content')

    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Configuracion de la cuenta : Mis Datos</h1>
        </div>
        <nav class="navbar bg-gray-200 mb-4 rounded-2">
            <form class="justify-content-start">
                <a class="btn btn-sm btn-outline-primary mr-2 active" href="{{ route('perfil', Auth::user()->id) }}">Mis
                    Datos</a>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('password', Auth::user()->id) }}">Seguridad</a>
            </form>
        </nav>

        @foreach ($Usuarios as $Usuario)
            <div class="row mb-5">
                <div class="col-xl-4">
                    <div class="card mb-4 mb-xl-0">
                        <div class="card-header">Imagen de perfil</div>
                        <div class="card-body text-center">
                            <img class="img-account-profile rounded-circle mb-2"
                                src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/59/User-avatar.svg/1024px-User-avatar.svg.png"
                                width="100%" height="100%" alt="">
                            <div class="small font-italic text-muted mb-4">JPG or PNG hasta 5 MB</div>
                            <button class="btn btn-primary" type="button">Sibir Imagen</button>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="card mb-4">
                        <div class="card-header">Detalles de la cuenta</div>
                        <div class="card-body">
                            <form action="{{route('updateperfil', $Usuario->id)}}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="small mb-1" for="inputUsername">Username (se mostrara como usuario de la
                                        plataforma)</label>
                                    <input class="form-control" style="text-transform: uppercase;" type="text"
                                        value="{{ $Usuario->name}} {{ $Usuario->lastname }}" disabled>
                                </div>
                                <div class="row gx-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="small mb-1" for="inputFirstName">NOMBRES</label>
                                        <input class="form-control" style="text-transform: uppercase;" id="inputFirstName"
                                            type="text" placeholder="" name="name" value="{{$Usuario->name}}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small mb-1" for="inputLastName">APELLIDOS</label>
                                        <input class="form-control" style="text-transform: uppercase;" id="inputLastName"
                                            type="text" placeholder="" name="lastname" value="{{$Usuario->lastname}}">
                                    </div>
                                </div>
                                <div class="row gx-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="small mb-1" for="inputTelephone">TELEFONO</label>
                                        <input class="form-control" style="text-transform: uppercase;" id="inputTelephone"
                                            type="text" placeholder="" name="telefono"
                                            value="{{$Usuario->telefono}}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small mb-1" for="inputDocument">DOCUMENTO (CC)</label>
                                        <input class="form-control" style="text-transform: uppercase;" id="inputDocument"
                                            type="text" placeholder="" name="document" value="{{$Usuario->document}}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="small mb-1" for="inputEmailAddress">EMAIL</label>
                                    <input class="form-control" style="text-transform: lowercase;" id="inputEmailAddress"
                                        type="email" placeholder="" name="email" value="{{$Usuario->email}}">
                                </div>
                                <button class="btn btn-primary" type="submit">Guardar Cambios</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach



    </div>

@endsection
