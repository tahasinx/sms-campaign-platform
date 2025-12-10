@extends('layouts.app')

@section('title', 'List Manager - Bulk SMS Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-book mr-2"></i> List Manager
            @if(request('showOnlyInternals'))
                <span class="text-green-600 text-xl">: Internals</span>
            @endif
            @if(request('showOnlyExternals'))
                <span class="text-blue-600 text-xl">: Externals</span>
            @endif
        </h1>
        <div class="flex space-x-3">
            <div class="btn-group">
                <a href="{{ route('contact-groups.index') }}" 
                   class="px-4 py-2 border rounded-l-lg {{ !request('showOnlyInternals') && !request('showOnlyExternals') ? 'bg-blue-600 text-white' : 'bg-white' }}">
                    All
                </a>
                <a href="{{ route('contact-groups.index', ['showOnlyInternals' => 1]) }}" 
                   class="px-4 py-2 border {{ request('showOnlyInternals') ? 'bg-green-600 text-white' : 'bg-white' }}">
                    Internals
                </a>
                <a href="{{ route('contact-groups.index', ['showOnlyExternals' => 1]) }}" 
                   class="px-4 py-2 border rounded-r-lg {{ request('showOnlyExternals') ? 'bg-blue-600 text-white' : 'bg-white' }}">
                    Externals
                </a>
            </div>
            <a href="{{ route('contact-groups.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i> New List
            </a>
            <a href="{{ route('contacts.index') }}?import=1" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                <i class="fas fa-upload mr-2"></i> Import Contacts
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SL</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">List Name</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">List Type</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Total Contacts</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                            Self Duplicates<br>
                            <small class="text-gray-400">Against Property</small>
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                            Comparative Duplicates<br>
                            <small class="text-gray-400">Against Property</small>
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                            Total DNC<br>
                            <small class="text-gray-400">Against Contact</small>
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Uploaded At</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Controls</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($groups as $index => $group)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $group->name }}</div>
                                @if($group->description)
                                    <div class="text-xs text-gray-500">{{ Str::limit($group->description, 50) }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $group->list_type === 'internal' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ ucfirst($group->list_type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">
                                {{ $group->contacts_count }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center">
                                    <span class="text-sm text-gray-900">{{ $group->self_duplicates ?? 0 }}</span>
                                    @if(($group->self_duplicates ?? 0) > 0)
                                        <a href="#" class="ml-2 text-blue-600 hover:text-blue-900" title="Download duplicates">
                                            <i class="fas fa-download text-xs"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center">
                                    <span class="text-sm text-gray-900">{{ $group->comparative_duplicates ?? 0 }}</span>
                                    @if(($group->comparative_duplicates ?? 0) > 0)
                                        <a href="#" class="ml-2 text-blue-600 hover:text-blue-900" title="Download duplicates">
                                            <i class="fas fa-download text-xs"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center">
                                    <span class="text-sm text-gray-900">{{ $group->dnc_count ?? 0 }}</span>
                                    @if(($group->dnc_count ?? 0) > 0)
                                        <a href="#" class="ml-2 text-blue-600 hover:text-blue-900" title="Download DNC list">
                                            <i class="fas fa-download text-xs"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                {{ $group->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <div class="flex justify-center space-x-2">
                                    <a href="{{ route('contact-groups.show', $group) }}" 
                                       class="text-blue-600 hover:text-blue-900" title="View Details">
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                    <a href="{{ route('contact-groups.edit', $group) }}" 
                                       class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('contact-groups.destroy', $group) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-900" 
                                                title="Delete"
                                                onclick="return confirm('Are you sure? All related data will be deleted.')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                                No lists found. Create your first list!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
