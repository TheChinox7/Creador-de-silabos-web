@extends('layouts.panel')

@section('title', 'Paralelo')


@section('content')

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                @foreach ($paralelos as $paralelo)
                    <form action="{{ route('editarparaleloguardado', $paralelo->id) }}" method="post">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="">Editar Paralelo</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="paralelo">Paralelo:</label>
                                    <input type="text" class="form-control @error('paralelo') is-invalid @enderror"
                                        name="paralelo" id="paralelo" value="{{ $paralelo->paralelo }}" required>
                                    @error('paralelo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <a class="btn btn-danger" href="{{ route('paralelos') }}">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Actualizar</button>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>

    </div>

@endsection
