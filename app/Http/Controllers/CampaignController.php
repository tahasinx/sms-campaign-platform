<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Contact;
use App\Models\ContactGroup;
use App\Models\Template;
use App\Models\SmsMessage;
use App\Models\SmsGateway;
use App\Jobs\SendBulkSms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->campaigns()->with(['templates', 'contactGroups']);

        if ($request->has('showOnlyActives')) {
            $query->where('is_active', true);
        } elseif ($request->has('showOnlyInactives')) {
            $query->where('is_active', false);
        }

        $campaigns = $query->latest()->get();

        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('campaigns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $campaign = Auth::user()->campaigns()->create([
            'name' => $validated['name'],
            'status' => 'draft',
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('campaigns.show', $campaign)->with('success', 'Campaign created successfully');
    }

    public function show(Campaign $campaign)
    {
        $this->authorize('view', $campaign);
        
        $campaign->load(['templates', 'contactGroups', 'smsMessages' => function($query) {
            $query->latest()->limit(100);
        }]);

        $availableTemplates = Auth::user()->templates()
            ->where('is_active', true)
            ->whereDoesntHave('campaigns', function($q) use ($campaign) {
                $q->where('campaigns.id', $campaign->id);
            })
            ->with('templateGroup')
            ->get();

        $availableGroups = Auth::user()->contactGroups()
            ->whereDoesntHave('campaigns', function($q) use ($campaign) {
                $q->where('campaigns.id', $campaign->id);
            })
            ->withCount('contacts')
            ->get();

        $gateways = Auth::user()->smsGateways()->where('is_active', true)->get();

        $stats = [
            'total' => $campaign->total_contacts,
            'sent' => $campaign->sent_count,
            'delivered' => $campaign->delivered_count,
            'failed' => $campaign->failed_count,
            'pending' => $campaign->total_contacts - $campaign->sent_count - $campaign->failed_count,
        ];

        return view('campaigns.show', compact('campaign', 'stats', 'availableTemplates', 'availableGroups', 'gateways'));
    }

    public function edit(Campaign $campaign)
    {
        $this->authorize('update', $campaign);
        
        if ($campaign->status === 'running' || $campaign->status === 'completed') {
            return redirect()->route('campaigns.show', $campaign)
                ->withErrors(['error' => 'Cannot edit running or completed campaign']);
        }

        return view('campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        if ($campaign->status === 'running' || $campaign->status === 'completed') {
            return back()->withErrors(['error' => 'Cannot update running or completed campaign']);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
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

    public function addTemplate(Request $request, Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        $validated = $request->validate([
            'template_id' => 'required|exists:templates,id',
        ]);

        $template = Template::findOrFail($validated['template_id']);
        if ($template->user_id !== Auth::id()) {
            abort(403);
        }

        $campaign->templates()->syncWithoutDetaching([$template->id]);

        return back()->with('success', 'Template added to campaign');
    }

    public function removeTemplate(Request $request, Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        $validated = $request->validate([
            'template_id' => 'required|exists:templates,id',
        ]);

        $campaign->templates()->detach($validated['template_id']);

        return back()->with('success', 'Template removed from campaign');
    }

    public function addContactGroup(Request $request, Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        $validated = $request->validate([
            'contact_group_id' => 'required|exists:contact_groups,id',
        ]);

        $group = ContactGroup::findOrFail($validated['contact_group_id']);
        if ($group->user_id !== Auth::id()) {
            abort(403);
        }

        $campaign->contactGroups()->syncWithoutDetaching([$group->id]);

        return back()->with('success', 'Contact group added to campaign');
    }

    public function removeContactGroup(Request $request, Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        $validated = $request->validate([
            'contact_group_id' => 'required|exists:contact_groups,id',
        ]);

        $campaign->contactGroups()->detach($validated['contact_group_id']);

        return back()->with('success', 'Contact group removed from campaign');
    }

    public function start(Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        if (!$campaign->isReady()) {
            return back()->withErrors(['error' => 'Campaign is not ready. Please add templates and contact groups.']);
        }

        if ($campaign->status !== 'draft' && $campaign->status !== 'scheduled') {
            return back()->withErrors(['error' => 'Campaign cannot be started']);
        }

        $gateway = Auth::user()->smsGateways()->where('is_active', true)->where('is_default', true)->first();
        if (!$gateway) {
            $gateway = Auth::user()->smsGateways()->where('is_active', true)->first();
        }

        if (!$gateway) {
            return back()->withErrors(['error' => 'No active SMS gateway configured']);
        }

        // Get all contacts from assigned groups
        $contacts = Contact::whereHas('groups', function($q) use ($campaign) {
            $q->whereIn('contact_groups.id', $campaign->contactGroups()->pluck('contact_groups.id'));
        })
        ->where('user_id', Auth::id())
        ->where('is_active', true)
        ->get()
        ->unique('id');

        if ($contacts->isEmpty()) {
            return back()->withErrors(['error' => 'No contacts found in selected groups']);
        }

        $campaign->update([
            'total_contacts' => $contacts->count(),
            'status' => 'running',
            'started_at' => now(),
        ]);

        // Get templates for this campaign
        $templates = $campaign->templates()->where('is_active', true)->get();

        if ($templates->isEmpty()) {
            return back()->withErrors(['error' => 'No active templates assigned to campaign']);
        }

        // Create SMS messages for each contact using random template
        foreach ($contacts as $contact) {
            $template = $templates->random();
            $message = $template->replaceVariables([
                'first_name' => $contact->first_name,
                'last_name' => $contact->last_name,
                'name' => $contact->full_name,
                'phone' => $contact->phone_number,
                'phone_number' => $contact->phone_number,
                'email' => $contact->email ?? '',
                'company' => $contact->company ?? '',
            ]);

            $smsMessage = SmsMessage::create([
                'user_id' => Auth::id(),
                'campaign_id' => $campaign->id,
                'contact_id' => $contact->id,
                'gateway_id' => $gateway->id,
                'to' => $contact->phone_number,
                'message' => $message,
                'status' => 'pending',
            ]);

            SendBulkSms::dispatch($smsMessage);
        }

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
            '{firstname}' => $contact->first_name ?? '',
            '@firstname' => $contact->first_name ?? '',
            '{last_name}' => $contact->last_name ?? '',
            '{lastname}' => $contact->last_name ?? '',
            '@lastname' => $contact->last_name ?? '',
            '{phone}' => $contact->phone_number,
            '{phone_number}' => $contact->phone_number,
            '{email}' => $contact->email ?? '',
            '{company}' => $contact->company ?? '',
            '{address}' => '',
            '@address' => '',
            '{city}' => '',
            '@city' => '',
            '{state}' => '',
            '@state' => '',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $message);
    }
}
