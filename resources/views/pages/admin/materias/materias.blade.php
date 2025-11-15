@extends('layouts.panel')

@section('title', 'Asignaturas')

@section('style')
@endsection


@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Asignaturas</h1>
        <p class="mb-4"></p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <a class="btn btn-primary mb-2" href="{{ route('nuevamateria') }}"><i class="fa-solid fa-circle-plus"></i>
                    Nueva
                    Asignatura
                </a> <br>
                <nav class="nav nav-pills flex-column flex-sm-row">
                    <a class="flex-sm-fill text-sm-center nav-link {{ Route::is('materias') ? 'active' : '' }}"
                        href="{{ route('materias') }}">Todas</a>
                    @foreach ($carreras as $carrera)
                        <a class="flex-sm-fill text-sm-center nav-link"
                            href="{{ route('materiasporcarrera', $carrera->id) }}">{{ $carrera->namecarrera }}</a>
                    @endforeach
                </nav>
            </div>

            <div class="card-body">



                <div class="table-responsive mt-3">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Asignaturas</th>
                                <th>Campo de formación</th>
                                <th>Código de Asignatura</th>
                                <th>Horas</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($materias as $materia)
                                <tr>
                                    <td>{{ $materia->namemateria }}</td>
                                    <td>
                                        @foreach ($campos as $campo)
                                            @if ($campo->id == $materia->campo_id)
                                                {{ $campo->nameformation }}
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>{{ $materia->codigomateria }}</td>
                                    <td>{{ $materia->horastotales }}</td>
                                    <td>
                                        <div class="row">
                                            <div class="col"><a class="btn btn-success col-12"
                                                    href="{{ route('editarmateria', $materia->id) }}"><i
                                                        class="fa-solid fa-pen-to-square"></i> Editar</a></div>
                                            <div class="col">
                                                <form class="" action="{{ route('borrarmateria', $materia->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('delete')
                                                    @if ($materia->estado == 'Activo')
                                                        <button type="submit" name="desactivar"
                                                            class="btn btn-primary col-12"><i class="fas fa-eye"></i>
                                                            Activo</button>
                                                    @elseif ($materia->estado == 'Inactivo')
                                                        <button type="submit" name="activar"
                                                            class="btn btn-secondary col-12"><i
                                                                class="fas fa-low-vision"></i>
                                                            Desactivado</button>
                                                    @endif
                                                </form>
                                            </div>
                                        </div>
                                        {{-- <div class="row">
                                            <div class="col">
                                                <a class="btn btn-success col-12"
                                                    href="{{ route('editarmateria', $materia->id) }}"><i
                                                        class="fa-solid fa-pen-to-square"></i> Editar</a>
                                            </div>
                                            <div class="col">
                                                <form class="" action="" method="post">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="btn btn-danger col-12"> <i
                                                            class="fa-solid fa-trash"></i> Borrar</button>
                                                </form>
                                            </div>
                                        </div> --}}



                                    </td>
                                </tr>
                            @endforeach


                        </tbody>
                    </table>
                    {{-- <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Asignatura</th>
                                <th>Campo de formación</th>
                                <th>Modalidad</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($materias as $materia)
                                <tr>
                                    <td>{{ $materia->namemateria }}</td>
                                    <td>
                                        <a class="btn btn-success col-12" href=""><i
                                                class="fa-solid fa-pen-to-square"></i> Editar</a>

                                        <form class="mt-2" action="" method="post">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-danger col-12"> <i
                                                    class="fa-solid fa-trash"></i> Borrar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach


                        </tbody>
                    </table> --}}
                </div>
            </div>
        </div>

    </div>


@endsection
