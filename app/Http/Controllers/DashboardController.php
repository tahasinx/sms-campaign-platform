<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Campaign;
use App\Models\Contact;
use App\Models\ContactGroup;
use App\Models\SmsMessage;
use App\Models\Template;
use App\Models\SmsGateway;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'total_contacts' => $user->contacts()->count(),
            'total_groups' => $user->contactGroups()->count(),
            'total_campaigns' => $user->campaigns()->count(),
            'active_campaigns' => $user->campaigns()->where('status', 'running')->count(),
            'total_templates' => $user->templates()->count(),
            'total_sms_sent' => $user->smsMessages()->where('status', 'sent')->count(),
            'total_sms_delivered' => $user->smsMessages()->where('status', 'delivered')->count(),
            'total_sms_failed' => $user->smsMessages()->where('status', 'failed')->count(),
        ];

        $recentCampaigns = $user->campaigns()
            ->with('templates')
            ->latest()
            ->limit(5)
            ->get();

        $recentMessages = $user->smsMessages()
            ->with(['campaign', 'contact'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard', compact('stats', 'recentCampaigns', 'recentMessages', 'user'));
    }
}
