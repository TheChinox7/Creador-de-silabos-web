@extends('layouts.panel')

@section('title', 'Unidades')


@section('content')

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                @foreach ($unidad as $unidad)
                <form action="{{route('editarunidadguardada', $unidad->id)}}" method="post">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="">Editar Unidad Curricular</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <label for="">Unidad Curricular:</label>
                                <div class="input-group date" id="">
                                    <input type="text" name="nameunidad" class="form-control" value="{{$unidad->nameunidad}}" required>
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

@endsection
