<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $q = AuditLog::with('user')->latest('id');
        if ($request->filled('type')) $q->where('auditable_type', $request->query('type'));
        if ($request->filled('action')) $q->where('action', $request->query('action'));

        return view('audit.index', [
            'logs' => $q->paginate(25)->withQueryString(),
            'types' => AuditLog::select('auditable_type')->distinct()->orderBy('auditable_type')->pluck('auditable_type'),
        ]);
    }
}
