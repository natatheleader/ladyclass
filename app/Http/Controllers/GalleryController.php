<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::query()->where('is_featured', true)->orWhere('is_featured', false);
        
        // Get distinct categories
        $categories = Gallery::whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->toArray();
        
        // Filter by category if requested
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }
        
        // Order by featured first, then by order
        $query->orderBy('is_featured', 'desc')
              ->orderBy('order', 'asc');
        
        // Paginate results
        $gallery = $query->paginate(12);
        
        return view('gallery.index', compact('gallery', 'categories'));
    }
}