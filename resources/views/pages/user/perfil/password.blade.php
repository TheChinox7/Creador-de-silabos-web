@extends('layouts.panel')

@section('title', 'Silabos')

@section('content')

    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Configuracion de la cuenta : Seguridad</h1>
        </div>
        <nav class="navbar bg-gray-200 mb-4 rounded-2">
            <form class="justify-content-start">
                <a class="btn btn-sm btn-outline-primary mr-2" href="{{route('perfil', Auth::user()->id)}}">Mis Datos</a>
                <a class="btn btn-sm btn-outline-primary active" href="{{route('password', Auth::user()->id)}}">Seguridad</a>
            </form>
          </nav>

          <div class="row mb-5">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">Cambio de contraseña</div>
                    <div class="card-body">
                        <form>
                            <div class="mb-3">
                                <label class="small mb-1" for="actualPassword">CONTRASEÑA ACTUAL</label>
                                <input class="form-control" id="actualPassword" name="password" type="password" placeholder="Enter current password">
                            </div>
                            <div class="mb-3">
                                <label class="small mb-1" for="newPassword">NUEVA CONTRASEÑA</label>
                                <input class="form-control" id="newPassword" name="newpassword" type="password" placeholder="Enter new password">
                            </div>
                            <div class="mb-3">
                                <label class="small mb-1" for="confirmPassword">NUEVA CONTRASEÑA</label>
                                <input class="form-control" id="confirmPassword" name="confpassword" type="password" placeholder="Confirm new password">
                            </div>
                            <button class="btn btn-primary" type="button">Cambiar Contraseña</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
