@extends('layouts.panel')

@section('title', 'Mis Syllabus')


@section('content')

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <form action="{{ route('silabos.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="nuevoperiodo">Nuevo Syllabus</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <label for="">Ciclo Académico: <span class="text-danger">*</span></label>
                                <select class="form-control" name="ciclo_id" id="" readonly>
                                    <option value="{{ $ciclos->id }}">
                                        {{ $fecha = date('F Y', strtotime($ciclos->fechainicio)) }}
                                        {{ $fecha = date('F Y', strtotime($ciclos->fechafin)) }}</option>
                                </select>
                                @error('namemateria')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col">
                                <label for="">Asignatura: <span class="text-danger">*</span></label>
                                <select class="form-control" name="materia_id" id="" readonly>
                                    <option value="{{ $materias->id }}">{{ $materias->namemateria }}</option>
                                </select>
                                @error('codigomateria')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <label for="">Período: <span class="text-danger">*</span></label>
                                <select id="inputUnidad" name="periodo_id"
                                    class="form-control @error('periodo_id') is-invalid @enderror"
                                    value="{{ old('periodo_id') }}" required>
                                    <option value="" disabled selected>---</option>
                                    @foreach ($periodosacedemicos as $periodoacedemico)
                                        @foreach ($periodosyparalelos as $periodoyparalelo)
                                            @if ($periodoyparalelo->id == $periodoacedemico->periodosyparalelos_id)
                                                @foreach ($periodos as $periodo)
                                                    @foreach ($paralelos as $paralelo)
                                                        @if ($periodoyparalelo->periodo_id == $periodo->id && $periodoyparalelo->paralelo_id == $paralelo->id)
                                                            <option value="{{ $periodoacedemico->id }}">
                                                                {{ $periodo->periodo }}
                                                                {{ $paralelo->paralelo }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                @endforeach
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
                            <div class="col">
                                <label for="">Jornada: <span class="text-danger">*</span></label>
                                <select id="inputUnidad" name="jornada_id"
                                    class="form-control @error('jornada_id') is-invalid @enderror"
                                    value="{{ old('jornada_id') }}" required>
                                    <option value="" disabled selected>---</option>
                                    @foreach ($jornadas as $jornada)
                                                <option value="{{ $jornada->id }}">{{ $jornada->namejornada }}</option>
                                            
                                    @endforeach
                                </select>
                                @error('codigomateria')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col">
                                <label for="">Días de clase a la semana: <span class="text-danger">*</span></label>
                                <input name="diasalasemana"
                                    class="form-control @error('diasalasemana') is-invalid @enderror" type="text"
                                    required>
                                @error('diasalasemana')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col">
                                <span class="text-danger">(Una vez creado el syllabus no se podra modificar la información de que se muestra)</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a class="btn btn-danger" href="{{ route('silabos') }}">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Generar Syllabus</button>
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
