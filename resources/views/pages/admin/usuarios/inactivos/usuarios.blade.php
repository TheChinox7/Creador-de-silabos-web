@extends('layouts.panel')

@section('title', 'Usuarios Inactivos')

@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Usuarios Inactivos</h1>
        <p class="mb-4"></p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead class="table-primary">
                            <tr>
                                <th>Rol</th>
                                <th>Documento</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Telefono</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($usuarios as $usuario)
                                <tr>
                                    <td>
                                        @foreach ($modelroles as $modelrol)
                                            @if ($modelrol->model_id == $usuario->id)
                                                @foreach ($roles as $rol)
                                                    @if ($modelrol->role_id == $rol->id)
                                                        {{ $rol->name }}
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>{{ $usuario->document }}</td>
                                    <td style="text-transform: uppercase;">{{ $usuario->name }}
                                        {{ $usuario->lastname }}</td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>
                                        @if ($usuario->telefono != '0000000000')
                                            {{ $usuario->telefono }}
                                        @endif
                                    </td>

                                    <td>
                                        <div class="row">
                                            <div class="col">
                                                <form class="deleteform" action="{{ route('editarestado', $usuario->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @if ($usuario->estado == 'Activo')
                                                        <button name="activo" type="submit" class="btn btn-primary"><i
                                                                class="fa-solid fa-eye"></i>
                                                            Activo</button>
                                                    @elseif ($usuario->estado == 'Inactivo')
                                                        <button name="inactivo" type="submit" class="btn btn-secondary"><i
                                                                class="fas fa-low-vision"></i> Inactivo</button>
                                                    @endif
                                                </form>

                                            </div>
                                        </div>



                                    </td>
                                </tr>
                                {{-- @foreach ($modelroles as $modelrol) --}}
                                {{-- @foreach ($roles as $rol) --}}
                                {{-- @if ($modelrol->model_id == $usuario->id) --}}
                                dsds
                                {{-- @endif --}}
                                {{-- @if ($modelrol->model_id == $usuario->id)
                                            
                                        @endif --}}
                                {{-- @endforeach --}}
                                {{-- @endforeach --}}
                            @endforeach


                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>


@endsection
