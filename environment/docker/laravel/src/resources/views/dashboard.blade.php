<x-layout title="Dashboard">

    {{-- Card component to wrap the main content --}}
    <x-card title="Dashboard">
        <p class="lead">
            Welcome, {{ Auth::user()->name }}!
        </p>
        <p>
            You are logged in. This is your main dashboard area.
        </p>
        <hr>
        <p>
            {{-- This is where you should place the controls or content --}}
            {{-- for your chat and image recognition features. --}}
            Place your application features here...
        </p>
    </x-card>

    {{-- You can add more content or components outside the card as well --}}

</x-layout>
