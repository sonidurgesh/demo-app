<?php
namespace App\Http\Controllers;

use App\Models\Audit;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    /**
     * Display audit logs.
     */
    public function index(Request $request)
    {
        $audits = Audit::with('user')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('auditable_type', 'like', "%{$search}%")
                        ->orWhere('event', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%")
                        ->orWhere('url', 'like', "%{$search}%")
                        ->orWhere('auditable_id', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('event'), function ($query) use ($request) {
                $query->where('event', $request->event);
            })
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('audits.index', compact('audits'));
    }

    /**
     * Display audit log details.
     */
    public function show($id)
    {
        $audit = Audit::with('user')->findOrFail($id);

        return view('audits.show', compact('audit'));
    }
}
