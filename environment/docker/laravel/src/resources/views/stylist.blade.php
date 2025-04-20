<x-layout title="Stylist AI App">

    {{-- Button to trigger Admin Panel (Only for logged-in users) --}}
    @auth
        <button class="btn btn-secondary position-fixed top-50 start-0 translate-middle-y ms-2"
                type="button" data-bs-toggle="offcanvas" data-bs-target="#adminPanel"
                aria-controls="adminPanel" style="z-index: 1050;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-sliders" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M11.5 2a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M9.05 3a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0V3zM4.5 7a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M2.05 8a2.5 2.5 0 0 1 4.9 0H16v1H6.95a2.5 2.5 0 0 1-4.9 0H0V8zm9.45 4a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3m-2.45 1a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0v-1z"/>
            </svg>
            Settings
        </button>
    @endauth

    {{-- Admin Panel Component (Initially Hidden) --}}
    @auth
        <x-admin-panel />
    @endauth

    {{-- Main Content Area --}}
    <div class="row">
        {{-- Chat Area --}}
        <div class="col-lg-8">
            {{-- Chat Component --}}
            <x-chat.chat />
        </div>

        {{-- Sidebar Area (Image Upload) --}}
        <div class="col-lg-4">
            <x-card title="Upload Your Image">
                <p>Get style recommendations based on your image.</p>

                {{-- Conditional Image Upload Button/Form --}}
                @auth
                    <form action="{{-- route('image.upload') --}}" method="POST" enctype="multipart/form-data"> {{-- Add the correct route later --}}
                        @csrf
                        <div class="mb-3">
                            <label for="imageUpload" class="form-label">Select image:</label>
                            <input class="form-control" type="file" id="imageUpload" name="stylist_image" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            Upload and Analyze Image
                        </button>
                        <small class="d-block text-muted mt-1">Only logged-in users can upload.</small>
                    </form>
                @endauth

                @guest
                    {{-- Link for Guests --}}
                    <a href="{{ route('login') }}" class="btn btn-success w-100">
                        Upload Image (Login Required)
                    </a>
                    <small class="d-block text-muted mt-1">You need to be logged in to upload an image.</small>
                @endguest
            </x-card>
        </div>
    </div>

</x-layout>
