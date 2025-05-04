<?php

namespace App\View\Components;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\View\Component;

class ProductRecommendations extends Component
{
    public Collection $products;

    public function __construct()
    {
        try {
            $this->products = Product::where('available', true)
                ->inRandomOrder()
                ->limit(2)
                ->get();
            Log::debug('[ProductRecommendations] Fetched initial random products.', ['count' => $this->products->count()]);
        } catch (\Throwable $e) {
            Log::error('[ProductRecommendations] Failed to fetch initial products.', [
                'error' => $e->getMessage()
            ]);
            $this->products = new Collection();
        }

    }

    /**
     * @return View
     */
    public function render(): View
    {
        return view('components.product-recommendations');
    }
}
