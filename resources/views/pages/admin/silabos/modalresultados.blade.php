<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Nuevo Resultado</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('resultados.store', $silabo->id) }}" method="POST">
                <div class="modal-body">
                    @csrf
                    <div class="row mt-2 mb-2">
                        <div class="col-4">
                            <strong>
                                <label for="">Resultados de Aprendizaje de la asignatura</label>
                            </strong>
                            <input class="form-control" type="text" name="resultadoaprendizaje" required>
                        </div>
                        <div class="col-6">
                            <strong>
                                <label for="">Resultados de Aprendizaje del Perfil de Egreso de la Carrera</label>
                            </strong>
                            <input class="form-control" type="text" name="resultadoperfil" required>
                        </div>
                        <div class="col-2">
                            <strong>
                                <label for="">Contribución</label>
                            </strong>
                            <select name="contribucion" class="form-control" id="" required>
                                <option value="Alta">Alto</option>
                                <option value="Media">Media</option>
                                <option value="Baja">Baja</option>
                            </select>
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
