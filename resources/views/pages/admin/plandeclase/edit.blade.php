@extends('layouts.panel')

@section('title', 'Plan de Clase')


@section('content')

    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Generar Plna De Clase</h1>
        </div>
        @include('pages.admin.plandeclase.nav')
        <form action="{{ route('plan.update', [$silabo->id, $plan->id]) }}" method="POST">
            @csrf
            <div class="row">
                <div class="col">
                    <label for="">N°</label>
                    <input class="form-control" type="text" name="" id="" readonly
                        value="{{ $plan->numero_plan }}">
                </div>
                <div class="col">
                    <label for="">AVANCE</label>
                    <input class="form-control" type="text" name="" id=""
                        value="@if ($plan->avance_plan == null) 0h
            @else
                {{ $plan->avance_plan }}h @endif"
                        readonly>
                </div>
                <div class="col">
                    <label for="">FECHA DESDE</label>
                    <select class="form-control text-dark" name="fechadesde_plan" id="">
                        @foreach ($contenidos as $contenido)
                            <option value="{{ $contenido->fechainicio }}">{{ $contenido->fechainicio }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col">
                    <label for="">FECHA HASTA</label>
                    <select class="form-control text-dark" name="fechahasta_plan" id="">
                        @foreach ($contenidos as $contenido)
                            <option value="{{ $contenido->fechainicio }}">{{ $contenido->fechainicio }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col">
                    <label for="">H. DOC</label>
                    <input class="form-control" type="text" name="" id="" readonly>
                </div>
                <div class="col">
                    <label for="">H. PR</label>
                    <input class="form-control" type="text" name="" id="" readonly>
                </div>
                <div class="col">
                    <label for="">H. AU</label>
                    <input class="form-control" type="text" name="" id="" readonly>
                </div>
                <div class="col">
                    <label for="">TOTAL, DOC + PR + AU</label>
                    <input class="form-control" type="text" name="" id="" readonly>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col">
                    <label for="">TÍTULO DE LA UNIDAD/CAPITULO</label>
                    <select class="form-control" name="titulouni_plan" id="">
                        @foreach ($contenidos as $contenido)
                            <option value="{{ $contenido->tema }}">{{ $contenido->tema }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col">
                    <label for="">RESULTADO DE APRENDIZAJE</label>
                    <select class="form-control" name="resultados_plan" id="">
                        @foreach ($resultados as $resultado)
                            <option value="{{ $resultado->resultadoaprendizaje }}">{{ $resultado->resultadoaprendizaje }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col">
                    <label for="">OBJETIVOS:</label>
                    <input class="form-control" type="text" name="objetivos_plan" value="{{ $plan->objetivos_plan }}">
                </div>
            </div>

            <div class="row mt-4">
                <label for="">EVALUACIÓN</label>
                <div class="col">
                    <label for="">Técnica:</label>
                    <input class="form-control" type="text" name="tecnica_plan" value="{{ $plan->tecnica_plan }}">
                </div>
                <div class="col">
                    <label for="">Instrumento:</label>
                    <input class="form-control" type="text" name="instrumento_plan"
                        value="{{ $plan->instrumento_plan }}">
                </div>
            </div>
            <div class="row mt-4">
                <div class="col">
                    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> Guardar</button>
                </div>
            </div>

        </form>
        <div class="row mt-4">
            <div class="col">
                <label for="">CONTENIDOS/TEMAS:</label> <br>
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                    <i class="fa-solid fa-plus"></i> Agregar
                </button>

                <!-- Modal -->
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Agregar contenido/tema</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                @foreach ($contenidos as $contenido)
                                    <form action="{{ route('plan.add', [$plan->id, $contenido->id]) }}" method="POST">
                                        @csrf
                                        <table class="mt-1 table" id="" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>{{ $contenido->fechainicio }}</th>
                                                    <th>{{ $contenido->tema }}</th>
                                                    <th><button class="btn btn-success" type="submit"><i
                                                                class="fa-solid fa-plus"></i></button></th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </form>
                                @endforeach
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <textarea class="form-control" name="" id="" cols="30" rows="5"></textarea> --}}
                <table class="mt-1" id="" width="100%" cellspacing="0">
                    <thead>
                        @foreach ($temasdeplan as $temasdeplan)
                            @foreach ($contenidos as $contenido)
                                @if ($temasdeplan->contenido_id == $contenido->id)
                                    <tr>
                                        <th>{{ $contenido->tema }}</th>
                                        <th><a class="btn btn-danger" href="{{route('plan.delete', $temasdeplan->id)}}">Borrar</a></th>
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach

                    </thead>
                </table>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col">
                <label for="">ESTRATEGIAS METODOLÓGICAS:</label>
                <textarea class="form-control" name="" id="" cols="30" rows="5"></textarea>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col">
                <label for="">RECURSOS/OBJETOS DE APRENDIZAJE:</label>
                <textarea class="form-control" name="" id="" cols="30" rows="5"></textarea>
            </div>
        </div>



        <div class="row mb-3">
            <div>
                <table width="100%">
                    <tbody style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                        {{-- <tr>
                            <td style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">N°</b></p>
                            </td>
                            <td style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b>{{ $plan->numero_plan }}</b></p>
                            </td>
                            <td style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">AVANCE</b></p>
                            </td>
                            <td style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b>
                                        @if ($plan->avance_plan == null)
                                            0h
                                        @else
                                            {{ $plan->avance_plan }}h
                                        @endif
                                    </b></p>
                            </td>
                            <td colspan=2
                                style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">FECHA DESDE</b></p>
                            </td>
                            <td colspan=2 style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">
                                        <select class="form-control text-dark" name="" id="">
                                            @foreach ($contenidos as $contenido)
                                                <option value="{{ $contenido->fechainicio }}">
                                                    {{ $contenido->fechainicio }}
                                                </option>
                                            @endforeach
                                        </select></b></p>
                            </td>
                            <td colspan=2
                                style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">FECHA HASTA</b></p>
                            </td>
                            <td colspan=2 style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">
                                        <select class="form-control text-dark" name="" id="">
                                            @foreach ($contenidos as $contenido)
                                                <option value="{{ $contenido->fechainicio }}">
                                                    {{ $contenido->fechainicio }}
                                                </option>
                                            @endforeach
                                        </select></b></p>
                            </td>
                            <td style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">H. DOC</b></p>
                            </td>
                            <td style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b>0</b></p>
                            </td>
                            <td style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">H. PR</b></p>
                            </td>
                            <td style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b>0</b></p>
                            </td>
                            <td style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">H. AU</b></p>
                            </td>
                            <td style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b>0</b></p>
                            </td>
                            <td style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">TOTAL, DOC + PR + AU</b></p>
                            </td>
                            <td style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b>0</b></p>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="10"
                                style="border:solid black 1.0pt;
                  border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;">
                                <p align="left"><b style="color:black;">TÍTULO DE LA UNIDAD/CAPITULO</b></p>
                                <select class="form-control" name="" id="">
                                    @foreach ($contenidos as $contenido)
                                        <option value="{{ $contenido->tema }}">{{ $contenido->tema }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td colspan="10" valign="top"
                                style="border:solid black 1.0pt;
                  border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;">
                                <p align="left"><b style="color:black;">RESULTADO DE APRENDIZAJE</b></p>
                                <select class="form-control" name="" id="">
                                    @foreach ($contenidos as $contenido)
                                        <option value="{{ $contenido->tema }}">{{ $contenido->tema }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="20"
                                style="border:solid black 1.0pt;
                  border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;">
                                <p align="left"><b style="color:black;">OBJETIVOS:</b></p>
                                <p><input class="form-control" type="text"></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="20" valign="top"
                                style="border:solid black 1.0pt;
                  border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;
                  background:#DAEDF3;">
                                <p class="TableParagraph" align="center"
                                    style="margin-top:0cm;margin-right:165.05pt;
                  margin-bottom:0cm;margin-left:167.6pt;margin-bottom:.0001pt;text-align:center;
                  line-height:11.6pt;mso-line-height-rule:exactly">
                                    <b style="mso-bidi-font-weight:
                  normal"><span lang="ES"
                                            style="color:black;mso-color-alt:windowtext;mso-font-width:
                  80%">PROCESO
                                            DIDÁCTICO</span><span lang="ES">
                                        </span></b>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="8"
                                style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">CONTENIDOS/TEMAS</b></p>
                            </td>
                            <td colspan="6"
                                style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">ESTRATEGIAS METODOLÓGICAS</b></p>
                            </td>
                            <td colspan="6"
                                style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">RECURSOS/OBJETOS DE APRENDIZAJE</b></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="8" style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <ul style="color:black;">
                                    <li>
                                        <p align="justify">Socialización del syllabus Indicaciones
                                            generales,
                                            calificaciones, trabajos.</p>
                                    </li>
                                </ul>
                            </td>
                            <td colspan="6" style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <ul style="color:black;">
                                    <li>
                                        <p align="justify">Socialización de instrumentos curriculares y Evaluación</p>
                                    </li>
                                    <li>
                                        <p align="justify">Presentación de contenidos</p>
                                    </li>
                                </ul>
                            </td>
                            <td colspan="6" style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <ul style="color:black;">
                                    <li>
                                        <p align="justify">recurso</p>
                                    </li>
                                    <li>
                                        <p align="justify">recurso</p>
                                    </li>
                                    <li>
                                        <p align="justify">recurso</p>
                                    </li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="20" style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="left"><b style="color:black;">EVALUACIÓN</b></p>
                                <div class="row">
                                    <div class="col">
                                        <p align="left"><b style="color:black;">Técnica: <input class="form-control"
                                                    type="text"></b></p>
                                    </div>
                                    <div class="col">
                                        <p align="left"><b style="color:black;">Instrumento: <input
                                                    class="form-control" type="text"></b></p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr style="mso-yfti-irow:7;height:12.55pt">
                            <td width="984" colspan="20" valign="top"
                                style="width:737.85pt;border:solid black 1.0pt;
                  border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;
                  background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:12.55pt">
                                <p class="TableParagraph" align="center"
                                    style="margin-top:0cm;margin-right:165.1pt;
                  margin-bottom:0cm;margin-left:167.6pt;margin-bottom:.0001pt;text-align:center;
                  line-height:11.6pt;mso-line-height-rule:exactly">
                                    <b style="mso-bidi-font-weight:
                  normal"><span lang="ES"
                                            style="color:black;mso-color-alt:windowtext;mso-font-width:
                  80%">COMPONENTE<span
                                                style="letter-spacing:.8pt"> </span>DE<span style="letter-spacing:.85pt">
                                            </span>APRENDIZAJE<span style="letter-spacing:
                  .85pt">
                                            </span>AUTÓNOMO<span style="letter-spacing:1.0pt"> </span>/<span
                                                style="letter-spacing:.9pt"> </span>ACTIVIDADES<span
                                                style="letter-spacing:
                  .85pt"> </span>PREVIAS<span
                                                style="letter-spacing:.85pt"> </span>SIGUIENTE<span
                                                style="letter-spacing:.95pt"> </span>SEMANA</span><span lang="ES">
                                            <o:p></o:p>
                                        </span></b>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"
                                style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="left"><b style="color:black;">ACTIVIDAD INDIVIDUAL</b></p>
                            </td>
                            <td colspan="1" style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;">X</b></p>
                            </td>
                            <td colspan="8" rowspan="4" valign="top"
                                style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="left"><b style="color:black;">Metodología/Indicaciones</b></p>
                                <textarea name="" id="" width='100%'></textarea>
                            </td>
                            <td colspan="7" rowspan="4" valign="top"
                                style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="left"><b style="color:black;">Producto entregable por el estudiante</b></p>
                                <textarea name="" id=""></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"
                                style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="left"><b style="color:black;">ACTIVIDAD COLABORATIVA</b></p>
                            </td>
                            <td colspan="1" style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;"></b></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"
                                style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="left"><b style="color:black;">TIEMPO DE DEDICACIÓN</b></p>
                            </td>
                            <td colspan="1" style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;"><input type="text"></b></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"
                                style="background: #DAEDF3; border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="left"><b style="color:black;">FECHA DE PRESENTACIÓN</b></p>
                            </td>
                            <td colspan="1" style="border:solid black 1.0pt; mso-border-alt:solid black .5pt;">
                                <p align="center"><b style="color:black;"><input type="date" name=""
                                            id=""></b></p>
                            </td>
                        </tr> --}}
                        {{-- <tr style="mso-yfti-irow:10;height:12.55pt">
                            <td width="187" colspan="4" valign="top"
                                style="width:140.05pt;border:solid black 1.0pt;
                  border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;
                  background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:12.55pt">
                                <p class="TableParagraph" style="line-height:11.6pt;mso-line-height-rule:exactly"><b
                                        style="mso-bidi-font-weight:normal"><span lang="ES"
                                            style="color:black;
                  mso-color-alt:windowtext;mso-font-width:80%">TIEMPO<span
                                                style="letter-spacing:
                  .65pt"> </span>DE<span
                                                style="letter-spacing:.65pt"> </span>DEDICACIÓN</span><span
                                            lang="ES">
                                            <o:p></o:p>
                                        </span></b></p>
                            </td>
                            <td width="75" valign="top"
                                style="width:56.6pt;border-top:none;border-left:none;
                  border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:
                  solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;
                  padding:0cm 0cm 0cm 0cm;height:12.55pt">
                                <p class="TableParagraph" align="center"
                                    style="margin-top:0cm;margin-right:1.95pt;
                  margin-bottom:0cm;margin-left:2.45pt;margin-bottom:.0001pt;text-align:center;
                  line-height:11.6pt;mso-line-height-rule:exactly">
                                    <span lang="ES"
                                        style="font-family:&quot;Arial MT&quot;,sans-serif;mso-hansi-font-family:Arial;
                  mso-font-width:80%">4<span
                                            style="letter-spacing:.25pt"> </span>horas</span><span lang="ES"
                                        style="font-family:&quot;Arial MT&quot;,sans-serif;mso-hansi-font-family:Arial">
                                        <o:p></o:p>
                                    </span>
                                </p>
                            </td>
                        </tr>
                        <tr style="mso-yfti-irow:11;height:12.55pt">
                            <td width="187" colspan="4" valign="top"
                                style="width:140.05pt;border:solid black 1.0pt;
                  border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;
                  background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:12.55pt">
                                <p class="TableParagraph" style="line-height:11.6pt;mso-line-height-rule:exactly"><b
                                        style="mso-bidi-font-weight:normal"><span lang="ES"
                                            style="color:black;
                  mso-color-alt:windowtext;mso-font-width:80%">FECHA<span
                                                style="letter-spacing:
                  .65pt"> </span>DE<span
                                                style="letter-spacing:.7pt"> </span>PRESENTACIÓN</span><span
                                            lang="ES">
                                            <o:p></o:p>
                                        </span></b></p>
                            </td>
                            <td width="75" valign="top"
                                style="width:56.6pt;border-top:none;border-left:none;
                  border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:
                  solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;
                  padding:0cm 0cm 0cm 0cm;height:12.55pt">
                                <p class="TableParagraph" align="center"
                                    style="margin-top:0cm;margin-right:1.9pt;
                  margin-bottom:0cm;margin-left:2.55pt;margin-bottom:.0001pt;text-align:center;
                  line-height:11.6pt;mso-line-height-rule:exactly">
                                    <span lang="ES"
                                        style="font-family:&quot;Arial MT&quot;,sans-serif;mso-hansi-font-family:Arial;
                  mso-font-width:90%">14/06/2021</span><span
                                        lang="ES"
                                        style="font-family:&quot;Arial MT&quot;,sans-serif;
                  mso-hansi-font-family:Arial">
                                        <o:p></o:p>
                                    </span>
                                </p>
                            </td>
                        </tr>
                        <tr style="mso-yfti-irow:12;height:36.7pt">
                            <td width="488" colspan="10" valign="top"
                                style="width:366.15pt;border:solid black 1.0pt;
                  border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;
                  padding:0cm 0cm 0cm 0cm;height:36.7pt">
                                <p class="TableParagraph"
                                    style="margin-top:.05pt;line-height:9.2pt;mso-line-height-rule:
                  exactly">
                                    <b style="mso-bidi-font-weight:normal"><span lang="ES"
                                            style="font-size:8.0pt;mso-bidi-font-size:11.0pt;mso-font-width:90%">BIBLIOGRAFÍA</span></b><b
                                        style="mso-bidi-font-weight:normal"><span lang="ES"
                                            style="font-size:8.0pt;
                  mso-bidi-font-size:11.0pt">
                                            <o:p></o:p>
                                        </span></b>
                                </p>
                                <p class="TableParagraph"
                                    style="margin-top:0cm;margin-right:6.85pt;margin-bottom:
                  0cm;margin-left:41.4pt;margin-bottom:.0001pt;text-indent:-18.0pt;line-height:
                  13.4pt;mso-line-height-rule:exactly;mso-list:l3 level1 lfo1;tab-stops:41.4pt 41.45pt">
                                    <!--[if !supportLists]--><span lang="ES"
                                        style="font-family:Symbol;mso-fareast-font-family:Symbol;mso-bidi-font-family:
                  Symbol"><span
                                            style="mso-list:Ignore">·<span
                                                style="font:7.0pt &quot;Times New Roman&quot;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            </span></span></span>
                                    <!--[endif]--><span lang="ES"
                                        style="font-family:&quot;Calibri&quot;,sans-serif;
                  mso-bidi-font-family:Arial">Torres
                                        <span class="SpellE">Remon</span>, A.
                                        (2012). <i style="mso-bidi-font-style:normal">Programación Orientada a
                                            Objetos con Visual<span style="letter-spacing:-2.35pt"> </span>Basic<span
                                                style="letter-spacing:-.05pt"> </span>2012. </i>Lima,<span
                                            style="letter-spacing:
                  -.1pt"> </span>Perú:<span
                                            style="letter-spacing:-.1pt"> </span>MACRO E.I.R.L.<o:p></o:p></span>
                                </p>
                            </td>
                            <td width="496" colspan="9" valign="top"
                                style="width:371.7pt;border-top:none;
                  border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
                  mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;
                  mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:36.7pt">
                                <p class="TableParagraph"
                                    style="margin-top:.05pt;margin-right:0cm;margin-bottom:
                  0cm;margin-left:6.0pt;margin-bottom:.0001pt">
                                    <b style="mso-bidi-font-weight:
                  normal"><span lang="ES"
                                            style="font-size:8.0pt;mso-bidi-font-size:11.0pt;
                  mso-font-width:80%">WEB<span
                                                style="letter-spacing:.2pt"> </span>GRAFÍA</span></b><b
                                        style="mso-bidi-font-weight:normal"><span lang="ES"
                                            style="font-size:8.0pt;
                  mso-bidi-font-size:11.0pt">
                                            <o:p></o:p>
                                        </span></b>
                                </p>
                            </td>
                        </tr>
                        <tr style="mso-yfti-irow:13;mso-yfti-lastrow:yes;height:50.5pt">
                            <td width="488" colspan="10" valign="top"
                                style="width:366.15pt;border:solid black 1.0pt;
                  border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;
                  padding:0cm 0cm 0cm 0cm;height:50.5pt">
                                <p class="TableParagraph" style="margin-left:0cm"><b
                                        style="mso-bidi-font-weight:
                  normal"><span lang="ES"
                                            style="font-size:12.0pt;mso-bidi-font-size:11.0pt;
                  font-family:&quot;Times New Roman&quot;,serif;mso-hansi-font-family:Arial;mso-bidi-font-family:
                  Arial">
                                            <o:p>&nbsp;</o:p>
                                        </span></b></p>
                                <p class="TableParagraph"
                                    style="margin-top:.45pt;margin-right:0cm;margin-bottom:
                  0cm;margin-left:0cm;margin-bottom:.0001pt">
                                    <b style="mso-bidi-font-weight:
                  normal"><span lang="ES"
                                            style="font-size:9.5pt;mso-bidi-font-size:11.0pt;
                  font-family:&quot;Times New Roman&quot;,serif;mso-hansi-font-family:Arial;mso-bidi-font-family:
                  Arial">
                                            <o:p>&nbsp;</o:p>
                                        </span></b>
                                </p>
                                <p class="TableParagraph" align="center"
                                    style="margin-top:0cm;margin-right:134.05pt;
                  margin-bottom:0cm;margin-left:135.2pt;margin-bottom:.0001pt;text-align:center;
                  line-height:12.65pt;mso-line-height-rule:exactly">
                                    <span lang="ES"
                                        style="font-family:&quot;Arial MT&quot;,sans-serif;mso-font-width:80%">Ing.<span
                                            style="letter-spacing:.35pt"> </span>Juan<span style="letter-spacing:.4pt">
                                        </span>Espín<span style="letter-spacing:.3pt"> </span>M.,<span
                                            style="letter-spacing:.3pt"> </span>Mg.</span><span lang="ES"
                                        style="font-family:&quot;Arial MT&quot;,sans-serif">
                                        <o:p></o:p>
                                    </span>
                                </p>
                                <p class="TableParagraph" align="center"
                                    style="margin-top:0cm;margin-right:134.0pt;
                  margin-bottom:0cm;margin-left:135.2pt;margin-bottom:.0001pt;text-align:center;
                  line-height:11.7pt;mso-line-height-rule:exactly">
                                    <b style="mso-bidi-font-weight:
                  normal"><span lang="ES"
                                            style="mso-font-width:90%">DOCENTE</span><span lang="ES">
                                            <o:p></o:p>
                                        </span></b>
                                </p>
                            </td>
                            <td width="496" colspan="9" valign="top"
                                style="width:371.7pt;border-top:none;
                  border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
                  mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;
                  mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:50.5pt">
                                <p class="TableParagraph"
                                    style="margin-top:.05pt;margin-right:0cm;margin-bottom:
                  0cm;margin-left:0cm;margin-bottom:.0001pt">
                                    <b style="mso-bidi-font-weight:
                  normal"><span lang="ES"
                                            style="font-size:1.0pt;mso-bidi-font-size:11.0pt;
                  font-family:&quot;Times New Roman&quot;,serif;mso-hansi-font-family:Arial;mso-bidi-font-family:
                  Arial">
                                            <o:p>&nbsp;</o:p>
                                        </span></b>
                                </p>
                                <p class="TableParagraph" style="margin-left:123.3pt"><span lang="ES"
                                        style="font-size:10.0pt;mso-bidi-font-size:11.0pt;font-family:&quot;Times New Roman&quot;,serif;
                  mso-hansi-font-family:Arial;mso-bidi-font-family:Arial">
                                        <o:p>&nbsp;</o:p>
                                    </span></p>
                                <p class="TableParagraph" style="margin-left:123.3pt"><span lang="ES"
                                        style="font-size:10.0pt;mso-bidi-font-size:11.0pt;font-family:&quot;Times New Roman&quot;,serif;
                  mso-hansi-font-family:Arial;mso-bidi-font-family:Arial">
                                        <o:p>&nbsp;</o:p>
                                    </span></p>
                                <p class="TableParagraph" align="center"
                                    style="margin-top:0cm;margin-right:118.95pt;
                  margin-bottom:0cm;margin-left:122.1pt;margin-bottom:.0001pt;text-align:center;
                  line-height:11.05pt;mso-line-height-rule:exactly">
                                    <b style="mso-bidi-font-weight:
                  normal"><span lang="ES"
                                            style="mso-font-width:80%">REPRESENTANTE<span style="letter-spacing:.75pt">
                                            </span>DE<span style="letter-spacing:.75pt"> </span>CURSO</span><span
                                            lang="ES">
                                            <o:p></o:p>
                                        </span></b>
                                </p>
                            </td>
                        </tr> --}}
                        <!--[if !supportMisalignedColumns]-->
                        {{-- <tr height="0">
                            <td width="36" style="border:none"></td>
                            <td width="28" style="border:none"></td>
                            <td width="66" style="border:none"></td>
                            <td width="57" style="border:none"></td>
                            <td width="75" style="border:none"></td>
                            <td width="27" style="border:none"></td>
                            <td width="76" style="border:none"></td>
                            <td width="28" style="border:none"></td>
                            <td width="57" style="border:none"></td>
                            <td width="19" style="border:none"></td>
                            <td width="58" style="border:none"></td>
                            <td width="65" style="border:none"></td>
                            <td width="28" style="border:none"></td>
                            <td width="56" style="border:none"></td>
                            <td width="29" style="border:none"></td>
                            <td width="55" style="border:none"></td>
                            <td width="26" style="border:none"></td>
                            <td width="122" style="border:none"></td>
                            <td width="28" style="border:none"></td>
                        </tr> --}}
                        <!--[endif]-->
                    </tbody>
                </table>

                <p class="MsoBodyText"><span lang="ES">
                        <o:p>&nbsp;</o:p>
                    </span></p>

            </div>
        </div>
    </div>

@endsection

@section('scripts')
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
