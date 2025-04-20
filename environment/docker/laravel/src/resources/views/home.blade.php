<x-layout title="Főoldal">
    <x-card title="Üdvözöljük!">
        <h2 class="mb-4">Főoldal</h2>
        <p class="lead">Ez a projekt főoldala, ami mindenki számára elérhető.</p>

        <div class="mt-4">
            @guest
                <p>A védett tartalomhoz <a href="{{ route('login') }}" class="btn btn-primary">jelentkezzen be</a>.</p>
            @else
                <div class="alert alert-success">
                    Üdvözlünk, {{ Auth::user()->name }}! Sikeresen be vagy jelentkezve.
                </div>
            @endguest
        </div>
    </x-card>
</x-layout>
