@extends('layouts.panel')

@section('title', 'Editar Syllabus')


@section('content')

    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Editar Syllabus</h1>
        </div>
        @include('pages.admin.silabos.nav')


        <div class="card shadow mb-4">
            <div style="text-transform: uppercase;" class="card-header">{{ $silabo->name }} {{ $silabo->lastname }}
            </div>
            <div class="card-header py-3">
                <form class="form-inline" action="{{ route('silabos.createpre', $silabo->id) }}" method="POST">
                    @csrf
                    <div class="form-group mb-2 mr-2">
                        <label for="nameformation" class="sr-only">Asignatura</label>
                        <select class="form-control @error('materia_id') is-invalid @enderror" name="materia_id"
                            id="">
                            @foreach ($materias as $materia)
                                @if ($materia->id != $materiasilabo->id)
                                    <option value="{{ $materia->id }}">{{ $materia->namemateria }}</option>
                                @else
                                @endif
                            @endforeach
                        </select>
                        @error('materia_id')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary mb-2"><i class="fa-solid fa-circle-plus"></i>
                        Agregar</button>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Asignatura</th>
                                <th>Código Asignatura</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($prerrequisitos as $prerrequisito)
                                @foreach ($materias as $materia)
                                    @if ($materia->id == $prerrequisito->materia_id)
                                        <tr>
                                            <td>
                                                {{ $materia->namemateria }}
                                            </td>
                                            <td>
                                                {{ $materia->codigomateria }}
                                            </td>
                                            <td>

                                                <form class="deletemateria"
                                                    action="{{ route('silabos.quitarpre', [$silabo->id, $prerrequisito->id]) }}"
                                                    method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger col-12"> <i
                                                            class="fa-solid fa-trash"></i> Quitar</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    @if (session('eliminar') == 'ok')
        <script>
            Swal.fire(
                'Borrado!',
                'El Docente ha sido borrado.',
                'success'
            )
        </script>
    @endif
    @if (session('guardado') == 'ok')
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Docente agregado',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
    @if (session('editado') == 'ok')
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Docente actualizado',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
@endsection
