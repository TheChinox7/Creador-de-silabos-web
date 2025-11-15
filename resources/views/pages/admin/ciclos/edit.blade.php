@extends('layouts.panel')

@section('title', 'Ciclos')


@section('content')

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                @foreach ($ciclos as $ciclo)
                <form action="{{route('editarcicloguardado', $ciclo->id)}}" method="post">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="">Editar Ciclo Académico</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <label for="">Fecha de inicio:</label>
                                <div class="input-group date" id="">
                                    <input type="date" name="fechainicio" class="form-control @error('fechainicio') is-invalid @enderror" value="{{$ciclo->fechainicio}}" required>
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
                                    <input type="date" name="fechafin" class="form-control @error('fechafin') is-invalid @enderror" value="{{$ciclo->fechafin}}" required>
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
                        <a class="btn btn-danger" href="{{route('ciclos')}}">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
                @endforeach
            </div>
        </div>

    </div>

@endsection
