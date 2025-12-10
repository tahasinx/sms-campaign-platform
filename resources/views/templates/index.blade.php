@extends('layouts.app')

@section('title', 'Templates - Bulk SMS Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">SMS Templates</h1>
        <div class="flex space-x-3">
            <button onclick="document.getElementById('templateGroupModal').classList.remove('hidden')" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                <i class="fas fa-cubes mr-2"></i> Template Groups
            </button>
            <a href="{{ route('templates.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i> Create Template
            </a>
        </div>
    </div>

    <!-- Filter by Group -->
    <div class="bg-white rounded-lg shadow mb-6 p-4">
        <form method="GET" action="{{ route('templates.index') }}" class="flex gap-4">
            <select name="group_id" onchange="this.form.submit()" class="px-4 py-2 border rounded-lg">
                <option value="">All Groups</option>
                @foreach($groups as $group)
                    <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                        {{ $group->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($templates as $template)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $template->name }}</h3>
                        @if($template->templateGroup)
                            <span class="text-xs text-gray-500">{{ $template->templateGroup->name }}</span>
                        @endif
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full {{ $template->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $template->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                <p class="text-gray-600 text-sm mb-4">{{ Str::limit($template->content, 100) }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">{{ $template->character_count }}/160 chars • Used {{ $template->usage_count }} times</span>
                    <div class="flex space-x-2">
                        <a href="{{ route('templates.edit', $template) }}" class="text-blue-600 hover:text-blue-900">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('templates.destroy', $template) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 text-gray-500">
                <i class="fas fa-file-alt text-4xl mb-4"></i>
                <p>No templates yet. Create your first template!</p>
            </div>
        @endforelse
    </div>

    <!-- Template Group Modal -->
    <div id="templateGroupModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold">Template Groups</h3>
                <button onclick="document.getElementById('templateGroupModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form action="{{ route('template-groups.store') }}" method="POST" class="mb-4">
                @csrf
                <div class="flex gap-2">
                    <input type="text" name="name" placeholder="Group name" required class="flex-1 px-3 py-2 border rounded-lg">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Create
                    </button>
                </div>
            </form>

            <div class="space-y-2 max-h-96 overflow-y-auto">
                @foreach($groups as $group)
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                        <span class="text-sm">{{ $group->name }} ({{ $group->templates_count ?? 0 }} templates)</span>
                        <div class="flex space-x-2">
                            <form action="{{ route('template-groups.update', $group) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $group->name }}" class="text-sm px-2 py-1 border rounded">
                                <button type="submit" class="text-blue-600 hover:text-blue-900 text-xs">
                                    <i class="fas fa-save"></i>
                                </button>
                            </form>
                            <form action="{{ route('template-groups.destroy', $group) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 text-xs" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
