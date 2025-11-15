@extends('layouts.panel')

@section('title', 'Unidades')

@section('style')
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">


@endsection


@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Unidad de Organización
            Curricular</h1>
        <p class="mb-4"></p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <form class="form-inline" action="{{ route('nuevaunidad') }}" method="POST">
                    @csrf
                    <div class="form-group mb-2 mr-2">
                        <label for="nameunidad" class="sr-only">Unidad curricular</label>
                        <input type="text" class="form-control @error('nameunidad') is-invalid @enderror"
                            name="nameunidad" id="nameunidad" required>
                        @error('nameunidad')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary mb-2"><i class="fa-solid fa-circle-plus"></i> Nueva
                        Unidad curricular</button>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Unidad curricular</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($unidad as $unidad)
                                <tr>
                                    <td>
                                        {{ $unidad->nameunidad }}
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col"><a class="btn btn-success col-12"
                                                    href="{{ route('editarunidad', $unidad->id) }}"><i
                                                        class="fa-solid fa-pen-to-square"></i> Editar</a></div>
                                            <div class="col">
                                                <form class="" action="{{ route('borrarunidad', $unidad->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('delete')
                                                    @if ($unidad->estado == 'Activo')
                                                        <button type="submit" name="desactivar"
                                                            class="btn btn-primary col-12"><i class="fas fa-eye"></i>
                                                            Activo</button>
                                                    @elseif ($unidad->estado == 'Inactivo')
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

    </div>


@endsection
