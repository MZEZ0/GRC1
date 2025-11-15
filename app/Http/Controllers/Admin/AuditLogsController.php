<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class AuditLogsController extends Controller
{
    public function index(Request $request)
    {
        $logs = QueryBuilder::for(AuditLog::query()->with('user'))
            ->allowedFilters([
                AllowedFilter::partial('action'),
                AllowedFilter::partial('module'),
                AllowedFilter::exact('user_id'),
            ])
            ->allowedSorts(['created_at', 'action', 'module'])
            ->defaultSort('-created_at')
            ->paginate(15)
            ->appends($request->query());

        if ($request->ajax()) {
            return view('admin.audit-logs.partials.table', compact('logs'))->render();
        }

        return view('admin.audit-logs.index', compact('logs'));
    }

    public function show(AuditLog $auditLog)
    {
        $auditLog->load('user');

        return view('admin.audit-logs.show', compact('auditLog'));
    }
}
