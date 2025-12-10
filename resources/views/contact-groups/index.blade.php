@extends('layouts.app')

@section('title', 'Contact Groups - Bulk SMS Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Contact Groups</h1>
        <a href="{{ route('contact-groups.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i> New Group
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($groups as $group)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-semibold">{{ $group->name }}</h3>
                    <div class="flex space-x-2">
                        <a href="{{ route('contact-groups.edit', $group) }}" class="text-blue-600 hover:text-blue-900">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('contact-groups.destroy', $group) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @if($group->description)
                    <p class="text-gray-600 text-sm mb-4">{{ $group->description }}</p>
                @endif
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">{{ $group->contacts_count }} contacts</span>
                    <a href="{{ route('contact-groups.show', $group) }}" class="text-blue-600 hover:underline text-sm">
                        View Details <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 text-gray-500">
                <i class="fas fa-layer-group text-4xl mb-4"></i>
                <p>No groups yet. Create your first group!</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

