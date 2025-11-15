@extends('layouts.panel')

@section('title', 'Periodos')


@section('content')

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                @foreach ($periodos as $Periodo)
                    <form action="{{ route('editarperiodoguardado', $Periodo->id) }}" method="post">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="">Editar Ciclo Académico</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="inputPeriodo">Período:</label>
                                    <select id="inputPeriodo" name="periodo_id"
                                        class="form-control @error('periodo_id') is-invalid @enderror">
                                        @foreach ($periodos as $periodo)
                                            <option value="{{ $periodo->id }}">{{ $periodo->periodo }}</option>
                                        @endforeach
                                    </select>
                                    @error('periodo_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="inputParalelo">Paralelo:</label>
                                    <select id="inputParalelo" name="paralelo_id"
                                        class="form-control @error('paralelo_id') is-invalid @enderror">
                                        @foreach ($paralelos as $paralelo)
                                            <option value="{{ $paralelo->id }}">{{ $paralelo->paralelo }}</option>
                                        @endforeach
                                    </select>
                                    @error('paralelo_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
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

@endsection
