<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::with(['services' => function ($query) {
            $query->where('is_active', true)->orderBy('order');
        }, 'media'])
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('services.index', compact('categories'));
    }

    public function show($slug)
    {
        $service = Service::with(['category', 'media'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedServices = Service::with('media')
            ->where('service_category_id', $service->service_category_id)
            ->where('id', '!=', $service->id)
            ->where('is_active', true)
            ->take(3)
            ->get();

        return view('services.show', compact('service', 'relatedServices'));
    }

    public function category($slug)
    {
        $category = ServiceCategory::with(['services' => function ($query) {
            $query->where('is_active', true)->orderBy('order');
        }, 'media'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('services.category', compact('category'));
    }
}