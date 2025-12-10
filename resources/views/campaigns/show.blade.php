@extends('layouts.app')

@section('title', 'Campaign Details - Bulk SMS Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('campaigns.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">
            <i class="fas fa-arrow-left mr-2"></i> Back to Campaigns
        </a>
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $campaign->name }}</h1>
                <div class="mt-2 flex items-center space-x-4">
                    <span class="px-2 py-1 text-xs rounded-full 
                        {{ $campaign->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $campaign->status === 'running' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $campaign->status === 'draft' ? 'bg-gray-100 text-gray-800' : '' }}">
                        {{ ucfirst($campaign->status) }}
                    </span>
                    @if($campaign->is_active)
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Inactive</span>
                    @endif
                    @if($campaign->isReady())
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Ready</span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Not Ready</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Statistics</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Contacts</span>
                    <span class="font-semibold">{{ $stats['total'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Sent</span>
                    <span class="font-semibold text-blue-600">{{ $stats['sent'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Delivered</span>
                    <span class="font-semibold text-green-600">{{ $stats['delivered'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Failed</span>
                    <span class="font-semibold text-red-600">{{ $stats['failed'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Pending</span>
                    <span class="font-semibold text-yellow-600">{{ $stats['pending'] }}</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Campaign Configuration</h3>
            
            <!-- Templates Section -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-3">
                    <h4 class="font-medium">SMS Templates</h4>
                    @if($campaign->templates->count() > 0)
                        <span class="text-green-600 text-sm">Set ({{ $campaign->templates->count() }})</span>
                    @else
                        <span class="text-red-600 text-sm">Not Set</span>
                    @endif
                </div>
                @if($campaign->templates->count() > 0)
                    <div class="space-y-2 mb-3">
                        @foreach($campaign->templates as $template)
                            <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                <span class="text-sm">{{ $template->name }}</span>
                                <form action="{{ route('campaigns.remove-template', $campaign) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="template_id" value="{{ $template->id }}">
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-xs">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
                @if($availableTemplates->count() > 0)
                    <form action="{{ route('campaigns.add-template', $campaign) }}" method="POST" class="flex gap-2">
                        @csrf
                        <select name="template_id" class="flex-1 px-3 py-2 border rounded-lg text-sm">
                            <option value="">Select Template</option>
                            @foreach($availableTemplates as $template)
                                <option value="{{ $template->id }}">{{ $template->name }} ({{ $template->templateGroup->name ?? 'No Group' }})</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                            Add
                        </button>
                    </form>
                @endif
            </div>

            <!-- Contact Groups Section -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-3">
                    <h4 class="font-medium">Contact Groups</h4>
                    @if($campaign->contactGroups->count() > 0)
                        <span class="text-green-600 text-sm">Set ({{ $campaign->contactGroups->count() }})</span>
                    @else
                        <span class="text-red-600 text-sm">Not Set</span>
                    @endif
                </div>
                @if($campaign->contactGroups->count() > 0)
                    <div class="space-y-2 mb-3">
                        @foreach($campaign->contactGroups as $group)
                            <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                <span class="text-sm">{{ $group->name }} ({{ $group->contacts()->count() }} contacts)</span>
                                <form action="{{ route('campaigns.remove-contact-group', $campaign) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="contact_group_id" value="{{ $group->id }}">
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-xs">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
                @if($availableGroups->count() > 0)
                    <form action="{{ route('campaigns.add-contact-group', $campaign) }}" method="POST" class="flex gap-2">
                        @csrf
                        <select name="contact_group_id" class="flex-1 px-3 py-2 border rounded-lg text-sm">
                            <option value="">Select Group</option>
                            @foreach($availableGroups as $group)
                                <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->contacts_count }} contacts)</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                            Add
                        </button>
                    </form>
                @endif
            </div>

            <!-- Start Campaign -->
            @if($campaign->status === 'draft' || $campaign->status === 'scheduled')
                @if($campaign->isReady())
                    <form action="{{ route('campaigns.start', $campaign) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                            <i class="fas fa-play mr-2"></i> Start Campaign
                        </button>
                    </form>
                @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-sm text-yellow-800">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Campaign is not ready. Please add templates and contact groups.
                        </p>
                    </div>
                @endif
            @endif
        </div>
    </div>

    @if($campaign->smsMessages->count() > 0)
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold">Recent Messages</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">To</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Message</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sent At</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($campaign->smsMessages as $message)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $message->to }}</td>
                                <td class="px-6 py-4">{{ Str::limit($message->message, 50) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        {{ $message->status === 'delivered' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $message->status === 'sent' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $message->status === 'failed' ? 'bg-red-100 text-red-800' : '' }}
                                        {{ $message->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                        {{ ucfirst($message->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $message->sent_at ? $message->sent_at->format('M d, Y H:i') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
