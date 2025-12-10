@extends('layouts.app')

@section('title', 'Campaign Details - Bulk SMS Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('campaigns.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">
            <i class="fas fa-arrow-left mr-2"></i> Back to Campaigns
        </a>
        <h1 class="text-3xl font-bold text-gray-900">{{ $campaign->name }}</h1>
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

        <div class="bg-white rounded-lg shadow p-6 lg:col-span-2">
            <h3 class="text-lg font-semibold mb-4">Campaign Details</h3>
            <div class="space-y-2">
                <div>
                    <span class="text-gray-600">Status:</span>
                    <span class="ml-2 px-2 py-1 text-xs rounded-full 
                        {{ $campaign->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $campaign->status === 'running' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $campaign->status === 'draft' ? 'bg-gray-100 text-gray-800' : '' }}">
                        {{ ucfirst($campaign->status) }}
                    </span>
                </div>
                <div>
                    <span class="text-gray-600">Message:</span>
                    <p class="mt-1">{{ $campaign->message }}</p>
                </div>
                @if($campaign->scheduled_at)
                    <div>
                        <span class="text-gray-600">Scheduled:</span>
                        <span class="ml-2">{{ $campaign->scheduled_at->format('M d, Y H:i') }}</span>
                    </div>
                @endif
                @if($campaign->started_at)
                    <div>
                        <span class="text-gray-600">Started:</span>
                        <span class="ml-2">{{ $campaign->started_at->format('M d, Y H:i') }}</span>
                    </div>
                @endif
            </div>

            @if($campaign->status === 'draft' || $campaign->status === 'scheduled')
                <div class="mt-4">
                    <form action="{{ route('campaigns.start', $campaign) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                            <i class="fas fa-play mr-2"></i> Start Campaign
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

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
                    @forelse($campaign->smsMessages as $message)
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
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">No messages yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

