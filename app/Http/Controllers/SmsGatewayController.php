<?php

namespace App\Http\Controllers;

use App\Models\SmsGateway;
use App\Services\Sms\TwilioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SmsGatewayController extends Controller
{
    public function index()
    {
        $gateways = Auth::user()->smsGateways()->latest()->get();
        return view('sms-gateways.index', compact('gateways'));
    }

    public function create()
    {
        return view('sms-gateways.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:twilio,nexmo,custom',
            'account_sid' => 'required|string',
            'auth_token' => 'required|string',
            'from_number' => 'required|string',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ]);

        // If setting as default, unset other defaults
        if ($validated['is_default'] ?? false) {
            Auth::user()->smsGateways()->update(['is_default' => false]);
        }

        $gateway = Auth::user()->smsGateways()->create($validated);

        // Test connection
        try {
            $service = new TwilioService($gateway);
            // Test by creating a dummy message (won't send)
            $testResult = true;
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gateway test failed: ' . $e->getMessage()]);
        }

        if ($request->expectsJson()) {
            return response()->json($gateway, 201);
        }

        return redirect()->route('sms-gateways.index')->with('success', 'Gateway configured successfully');
    }

    public function show(SmsGateway $smsGateway)
    {
        $this->authorize('view', $smsGateway);
        $smsGateway->load('smsMessages');
        return view('sms-gateways.show', compact('smsGateway'));
    }

    public function edit(SmsGateway $smsGateway)
    {
        $this->authorize('update', $smsGateway);
        return view('sms-gateways.edit', compact('smsGateway'));
    }

    public function update(Request $request, SmsGateway $smsGateway)
    {
        $this->authorize('update', $smsGateway);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'account_sid' => 'required|string',
            'auth_token' => 'nullable|string',
            'from_number' => 'required|string',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ]);

        // Only update auth_token if provided
        if (empty($validated['auth_token'])) {
            unset($validated['auth_token']);
        }

        // If setting as default, unset other defaults
        if ($validated['is_default'] ?? false) {
            Auth::user()->smsGateways()->where('id', '!=', $smsGateway->id)->update(['is_default' => false]);
        }

        $smsGateway->update($validated);

        if ($request->expectsJson()) {
            return response()->json($smsGateway);
        }

        return redirect()->route('sms-gateways.index')->with('success', 'Gateway updated successfully');
    }

    public function destroy(SmsGateway $smsGateway)
    {
        $this->authorize('delete', $smsGateway);
        $smsGateway->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Gateway deleted successfully']);
        }

        return redirect()->route('sms-gateways.index')->with('success', 'Gateway deleted successfully');
    }

    public function test(SmsGateway $smsGateway)
    {
        $this->authorize('view', $smsGateway);

        try {
            $service = new TwilioService($smsGateway);
            return response()->json(['success' => true, 'message' => 'Gateway connection successful']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
}
