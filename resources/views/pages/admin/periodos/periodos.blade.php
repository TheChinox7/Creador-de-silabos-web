@extends('layouts.panel')

@section('title', 'Períodos Académicos')


@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Períodos académicos</h1>
        <p class="mb-4"></p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <a class="btn btn-primary" href="{{ route('nuevoperiodoacademico') }}"><i class="fa-solid fa-circle-plus"></i>
                    Nuevo
                    Período Académico</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th colspan="2">Período Académico</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($periodosacedemicos as $periodoperiodosacademico)
                                <tr>
                                    <td>
                                        <strong>
                                            Período:
                                        </strong>
                                        @foreach ($periodos as $periodo)
                                            @if ($periodoperiodosacademico->periodo_id == $periodo->id)
                                                {{ $periodo->periodo }}
                                            @endif
                                        @endforeach

                                    </td>
                                    <td>
                                        <strong>
                                            Paralelo:
                                        </strong>
                                        @foreach ($paralelos as $paralelo)
                                            @if ($periodoperiodosacademico->paralelo_id == $paralelo->id)
                                                {{ $paralelo->paralelo }}
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col"><a class="btn btn-success col-12"
                                                    href="{{ route('editarperiodoacademico', $periodoperiodosacademico->id) }}"><i
                                                        class="fa-solid fa-pen-to-square"></i> Editar</a></div>
                                            <div class="col">
                                                <form class="" action="{{ route('borrarperiodoacademico', $periodoperiodosacademico->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('delete')
                                                    @if ($periodoperiodosacademico->estado == 'Activo')
                                                        <button type="submit" name="desactivar"
                                                            class="btn btn-primary col-12"><i class="fas fa-eye"></i> Activo</button>
                                                    @elseif ($periodoperiodosacademico->estado == 'Inactivo')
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
