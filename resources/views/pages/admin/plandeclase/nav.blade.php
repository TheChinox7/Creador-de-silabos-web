<nav class="navbar bg-gray-200 mb-4 rounded-2">
    <div class="justify-content-start">
        <a class="btn btn-sm btn-outline-primary" href="{{ route('silabos.edit', $silabo->id) }}"><i
                class="fa-solid fa-arrow-left"></i> Syllabus</a>
        <a class="btn btn-sm btn-outline-primary {{ Route::is('plan.index') ? 'active' : '' }}"
            href="{{ route('plan.index', $silabo->id) }}">Plan</a>
        @foreach ($planes as $plane)
            <a class="btn btn-sm btn-outline-primary @if ($plan->id == $plane->id) active @endif"
                href="{{ route('plan.edit', [$silabo->id, $plane->id]) }}">S={{ $plane->numero_plan }}</a>
        @endforeach
        <a class="btn btn-sm btn-outline-danger" target="_blank" href="{{route('plan.print', $silabo->id)}}"><i class="fa-solid fa-print"></i>
            Imprimir</a>
    </div>
</nav>
