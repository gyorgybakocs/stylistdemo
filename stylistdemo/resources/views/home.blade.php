<x-layout title="StyleChatAI">
    <x-card title="Welcome!">
        <h2 class="mb-4">StyleChatAI</h2>
        <p class="lead">This is the main page of the site. It is available for everyone.</p>

        <div class="mt-4">
            @guest
                <p>Please <a href="{{ route('login') }}" class="btn-primary">login</a> if you want to see the protected content.</p>
            @else
                <div class="alert alert-success">
                    Welcome, {{ Auth::user()->name }}! You are now logged in.
                </div>
            @endguest
        </div>
    </x-card>
</x-layout>
