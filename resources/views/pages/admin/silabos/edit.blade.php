@extends('layouts.panel')

@section('title', 'Editar Syllabus')


@section('content')

    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Editar Syllabus</h1>
            {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-danger shadow-sm">
                <i class="fas fa-times-circle"></i> Borrar Syllabus</a> --}}
            <a class="d-none d-sm-inline-block btn btn-sm btn-danger shadow-sm" href="#" data-toggle="modal"
                data-target="#deletesilabo">
                <i class="fas fa-times-circle"></i>
                Borrar Syllabus
            </a>
            <div class="modal fade" id="deletesilabo" tabindex="-1" role="dialog" aria-labelledby="deletesilabo"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deletesilabo">Quieres Borrar este Silabo?</h5>
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">Selecciona "Confirmar" para borrar.</div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                            <a href="" class="btn btn-primary"
                                onclick="event.preventDefault(); document.getElementById('delete-form').submit();">Confirmar</a>
                            <form id="delete-form" class="d-none" action="{{ route('silabos.destroy', $silabo->id) }}" method="post">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('pages.admin.silabos.nav')
        <div class="row mb-5">
            <div class="modal-body">
                <div class="row">
                    <div class="col">
                        <label for="">Ciclo Académico: <span class="text-danger">*</span></label>
                        @foreach ($ciclos as $ciclo)
                            @if ($silabo->ciclo_id == $ciclo->id)
                                <input type="text" class="form-control @error('ciclo_id') is-invalid @enderror"
                                    value="{{ $fecha = date('F Y', strtotime($ciclo->fechainicio)) }} - {{ $fecha = date('F Y', strtotime($ciclo->fechafin)) }}"
                                    readonly>
                            @endif
                        @endforeach
                        @error('ciclo_id')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="">Asignatura: <span class="text-danger">*</span></label>
                        @foreach ($materias as $materiasgeneral)
                            @if ($materiasgeneral->id == $materia->id)
                                <input style="text-transform: capitalize;" type="text"
                                    class="form-control @error('materia_id') is-invalid @enderror"
                                    value="{{ $materia->namemateria }}" readonly>
                            @endif
                        @endforeach
                        @error('materia_id')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                        <label for="">Carrera: <span class="text-danger">*</span></label>
                        <input style="text-transform: capitalize;" class="form-control" type="text"
                            value="{{ $carrera->namecarrera }}" disabled>
                    </div>
                    <div class="col">
                        <label for="">Campo de formación: <span class="text-danger">*</span></label>
                        <input style="text-transform: capitalize;" class="form-control" type="text"
                            value="{{ $campo->nameformation }}" disabled>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                        <label for="">Código de la Asignatura: <span class="text-danger">*</span></label>
                        <input class="form-control" type="text" value="{{ $materia->codigomateria }}" disabled>
                    </div>
                    <div class="col">
                        <label for="">Horas Totales de la Asignatura: <span class="text-danger">*</span></label>
                        <input style="text-transform: capitalize;" class="form-control" type="text"
                            value="{{ $materia->horastotales }}" disabled>
                    </div>
                    <div class="col">
                        <label for="">Período y Paralelo: <span class="text-danger">*</span></label>
                        <input style="text-transform: capitalize;" class="form-control" type="text"
                            value="{{ $periodo->periodo }} {{ $paralelo->paralelo }}" disabled>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                        <label for="">Jornada: <span class="text-danger">*</span></label>
                        <input class="form-control" type="text" value="{{ $jornada->namejornada }}" disabled>
                    </div>
                    <div class="col">
                        <label for="">Días A La Semana de la Asignatura: <span
                                class="text-danger">*</span></label>
                        <input style="text-transform: capitalize;" class="form-control" type="text"
                            value="{{ $silabo->diasalasemana }}" disabled>
                    </div>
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
