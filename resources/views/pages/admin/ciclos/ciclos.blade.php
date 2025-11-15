@extends('layouts.panel')

@section('title', 'Ciclos')

@section('style')
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">


@endsection


@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Ciclos académicos</h1>
        <p class="mb-4"></p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <a class="btn btn-primary" href="{{ route('nuevociclo') }}"><i class="fa-solid fa-circle-plus"></i> Nuevo
                    Ciclo Académico</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th colspan="2">Ciclo Académico</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ciclos as $ciclo)
                                <tr>
                                    <td><strong>Desde:
                                        </strong>{{ $fecha = date('d F Y', strtotime($ciclo->fechainicio)) }}</td>
                                    <td><strong>Hasta: </strong>{{ $fecha = date('d F Y', strtotime($ciclo->fechafin)) }}
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col"><a class="btn btn-success col-12"
                                                    href="{{ route('editarciclo', $ciclo->id) }}"><i
                                                        class="fa-solid fa-pen-to-square"></i> Editar</a></div>
                                            <div class="col">
                                                <form class="" action="{{ route('borrarciclo', $ciclo) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('delete')
                                                    @if ($ciclo->estado == 'Activo')
                                                        <button type="submit" name="desactivar"
                                                            class="btn btn-primary col-12"><i class="fas fa-eye"></i> Activo</button>
                                                    @elseif ($ciclo->estado == 'Inactivo')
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
