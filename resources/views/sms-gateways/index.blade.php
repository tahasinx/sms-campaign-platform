@extends('layouts.app')

@section('title', 'SMS Gateways - Bulk SMS Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">SMS Gateways</h1>
        <a href="{{ route('sms-gateways.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i> Add Gateway
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($gateways as $gateway)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $gateway->name }}</h3>
                        <p class="text-sm text-gray-500">{{ ucfirst($gateway->type) }}</p>
                    </div>
                    <div class="flex space-x-2">
                        @if($gateway->is_default)
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">Default</span>
                        @endif
                        <span class="px-2 py-1 text-xs rounded-full {{ $gateway->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $gateway->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
                <div class="space-y-2 mb-4">
                    <div class="text-sm">
                        <span class="text-gray-600">From Number:</span>
                        <span class="font-medium">{{ $gateway->from_number }}</span>
                    </div>
                    <div class="text-sm">
                        <span class="text-gray-600">Messages Sent:</span>
                        <span class="font-medium">{{ $gateway->sent_count }}</span>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('sms-gateways.edit', $gateway) }}" class="text-blue-600 hover:text-blue-900">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    <form action="{{ route('sms-gateways.destroy', $gateway) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash mr-1"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-2 text-center py-12 text-gray-500">
                <i class="fas fa-cog text-4xl mb-4"></i>
                <p>No gateways configured. Add your first SMS gateway!</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

