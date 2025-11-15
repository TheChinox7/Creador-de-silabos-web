@extends('layouts.panel')

@section('title', 'Editar Syllabus')

@section('content')

    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Editar Sylabus</h1>
        </div>
        @include('pages.admin.silabos.nav')

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                @if ($horas == null)
                    <form action="{{ route('silabos.asignarhoras', $silabo->id) }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col">
                                <label for="">Hosas De Docencia: <span class="text-danger">*</span> </label>
                                <input class="form-control" type="text" name="totalhorasdocencia" id="totalhorasdocencia"
                                    required>
                            </div>
                            <div class="col">
                                <label for="">Hosas De Practica: <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="totalhoraspractica" required
                                    id="totalhoraspractica">
                            </div>
                            <div class="col">
                                <label for="">Hosas De Autonomo: <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="totalhorasautonomas" required
                                    id="totalhorasautonomas">
                            </div>
                            <div class="col">
                                <label for="">Asignar Horas: <span class="text-danger">*</span></label><br>
                                <button class="btn btn-primary col-12" type="submit"><i
                                        class="fa-solid fa-circle-plus"></i>
                                    Asignar Horas</button>
                            </div>
                            <div class="col">
                                <label for="">Total Horas: <span class="text-danger">*</span></label><br>
                                <input class="form-control" type="text" value="" disabled>
                            </div>
                        </div>
                    </form>
                @else
                    <form action="{{ route('silabos.editarhoras', [$horas->id, $silabo->id]) }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col">
                                <label for="">Hosas De Docencia: <span class="text-danger">*</span> </label>
                                <input class="form-control" type="text" name="totalhorasdocencia" id="totalhorasdocencia"
                                    required value="{{ $horas->totalhorasdocencia }}">
                            </div>
                            <div class="col">
                                <label for="">Hosas De Practica: <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="totalhoraspractica" required
                                    id="totalhoraspractica" value="{{ $horas->totalhoraspractica }}">
                            </div>
                            <div class="col">
                                <label for="">Hosas De Autonomo: <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="totalhorasautonomas" required
                                    id="totalhorasautonomas" value="{{ $horas->totalhorasautonomas }}">
                            </div>
                            <div class="col">
                                <label for="">Asignar Horas: <span class="text-danger">*</span></label><br>
                                <button class="btn btn-primary col-12" type="submit"><i
                                        class="fa-solid fa-circle-plus"></i>
                                    Asignar Horas</button>
                            </div>
                            <div class="col">
                                <label for="">Total Horas: <span class="text-danger">*</span></label><br>
                                <input class="form-control" type="text" value="{{ $horas->totalhorassilabo }}" disabled>
                            </div>
                        </div>
                    </form>
                @endif
                @if ($horas == null)
                    <p style="text-transform: capitalize;" class="btn btn-info mb-3">Horas de la Asignatura =
                        {{ $materia->horastotales }}</p>
                @elseif ($horas->totalhorassilabo == $materia->horastotales)
                    <p style="text-transform: capitalize;" class="btn btn-success mb-3">Las Horas Agregadas Corresponden a
                        Las
                        Horas de la Asignatura = {{ $materia->horastotales }}</p>
                @elseif ($horas->totalhorassilabo != $materia->horastotales)
                    <p style="text-transform: capitalize;" class="btn btn-danger mb-3">Las Horas Agregadas No Corresponden
                        a
                        Las
                        Horas de la Asignatura = {{ $materia->horastotales }}</p>
                @endif



            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table border class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        {{-- @if (count($unidades) >= 1)
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-primary mb-3" data-toggle="modal"
                                data-target="#staticBackdrop">
                                <i class="fa-solid fa-circle-plus"></i> Nuevo Tema
                            </button>
                        @endif --}}
                        @php
                            $valor = 0;
                            $avance = 0;
                        @endphp
                        <!-- Button trigger modal -->
                        @if ($horas == null)
                        @elseif ($horas->totalhorassilabo == $materia->horastotales)
                            <button type="button" class="btn btn-primary mb-3" data-toggle="modal"
                                data-target="#staticBackdrop">
                                <i class="fa-solid fa-circle-plus"></i> Nuevo Tema
                            </button>
                        @elseif ($horas->totalhorassilabo != $materia->horastotales)
                        @endif

                        {{-- <button type="button" class="btn btn-primary mb-3" data-toggle="modal"
                            data-target="#staticBackdrop">
                            <i class="fa-solid fa-circle-plus"></i> Nuevo Tema
                        </button> --}}


                        <!-- Modal -->
                        <div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false"
                            tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="staticBackdropLabel">Nuevo Tema</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('silabos.addcontenido', $silabo->id) }}" method="POST">
                                        <div class="modal-body">
                                            @csrf
                                            <div class="row mt-2">
                                                <div class="col-2">
                                                    <strong>

                                                        <label for="">Día y Fecha</label>
                                                    </strong>
                                                    <input class="form-control @error('fechainicio') is-invalid @enderror"
                                                        type="date" name="fechainicio" required value="{{old('fechainicio')}}">
                                                    @error('fechainicio')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-2">
                                                    <strong>

                                                        <label for="">Hora de inico</label>
                                                    </strong>
                                                    <input class="form-control" type="time" name="horainicio"
                                                        id="" required value="{{old('horainicio')}}">
                                                </div>
                                                <div class="col-2">
                                                    <strong>

                                                        <label for="">Hora de fin</label>
                                                    </strong>
                                                    <input class="form-control" type="time" name="horafin"
                                                        id="" required value="{{old('horafin')}}">
                                                </div>
                                                <div class="col">
                                                    <strong>

                                                        <label for="">Tema o subtema</label>
                                                    </strong>
                                                    <input class="form-control" type="text" name="tema"
                                                        id="" required value="{{old('tema')}}">
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <strong><label for="">Recursos</label></strong>
                                                <input class="form-control" type="text" name="material"
                                                    id="" required value="{{old('material')}}">

                                                {{-- <div class="col">
                                                    <div class="form-group form-check">
                                                        <input type="checkbox" class="" id="">
                                                        <label class="form-check-label" for="">Plataforma</label>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group form-check">
                                                        <input type="checkbox" class="" id="">
                                                        <label class="form-check-label"
                                                            for="">Diapositivas</label>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group form-check">
                                                        <input type="checkbox" class="" id="">
                                                        <label class="form-check-label" for="">Libro Base</label>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group form-check">
                                                        <input type="checkbox" class="" id="">
                                                        <label class="form-check-label" for="">PEA</label>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group form-check">
                                                        <input type="checkbox" class="" id="">
                                                        <label class="form-check-label" for="">Syllabus</label>
                                                    </div>
                                                </div> --}}
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col">
                                                    <strong>

                                                        <label for="">H. Docencia</label>
                                                    </strong>
                                                    <input class="form-control" type="text" name="horasdocencia"
                                                        id="horasdocencia" required value="0">
                                                </div>
                                                <div class="col">
                                                    <strong>

                                                        <label for="">H. Práctica</label>
                                                    </strong>
                                                    <input class="form-control" type="text" name="horaspractica"
                                                        id="horaspractica" required value="0">
                                                </div>
                                                <div class="col">
                                                    <strong>

                                                        <label for="">H. Autónomas</label>
                                                    </strong>
                                                    <input class="form-control" type="text" name="horasautonomas"
                                                        id="horasautonomas" required value="0">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Cerrar</button>
                                                <button type="submit" class="btn btn-primary">Agregar Tema</button>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                        <strong>
                            <thead>
                                <tr>
                                    <th rowspan='2'>día y hora</th>
                                    <th colspan='2'>hora</th>
                                    <th rowspan='2'>tema / subtema</th>
                                    <th rowspan='2'>recursos</th>
                                    <th colspan='4'>horas</th>
                                    <th>%</th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th>inicio</th>
                                    <th>termina</th>
                                    <th>Doc</th>
                                    <th>Prac</th>
                                    <th>Aut</th>
                                    <th>Acum</th>
                                    <th>Avance</th>
                                    <th></th>
                                </tr>
                            </thead>
                        </strong>
                        <tbody>

                            @foreach ($contenidos as $contenido)
                                <tr>
                                    <td>
                                        {{ $contenido->fechainicio }}
                                    </td>
                                    <td>
                                        {{ $contenido->horainicio }}
                                    </td>
                                    <td>
                                        {{ $contenido->horafin }}
                                    </td>
                                    <td>
                                        {{ $contenido->tema }}
                                    </td>
                                    <td>
                                        {{ $contenido->material }}
                                    </td>
                                    <td>
                                        {{ $contenido->horasdocencia }}
                                    </td>
                                    <td>
                                        {{ $contenido->horaspractica }}
                                    </td>
                                    <td>
                                        {{ $contenido->horasautonomas }}
                                    </td>
                                    <td>
                                        {{ $valor = $valor + ($contenido->horasautonomas + $contenido->horaspractica + $contenido->horasdocencia) }}
                                    </td>
                                    <td>
                                        {{ $avance = number_format(($valor / $materia->horastotales) * 100, 0, ',', '.') . '%' }}
                                    </td>
                                    <td>
                                        <a class="flex-sm-fill text-sm-center nav-link active m-2" data-toggle="modal"
                                            data-target="#modalunidades-{{ $contenido->id }}" href=""><i
                                                class="fa-solid fa-pen-to-square"></i> </a>
                                        @include('pages.admin.silabos.modaltemas')

                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
            {{-- <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Asignatura</th>
                                <th>Codigo Asignatura</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div> --}}
            {{-- <div style="text-transform: uppercase;" class="card-header">{{ $silabo->name }} {{ $silabo->lastname }}
            </div>
            <div class="card-header py-3">
                <form class="form-inline" action="{{ route('silabos.createco', $silabo->id) }}" method="POST">
                    @csrf
                    <div class="form-group mb-2 mr-2">
                        <label for="nameformation" class="sr-only">Asignatura</label>
                        <select class="form-control" name="materia_id" id="">
                            @foreach ($materias as $materia)
                                <option value="{{ $materia->id }}">{{ $materia->namemateria }}</option>
                            @endforeach

                        </select>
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
                                <th>Codigo Asignatura</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($correquisitos as $correquisito)
                                @foreach ($materias as $materia)
                                    @if ($materia->id == $correquisito->materia_id)
                                        <tr>
                                            <td>
                                                {{ $materia->namemateria }}
                                            </td>
                                            <td>
                                                {{ $materia->codigomateria }}
                                            </td>
                                            <td>

                                                <form class="deletemateria"
                                                    action="{{ route('silabos.quitarco', $silabo->id) }}" method="POST">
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
            </div> --}}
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
    @if (session('editar') == 'contenido')
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Tema actualizado',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
    @if (session('eliminar') == 'contenido')
        <script>
            Swal.fire(
                'Borrado!',
                'Unidad borrada.',
                'success'
            )
        </script>
    @endif
    @if (session('editado') == 'unidad')
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Unidad actualizada',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
    @if (session('eliminar') == 'unidad')
        <script>
            Swal.fire(
                'Borrado!',
                'Unidad borrada.',
                'success'
            )
        </script>
    @endif
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script type="text/javascript">
        jQuery(document).ready(function() {
            jQuery("#totalhorasdocencia").on('input', function(evt) {
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
            });
        });
        jQuery(document).ready(function() {
            jQuery("#totalhoraspractica").on('input', function(evt) {
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
            });
        });
        jQuery(document).ready(function() {
            jQuery("#totalhorasautonomas").on('input', function(evt) {
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
            });
        });


        //
        jQuery(document).ready(function() {
            jQuery("#horasdocencia").on('input', function(evt) {
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
            });
        });

        jQuery(document).ready(function() {
            jQuery("#horaspractica").on('input', function(evt) {
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
            });
        });

        jQuery(document).ready(function() {
            jQuery("#horasautonomas").on('input', function(evt) {
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
            });
        });
    </script>
@endsection
