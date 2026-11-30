<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SlideRequest;
use App\Services\SlideService;
use Illuminate\Http\Request;

class SlideController extends Controller
{
    public function __construct(
        protected SlideService $slideService
    ) {}

    public function index()
    {
        $slides = $this->slideService->getAllSlides();
        return view('admin.slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.slides.create');
    }

    public function store(SlideRequest $request)
    {
        $data = $request->validated();
        $autoTranslate = $request->boolean('auto_translate', true);

        $slide = $this->slideService->createSlide($data, $autoTranslate);

        return redirect()->route('admin.slides.index')->with('success', "Slide '{$slide->title_en}' created successfully.");
    }

    public function edit(int $id)
    {
        $slide = $this->slideService->getSlide($id);
        if (!$slide) {
            return redirect()->route('admin.slides.index')->with('error', 'Slide not found.');
        }

        return view('admin.slides.edit', compact('slide'));
    }

    public function update(SlideRequest $request, int $id)
    {
        $data = $request->validated();
        $autoTranslate = $request->boolean('auto_translate', false);

        $updated = $this->slideService->updateSlide($id, $data, $autoTranslate);

        if ($updated) {
            return redirect()->route('admin.slides.index')->with('success', 'Slide updated successfully.');
        }

        return back()->with('error', 'Failed to update slide.');
    }

    public function destroy(int $id)
    {
        $this->slideService->deleteSlide($id);
        return redirect()->route('admin.slides.index')->with('success', 'Slide deleted successfully.');
    }

    public function reorder(Request $request)
    {
        $orderList = $request->input('order', []);
        $this->slideService->reorderSlides($orderList);

        return response()->json(['status' => 'success', 'message' => 'Slides reordered successfully.']);
    }
}
