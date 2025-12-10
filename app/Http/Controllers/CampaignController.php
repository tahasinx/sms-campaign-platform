<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Contact;
use App\Models\ContactGroup;
use App\Models\SmsMessage;
use App\Models\SmsGateway;
use App\Jobs\SendBulkSms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Auth::user()->campaigns()
            ->with('template')
            ->latest()
            ->paginate(20);

        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        $templates = Auth::user()->templates()->where('is_active', true)->get();
        $groups = Auth::user()->contactGroups()->get();
        $gateways = Auth::user()->smsGateways()->where('is_active', true)->get();

        return view('campaigns.create', compact('templates', 'groups', 'gateways'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string',
            'template_id' => 'nullable|exists:templates,id',
            'scheduled_at' => 'nullable|date|after:now',
            'group_ids' => 'nullable|array',
            'group_ids.*' => 'exists:contact_groups,id',
            'contact_ids' => 'nullable|array',
            'contact_ids.*' => 'exists:contacts,id',
            'gateway_id' => 'required|exists:sms_gateways,id',
        ]);

        $gateway = SmsGateway::findOrFail($validated['gateway_id']);
        if ($gateway->user_id !== Auth::id()) {
            abort(403);
        }

        // Get recipients
        $contacts = $this->getRecipients($request);

        if ($contacts->isEmpty()) {
            return back()->withErrors(['error' => 'No contacts selected']);
        }

        $campaign = Auth::user()->campaigns()->create([
            'name' => $validated['name'],
            'message' => $validated['message'],
            'template_id' => $validated['template_id'] ?? null,
            'status' => $validated['scheduled_at'] ? 'scheduled' : 'draft',
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'total_contacts' => $contacts->count(),
            'recipient_filters' => [
                'group_ids' => $validated['group_ids'] ?? [],
                'contact_ids' => $validated['contact_ids'] ?? [],
            ],
        ]);

        // Create SMS messages
        foreach ($contacts as $contact) {
            $smsMessage = SmsMessage::create([
                'user_id' => Auth::id(),
                'campaign_id' => $campaign->id,
                'contact_id' => $contact->id,
                'gateway_id' => $gateway->id,
                'to' => $contact->phone_number,
                'message' => $this->processMessage($validated['message'], $contact),
                'status' => 'pending',
            ]);

            if (!$validated['scheduled_at']) {
                SendBulkSms::dispatch($smsMessage);
            }
        }

        if ($validated['scheduled_at']) {
            $campaign->update(['status' => 'scheduled']);
        } else {
            $campaign->update(['status' => 'running', 'started_at' => now()]);
        }

        return redirect()->route('campaigns.show', $campaign)->with('success', 'Campaign created successfully');
    }

    public function show(Campaign $campaign)
    {
        $this->authorize('view', $campaign);
        
        $campaign->load(['template', 'smsMessages' => function($query) {
            $query->latest()->limit(100);
        }]);

        $stats = [
            'total' => $campaign->total_contacts,
            'sent' => $campaign->sent_count,
            'delivered' => $campaign->delivered_count,
            'failed' => $campaign->failed_count,
            'pending' => $campaign->total_contacts - $campaign->sent_count - $campaign->failed_count,
        ];

        return view('campaigns.show', compact('campaign', 'stats'));
    }

    public function edit(Campaign $campaign)
    {
        $this->authorize('update', $campaign);
        
        if ($campaign->status === 'running' || $campaign->status === 'completed') {
            return redirect()->route('campaigns.show', $campaign)
                ->withErrors(['error' => 'Cannot edit running or completed campaign']);
        }

        $templates = Auth::user()->templates()->where('is_active', true)->get();
        $groups = Auth::user()->contactGroups()->get();
        $gateways = Auth::user()->smsGateways()->where('is_active', true)->get();

        return view('campaigns.edit', compact('campaign', 'templates', 'groups', 'gateways'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        if ($campaign->status === 'running' || $campaign->status === 'completed') {
            return back()->withErrors(['error' => 'Cannot update running or completed campaign']);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string',
            'template_id' => 'nullable|exists:templates,id',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $campaign->update($validated);

        return redirect()->route('campaigns.show', $campaign)->with('success', 'Campaign updated successfully');
    }

    public function destroy(Campaign $campaign)
    {
        $this->authorize('delete', $campaign);

        if ($campaign->status === 'running') {
            return back()->withErrors(['error' => 'Cannot delete running campaign']);
        }

        $campaign->delete();

        return redirect()->route('campaigns.index')->with('success', 'Campaign deleted successfully');
    }

    public function start(Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        if ($campaign->status !== 'draft' && $campaign->status !== 'scheduled') {
            return back()->withErrors(['error' => 'Campaign cannot be started']);
        }

        $campaign->smsMessages()->where('status', 'pending')->chunk(100, function($messages) {
            foreach ($messages as $message) {
                SendBulkSms::dispatch($message);
            }
        });

        $campaign->update([
            'status' => 'running',
            'started_at' => now(),
        ]);

        return back()->with('success', 'Campaign started successfully');
    }

    protected function getRecipients(Request $request): \Illuminate\Support\Collection
    {
        $contacts = collect();

        if ($request->has('group_ids') && !empty($request->group_ids)) {
            $groupContacts = Contact::whereHas('groups', function($q) use ($request) {
                $q->whereIn('contact_groups.id', $request->group_ids);
            })->where('user_id', Auth::id())
              ->where('is_active', true)
              ->get();
            
            $contacts = $contacts->merge($groupContacts);
        }

        if ($request->has('contact_ids') && !empty($request->contact_ids)) {
            $selectedContacts = Contact::whereIn('id', $request->contact_ids)
                ->where('user_id', Auth::id())
                ->where('is_active', true)
                ->get();
            
            $contacts = $contacts->merge($selectedContacts);
        }

        return $contacts->unique('id');
    }

    protected function processMessage(string $message, Contact $contact): string
    {
        $replacements = [
            '{name}' => $contact->full_name ?: $contact->phone_number,
            '{first_name}' => $contact->first_name ?? '',
            '{last_name}' => $contact->last_name ?? '',
            '{phone}' => $contact->phone_number,
            '{email}' => $contact->email ?? '',
            '{company}' => $contact->company ?? '',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $message);
    }
}
