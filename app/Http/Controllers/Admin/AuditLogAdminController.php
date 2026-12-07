<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogAdminController extends Controller
{
    public function index(Request $request)
    {
        $module = $request->input('module');
        $action = $request->input('action');
        $userId = $request->input('user_id');
        $search = $request->input('search');

        $query = AuditLog::with('user.role');

        if ($module) {
            $query->where('module', $module);
        }

        if ($action) {
            $query->where('action', $action);
        }

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'LIKE', '%' . $search . '%')
                  ->orWhere('ip_address', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $auditLogs = $query->latest('id')->paginate(20)->withQueryString();
        $users = User::orderBy('name')->get();
        $modules = AuditLog::select('module')->distinct()->pluck('module');
        $actions = AuditLog::select('action')->distinct()->pluck('action');

        return view('admin.audit-logs.index', compact('auditLogs', 'users', 'modules', 'actions', 'module', 'action', 'userId', 'search'));
    }
}
