@extends('layouts.panel')

@section('title', 'Carreras')

@section('style')
@endsection


@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Carreras</h1>
        <p class="mb-4"></p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <a class="btn btn-primary" href="{{ route('nuevacarrera') }}"><i class="fa-solid fa-circle-plus"></i> Nueva
                    carrera
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Carrera</th>
                                <th>Modalidad</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($carreras as $carrera)
                                <tr>
                                    <td>{{ $carrera->namecarrera }}</td>
                                    <td>
                                        @foreach ($modalidades as $modalidad)
                                            @if ($modalidad->id == $carrera->modalidad_id)
                                                {{ $modalidad->namemodalidad }}
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col"><a class="btn btn-success col-12"
                                                    href="{{ route('editarcarrera', $carrera->id) }}"><i
                                                        class="fa-solid fa-pen-to-square"></i> Editar</a></div>
                                            <div class="col">
                                                <form class="" action="{{ route('borrarcarrera', $carrera->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('delete')
                                                    @if ($carrera->estado == 'Activo')
                                                        <button type="submit" name="desactivar"
                                                            class="btn btn-primary col-12"><i class="fas fa-eye"></i>
                                                            Activo</button>
                                                    @elseif ($carrera->estado == 'Inactivo')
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
