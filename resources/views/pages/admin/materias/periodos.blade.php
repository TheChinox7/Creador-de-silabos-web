@extends('layouts.panel')

@section('title', 'Editar Periodos Asignaturas')


@section('content')

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                {{-- <form action="{{ route('editarmateriaguardada', $materia->id) }}" method="POST"> --}}

                <div class="modal-header">
                    <h5 class="modal-title" id="nuevoperiodo">Asignar Periodos : {{ $materia->namemateria }}</h5>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <a class="btn btn-primary" href="{{ route('editarmateria', $materia->id) }}"> Editar
                                Datos</a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="card-header py-3">
                            <form class="form-inline" action="{{ route('periodosupmateria', $materia->id) }}"
                                method="POST">
                                @csrf
                                <div class="form-group mb-2 mr-2">
                                    <select class="form-control @error('periodosyparalelos_id') is-invalid @enderror"
                                        name="periodosyparalelos_id" id="periodosyparalelos_id">
                                        @foreach ($periodosacedemicos as $periodoacedemico)
                                            @foreach ($periodos as $periodo)
                                                @foreach ($paralelos as $paralelo)
                                                    @if ($periodoacedemico->periodo_id == $periodo->id && $periodoacedemico->paralelo_id == $paralelo->id)
                                                        <option value="{{ $periodoacedemico->id }}">{{ $periodo->periodo }}
                                                            {{ $paralelo->paralelo }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            @endforeach
                                        @endforeach
                                    </select>
                                    @error('periodosyparalelos_id')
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
                                            <th>Periodo Academico</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($periodospormaterias as $periodospormateria)
                                            @foreach ($periodosacedemicos as $periodoacedemico)
                                                @if ($periodospormateria->periodosyparalelos_id == $periodoacedemico->id)
                                                    @foreach ($periodos as $periodo)
                                                        @foreach ($paralelos as $paralelo)
                                                            @if ($periodoacedemico->periodo_id == $periodo->id && $periodoacedemico->paralelo_id == $paralelo->id)
                                                                <tr>
                                                                    <td>{{ $periodo->periodo }} {{ $paralelo->paralelo }}
                                                                    </td>
                                                                    <td>
                                                                        <div class="row">
                                                                            <div class="col">
                                                                                <form class=""
                                                                                    action="{{ route('periododestroy', [$periodospormateria->id, $materia->id]) }}"
                                                                                    method="post">
                                                                                    @csrf
                                                                                    @method('delete')
                                                                                    <button type="submit"
                                                                                        class="btn btn-danger col-12"> <i
                                                                                            class="fa-solid fa-trash"></i>
                                                                                        Borrar</button>
                                                                                </form>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    @endforeach
                                                @endif
                                            @endforeach
                                            {{-- @foreach ($periodosselect as $periodosselecto) --}}
                                            {{-- @foreach ($periodos as $periodo)
                                                    @foreach ($paralelos as $paralelo)
                                                        @if ($periodo->id == $periodosselecto->periodo_id)
                                                            @if ($paralelo->id == $periodo_id->paralelo_id)
                                                                <tr>
                                                                    <td>{{ $periodo->periodo }} {{ $paralelo->paralelo }}
                                                                    </td>
                                                                    <td>
                                                                        <div class="row">
                                                                            <div class="col">
                                                                                <a class="btn btn-success col-12"
                                                                                    href=""><i
                                                                                        class="fa-solid fa-pen-to-square"></i>
                                                                                    Editar</a>
                                                                            </div>
                                                                            <div class="col">
                                                                                <form class="" action=""
                                                                                    method="post">
                                                                                    @csrf
                                                                                    @method('delete')
                                                                                    <button type="submit"
                                                                                        class="btn btn-danger col-12"> <i
                                                                                            class="fa-solid fa-trash"></i>
                                                                                        Borrar</button>
                                                                                </form>
                                                                            </div>
                                                                        </div>



                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                @endforeach --}}

                                            {{-- @if ($periodosselect->id == $periodosgeneral->periodosyparalelos_id)
                                                    <tr>
                                                        <td>{{ $periodo->periodo }} {{ $paralelo->paralelo }}</td>
                                                        <td>
                                                            <div class="row">
                                                                <div class="col">
                                                                    <a class="btn btn-success col-12" href=""><i
                                                                            class="fa-solid fa-pen-to-square"></i>
                                                                        Editar</a>
                                                                </div>
                                                                <div class="col">
                                                                    <form class="" action="" method="post">
                                                                        @csrf
                                                                        @method('delete')
                                                                        <button type="submit"
                                                                            class="btn btn-danger col-12"> <i
                                                                                class="fa-solid fa-trash"></i>
                                                                            Borrar</button>
                                                                    </form>
                                                                </div>
                                                            </div>



                                                        </td>
                                                    </tr>
                                                @endif --}}
                                            {{-- @endforeach --}}
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                </div>
                {{-- </form> --}}
            </div>
        </div>

    </div>
    <script>
        ClassicEditor
            .create(document.querySelector('#descripcionmateria'))
            .catch(error => {
                console.error(error);
            });

        ClassicEditor
            .create(document.querySelector('#objetivosmateria'))
            .catch(error => {
                console.error(error);
            });

        ClassicEditor
            .create(document.querySelector('#resultadosmateria'))
            .catch(error => {
                console.error(error);
            });
    </script>

@endsection
@section('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script type="text/javascript">
        jQuery(document).ready(function() {
            jQuery("#horastotales").on('input', function(evt) {
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
            });
        });
    </script>


    @if (session('noguardado') == 'okno')
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'error',
                title: 'Producto no guardado',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif

@endsection
