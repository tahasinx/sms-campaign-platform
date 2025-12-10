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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Template Name *</label>
                    <input type="text" name="name" value="{{ old('name', $template->name) }}" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Content *</label>
                    <textarea name="content" rows="6" required
                              class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('content', $template->content) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Available variables: {name}, {first_name}, {last_name}, {phone}, {email}, {company}</p>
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
@endsection

