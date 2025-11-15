@extends('layouts.panel')

@section('title', 'Ciclos')


@section('content')

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <form action="" method="post">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="nuevoperiodo">Nuevo Ciclo Académico</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <label for="">Fecha de inicio:</label>
                                <div class="input-group date" id="">
                                    <input type="date" name="fechainicio"
                                        class="form-control @error('fechainicio') is-invalid @enderror" required value="{{ old('fechainicio') }}">
                                    @error('fechainicio')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col">
                                <label for="">Fecha de Fin:</label>
                                <div class="input-group date" id="">
                                    <input type="date" name="fechafin"
                                        class="form-control @error('fechafin') is-invalid @enderror" required value="{{ old('fechafin') }}">
                                    @error('fechafin')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <a class="btn btn-danger" href="javascript:history.back()">Cerrar</a>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

@endsection
