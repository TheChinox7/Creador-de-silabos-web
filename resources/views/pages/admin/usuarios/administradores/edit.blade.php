@extends('layouts.panel')

@section('title', 'Editar Docente')


@section('content')

    @foreach ($usuarios as $usuario)
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Editar Docente : Datos</h1>
            </div>
            <nav class="navbar bg-gray-200 mb-4 rounded-2">
                <form class="justify-content-start">
                    <a class="btn btn-sm btn-outline-primary mr-2 active"
                        href="{{ route('editardocente', $usuario->id) }}">Datos del Docente</a>
                    <a class="btn btn-sm btn-outline-primary"
                        href="{{ route('editarmateriasdocente', $usuario->id) }}">Asignar Materias</a>
                </form>
            </nav>


            <div class="row mb-5">
                <form action="{{ route('editardocenteguardado', $usuario->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-xl-4">
                            <div class="card mb-4 mb-xl-0">
                                <div class="card-header">Imagen de perfil</div>
                                <div class="card-body text-center">
                                    @foreach ($imagenes as $imagen)
                                        <img id="picture" class="img-account-profile mb-2" src="{{ asset($imagen->url) }}"
                                            width="100%" height="100%" alt="">
                                    @endforeach

                                    <div class="small font-italic text-muted mb-4">JPG or PNG hasta 5 MB</div>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="file" name="file" lang="es">
                                        <label class="custom-file-label" for="customFileLang">Seleccionar Imagen</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-8">
                            <div class="card mb-4">
                                <div class="card-header">Detalles de la cuenta</div>
                                <div class="card-body">


                                    <div class="mb-3">
                                        <label class="small mb-1" for="inputUsername">Username (se mostrara como usuario de
                                            la
                                            plataforma)</label>
                                        <input class="form-control" style="text-transform: uppercase;" type="text"
                                            value="{{ $usuario->name }} {{ $usuario->lastname }}" disabled>
                                    </div>
                                    <div class="row gx-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="small mb-1" for="inputFirstName">NOMBRES</label>
                                            <input class="form-control @error('name') is-invalid @enderror"
                                                style="text-transform: uppercase;" id="inputFirstName" type="text"
                                                placeholder="" name="name" value="{{ $usuario->name }}">
                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="small mb-1" for="inputLastName">APELLIDOS</label>
                                            <input class="form-control @error('lastname') is-invalid @enderror"
                                                style="text-transform: uppercase;" id="inputLastName" type="text"
                                                placeholder="" name="lastname" value="{{ $usuario->lastname }}">
                                            @error('lastname')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row gx-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="small mb-1" for="inputTelephone">TELEFONO</label>
                                            <input class="form-control @error('telefono') is-invalid @enderror"
                                                style="text-transform: uppercase;" id="inputTelephone" type="text"
                                                placeholder="" name="telefono" value="{{ $usuario->telefono }}">
                                            @error('telefono')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="small mb-1" for="inputDocument">DOCUMENTO (CC)</label>
                                            <input class="form-control @error('document') is-invalid @enderror"
                                                style="text-transform: uppercase;" id="inputDocument" type="text"
                                                placeholder="" name="document" value="{{ $usuario->document }}">
                                            @error('document')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="small mb-1" for="inputEmailAddress">EMAIL</label>
                                        <input class="form-control @error('email') is-invalid @enderror"
                                            style="text-transform: lowercase;" id="inputEmailAddress" type="email"
                                            placeholder="" name="email" value="{{ $usuario->email }}">
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="small mb-1" for="inputEmailAddress">NUEVA CONTRASEÑA</label>
                                        <input class="form-control @error('password') is-invalid @enderror"
                                            id="inputEmailAddress" type="password" placeholder="" name="password"
                                            value="">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <button class="btn btn-primary" type="submit">Actualizar Docente</button>

                                </div>
                            </div>
                        </div>
                    </div>

                </form>
            </div>




        </div>
        <script>
            //cambiar imagen
            document.getElementById("file").addEventListener('change', cambiarImagen);

            function cambiarImagen(event) {
                var file = event.target.files[0];

                var reader = new FileReader();
                reader.onload = (event) => {
                    document.getElementById("picture").setAttribute('src', event.target.result);
                }
                reader.readAsDataURL(file);
            }
        </script>
    @endforeach



@endsection
