@extends('layouts.panel')

@section('title', 'Paralelos')



@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Paralelos</h1>
        <p class="mb-4"></p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <form class="form-inline" action="{{ route('nuevoparaleloguardado') }}" method="POST">
                    @csrf
                    <div class="form-group mb-2 mr-2">
                        <label for="paralelo" class="sr-only">Paralelos</label>
                        <input type="text" class="form-control @error('paralelo') is-invalid @enderror" name="paralelo"
                            id="paralelo" required>
                        @error('paralelo')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary mb-2"><i class="fa-solid fa-circle-plus"></i> Nuevo
                        Paralelo</button>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Paralelo</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($paralelos as $paralelo)
                                <tr>
                                    <td style="text-transform: uppercase">
                                        <strong>
                                            Paralelo:
                                        </strong>
                                        {{ $paralelo->paralelo }}
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col"><a class="btn btn-success col-12"
                                                    href="{{ route('editarparalelo', $paralelo->id) }}"><i
                                                        class="fa-solid fa-pen-to-square"></i> Editar</a></div>
                                            <div class="col">
                                                <form class="" action="{{ route('borrarparalelo', $paralelo->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('delete')
                                                    @if ($paralelo->estado == 'Activo')
                                                        <button type="submit" name="desactivar"
                                                            class="btn btn-primary col-12"><i class="fas fa-eye"></i>
                                                            Activo</button>
                                                    @elseif ($paralelo->estado == 'Inactivo')
                                                        <button type="submit" name="activar"
                                                            class="btn btn-secondary col-12"><i
                                                                class="fas fa-low-vision"></i>
                                                            Desactivado</button>
                                                    @endif

                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>


@endsection
