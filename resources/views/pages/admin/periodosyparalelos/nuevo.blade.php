@extends('layouts.panel')

@section('title', 'Periodos')


@section('content')

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <form action="{{route('nuevoperiodoguardado')}}" method="post">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="nuevoperiodo">Nuevo Periodo Academico</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <label for="inputPeriodo">Periodo:</label>
                                <select id="inputPeriodo" name="periodo" class="form-control">
                                    <option selected>Seleccione...</option>
                                    <option value="Primero">Primero</option>
                                    <option value="Segundo">Segundo</option>
                                    <option value="Tercero">Tercero</option>
                                    <option value="Cuarto">Cuarto</option>
                                    <option value="Quinto">Quinto</option>
                                    <option value="Sexto">Sexto</option>
                                    <option value="Septimo">Septimo</option>
                                    <option value="Octavo">Octavo</option>
                                    <option value="Noveno">Noveno</option>
                                    <option value="Decimo">Decimo</option>
                                </select>
                            </div>
                            <div class="col">
                                <label for="inputParalelo">Paralelo:</label>
                                <select id="inputParalelo" name="paralelo" class="form-control">
                                    <option selected>Seleccione...</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                </select>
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
