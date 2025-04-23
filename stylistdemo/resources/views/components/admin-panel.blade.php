{{-- This uses Bootstrap 5 Offcanvas component --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="adminPanel" aria-labelledby="adminPanelLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="adminPanelLabel">Stylist Settings</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <p>Configure your preferences and select the stylist persona.</p>
        <hr>

        {{-- USER PROFILE FORM --}}
        @auth
            <div>
                <h6>Your Profile Details (for AI)</h6>

                <form method="POST" action="{{ route('persona-settings.storeOrUpdate') }}">
                    @csrf

                    <div class="input-group mb-3">
                        <span class="input-group-text">Age</span>
                        <input type="number" name="age" class="form-control"
                               value="{{ old('age', $settings->age ?? 30) }}">
                        <span class="input-group-text">years</span>
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Gender</span>
                        <select name="gender" class="form-select">
                            <option value="">Choose...</option>
                            <option value="female" @selected(old('gender', $settings->gender ?? '') === 'female')>Female</option>
                            <option value="male" @selected(old('gender', $settings->gender ?? '') === 'male')>Male</option>
                            <option value="nonbinary" @selected(old('gender', $settings->gender ?? '') === 'nonbinary')>Nonbinary</option>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Height</span>
                        <input type="number" name="height_cm" class="form-control"
                               value="{{ old('height_cm', $settings->height_cm ?? 170) }}">
                        <span class="input-group-text">cm</span>
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Weight</span>
                        <input type="number" name="weight_kg" class="form-control"
                               value="{{ old('weight_kg', $settings->weight_kg ?? 70) }}">
                        <span class="input-group-text">kg</span>
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Body type</span>
                        <input type="text" name="body_type" class="form-control"
                               value="{{ old('body_type', $settings->body_type ?? '') }}">
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Occupation</span>
                        <input type="text" name="occupation" class="form-control"
                               value="{{ old('occupation', $settings->occupation ?? '') }}">
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Lifestyle</span>
                        <input type="text" name="lifestyle" class="form-control"
                               value="{{ old('lifestyle', $settings->lifestyle ?? '') }}">
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Style</span>
                        <input type="text" name="preferred_style" class="form-control"
                               value="{{ old('preferred_style', $settings->preferred_style ?? '') }}">
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Colors</span>
                        <input type="text" name="favorite_colors" class="form-control"
                               placeholder="e.g. black, red, white"
                               value="{{ old('favorite_colors', $settings->favorite_colors ?? '') }}">
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Avoid</span>
                        <input type="text" name="avoid_things" class="form-control"
                               placeholder="e.g. heels, tight clothes"
                               value="{{ old('avoid_things', $settings->avoid_things ?? '') }}">
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Open to new?</span>
                        <select name="open_to_change" class="form-select">
                            <option value="1" @selected(old('open_to_change', $settings->open_to_change ?? true))>Yes</option>
                            <option value="0" @selected(!old('open_to_change', $settings->open_to_change ?? true))>No</option>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Brands</span>
                        <input type="text" name="brands_or_icons" class="form-control"
                               value="{{ old('brands_or_icons', $settings->brands_or_icons ?? '') }}">
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Impress</span>
                        <input type="text" name="impressing_who" class="form-control"
                               placeholder="e.g. myself, partner"
                               value="{{ old('impressing_who', $settings->impressing_who ?? '') }}">
                    </div>

                    <div class="input-group mb-4">
                        <span class="input-group-text">Tone</span>
                        <select name="tone" class="form-select">
                            <option value="">Choose...</option>
                            <option value="friendly" @selected(old('tone', $settings->tone ?? '') === 'friendly')>Friendly</option>
                            <option value="motivational" @selected(old('tone', $settings->tone ?? '') === 'motivational')>Motivational</option>
                            <option value="professional" @selected(old('tone', $settings->tone ?? '') === 'professional')>Professional</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Save Profile</button>
                </form>

            </div>
        @endauth

        @guest
            <p class="text-muted small">(Login to set your personal profile for AI)</p>
        @endguest

        <hr>

        {{-- STYLIST PERSONA SELECTOR --}}
        <form method="POST" action="{{ route('persona.select') }}">
            @csrf

            <h6>Select Stylist Persona</h6>
            <p class="text-muted small">(Choose a stylist for this conversation)</p>

            @php
                $currentKey = $activePersonaKey ?? 'default';
            @endphp

            {{-- Persona: Default --}}
            <div class="input-group mb-3">
                <div class="input-group-text">
                    <input
                        class="form-check-input mt-0"
                        type="radio"
                        name="persona"
                        value="default"
                        aria-label="Radio for Default"
                        @checked($currentKey === 'default')
                        id="persona-default"
                    >
                </div>
                <input type="text" class="form-control" value="Default Stylist" readonly>
                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-toggle="modal"
                        data-bs-target="#personaInfoModalDefault">
                    info
                </button>
            </div>

            {{-- Persona: Alex --}}
            <div class="input-group mb-3">
                <div class="input-group-text">
                    <input
                        class="form-check-input mt-0"
                        type="radio"
                        name="persona"
                        value="trendy"
                        aria-label="Radio for Alex"
                        @checked($currentKey === 'trendy')
                        id="persona-trendy"
                    >
                </div>
                <input type="text" class="form-control" value="Young Trendy Stylist (Alex)" readonly>
                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-toggle="modal"
                        data-bs-target="#personaInfoModalAlex">
                    info
                </button>
            </div>

            {{-- Persona: Elizabeth --}}
            <div class="input-group mb-3">
                <div class="input-group-text">
                    <input
                        class="form-check-input mt-0"
                        type="radio"
                        name="persona"
                        value="classic"
                        aria-label="Radio for Elizabeth"
                        @checked($currentKey === 'classic')
                        id="persona-classic"
                    >
                </div>
                <input type="text" class="form-control" value="Conservative Classic Stylist (Elizabeth)" readonly>
                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-toggle="modal"
                        data-bs-target="#personaInfoModalElizabeth">
                    info
                </button>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-2">Select Persona</button>
        </form>


    </div>
</div>

<x-modal.persona-info
    id="personaInfoModalDefault"
    title="Default Stylist"
    html-path="persona_default.html" />

<x-modal.persona-info
    id="personaInfoModalAlex"
    title="Young Trendy Stylist (Alex)"
    html-path="persona_trendy.html" />

<x-modal.persona-info
    id="personaInfoModalElizabeth"
    title="Conservative Classic Stylist (Elizabeth)"
    html-path="persona_conservative.html" />
