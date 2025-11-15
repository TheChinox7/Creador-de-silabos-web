@extends('layouts.panel')

@section('title', 'Plan de Clase')


@section('content')

    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            border: 2px solid black;
        }

        .titulo {
            background-color: #9BB2D4
        }
    </style>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Plan De Clase</h1>
        </div>
        @include('pages.admin.plandeclase.nav')
        <div class="row mb-5">
            <div class="">
                <div class="row">
                    <div class="col-6">
                        <label for="">Carrera: <span class="text-danger">*</span></label>
                        <input style="text-transform: capitalize;" type="text"
                            class="form-control @error('ciclo_id') is-invalid @enderror" value="{{ $carrera->namecarrera }}"
                            readonly>
                    </div>
                    <div class="col-3">
                        <label for="">Periodo: <span class="text-danger">*</span></label>
                        <input style="text-transform: capitalize;" type="text"
                            class="form-control @error('ciclo_id') is-invalid @enderror" value="{{ $periodo->periodo }}"
                            readonly>
                    </div>
                    <div class="col-3">
                        <label for="">Paralelo: <span class="text-danger">*</span></label>
                        <input style="text-transform: uppercase;" type="text"
                            class="form-control @error('ciclo_id') is-invalid @enderror" value="{{ $paralelo->paralelo }}"
                            readonly>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                        <label for="">Ciclo Académico: <span class="text-danger">*</span></label>
                        @foreach ($ciclos as $ciclo)
                            @if ($silabo->ciclo_id == $ciclo->id)
                                <input type="text" class="form-control @error('ciclo_id') is-invalid @enderror"
                                    value="{{ $fecha = date('F Y', strtotime($ciclo->fechainicio)) }} - {{ $fecha = date('F Y', strtotime($ciclo->fechafin)) }}"
                                    readonly>
                            @endif
                        @endforeach
                    </div>
                    <div class="col">
                        <label for="">Docente Responsable: <span class="text-danger">*</span></label>
                        <input style="text-transform: capitalize;" type="text"
                            class="form-control @error('ciclo_id') is-invalid @enderror"
                            value="{{ $usuario->tituloacademico }}. {{ $usuario->name }} {{ $usuario->lastname }}" readonly>
                    </div>
                    <div class="col">
                        <label for="">Correo Electronico: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('ciclo_id') is-invalid @enderror"
                            value="{{ $usuario->email }}" readonly>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                        <label for="">Código Institucional: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('ciclo_id') is-invalid @enderror" value="2079"
                            readonly>
                    </div>
                    <div class="col">
                        <label for="">Asignatura: <span class="text-danger">*</span></label>
                        <input style="text-transform: capitalize;" type="text"
                            class="form-control @error('ciclo_id') is-invalid @enderror" value="{{ $materia->namemateria }}"
                            readonly>
                    </div>
                    <div class="col">
                        <label for="">Código de la Asignatura: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('ciclo_id') is-invalid @enderror"
                            value="{{ $materia->codigomateria }}" readonly>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                        <label for="">Horas de la asignatura: <span class="text-danger">*</span></label>
                    </div>
                </div>
                <div class="row mt-1">
                    <div class="col">
                        <label for="">Total: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('ciclo_id') is-invalid @enderror" value="{{ $materia->horastotales }}"
                            readonly>
                    </div>
                    <div class="col">
                        <label for="">Componente Docente: <span class="text-danger">*</span></label>
                        <input style="text-transform: capitalize;" type="text"
                            class="form-control @error('ciclo_id') is-invalid @enderror"
                            value="{{ $horas->totalhorasdocencia }}" readonly>
                    </div>
                    <div class="col">
                        <label for="">Componente práctico: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('ciclo_id') is-invalid @enderror"
                            value="{{ $horas->totalhoraspractica }}" readonly>
                    </div>
                    <div class="col">
                        <label for="">Componente Autónomo: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('ciclo_id') is-invalid @enderror"
                            value="{{ $horas->totalhorasautonomas }}" readonly>
                    </div>
                </div>







                <table style="text-transform: capitalize; margin-top:20px;">
                    <tbody>
                    </tbody>
                </table>

                <table style="text-transform: capitalize; margin-top: 10px;">
                    <tbody>
                        <tr>
                            <td colspan=2><b>Pre-requisitos</b></td>
                            <td colspan=2><b>Co-requisitos</b></td>
                        </tr>
                        <tr>
                            <td><b>Asignatura</b></td>
                            <td>Código</td>
                            <td><b>Asignatura</b></td>
                            <td>Código</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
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
