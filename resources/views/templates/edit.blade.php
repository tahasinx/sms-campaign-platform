@extends('layouts.app')

@section('title', 'Edit Template - Bulk SMS Platform')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Template</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('templates.update', $template) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Template Group *</label>
                    <select name="template_group_id" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Group</option>
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}" {{ old('template_group_id', $template->template_group_id) == $group->id ? 'selected' : '' }}>
                                {{ $group->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Template Name *</label>
                    <input type="text" name="name" value="{{ old('name', $template->name) }}" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Content * (Max 160 characters)</label>
                    <textarea name="content" id="templateContent" rows="6" required maxlength="160"
                              class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('content', $template->content) }}</textarea>
                    <div class="flex justify-between items-center mt-1">
                        <p class="text-xs text-gray-500">Available variables: @firstname, @lastname, @address, @city, @state, {name}, {phone}, {email}, {company}</p>
                        <span id="charCount" class="text-xs text-gray-500">{{ mb_strlen($template->content) }}/160</span>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                    <p class="text-xs text-blue-800 mb-2"><strong>Quick Insert:</strong></p>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="insertVariable('@firstname')" class="px-2 py-1 bg-white border border-blue-300 rounded text-xs hover:bg-blue-100">@firstname</button>
                        <button type="button" onclick="insertVariable('@lastname')" class="px-2 py-1 bg-white border border-blue-300 rounded text-xs hover:bg-blue-100">@lastname</button>
                        <button type="button" onclick="insertVariable('@address')" class="px-2 py-1 bg-white border border-blue-300 rounded text-xs hover:bg-blue-100">@address</button>
                        <button type="button" onclick="insertVariable('@city')" class="px-2 py-1 bg-white border border-blue-300 rounded text-xs hover:bg-blue-100">@city</button>
                        <button type="button" onclick="insertVariable('@state')" class="px-2 py-1 bg-white border border-blue-300 rounded text-xs hover:bg-blue-100">@state</button>
                    </div>
                </div>

                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $template->is_active) ? 'checked' : '' }} class="mr-2">
                        <span class="text-sm text-gray-700">Active</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('templates.index') }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Update Template
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const contentField = document.getElementById('templateContent');
    const charCount = document.getElementById('charCount');

    function updateCharCount() {
        const count = contentField.value.length;
        charCount.textContent = count + '/160';
        if (count > 160) {
            charCount.classList.add('text-red-600');
            charCount.classList.remove('text-gray-500');
        } else {
            charCount.classList.remove('text-red-600');
            charCount.classList.add('text-gray-500');
        }
    }

    function insertVariable(variable) {
        const start = contentField.selectionStart;
        const end = contentField.selectionEnd;
        const text = contentField.value;
        const before = text.substring(0, start);
        const after = text.substring(end, text.length);
        contentField.value = before + variable + after;
        contentField.selectionStart = contentField.selectionEnd = start + variable.length;
        contentField.focus();
        updateCharCount();
    }

    contentField.addEventListener('input', updateCharCount);
</script>
@endpush
@endsection
