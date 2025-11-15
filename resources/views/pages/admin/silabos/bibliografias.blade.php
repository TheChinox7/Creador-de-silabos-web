@extends('layouts.panel')

@section('title', 'Editar Syllabus')


@section('content')

    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Editar Sylabus</h1>
        </div>
        @include('pages.admin.silabos.nav')


        <div class="card shadow">
            <div class="card-body">
                @if ($bibliografia == null)
                    <form action="{{ route('bibliografias.store', $silabo->id) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col">
                                <label for="">Bibliografía Básica <span class="text-danger"></span></label>
                                <br>
                                <textarea class="form-control" name="basica" id="basica"></textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <label for="">Bibliografía Complementaria <span class="text-danger"></span></label>
                                <br>
                                <textarea class="form-control" name="complementaria" id="complementaria"></textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <label for="">Webgrafía <span class="text-danger"></span></label>
                                <br>
                                <textarea class="form-control" name="webgrafia" id="webgrafia"></textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <button name="guardar" class="btn btn-primary mt-2" type="submit">Guardar</button>
                            </div>
                        </div>
                    </form>
                @else
                    <form action="{{ route('bibliografias.store', $silabo->id) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col">
                                <label for="">Bibliografia Básica <span class="text-danger"></span></label>
                                <br>
                                <textarea class="form-control" name="basica" id="basica">{{ $bibliografia->basica }}</textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <label for="">Bibliografía Complementaria <span class="text-danger">    </span></label>
                                <br>
                                <textarea class="form-control" name="complementaria" id="complementaria">{{ $bibliografia->complementaria }}</textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <label for="">Webgrafía <span class="text-danger"></span></label>
                                <br>
                                <textarea class="form-control" name="webgrafia" id="webgrafia">{{ $bibliografia->webgrafia }}</textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <button name="actualizar" class="btn btn-primary mt-2" type="submit">Actualizar</button>
                            </div>
                        </div>
                    </form>
                @endif

            </div>
        </div>

    @endsection

    @section('scripts')
        <script>
            ClassicEditor
                .create(document.querySelector('#basica'))
                .catch(error => {
                    console.error(error);
                });

            ClassicEditor
                .create(document.querySelector('#complementaria'))
                .catch(error => {
                    console.error(error);
                });

            ClassicEditor
                .create(document.querySelector('#webgrafia'))
                .catch(error => {
                    console.error(error);
                });
        </script>
        @if (session('eliminar') == 'ok')
            <script>
                Swal.fire(
                    'Borrado!',
                    'El Docente ha sido borrado.',
                    'success'
                )
            </script>
        @endif
        @if (session('guardado') == 'ok')
            <script>
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Docente agregado',
                    showConfirmButton: false,
                    timer: 1500
                })
            </script>
        @endif
        @if (session('editar') == 'contenido')
            <script>
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Tema actualizado',
                    showConfirmButton: false,
                    timer: 1500
                })
            </script>
        @endif
        @if (session('eliminar') == 'contenido')
            <script>
                Swal.fire(
                    'Borrado!',
                    'Unidad borrada.',
                    'success'
                )
            </script>
        @endif
        @if (session('editado') == 'unidad')
            <script>
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Unidad actualizada',
                    showConfirmButton: false,
                    timer: 1500
                })
            </script>
        @endif
        @if (session('eliminar') == 'unidad')
            <script>
                Swal.fire(
                    'Borrado!',
                    'Unidad borrada.',
                    'success'
                )
            </script>
        @endif
    @endsection
