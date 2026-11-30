<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ChatConversation;
use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\Partnership;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Slide;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_slides' => Slide::count(),
            'active_slides' => Slide::where('is_active', true)->count(),
            'total_services' => Service::count(),
            'total_portfolios' => Portfolio::count(),
            'total_clients' => Client::count(),
            'total_partners' => Partnership::count(),
            'total_team' => TeamMember::count(),
            'total_testimonials' => Testimonial::count(),
            'new_messages' => ContactMessage::where('status', 'new')->count(),
            'active_chats' => ChatConversation::where('status', 'active')->count(),
        ];

        $recentInquiries = ContactMessage::latest()->take(5)->get();
        $recentChats = ChatConversation::with('latestMessage')->latest('last_activity_at')->take(5)->get();
        $recentAuditLogs = AuditLog::with('user')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'recentChats', 'recentAuditLogs'));
    }
}
