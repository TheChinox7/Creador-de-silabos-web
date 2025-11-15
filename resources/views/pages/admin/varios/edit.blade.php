@extends('layouts.panel')

@if (Route::is('editarmodalidad'))
    @section('title', 'Modalidades')
@else
    @if (Route::is('editarjornada'))
        @section('title', 'Jornadas')
    @endif
@endif


@section('content')

    @if (Route::is('editarmodalidad'))
        <div class="container-fluid">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    @foreach ($modalidades as $modalidad)
                        <form action="{{ route('editarmodalidadguardada', $modalidad->id) }}" method="post">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="">Editar Campo de Modalidad</h5>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col">
                                        <label for="">Modalidad:</label>
                                        <div class="input-group date" id="">
                                            <input type="text" name="namemodalidad" class="form-control"
                                                value="{{ $modalidad->namemodalidad }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <a class="btn btn-danger" href="javascript:history.back()">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Actualizar</button>
                            </div>
                        </form>
                    @endforeach
                </div>
            </div>

        </div>
    @else
        @if (Route::is('editarjornada'))
        <div class="container-fluid">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    @foreach ($jornadas as $jornada)
                        <form action="{{ route('editarjornadaguardada', $jornada->id) }}" method="post">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="">Editar Campo de Jornada</h5>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col">
                                        <label for="">Jornada:</label>
                                        <div class="input-group date" id="">
                                            <input type="text" name="namejornada" class="form-control"
                                                value="{{ $jornada->namejornada }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <a class="btn btn-danger" href="javascript:history.back()">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Actualizar</button>
                            </div>
                        </form>
                    @endforeach
                </div>
            </div>

        </div>
        @endif
    @endif




@endsection
