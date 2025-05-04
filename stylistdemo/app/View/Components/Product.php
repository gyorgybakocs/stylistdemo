<?php

namespace App\View\Components;

use App\Models\Product as ProductModel;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Product extends Component
{
    /**
     * @var ProductModel
     */
    public ProductModel $product;

    /**
     * @param ProductModel $product
     */
    public function __construct(ProductModel $product)
    {
        $this->product = $product;
    }

    /**
     * @return View|Closure|string
     */
    public function render(): View|Closure|string
    {
        return view('components.product');
    }
}
