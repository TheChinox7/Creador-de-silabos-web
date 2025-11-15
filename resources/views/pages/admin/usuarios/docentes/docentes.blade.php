@extends('layouts.panel')

@section('title', 'Docentes')

@section('style')
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">


@endsection


@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Docentes</h1>
        <p class="mb-4"></p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <a class="btn btn-primary" href="{{ route('nuevodocente') }}"><i class="fa-solid fa-circle-plus"></i> Nuevo
                    Docente
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead class="table-primary">
                            <tr>
                                <th>Documento</th>
                                <th>Nombre</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $rol)
                                @foreach ($usuarios as $usuario)
                                    @if ($rol->model_id == $usuario->id)
                                        <tr>
                                            <td>{{ $usuario->document }}</td>
                                            <td style="text-transform: uppercase;">{{ $usuario->name }}
                                                {{ $usuario->lastname }}</td>

                                            <td>
                                                <div class="row">
                                                    <div class="col">
                                                        <form class="deleteform"
                                                            action="{{ route('editarestado', $usuario->id) }}"
                                                            method="post">
                                                            @csrf
                                                            @if ($usuario->estado == 'Activo')
                                                                <button name="activo" type="submit"
                                                                    class="btn btn-primary col-12"><i
                                                                        class="fa-solid fa-eye"></i> Activo</button>
                                                            @elseif ($usuario->estado == 'Inactivo')
                                                                <button name="inactivo" type="submit"
                                                                    class="btn btn-secondary col-12"><i
                                                                        class="fas fa-low-vision"></i> Inactivo</button>
                                                            @endif
                                                        </form>

                                                    </div>
                                                    <div class="col">
                                                        <a class="btn btn-success col-12"
                                                            href="{{ route('editardocente', $usuario->id) }}"><i
                                                                class="fa-solid fa-pen-to-square"></i> Editar</a>
                                                    </div>
                                                    <div class="col">

                                                        <a class="btn btn-info col-12"
                                                            href="{{ route('editarmateriasdocente', $usuario->id) }}">
                                                            <i class="fa-regular fa-square-plus"></i> Asignar
                                                            Asignaturas</a>
                                                    </div>
                                                </div>



                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            @endforeach


                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>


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
    <script>
        $('.deleteform').submit(function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Estas seguro?',
                text: "Desactivaras a este Docente!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, Desactivar!'
            }).then((result) => {
                if (result.isConfirmed) {

                    this.submit();
                }
            })

        });
    </script>
@endsection
