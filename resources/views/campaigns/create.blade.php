@extends('layouts.app')

@section('title', 'Create Campaign - Bulk SMS Platform')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Create New Campaign</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('campaigns.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Campaign Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Message *</label>
                    <textarea name="message" rows="5" required
                              class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('message') }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Available variables: {name}, {first_name}, {last_name}, {phone}, {email}, {company}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Template (Optional)</label>
                        <select name="template_id" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Template</option>
                            @foreach($templates as $template)
                                <option value="{{ $template->id }}">{{ $template->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">SMS Gateway *</label>
                        <select name="gateway_id" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                            @foreach($gateways as $gateway)
                                <option value="{{ $gateway->id }}">{{ $gateway->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Recipients</label>
                    <div class="space-y-3">
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" id="select-groups" class="mr-2"> Select Groups
                            </label>
                            <div id="groups-list" class="mt-2 ml-6 space-y-2 hidden">
                                @foreach($groups as $group)
                                    <label class="flex items-center">
                                        <input type="checkbox" name="group_ids[]" value="{{ $group->id }}" class="mr-2">
                                        {{ $group->name }} ({{ $group->contacts()->count() }} contacts)
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Schedule (Optional)</label>
                    <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}"
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to send immediately</p>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('campaigns.index') }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Create Campaign
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('select-groups').addEventListener('change', function() {
        document.getElementById('groups-list').classList.toggle('hidden', !this.checked);
    });
</script>
@endpush
@endsection

