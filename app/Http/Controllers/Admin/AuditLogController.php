<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $module = $request->get('module');
        $action = $request->get('action');

        $query = AuditLog::with('user');

        if ($module) {
            $query->where('module', $module);
        }
        if ($action) {
            $query->where('action', $action);
        }

        $logs = $query->latest()->paginate(20);

        return view('admin.audit.index', compact('logs', 'module', 'action'));
    }
}
