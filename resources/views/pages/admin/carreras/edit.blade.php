@extends('layouts.panel')

@section('title', 'Carreras')


@section('content')

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                @foreach ($carreras as $carrera)
                    <form action="{{ route('editarcarreraguardada', $carrera->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="nuevoperiodo">Editar Carrera</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="">Nombre de la carrera:</label>
                                    <input class="form-control @error('namecarrera') is-invalid @enderror"
                                        name="namecarrera" type="text" value="{{ $carrera->namecarrera }}" required>
                                    @error('namecarrera')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="">Modalidad:</label>
                                    <select id="inputPeriodo" name="modalidad_id"
                                        class="form-control @error('modalidad_id') is-invalid @enderror" value="">
                                        @foreach ($modalidades as $modalidad)
                                            @if ($carrera->modalidad_id == $modalidad->id)
                                                <option value="{{ $modalidad->id }}">{{ $modalidad->namemodalidad }}
                                                </option>
                                            @endif
                                        @endforeach
                                        @foreach ($modalidades as $modalidad)
                                            @if ($carrera->modalidad_id != $modalidad->id)
                                                <option value="{{ $modalidad->id }}">{{ $modalidad->namemodalidad }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('modalidad_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="">Semanas totales clase:</label>
                                    <input class="form-control @error('modalidad_id') is-invalid @enderror"
                                        id="semanasdeclasecarrera" name="semanasdeclasecarrera" type="text"
                                        value="{{ $carrera->semanasdeclasecarrera }}" required>
                                    @error('semanasdeclasecarrera')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <div class="card mb-4 mb-xl-0">
                                        <div class="card-header">Encabezado de la carrera</div>
                                        <div class="card-body text-center">
                                            <img id="picture" class="img-account-profile mb-2"
                                                src="{{ asset($carrera->urlbanner) }}" width="100%">
                                            <div class="small font-italic text-muted mb-4">JPG or PNG hasta 5 MB</div>
                                            <div class="custom-file">
                                                <input type="file" name="urlbanner"
                                                    class="custom-file-input @error('urlbanner') is-invalid @enderror"
                                                    id="file" lang="es">
                                                @error('urlbanner')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                                <label class="custom-file-label" for="customFileLang">Seleccionar
                                                    Imagen</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a class="btn btn-danger" href="javascript:history.back()">Cerrar</a>
                            <button type="submit" class="btn btn-primary">Actualizar</button>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>

    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script type="text/javascript">
        jQuery(document).ready(function() {
            jQuery("#semanasdeclasecarrera").on('input', function(evt) {
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
            });
        });
    </script>
    <script>
        //cambiar imagen
        document.getElementById("file").addEventListener('change', cambiarImagen);

        function cambiarImagen(event) {
            var file = event.target.files[0];

            var reader = new FileReader();
            reader.onload = (event) => {
                document.getElementById("picture").setAttribute('src', event.target.result);
            }
            reader.readAsDataURL(file);
        }
    </script>

@endsection
