@extends('layouts.panel')

@section('title', 'Administradores')

@section('style')
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">


@endsection


@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Administradores</h1>
        <p class="mb-4"></p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <a class="btn btn-primary" href="{{ route('nuevoadministrador') }}"><i class="fa-solid fa-circle-plus"></i>
                    Nuevo
                    Administrador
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
                                                    @if ($usuario->id == 1)
                                                        
                                                    @else
                                                    <div class="col">
                                                        <form class="deleteform"
                                                            action="{{ route('borraradministrador', $usuario->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('delete')
                                                            <button class="btn btn-danger col-12" type="submit"><i
                                                                    class="fa-solid fa-circle-xmark"></i>
                                                                Quitar</button>
                                                        </form>
                                                    </div>
                                                    @endif
                                                    {{-- <div class="col">
                                                        <form class="deleteform"
                                                            action="{{ route('borraradministrador', $usuario->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('delete')
                                                            <button class="btn btn-danger col-12" type="submit"><i
                                                                    class="fa-solid fa-circle-xmark"></i> Quitar</button>
                                                        </form>
                                                    </div> --}}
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
                text: "Borraras este docente de Administradores!",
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
                'El Administrador ha sido borrado.',
                'success'
            )
        </script>
    @endif
    @if (session('guardado') == 'ok')
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Administrador agregado',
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
                title: 'Administrador actualizado',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
@endsection
