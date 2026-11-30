<?php

namespace App\Http\Controllers;

use App\Services\TeamMemberService;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function __construct(
        protected TeamMemberService $teamMemberService
    ) {}

    public function index(Request $request)
    {
        $teamMembers = $this->teamMemberService->getPublishedTeamMembers();
        return view('front.team', compact('teamMembers'));
    }
}
