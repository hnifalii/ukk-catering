<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use function PHPUnit\Framework\isEmpty;
use function PHPUnit\Framework\isNull;

class ProductController extends Controller
{
    public function index(Request $request)
    {

        $categoryId = $request->category_id; // get category id from URL ?category_id=
        $sort = $request->sort; // get sort filter

        $categories = Category::all();

        // Query builder
        $query = Product::with('category')->where('status', 'active');

        // Conditional filtering
        if ($categoryId) {
            // Filter just one category
            $products = $query->where('category_id', $categoryId)->get();

            $grouped = collect([
                $categoryId => $products
            ]);
        } else {
            // Show all grouped by category
            $products = $query->get();
            $grouped = $products->groupBy('category_id');
        }

        // Sort grouped by category
        $filteredProducts = $grouped->map(function ($group) use ($sort) {

            // Sort by price lowest to highest
            if ($sort === 'price_asc') {
                return $group->sortBy('price')->values();
            }

            // Sort by price highest to lowest
            if ($sort === 'price_desc') {
                return $group->sortByDesc('price')->values();
            }

            // Sort by name A-Z
            if ($sort === 'name_asc') {
                return $group->sortBy('name')->values();
            }

            // Sort by name Z-A
            if ($sort === 'name_desc') {
                return $group->sortByDesc('name')->values();
            }

            // Sort by rating highest to lowest
            if ($sort === 'rating') {
                return $group->sortByDesc('rating')->values();
            }

            return $group;
        });

        $filteredProducts = $filteredProducts->filter(function ($group) {
            return $group->isNotEmpty();
        });


        return view('client.products.product-list', [
            'filteredProducts' => $filteredProducts,
            'categories' => $categories,
            'activeCategory' => $categoryId,
            'activeSort' => $sort,
        ]);
    }

    public function search(Request $request)
    {
        // Query builder
        $products = Product::query();

        // Get keyword, category, sort from input
        $keyword = $request->get('keyword', '');
        $categoryId = $request->get('category_id', '');
        $sort = $request->get('sort', '');

        // Search keyword
        if ($request->keyword) {
            $products->where('name', 'LIKE', '%' . $request->keyword . '%');
        }

        // Category filter
        if ($request->category_id) {
            $products->where('category_id', $request->category_id);
        }

        // Sort by price lowest to highest
        switch ($request->sort) {
            case 'price_asc':
                $products->orderBy('price', 'ASC');
                break;
            case 'price_desc':
                $products->orderBy('price', 'DESC');
                break;
            case 'name_asc':
                $products->orderBy('name', 'ASC');
                break;
            case 'name_desc':
                $products->orderBy('name', 'DESC');
                break;
//            case 'rating':
//                $products->orderBy('rating', 'DESC');
//                break;
        }

        // Group by category
        $products = $products->get()->groupBy('category_id');

        return view('client.products._product-list', [
            'filteredProducts' => $products,
            'categories' => Category::all(),
        ]);
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('client.products._product-detail', compact('product'));
    }


}
