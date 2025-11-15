<div class="modal fade" id="modalunidades-{{ $contenido->id }}" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Editar Tema</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('silabos.editcontenido', $contenido->id) }}" method="POST">
                <div class="modal-body">
                    @csrf
                    <div class="row mt-2">
                        <div class="col-2">
                            <strong>
                                <label for="">Día y Fecha</label>
                            </strong>
                            <input class="form-control" type="date" name="fechainicio" required
                                value="{{ $contenido->fechainicio }}">
                        </div>
                        <div class="col-2">
                            <strong>

                                <label for="">Hora de inico</label>
                            </strong>
                            <input class="form-control" type="time" name="horainicio" id="" required
                                value="{{ $contenido->horainicio }}">
                        </div>
                        <div class="col-2">
                            <strong>

                                <label for="">Hora de fin</label>
                            </strong>
                            <input class="form-control" type="time" name="horafin" id="" required
                                value="{{ $contenido->horafin }}">
                        </div>
                        <div class="col">
                            <strong>

                                <label for="">Tema o subtema</label>
                            </strong>
                            <input class="form-control" type="text" name="tema" id="" required
                                value="{{ $contenido->tema }}">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <strong><label for="">Recursos</label></strong>
                        <input class="form-control" type="text" name="material" id="" required
                            value="{{ $contenido->material }}">

                        {{-- <div class="col">
                                                    <div class="form-group form-check">
                                                        <input type="checkbox" class="" id="">
                                                        <label class="form-check-label" for="">Plataforma</label>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group form-check">
                                                        <input type="checkbox" class="" id="">
                                                        <label class="form-check-label"
                                                            for="">Diapositivas</label>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group form-check">
                                                        <input type="checkbox" class="" id="">
                                                        <label class="form-check-label" for="">Libro Base</label>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group form-check">
                                                        <input type="checkbox" class="" id="">
                                                        <label class="form-check-label" for="">PEA</label>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group form-check">
                                                        <input type="checkbox" class="" id="">
                                                        <label class="form-check-label" for="">Silabo</label>
                                                    </div>
                                                </div> --}}
                    </div>
                    <div class="row mt-2">
                        <div class="col">
                            <strong>

                                <label for="">H. Docencia</label>
                            </strong>
                            <input class="form-control" type="text" name="horasdocencia" id="horasdocencia" required
                                value="{{ $contenido->horasdocencia }}">
                        </div>
                        <div class="col">
                            <strong>

                                <label for="">H. Práctica</label>
                            </strong>
                            <input class="form-control" type="text" name="horaspractica" id="horaspractica" required
                                value="{{ $contenido->horaspractica }}">
                        </div>
                        <div class="col">
                            <strong>

                                <label for="">H. Autónomas</label>
                            </strong>
                            <input class="form-control" type="text" name="horasautonomas" id="horasautonomas"
                                required value="{{ $contenido->horasautonomas }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" name="update" class="btn btn-primary">Actulalizar Tema</button>
                        <button type="submit" name="delete" class="btn btn-danger">Eliminar Tema</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
