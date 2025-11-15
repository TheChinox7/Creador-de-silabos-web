@extends('layouts.panel')

@if (Route::is('modalidades'))
    @section('title', 'Modalidades')
@else
    @if (Route::is('jornadas'))
        @section('title', 'Jornadas')
    @endif
@endif



@section('content')
    <div class="container-fluid">
        @if (Route::is('modalidades'))
            <!-- Page Heading -->
            <h1 class="h3 mb-2 text-gray-800">Modalidades</h1>
            <p class="mb-4"></p>

            <!-- DataTales Example -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <form class="form-inline" action="{{ route('nuevamodalidad') }}" method="POST">
                        @csrf
                        <div class="form-group mb-2 mr-2">
                            <label for="namemodalidad" class="sr-only">Modalidad</label>
                            <input type="text" class="form-control @error('namemodalidad') is-invalid @enderror"
                                name="namemodalidad" id="namemodalidad" required>
                            @error('namemodalidad')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary mb-2"><i class="fa-solid fa-circle-plus"></i> Nueva
                            Modalidad</button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Modalidad</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($modalidad as $modalidad)
                                    <tr>
                                        <td>{{ $modalidad->namemodalidad }}
                                        </td>
                                        <td>
                                            <div class="row">
                                                <div class="col"><a class="btn btn-success col-12"
                                                        href="{{ route('editarmodalidad', $modalidad->id) }}"><i
                                                            class="fa-solid fa-pen-to-square"></i> Editar</a></div>
                                                <div class="col">
                                                    <form class=""
                                                        action="{{ route('borrarmodalidad', $modalidad->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('delete')
                                                        @if ($modalidad->estado == 'Activo')
                                                            <button type="submit" name="desactivar"
                                                                class="btn btn-primary col-12"><i class="fas fa-eye"></i>
                                                                Activo</button>
                                                        @elseif ($modalidad->estado == 'Inactivo')
                                                            <button type="submit" name="activar"
                                                                class="btn btn-secondary col-12"><i
                                                                    class="fas fa-low-vision"></i>
                                                                Desactivado</button>
                                                        @endif

                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            @if (Route::is('jornadas'))
                <!-- Page Heading -->
                <h1 class="h3 mb-2 text-gray-800">Jornadas</h1>
                <p class="mb-4"></p>

                <!-- DataTales Example -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <form class="form-inline" action="{{ route('nuevajornada') }}" method="POST">
                            @csrf
                            <div class="form-group mb-2 mr-2">
                                <label for="namejornada" class="sr-only">Jornada</label>
                                <input type="text" class="form-control @error('namejornada') is-invalid @enderror"
                                    name="namejornada" id="namejornada" required>
                                @error('namejornada')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary mb-2"><i class="fa-solid fa-circle-plus"></i>
                                Nueva Jornada</button>
                        </form>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Jornada</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($jornada as $jornada)
                                        <tr>
                                            <td>{{ $jornada->namejornada }}
                                            </td>
                                            <td>
                                                <div class="row">
                                                    <div class="col"><a class="btn btn-success col-12"
                                                            href="{{ route('editarjornada', $jornada->id) }}"><i
                                                                class="fa-solid fa-pen-to-square"></i> Editar</a></div>
                                                    <div class="col">
                                                        <form class=""
                                                            action="{{ route('borrarjornada', $jornada->id) }}"
                                                            method="post">
                                                            @csrf
                                                            @method('delete')
                                                            @if ($jornada->estado == 'Activo')
                                                                <button type="submit" name="desactivar"
                                                                    class="btn btn-primary col-12"><i
                                                                        class="fas fa-eye"></i>
                                                                    Activo</button>
                                                            @elseif ($jornada->estado == 'Inactivo')
                                                                <button type="submit" name="activar"
                                                                    class="btn btn-secondary col-12"><i
                                                                        class="fas fa-low-vision"></i>
                                                                    Desactivado</button>
                                                            @endif

                                                        </form>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>


@endsection
