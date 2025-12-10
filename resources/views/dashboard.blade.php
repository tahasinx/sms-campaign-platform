@extends('layouts.app')

@section('title', 'Dashboard - Bulk SMS Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-2">Welcome back, {{ $user->name }}!</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-paper-plane text-2xl text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Campaigns</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_campaigns'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-users text-2xl text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Contacts</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_contacts'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-envelope text-2xl text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Messages Sent</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_sms_sent'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fas fa-check-circle text-2xl text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Delivered</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_sms_delivered'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Recent Campaigns</h2>
            @if($recentCampaigns->count() > 0)
                <div class="space-y-4">
                    @foreach($recentCampaigns as $campaign)
                        <div class="border-b pb-3">
                            <div class="flex justify-between items-start">
                                <div>
                                    <a href="{{ route('campaigns.show', $campaign) }}" class="font-semibold text-blue-600 hover:underline">
                                        {{ $campaign->name }}
                                    </a>
                                    <p class="text-sm text-gray-600 mt-1">
                                        @if($campaign->templates->count() > 0)
                                            {{ $campaign->templates->count() }} template(s) • {{ $campaign->contactGroups->count() }} group(s)
                                        @else
                                            No templates assigned
                                        @endif
                                    </p>
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $campaign->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $campaign->status === 'running' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $campaign->status === 'draft' ? 'bg-gray-100 text-gray-800' : '' }}">
                                    {{ ucfirst($campaign->status) }}
                                </span>
                            </div>
                            <div class="mt-2 text-xs text-gray-500">
                                {{ $campaign->sent_count }}/{{ $campaign->total_contacts }} sent
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">No campaigns yet</p>
            @endif
            <div class="mt-4">
                <a href="{{ route('campaigns.create') }}" class="text-blue-600 hover:underline text-sm">
                    <i class="fas fa-plus mr-1"></i> Create Campaign
                </a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('campaigns.create') }}" class="p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition text-center">
                    <i class="fas fa-plus text-2xl text-gray-400 mb-2"></i>
                    <p class="font-semibold text-gray-700">Create Campaign</p>
                </a>
                <a href="{{ route('contacts.create') }}" class="p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-green-500 hover:bg-green-50 transition text-center">
                    <i class="fas fa-user-plus text-2xl text-gray-400 mb-2"></i>
                    <p class="font-semibold text-gray-700">Add Contact</p>
                </a>
                <a href="{{ route('contacts.index') }}?import=1" class="p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition text-center">
                    <i class="fas fa-upload text-2xl text-gray-400 mb-2"></i>
                    <p class="font-semibold text-gray-700">Import Contacts</p>
                </a>
                <a href="{{ route('templates.create') }}" class="p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-yellow-500 hover:bg-yellow-50 transition text-center">
                    <i class="fas fa-file-alt text-2xl text-gray-400 mb-2"></i>
                    <p class="font-semibold text-gray-700">Create Template</p>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
