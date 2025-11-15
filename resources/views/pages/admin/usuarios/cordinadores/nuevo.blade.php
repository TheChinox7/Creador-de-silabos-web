@extends('layouts.panel')

@section('title', 'Nuevo Cordinador')


@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Nuevo Cordinador</h1>
        <p class="mb-4"></p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <a class="btn btn-danger" href="{{ route('cordinadores') }}"><i class="fa-solid fa-circle-xmark"></i>
                    Cancelar
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead class="table-primary">
                            <tr>
                                <th>Documento</th>
                                <th>Nombre</th>
                                <th>Agregar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($usuarios as $usuario)
                                @foreach ($roles as $rol)
                                    @if (count($rolCord) >= 1)
                                        @foreach ($rolCord as $rolCor)
                                            @if ($rol->model_id != $rolCor->model_id)
                                                @if ($rol->model_id == $usuario->id)
                                                    <tr>
                                                        <td>{{ $usuario->document }}</td>
                                                        <td style="text-transform: uppercase;">{{ $usuario->name }}
                                                            {{ $usuario->lastname }}</td>

                                                        <td>
                                                            <div class="row">
                                                                <div class="col">
                                                                    <form class=""
                                                                        action="{{ route('nuevocordinadorguardado', $usuario->id) }}"
                                                                        method="post">
                                                                        @csrf
                                                                        <button type="submit"
                                                                            class="btn btn-primary col-12"><i
                                                                                class="fa-solid fa-user-plus"></i></button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endif
                                        @endforeach
                                    @else
                                        @if ($rol->model_id == $usuario->id)
                                            <tr>
                                                <td>{{ $usuario->document }}</td>
                                                <td style="text-transform: uppercase;">{{ $usuario->name }}
                                                    {{ $usuario->lastname }}</td>

                                                <td>
                                                    <div class="row">
                                                        <div class="col">
                                                            <form class=""
                                                                action="{{ route('nuevocordinadorguardado', $usuario->id) }}"
                                                                method="post">
                                                                @csrf
                                                                <button type="submit" class="btn btn-primary col-12"><i
                                                                        class="fa-solid fa-user-plus"></i></button>
                                                            </form>
                                                        </div>
                                                    </div>



                                                </td>
                                            </tr>
                                        @endif
                                    @endif
                                    {{-- @foreach ($rolCord as $rolCor)
                                        @if ($rol->model_id != $rolCor->model_id)
                                            @if ($rol->model_id == $usuario->id)
                                                <tr>
                                                    <td>{{ $usuario->document }}</td>
                                                    <td style="text-transform: uppercase;">{{ $usuario->name }}
                                                        {{ $usuario->lastname }}</td>

                                                    <td>
                                                        <div class="row">
                                                            <div class="col">
                                                                <form class=""
                                                                    action="{{ route('nuevocordinadorguardado', $usuario->id) }}"
                                                                    method="post">
                                                                    @csrf
                                                                    <button type="submit" class="btn btn-primary col-12"><i
                                                                            class="fa-solid fa-user-plus"></i></button>
                                                                </form>
                                                            </div>
                                                        </div>



                                                    </td>
                                                </tr>
                                            @endif
                                        @endif
                                    @endforeach --}}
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
    
    @if (session('guardado') == 'no')
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'warning',
                title: 'Ya es Cordinador',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
@endsection
