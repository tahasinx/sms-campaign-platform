@extends('layouts.app')

@section('title', 'Contact Details - Bulk SMS Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('contacts.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">
            <i class="fas fa-arrow-left mr-2"></i> Back to Contacts
        </a>
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $contact->full_name ?: $contact->phone_number }}</h1>
                <p class="text-gray-600 mt-2">{{ $contact->phone_number }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('contacts.edit', $contact) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-edit mr-2"></i> Edit Contact
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Contact Information</h2>
            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-500">Phone Number</label>
                    <p class="text-lg text-gray-900">{{ $contact->phone_number }}</p>
                </div>
                @if($contact->first_name || $contact->last_name)
                    <div class="grid grid-cols-2 gap-4">
                        @if($contact->first_name)
                            <div>
                                <label class="text-sm font-medium text-gray-500">First Name</label>
                                <p class="text-lg text-gray-900">{{ $contact->first_name }}</p>
                            </div>
                        @endif
                        @if($contact->last_name)
                            <div>
                                <label class="text-sm font-medium text-gray-500">Last Name</label>
                                <p class="text-lg text-gray-900">{{ $contact->last_name }}</p>
                            </div>
                        @endif
                    </div>
                @endif
                @if($contact->email)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Email</label>
                        <p class="text-lg text-gray-900">{{ $contact->email }}</p>
                    </div>
                @endif
                @if($contact->company)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Company</label>
                        <p class="text-lg text-gray-900">{{ $contact->company }}</p>
                    </div>
                @endif
                @if($contact->notes)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Notes</label>
                        <p class="text-gray-900">{{ $contact->notes }}</p>
                    </div>
                @endif
                <div>
                    <label class="text-sm font-medium text-gray-500">Status</label>
                    <span class="px-2 py-1 text-xs rounded-full {{ $contact->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $contact->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Groups</h2>
            @if($contact->groups->count() > 0)
                <div class="space-y-2">
                    @foreach($contact->groups as $group)
                        <a href="{{ route('contact-groups.show', $group) }}" class="block px-3 py-2 bg-blue-50 text-blue-800 rounded-lg hover:bg-blue-100">
                            {{ $group->name }}
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-sm">Not in any groups</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-semibold">Message History</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Campaign</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Message</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sent At</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($contact->smsMessages as $message)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($message->campaign)
                                    <a href="{{ route('campaigns.show', $message->campaign) }}" class="text-blue-600 hover:underline">
                                        {{ $message->campaign->name }}
                                    </a>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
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
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">No messages sent to this contact</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

