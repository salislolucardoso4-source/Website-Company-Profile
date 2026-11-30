<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PortfolioRequest;
use App\Services\PortfolioService;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function __construct(
        protected PortfolioService $portfolioService
    ) {}

    public function index(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category');
        $portfolios = $this->portfolioService->paginateAdmin(10, $search, $category);

        return view('admin.portfolio.index', compact('portfolios', 'search', 'category'));
    }

    public function create()
    {
        return view('admin.portfolio.create');
    }

    public function store(PortfolioRequest $request)
    {
        $data = $request->validated();
        $autoTranslate = $request->boolean('auto_translate', true);

        $data = $this->formatMetricsAndTechStack($data, $request);

        $portfolio = $this->portfolioService->createProject($data, $autoTranslate);

        return redirect()->route('admin.portfolio.index')->with('success', "Case study '{$portfolio->title_en}' created successfully.");
    }

    public function edit(int $id)
    {
        $portfolio = $this->portfolioService->getProjectById($id);
        if (!$portfolio) {
            return redirect()->route('admin.portfolio.index')->with('error', 'Case study not found.');
        }

        return view('admin.portfolio.edit', compact('portfolio'));
    }

    public function update(PortfolioRequest $request, int $id)
    {
        $data = $request->validated();
        $autoTranslate = $request->boolean('auto_translate', false);

        $data = $this->formatMetricsAndTechStack($data, $request);

        $updated = $this->portfolioService->updateProject($id, $data, $autoTranslate);

        if ($updated) {
            return redirect()->route('admin.portfolio.index')->with('success', 'Case study updated successfully.');
        }

        return back()->with('error', 'Failed to update case study.');
    }

    public function destroy(int $id)
    {
        $this->portfolioService->deleteProject($id);
        return redirect()->route('admin.portfolio.index')->with('success', 'Case study deleted successfully.');
    }

    protected function formatMetricsAndTechStack(array $data, Request $request): array
    {
        if ($request->has('tech_stack_raw')) {
            $raw = $request->input('tech_stack_raw');
            $data['tech_stack'] = array_values(array_filter(array_map('trim', explode(",", $raw))));
        }

        if ($request->has('metrics_labels') && $request->has('metrics_values')) {
            $labels = $request->input('metrics_labels', []);
            $values = $request->input('metrics_values', []);
            $metrics = [];
            for ($i = 0; $i < count($labels); $i++) {
                if (!empty($labels[$i]) && !empty($values[$i])) {
                    $metrics[] = [
                        'label' => trim($labels[$i]),
                        'value' => trim($values[$i]),
                    ];
                }
            }
            $data['metrics'] = $metrics;
        }

        return $data;
    }
}
