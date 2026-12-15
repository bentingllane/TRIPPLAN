<?php

namespace App\Http\Controllers;

use App\Models\SupportRequest as SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SupportRequestController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = in_array($request->user()->role, ['admin', 'staff'], true)
            ? SupportTicket::query()->with('user:id,name,email')
            : SupportTicket::query()->where('user_id', $request->user()->id);

        return view('support.index', ['tickets' => $tickets->latest()->paginate(20)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['subject' => ['required', 'string', 'max:120'], 'message' => ['required', 'string', 'max:5000']]);
        $supportRequest = $request->user()->supportRequests()->create($validated);
        $this->recordAuditEvent($request, 'support_request_submitted', 'Submitted support request ID '.$supportRequest->id.'.');

        return back()->with('status', 'Support request submitted.');
    }

    public function respond(Request $request, SupportTicket $supportRequest): RedirectResponse
    {
        $validated = $request->validate([
            'staff_response' => ['required', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['open', 'resolved'])],
        ]);
        $supportRequest->update([...$validated, 'responded_by' => $request->user()->id, 'responded_at' => now()]);
        $this->recordAuditEvent($request, 'support_request_updated', 'Updated support request ID '.$supportRequest->id.'.');

        return back()->with('status', 'Support request updated.');
    }
}
