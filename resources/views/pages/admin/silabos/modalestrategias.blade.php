<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Nueva Estrategia</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('estrategias.store', $silabo->id) }}" method="POST">
                <div class="modal-body">
                    @csrf
                    <div class="row mt-2 mb-2">
                        <div class="col">
                            <strong>
                                <label for="">Estrategia Metodológica</label>
                            </strong>
                            <input class="form-control" type="text" name="estrategia" required>
                        </div>
                        <div class="col">
                            <strong>
                                <label for="">Finalidad</label>
                            </strong>
                            <input class="form-control" type="text" name="finalidad" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" name="estrategiabtn" class="btn btn-primary">Agregar</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
