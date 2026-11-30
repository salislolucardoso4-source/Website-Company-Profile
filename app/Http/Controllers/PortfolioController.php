<?php

namespace App\Http\Controllers;

use App\Services\PortfolioService;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function __construct(
        protected PortfolioService $portfolioService
    ) {}

    public function index(Request $request)
    {
        $category = $request->get('category');
        if ($category && $category !== 'all') {
            $projects = $this->portfolioService->getProjectsByCategory($category);
        } else {
            $projects = $this->portfolioService->getActiveProjects();
        }

        return view('front.portfolio.index', compact('projects', 'category'));
    }

    public function show(string $slug)
    {
        $project = $this->portfolioService->getProjectBySlug($slug);

        if (!$project || !$project->is_active) {
            abort(404, 'Case study not found');
        }

        $relatedProjects = $this->portfolioService->getActiveProjects()
            ->where('id', '!=', $project->id)
            ->take(3);

        return view('front.portfolio.show', compact('project', 'relatedProjects'));
    }
}
