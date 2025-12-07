<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CartItem extends Component
{
    public $id;
    public $name;
    public $price;
    public $description;
    public $imageUri;
    public $quantity;

    public function __construct(
        $id,
        $name,
        $price,
        $description,
        $imageUri,
        $quantity
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->description = $description;
        $this->imageUri = $imageUri;
        $this->quantity = $quantity;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.cart-item');
    }
}
