<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PartnershipRequest;
use App\Services\PartnershipService;
use Illuminate\Http\Request;

class PartnershipController extends Controller
{
    public function __construct(
        protected PartnershipService $partnerService
    ) {}

    public function index()
    {
        $partnerships = $this->partnerService->getAllPartnerships();
        return view('admin.partnerships.index', compact('partnerships'));
    }

    public function create()
    {
        return view('admin.partnerships.create');
    }

    public function store(PartnershipRequest $request)
    {
        $data = $request->validated();
        $autoTranslate = $request->boolean('auto_translate', true);

        $partnership = $this->partnerService->createPartnership($data, $autoTranslate);

        return redirect()->route('admin.partnerships.index')->with('success', "Partner '{$partnership->name}' created successfully.");
    }

    public function edit(int $id)
    {
        $partnership = $this->partnerService->getPartnershipById($id);
        if (!$partnership) {
            return redirect()->route('admin.partnerships.index')->with('error', 'Partnership not found.');
        }

        return view('admin.partnerships.edit', compact('partnership'));
    }

    public function update(PartnershipRequest $request, int $id)
    {
        $data = $request->validated();
        $autoTranslate = $request->boolean('auto_translate', false);

        $updated = $this->partnerService->updatePartnership($id, $data, $autoTranslate);

        if ($updated) {
            return redirect()->route('admin.partnerships.index')->with('success', 'Partnership updated successfully.');
        }

        return back()->with('error', 'Failed to update partnership.');
    }

    public function destroy(int $id)
    {
        $this->partnerService->deletePartnership($id);
        return redirect()->route('admin.partnerships.index')->with('success', 'Partnership deleted successfully.');
    }
}
