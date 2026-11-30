<?php

namespace App\Http\Controllers;

use App\Services\ServiceCatalogService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function __construct(
        protected ServiceCatalogService $serviceService
    ) {}

    public function index(Request $request)
    {
        $category = $request->get('category');
        if ($category) {
            $services = $this->serviceService->getServicesByCategory($category);
        } else {
            $services = $this->serviceService->getActiveServices();
        }

        return view('front.services.index', compact('services', 'category'));
    }

    public function show(string $slug)
    {
        $service = $this->serviceService->getServiceBySlug($slug);

        if (!$service || !$service->is_active) {
            abort(404, 'Service not found');
        }

        $relatedServices = $this->serviceService->getActiveServices()
            ->where('id', '!=', $service->id)
            ->take(3);

        return view('front.services.show', compact('service', 'relatedServices'));
    }
}
