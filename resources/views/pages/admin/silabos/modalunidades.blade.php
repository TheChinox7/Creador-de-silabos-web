<div class="modal fade" id="addunidad-{{ $unidad->id }}-{{ $silabo->id }}" data-backdrop="static" data-keyboard="false"
    tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Editar Unidad</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('silabos.editunidad', [$unidad->id, $silabo->id]) }}" method="POST"
                id="deleteunidad">
                <div class="modal-body">
                    @csrf
                    <div class="row mb-3">
                        <div class="col">
                            <input class="form-control" type="date" placeholder="Fecha de la unidad"
                                name="fechaunidad" required value="{{ $unidad->fechaunidad }}">
                        </div>
                        <div class="col">
                            <input class="form-control" type="number" placeholder="Numero de Unidad" name="numunidad"
                                required value="{{ $unidad->numunidad }}" min="1" step="1"
                                pattern="[0-9]*">
                        </div>
                        <div class="col">
                            <input class="form-control" type="text" placeholder="Nombre De La Unidad" name="titulo"
                                required value="{{ $unidad->titulo }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" name="update" class="btn btn-primary">Actualizar Tema</button>
                        <button type="submit" name="delete" class="btn btn-danger">Borrar Tema</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
