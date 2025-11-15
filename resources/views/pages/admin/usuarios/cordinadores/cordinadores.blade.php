@extends('layouts.panel')

@section('title', 'Cordinadores')

@section('style')
@endsection


@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Cordinadores</h1>
        <p class="mb-4"></p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <a class="btn btn-primary" href="{{ route('nuevocordinador') }}"><i class="fa-solid fa-circle-plus"></i>
                    Nuevo
                    Cordinador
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
                                                            action="{{ route('borrarcordinador', $usuario->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('delete')
                                                            <button class="btn btn-danger col-12" type="submit"><i
                                                                    class="fa-solid fa-circle-xmark"></i> Quitar</button>
                                                        </form>
                                                    </div>
                                                    <div class="col">
                                                        <a class="btn btn-success col-12"
                                                            href="{{ route('editardocente', $usuario->id) }}"><i
                                                                class="fa-solid fa-pen-to-square"></i> Editar</a>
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

@section('scripts')
    <script>
        $('.deleteform').submit(function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Estas seguro?',
                text: "Borraras este docente de Cordinadores!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, borrar!'
            }).then((result) => {
                if (result.isConfirmed) {

                    this.submit();
                }
            })

        });
    </script>
    @if (session('eliminar') == 'ok')
        <script>
            Swal.fire(
                'Borrado!',
                'El Cordinador ha sido borrado.',
                'success'
            )
        </script>
    @endif
    @if (session('guardado') == 'ok')
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Cordinador agregado',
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
                title: 'Cordinador actualizado',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
@endsection
