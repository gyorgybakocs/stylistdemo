<x-layout title="Login">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <x-card title="Login">
                {{-- Simply render the login form component --}}
                <x-auth.login-form />
            </x-card>
        </div>
    </div>
</x-layout>
