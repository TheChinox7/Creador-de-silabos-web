@extends('layouts.panel')

@section('title', 'Editar Syllabus')


@section('content')

    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Editar Syllabus</h1>
        </div>
        @include('pages.admin.silabos.nav')


        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="" width="100%" cellspacing="0">
                        <button type="button" class="btn btn-primary mb-3 @error('recurso') is-invalid @enderror"
                            data-toggle="modal" data-target="#static">
                            <i class="fa-solid fa-circle-plus"></i> Nuevo Recurso
                        </button>
                        @error('recurso')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        @include('pages.admin.silabos.modalrecursos')
                        <thead>
                            <tr>
                                <th>Materiales</th>
                                <th>Recursos</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recursos as $recurso)
                                <tr>
                                    <td>
                                        {{ $recurso->material }}
                                    </td>
                                    <td>
                                        {{ $recurso->recurso }}
                                    </td>
                                    <td>
                                        <form
                                            action="{{ route('estrategias.destroyrecurso', [$silabo->id, $recurso->id]) }}"
                                            method="POST">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-danger col-12"> <i
                                                    class="fa-solid fa-trash"></i> Quitar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>


                <div class="table-responsive mt-5">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <button type="button" class="btn btn-primary mb-3 @error('estrategia') is-invalid @enderror"
                            data-toggle="modal" data-target="#staticBackdrop">
                            <i class="fa-solid fa-circle-plus"></i> Nueva Estrategia
                        </button>
                        @error('estrategia')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        @include('pages.admin.silabos.modalestrategias')
                        <thead>
                            <tr>
                                <th>Estrategia Metodológica</th>
                                <th>Finalidad</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($estrategias as $estrategia)
                                <tr>
                                    <td>
                                        {{ $estrategia->estrategia }}
                                    </td>
                                    <td>
                                        {{ $estrategia->finalidad }}
                                    </td>
                                    <td>
                                        <form class="deletemateria"
                                            action="{{ route('estrategias.destroyestrategia', [$silabo->id, $estrategia->id]) }}"
                                            method="POST">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-danger col-12"> <i
                                                    class="fa-solid fa-trash"></i> Quitar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>



                {{-- @if ($estrategias == null)
                    <form action="{{ route('bibliografias.store', $silabo->id) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col">
                                <label for="">Bibliografía Basica <span class="text-danger">*</span></label>
                                <br>
                                <textarea class="form-control" name="basica" id="basica"></textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <label for="">Bibliografía Complementaria <span class="text-danger">*</span></label>
                                <br>
                                <textarea class="form-control" name="complementaria" id="complementaria"></textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <label for="">Webgrafía <span class="text-danger">*</span></label>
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
                                <label for="">Bibliografía Basica <span class="text-danger">*</span></label>
                                <br>
                                <textarea class="form-control" name="basica" id="basica">{{ $estrategias->basica }}</textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <label for="">Bibliografía Complementaria <span class="text-danger">*</span></label>
                                <br>
                                <textarea class="form-control" name="complementaria" id="complementaria">{{ $estrategias->complementaria }}</textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <label for="">Webgrafía <span class="text-danger">*</span></label>
                                <br>
                                <textarea class="form-control" name="webgrafia" id="webgrafia">{{ $estrategias->webgrafia }}</textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <button name="actualizar" class="btn btn-primary mt-2" type="submit">Actualizar</button>
                            </div>
                        </div>
                    </form>
                @endif --}}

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
