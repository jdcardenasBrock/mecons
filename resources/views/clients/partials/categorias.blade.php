@if (!isset($categorias) || $categorias->isEmpty())
    <!-- <span class="badge badge-pill badge-outline-warning mb-1" style="font-size: 13px">Sin Categorías</span> -->
@else
    @foreach ($categorias as $cat)
        <span class="badge badge-pill badge-outline-info mb-1" style="font-size: 13px">
            {{ $cat->categoria }}
        </span>
    @endforeach
@endif