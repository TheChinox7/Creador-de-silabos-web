<!-- Modal -->
<div class="modal fade" id="static" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Nuevo Recurso</h5>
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

                                <label for="">Material</label>
                            </strong>
                            <select class="form-control" name="material" id="">
                                <option value="MATERIALES CONVENCIONALES">MATERIALES CONVENCIONALES
                                </option>
                                <option value="MATERIALES AUDIOVISUALES">MATERIALES AUDIOVISUALES
                                </option>
                                <option value="NUEVAS TECNOLOGÍAS">NUEVAS TECNOLOGÍAS</option>
                            </select>
                        </div>
                        <div class="col">
                            <strong>
                                <label for="">Recurso</label>
                            </strong>
                            <input class="form-control" name="recurso" type="text" value="{{ old('recurso') }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" name="recursobtn" class="btn btn-primary">Agregar</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
