{{-- This uses Bootstrap 5 Offcanvas component --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="adminPanel" aria-labelledby="adminPanelLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="adminPanelLabel">Stylist Settings</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <p>Configure your preferences and select the stylist persona.</p>
        <hr>

        {{-- Placeholder for User Profile Settings Form Component --}}
        <div>
            <h6>Your Profile Details (for AI)</h6>
            {{-- <x-user-profile-settings-form /> --}}
            <p class="text-muted small">(User profile settings form component will go here)</p>
            {{-- Form fields based on the creative ideas above --}}
            {{-- This form needs a backend route to save the data --}}
        </div>

        <hr>

        {{-- Placeholder for Persona Selector Component --}}
        <div>
            <h6>Select Stylist Persona</h6>
            {{-- <x-persona-selector /> --}}
            <p class="text-muted small">(Persona selector component will go here)</p>
            {{-- Radio buttons or dropdown to select between personas --}}
            {{-- Selection needs to be saved (e.g., session or user preference) --}}
            <div class="form-check">
                <input class="form-check-input" type="radio" name="persona" id="persona_trendy" value="trendy" checked>
                <label class="form-check-label" for="persona_trendy">
                    Young Trendy Stylist (Alex)
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="persona" id="persona_classic" value="classic">
                <label class="form-check-label" for="persona_classic">
                    Conservative Classic Stylist (Elizabeth)
                </label>
            </div>
        </div>

    </div>
</div>