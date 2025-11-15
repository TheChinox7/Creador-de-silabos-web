@extends('layouts.panel')

@section('title', 'Editar Asignatura Docente')


@section('content')

    @foreach ($usuarios as $usuario)
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Editar Docente : Asignatura</h1>
            </div>
            <nav class="navbar bg-gray-200 mb-4 rounded-2">
                <div class="justify-content-start">
                    <a class="btn btn-sm btn-outline-primary mr-2" href="{{ route('editardocente', $usuario->id) }}">Datos del
                        Docente</a>
                    <a class="btn btn-sm btn-outline-primary active"
                        href="{{ route('editarmateriasdocente', $usuario->id) }}">Asignar Asignaturas</a>
                </div>
            </nav>
            <div class="card shadow mb-4">
                <div style="text-transform: uppercase;" class="card-header">{{ $usuario->name }} {{ $usuario->lastname }}
                </div>
                <div class="card-header py-3">
                    <form class="form-inline" action="{{ route('materiasupdate', $usuario->id) }}" method="POST">
                        @csrf
                        <div class="form-group mb-2 mr-2">
                            <label for="nameformation" class="sr-only">Asignatura</label>
                            <select class="form-control @error('materia_id') is-invalid @enderror" name="materia_id"
                                id="">
                                @foreach ($materias as $materia)
                                    <option value="{{ $materia->id }}">{{ $materia->namemateria }}</option>
                                @endforeach
                            </select>
                            @error('materia_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary mb-2"><i class="fa-solid fa-circle-plus"></i>
                            Agregar</button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Asignatura</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($materiasasignadas as $materiasdedocente)
                                    @foreach ($materias as $materia)
                                        @if ($materiasdedocente->docente_id == $usuario->id)
                                            @if ($materiasdedocente->materia_id == $materia->id)
                                                <tr>
                                                    <td><strong>{{ $materia->namemateria }}</strong>
                                                    </td>
                                                    <td>

                                                        <form class="deletemateria"
                                                            action="{{ route('materiasdelete', [$materiasdedocente->id, $usuario->id]) }}"
                                                            method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-danger col-12"> <i
                                                                    class="fa-solid fa-trash"></i> Quitar</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endif
                                    @endforeach
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>





        </div>
        <script>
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
        <script>
            $('.deletemateria').submit(function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Estas seguro?',
                    text: "Quitar esta Materia del Docente!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Quitar!'
                }).then((result) => {
                    if (result.isConfirmed) {

                        this.submit();
                    }
                })

            });
        </script>
    @endforeach



@endsection
@section('scrips')


    @if (session('eliminar') == 'ok')
        <script>
            Swal.fire(
                'Inactivado!',
                'Docente Inactivado.',
                'success'
            )
        </script>
    @endif
    @if (session('guardado') == 'ok')
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Docente guardado',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
    @if (session('editado') == 'ok')
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Docente actualizado',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
@endsection
