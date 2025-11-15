@extends('layouts.panel')

@section('title', 'Períodos')


@section('content')

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                @foreach ($periodos as $Periodo)
                    <form action="{{ route('editarperiodoguardado', $Periodo->id) }}" method="post">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="">Editar Período</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="inputPeriodo">Período:</label>
                                    <input type="text" class="form-control @error('periodo') is-invalid @enderror"
                                        name="periodo" id="periodo" value="{{ $Periodo->periodo }}" required>
                                    @error('periodo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <a class="btn btn-danger" href="{{route('periodos')}}">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Actualizar</button>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>

    </div>

@endsection
