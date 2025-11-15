@extends('layouts.panel')

@section('title', 'Editar Asignaturas')


@section('content')

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <form action="{{ route('editarmateriaguardada', $materia->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="nuevoperiodo">Editar Asignatura</h5>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <a class="btn btn-primary" href="{{ route('periodosmateria', $materia->id) }}"><i
                                        class="fa-solid fa-plus"></i> Asignar Periodos</a>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <label for="">Nombre de la Asignatura: <span class="text-danger">*</span></label>
                                <input class="form-control @error('namemateria') is-invalid @enderror" name="namemateria"
                                    type="text" value="{{ $materia->namemateria }}">
                                @error('namemateria')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-3">
                                <label for="">Código de la Asignatura: <span class="text-danger">*</span></label>
                                <input class="form-control @error('codigomateria') is-invalid @enderror"
                                    name="codigomateria" type="text" value="{{ $materia->codigomateria }}">
                                @error('codigomateria')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-3">
                                <label for="">Horas totales de la Asignatura: <span
                                        class="text-danger">*</span></label>
                                <input id="horastotales" class="form-control @error('horastotales') is-invalid @enderror"
                                    name="horastotales" type="text" value="{{ $materia->horastotales }}">
                                @error('horastotales')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <label for="">Carrera: <span class="text-danger">*</span></label>
                                <select id="inputCarrera" name="carrera_id"
                                    class="form-control @error('carrera_id') is-invalid @enderror"
                                    value="{{ old('carrera_id') }}">
                                    @foreach ($carreras as $carrera)
                                        @if ($carrera->id == $materia->carrera_id)
                                            <option selected value="{{ $carrera->id }}">{{ $carrera->namecarrera }}
                                            </option>
                                        @endif
                                    @endforeach
                                    @foreach ($carreras as $carrera)
                                        @if ($carrera->estado = 'Activo')
                                            @if ($carrera->id != $materia->carrera_id)
                                                <option value="{{ $carrera->id }}">{{ $carrera->namecarrera }}</option>
                                            @endif
                                        @endif
                                    @endforeach
                                </select>
                                @error('carrera_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                            </div>
                            <div class="col-3">
                                <label for="">Unidad Curricular: <span class="text-danger">*</span></label>
                                <select id="inputUnidad" name="unidad_id"
                                    class="form-control @error('unidad_id') is-invalid @enderror"
                                    value="{{ old('unidad_id') }}">
                                    @foreach ($unidades as $unidad)
                                        @if ($unidad->id == $materia->unidad_id)
                                            <option selected value="{{ $unidad->id }}">{{ $unidad->nameunidad }}
                                            </option>
                                        @endif
                                    @endforeach
                                    @foreach ($unidades as $unidad)
                                        @if ($unidad->estado = 'Activo')
                                            @if ($unidad->id != $materia->unidad_id)
                                                <option value="{{ $unidad->id }}">{{ $unidad->nameunidad }}</option>
                                            @endif
                                        @endif
                                    @endforeach
                                </select>
                                @error('unidad_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-3">
                                <label for="">Campo de formación: <span class="text-danger">*</span></label>
                                <select id="inputPeriodo" name="campo_id"
                                    class="form-control @error('campo_id') is-invalid @enderror">
                                    @foreach ($campos as $campo)
                                        @if ($campo->id == $materia->campo_id)
                                            <option selected value="{{ $campo->id }}">
                                                {{ $campo->nameformation }}
                                            </option>
                                        @endif
                                    @endforeach
                                    @foreach ($campos as $campo)
                                        @if ($campo->estado = 'Activo')
                                            @if ($campo->id != $materia->campo_id)
                                                <option value="{{ $campo->id }}">{{ $campo->nameformation }}</option>
                                            @endif
                                        @endif
                                    @endforeach
                                </select>
                                @error('campo_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Descripción de la Asignatura: <span
                                        class="text-danger">*</span></label>
                                <textarea name="descripcionmateria" id="descripcionmateria" class="@error('descripcionmateria') is-invalid @enderror"
                                    value="">{{ $materia->descripcionmateria }}</textarea>
                                @error('descripcionmateria')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Objetivo general de la Asignatura: <span
                                        class="text-danger">*</span></label>
                                <textarea name="objetivosmateria" id="objetivosmateria" class="@error('objetivosmateria') is-invalid @enderror"
                                    value="">{{ $materia->objetivosmateria }}</textarea>
                                @error('objetivosmateria')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Resultados de aprendizaje de la Asignatura: <span
                                        class="text-danger">*</span></label>
                                <textarea name="resultadosmateria" id="resultadosmateria" class="@error('resultadosmateria') is-invalid @enderror"
                                    value="">{{ $materia->resultadosmateria }}</textarea>
                                @error('resultadosmateria')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>


                    </div>
                    <div class="modal-footer">
                        <a class="btn btn-danger" href="{{ route('materias') }}">Cerrar</a>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
    <script>
        ClassicEditor
            .create(document.querySelector('#descripcionmateria'))
            .catch(error => {
                console.error(error);
            });

        ClassicEditor
            .create(document.querySelector('#objetivosmateria'))
            .catch(error => {
                console.error(error);
            });

        ClassicEditor
            .create(document.querySelector('#resultadosmateria'))
            .catch(error => {
                console.error(error);
            });
    </script>

@endsection
@section('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script type="text/javascript">
        jQuery(document).ready(function() {
            jQuery("#horastotales").on('input', function(evt) {
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
            });
        });
    </script>


    @if (session('noguardado') == 'okno')
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'error',
                title: 'Producto no guardado',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif

@endsection
