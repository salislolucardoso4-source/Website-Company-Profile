<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Services\TestimonialService;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function __construct(
        protected TestimonialService $testimonialService
    ) {}

    public function index()
    {
        $testimonials = $this->testimonialService->getAllTestimonials();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(TestimonialRequest $request)
    {
        $data = $request->validated();
        $autoTranslate = $request->boolean('auto_translate', true);

        $testimonial = $this->testimonialService->createTestimonial($data, $autoTranslate);

        return redirect()->route('admin.testimonials.index')->with('success', "Testimonial for '{$testimonial->client_name}' created successfully.");
    }

    public function edit(int $id)
    {
        $testimonial = $this->testimonialService->getTestimonialById($id);
        if (!$testimonial) {
            return redirect()->route('admin.testimonials.index')->with('error', 'Testimonial not found.');
        }

        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(TestimonialRequest $request, int $id)
    {
        $data = $request->validated();
        $autoTranslate = $request->boolean('auto_translate', false);

        $updated = $this->testimonialService->updateTestimonial($id, $data, $autoTranslate);

        if ($updated) {
            return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully.');
        }

        return back()->with('error', 'Failed to update testimonial.');
    }

    public function destroy(int $id)
    {
        $this->testimonialService->deleteTestimonial($id);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted successfully.');
    }
}
