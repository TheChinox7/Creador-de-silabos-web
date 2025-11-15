<nav class="navbar bg-gray-200 mb-4 rounded-2">
    <div class="justify-content-start">
        <a class="btn btn-sm btn-outline-primary {{ Route::is('silabos.edit') ? 'active' : '' }}"
            href="{{ route('silabos.edit', $silabo->id) }}">Syllabus</a>
        <a class="btn btn-sm btn-outline-primary {{ Route::is('silabos.pre') ? 'active' : '' }}"
            href="{{ route('silabos.pre', $silabo->id) }}">Prerrequisitos</a>
        <a class="btn btn-sm btn-outline-primary {{ Route::is('silabos.co') ? 'active' : '' }}"
            href="{{ route('silabos.co', $silabo->id) }}">Correquisitos</a>
        <a class="btn btn-sm btn-outline-primary {{ Route::is('silabos.contenido') ? 'active' : '' }}"
            href="{{ route('silabos.contenido', $silabo->id) }}">Contenido</a>
        <a class="btn btn-sm btn-outline-primary {{ Route::is('bibliografias.index') ? 'active' : '' }}"
            href="{{ route('bibliografias.index', $silabo->id) }}">Bibliografía</a>
        <a class="btn btn-sm btn-outline-primary {{ Route::is('estrategias.index') ? 'active' : '' }}"
            href="{{ route('estrategias.index', $silabo->id) }}">Estrategias</a>
        <a class="btn btn-sm btn-outline-primary {{ Route::is('resultados.index') ? 'active' : '' }}"
            href="{{ route('resultados.index', $silabo->id) }}">Resultados</a>
        @if ($silabo->estado == 'No')
            @if ($horas != null)
                <a class="btn btn-sm btn-success" href="{{ route('silabos.update', $silabo->id) }}">Marcar Completado
                    <i class="fas fa-check-circle"></i></a>
            @endif
        @else
            <a class="btn btn-sm btn-outline-danger" target="_blank"
                href="{{ route('silabos.print', $silabo->id) }}"><i class="fa-solid fa-print"></i> Imprimir</a>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('plan.index', $silabo->id) }}"><i
                    class="fa-solid fa-file"></i> Plan de Clase</a>

        @endif
        {{-- <a class="btn btn-sm btn-outline-danger" target="_blank" href="{{ route('silabos.print', $silabo->id) }}"><i
                class="fa-solid fa-print"></i> Imprimir</a>
        <a class="btn btn-sm btn-outline-success" href="{{ route('plan.index', $silabo->id) }}"><i
                class="fa-solid fa-file"></i> Generar Plan de Clase</a> --}}
    </div>
</nav>
