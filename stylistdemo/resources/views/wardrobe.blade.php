@php
    $currentKey = $activePersonaKey ?? 'default';
@endphp
<x-layout title="Stylist AI App">
    @auth
        <button class="admin-btn btn btn-outline-secondary btn-lg"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#adminPanel"
                aria-controls="adminPanel"
                >
            <i class="bi bi-sliders"></i>
        </button>

        <x-admin-panel :activePersonaKey="$activePersonaKey"/>
    @endauth

    <div class="row">
        <div class="col-sm-1">

        </div>
        <div class="col-sm-2">

        </div>
        <div class="col-sm-6">
            WB
        </div>
        <div class="col-sm-2">

        </div>
    </div>

</x-layout>
