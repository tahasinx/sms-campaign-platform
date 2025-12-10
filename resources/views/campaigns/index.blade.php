@extends('layouts.app')

@section('title', 'Campaigns - Bulk SMS Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Campaigns</h1>
        <div class="flex space-x-3">
            <div class="btn-group">
                <a href="{{ route('campaigns.index') }}" class="px-4 py-2 border rounded-l-lg {{ !request('showOnlyActives') && !request('showOnlyInactives') ? 'bg-blue-600 text-white' : 'bg-white' }}">
                    All
                </a>
                <a href="{{ route('campaigns.index', ['showOnlyActives' => 1]) }}" class="px-4 py-2 border {{ request('showOnlyActives') ? 'bg-green-600 text-white' : 'bg-white' }}">
                    Active
                </a>
                <a href="{{ route('campaigns.index', ['showOnlyInactives' => 1]) }}" class="px-4 py-2 border rounded-r-lg {{ request('showOnlyInactives') ? 'bg-red-600 text-white' : 'bg-white' }}">
                    Inactive
                </a>
            </div>
            <a href="{{ route('campaigns.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i> New Campaign
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Campaign Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Templates</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lists</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Contacts</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stage</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($campaigns as $campaign)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $campaign->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($campaign->templates->count() > 0)
                                <span class="text-green-600">Set ({{ $campaign->templates->count() }})</span>
                            @else
                                <span class="text-red-600">Not Set</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($campaign->contactGroups->count() > 0)
                                <span class="text-green-600">Set ({{ $campaign->contactGroups->count() }})</span>
                            @else
                                <span class="text-red-600">Not Set</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $campaign->total_contacts }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($campaign->isReady())
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Ready</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Not Ready</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $campaign->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $campaign->status === 'running' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $campaign->status === 'draft' ? 'bg-gray-100 text-gray-800' : '' }}
                                {{ $campaign->status === 'scheduled' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                {{ ucfirst($campaign->status) }}
                            </span>
                            @if($campaign->is_active)
                                <span class="ml-2 px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="ml-2 px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('campaigns.show', $campaign) }}" class="text-blue-600 hover:text-blue-900 mr-3">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($campaign->status === 'draft' || $campaign->status === 'scheduled')
                                <a href="{{ route('campaigns.edit', $campaign) }}" class="text-yellow-600 hover:text-yellow-900 mr-3">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @endif
                            @if($campaign->status === 'draft' || $campaign->status === 'scheduled')
                                <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No campaigns found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
