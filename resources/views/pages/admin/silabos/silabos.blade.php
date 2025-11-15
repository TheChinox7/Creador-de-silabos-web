@extends('layouts.panel')

@section('title', 'Mis Syllabus')


@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Mis Syllabus</h1>
        <p class="mb-4"></p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <a class="btn btn-primary mb-2" href="{{ route('silabos.create') }}"><i class="fa-solid fa-circle-plus"></i>
                    Nuevo
                    Syllabus
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive mt-3">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Asignaturas</th>
                                <th>Ciclo Académico</th>
                                <th>Período Académico</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($silabos as $silabo)
                                @foreach ($ciclos as $ciclo)
                                    @foreach ($materias as $materia)
                                        @if ($ciclo->id == $silabo->ciclo_id && $materia->id == $silabo->materia_id)
                                            <tr>
                                                <td style="text-transform: capitalize;">{{ $materia->namemateria }}</td>
                                                <td style="text-transform: capitalize;">
                                                    {{ $fecha = date('F Y', strtotime($ciclo->fechainicio)) }} -
                                                    {{ $fecha = date('F Y', strtotime($ciclo->fechafin)) }}</td>
                                                <td style="text-transform: capitalize;">
                                                    @foreach ($periodosgeneral as $periodosgenerales)
                                                        @if ($silabo->periodo_id == $periodosgenerales->id)
                                                            @foreach ($periodosyparalelos as $periodoyparalelo)
                                                                @if ($periodoyparalelo->id == $periodosgenerales->periodosyparalelos_id)
                                                                    @foreach ($periodos as $periodo)
                                                                        @foreach ($paralelos as $paralelo)
                                                                            @if ($periodoyparalelo->periodo_id == $periodo->id && $periodoyparalelo->paralelo_id == $paralelo->id)
                                                                                {{ $periodo->periodo }}
                                                                                {{ $paralelo->paralelo }}
                                                                            @endif
                                                                        @endforeach
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    @endforeach
                                                </td>
                                                <td>
                                                    <div class="row">
                                                        <div class="col">
                                                            <a class="btn btn-success col-12"
                                                                href="{{ route('silabos.edit', $silabo->id) }}"><i
                                                                    class="fa-solid fa-pen-to-square"></i> Editar</a>
                                                        </div>
                                                        <div class="col">
                                                            <a class="btn btn-danger col-12"
                                                                href="#" data-toggle="modal"
                                                                data-target="#deletesilabo">
                                                                <i class="fas fa-times-circle"></i>
                                                                Borrar
                                                            </a>
                                                            <div class="modal fade" id="deletesilabo" tabindex="-1"
                                                                role="dialog" aria-labelledby="deletesilabo"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="deletesilabo">
                                                                                Quieres Borrar este Silabo?</h5>
                                                                            <button class="close" type="button"
                                                                                data-dismiss="modal" aria-label="Close">
                                                                                <span aria-hidden="true">×</span>
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">Selecciona "Confirmar" para
                                                                            borrar.</div>
                                                                        <div class="modal-footer">
                                                                            <button class="btn btn-secondary" type="button"
                                                                                data-dismiss="modal">Cancel</button>
                                                                            <a href=""
                                                                                class="btn btn-primary"
                                                                                onclick="event.preventDefault(); document.getElementById('delete-form').submit();">Confirmar</a>
                                                                            <form id="delete-form" class="d-none"
                                                                                action="{{ route('silabos.destroy', $silabo->id) }}"
                                                                                method="post">
                                                                                @csrf
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @if ($silabo->estado == 'Si')
                                                            <div class="col">
                                                                <a class="btn btn-primary col-12" target="_blank"
                                                                    href="{{ route('silabos.print', $silabo->id) }}"><i
                                                                        class="fa-solid fa-print"></i> Imprimir</a>
                                                            </div>
                                                            {{-- <div class="col">
                                                                <a class="btn btn-outline-primary col-12" target="_blank"
                                                                    href="{{ route('plan.index', $silabo->id) }}"><i
                                                                    class="fa-solid fa-file"></i> Plan de Clase</a>
                                                            </div> --}}
                                                        @else
                                                        @endif
                                                    </div>



                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endforeach
                            @endforeach


                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>


@endsection
