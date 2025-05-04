<div>
    <div id="recommendations-list"
         style="max-height: 70vh; height: 70vh; overflow-y: auto; background-color: #f8f9fa;">
        @if($products->isNotEmpty())
            @foreach($products as $product)
                <x-product :product="$product" />
            @endforeach
        @else
            <p class="text-muted small p-2">Nincsenek ajánlott termékek.</p>
        @endif
    </div>
</div>

<script src="{{ asset('js/recommendation.js') }}" defer></script>
