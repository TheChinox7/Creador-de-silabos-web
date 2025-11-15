@extends('layouts.panel')

@section('title', 'Mis Syllabus')


@section('content')

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <form action="{{ route('silabos.comprobar') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="nuevoperiodo">Nuevo Syllabus</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <label for="">Ciclo Académico: <span class="text-danger">*</span></label>
                                <select id="inputUnidad" name="ciclo_id"
                                    class="form-control @error('unidad_id') is-invalid @enderror"
                                    value="{{ old('unidad_id') }}" required>
                                    <option value="" disabled selected>---</option>
                                    @foreach ($ciclos as $ciclo)
                                        <option value="{{ $ciclo->id }}">
                                            {{ $fecha = date('F Y', strtotime($ciclo->fechainicio)) }} -
                                            {{ $fecha = date('F Y', strtotime($ciclo->fechafin)) }}</option>
                                    @endforeach
                                </select>

                                @error('namemateria')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col">
                                <label for="">Asignatura: <span class="text-danger">*</span></label>
                                <select id="inputUnidad" name="materia_id"
                                    class="form-control @error('unidad_id') is-invalid @enderror"
                                    value="{{ old('unidad_id') }}" required>
                                    <option value="" disabled selected>---</option>
                                    @foreach ($materias as $materia)
                                        @foreach ($materiasdedocentes as $materiasdedocente)
                                            @if ($materiasdedocente->materia_id == $materia->id)
                                                <option value="{{ $materia->id }}">{{ $materia->namemateria }}</option>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </select>
                                @error('codigomateria')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a class="btn btn-danger" href="{{ route('silabos') }}">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Continuar</button>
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
