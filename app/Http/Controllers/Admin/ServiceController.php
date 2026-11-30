<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Services\ServiceCatalogService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function __construct(
        protected ServiceCatalogService $serviceService
    ) {}

    public function index(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category');
        $services = $this->serviceService->paginateAdmin(10, $search, $category);

        return view('admin.services.index', compact('services', 'search', 'category'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(ServiceRequest $request)
    {
        $data = $request->validated();
        $autoTranslate = $request->boolean('auto_translate', true);

        // Parse features input (if given as newline separated string or array)
        $data = $this->formatFeaturesAndTechStack($data, $request);

        $service = $this->serviceService->createService($data, $autoTranslate);

        return redirect()->route('admin.services.index')->with('success', "Service '{$service->title_en}' created successfully.");
    }

    public function edit(int $id)
    {
        $service = $this->serviceService->getServiceById($id);
        if (!$service) {
            return redirect()->route('admin.services.index')->with('error', 'Service not found.');
        }

        return view('admin.services.edit', compact('service'));
    }

    public function update(ServiceRequest $request, int $id)
    {
        $data = $request->validated();
        $autoTranslate = $request->boolean('auto_translate', false);

        $data = $this->formatFeaturesAndTechStack($data, $request);

        $updated = $this->serviceService->updateService($id, $data, $autoTranslate);

        if ($updated) {
            return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
        }

        return back()->with('error', 'Failed to update service.');
    }

    public function destroy(int $id)
    {
        $this->serviceService->deleteService($id);
        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }

    protected function formatFeaturesAndTechStack(array $data, Request $request): array
    {
        // Parse newline separated text into arrays if submitted as string
        if ($request->has('features_en_raw')) {
            $raw = $request->input('features_en_raw');
            $data['features_en'] = array_values(array_filter(array_map('trim', explode("\n", $raw))));
        }

        if ($request->has('tech_stack_raw')) {
            $raw = $request->input('tech_stack_raw');
            $data['tech_stack'] = array_values(array_filter(array_map('trim', explode(",", $raw))));
        }

        return $data;
    }
}
