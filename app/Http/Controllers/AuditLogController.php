<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'date_from' => ['nullable', 'date', $request->filled('date_to') ? 'before_or_equal:date_to' : ''],
            'date_to'   => ['nullable', 'date', $request->filled('date_from') ? 'after_or_equal:date_from' : ''],
        ], [
            'date_from.before_or_equal' => 'From Date cannot be higher than the selected To Date.',
            'date_to.after_or_equal'    => 'To Date cannot be lower than the selected From Date.',
        ]);

        $user = auth()->user();

        $query = AuditLog::with('user')->orderByDesc('created_at');

        // Coordinators can only see their own audit trail
        if ($user->isCenterCoordinator()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }
        if ($request->filled('action')) {
            $query->where('action', 'like', "%{$request->action}%");
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('user_id') && $user->isDistrictAdmin()) {
            $query->where('user_id', $request->user_id);
        }

        $logs = $query->paginate(30)->withQueryString();

        $modules = AuditLog::distinct()->pluck('module')->sort()->values();

        return view('audit.index', compact('logs', 'modules'));
    }
}
