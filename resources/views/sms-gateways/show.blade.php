@extends('layouts.app')

@section('title', 'Gateway Details - Bulk SMS Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('sms-gateways.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">
            <i class="fas fa-arrow-left mr-2"></i> Back to Gateways
        </a>
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $smsGateway->name }}</h1>
                <div class="mt-2 flex items-center space-x-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $smsGateway->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $smsGateway->is_active ? 'Active' : 'Inactive' }}
                    </span>
                    @if($smsGateway->is_default)
                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">Default</span>
                    @endif
                    <span class="text-sm text-gray-600">{{ ucfirst($smsGateway->type) }}</span>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('sms-gateways.edit', $smsGateway) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-edit mr-2"></i> Edit Gateway
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Gateway Information</h2>
            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-500">Gateway Type</label>
                    <p class="text-lg text-gray-900">{{ ucfirst($smsGateway->type) }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Account SID</label>
                    <p class="text-lg text-gray-900 font-mono">{{ $smsGateway->account_sid }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">From Number</label>
                    <p class="text-lg text-gray-900">{{ $smsGateway->from_number }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Messages Sent</label>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($smsGateway->sent_count) }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Total Cost</label>
                        <p class="text-2xl font-bold text-gray-900">${{ number_format($smsGateway->total_cost, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <form action="{{ route('sms-gateways.test', $smsGateway) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        <i class="fas fa-plug mr-2"></i> Test Connection
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-semibold">Recent Messages</h2>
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
                    @forelse($smsGateway->smsMessages()->latest()->limit(20)->get() as $message)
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
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">No messages sent through this gateway</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

