<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TeamMemberRequest;
use App\Services\TeamMemberService;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    public function __construct(
        protected TeamMemberService $teamMemberService
    ) {}

    public function index()
    {
        $members = $this->teamMemberService->getAllTeamMembers();
        return view('admin.teams.index', compact('members'));
    }

    public function create()
    {
        return view('admin.teams.create');
    }

    public function store(TeamMemberRequest $request)
    {
        $data = $request->validated();
        $autoTranslate = $request->boolean('auto_translate', true);

        // Handle direct photo upload
        if ($request->hasFile('photo_file')) {
            $file = $request->file('photo_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/team');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $data['photo_url'] = '/uploads/team/' . $filename;
        }

        // Set default is_published if not present
        $data['is_published'] = $request->has('is_published');
        unset($data['photo_file']);

        $member = $this->teamMemberService->createTeamMember($data, $autoTranslate);

        return redirect()->route('admin.teams.index')->with('success', "Team member '{$member->name}' added successfully.");
    }

    public function edit(int $id)
    {
        $member = $this->teamMemberService->getTeamMemberById($id);
        if (!$member) {
            return redirect()->route('admin.teams.index')->with('error', 'Team member not found.');
        }

        return view('admin.teams.edit', compact('member'));
    }

    public function update(TeamMemberRequest $request, int $id)
    {
        $data = $request->validated();
        $autoTranslate = $request->boolean('auto_translate', false);

        // Handle direct photo upload
        if ($request->hasFile('photo_file')) {
            $file = $request->file('photo_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/team');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $data['photo_url'] = '/uploads/team/' . $filename;
        }

        $data['is_published'] = $request->has('is_published');
        unset($data['photo_file']);

        $updated = $this->teamMemberService->updateTeamMember($id, $data, $autoTranslate);

        if ($updated) {
            return redirect()->route('admin.teams.index')->with('success', 'Team member updated successfully.');
        }

        return back()->with('error', 'Failed to update team member.');
    }

    public function destroy(int $id)
    {
        $this->teamMemberService->deleteTeamMember($id);
        return redirect()->route('admin.teams.index')->with('success', 'Team member deleted successfully.');
    }
}
