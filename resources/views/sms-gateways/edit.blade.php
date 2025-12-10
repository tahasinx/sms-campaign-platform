@extends('layouts.app')

@section('title', 'Edit SMS Gateway - Bulk SMS Platform')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit SMS Gateway</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('sms-gateways.update', $smsGateway) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gateway Name *</label>
                    <input type="text" name="name" value="{{ old('name', $smsGateway->name) }}" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Account SID *</label>
                    <input type="text" name="account_sid" value="{{ old('account_sid', $smsGateway->account_sid) }}" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Auth Token *</label>
                    <input type="password" name="auth_token" value="{{ old('auth_token') }}" placeholder="Enter new token or leave blank to keep current"
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Leave blank to keep current token</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">From Number *</label>
                    <input type="text" name="from_number" value="{{ old('from_number', $smsGateway->from_number) }}" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center space-x-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $smsGateway->is_active) ? 'checked' : '' }} class="mr-2">
                        <span class="text-sm text-gray-700">Active</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_default" value="1" {{ old('is_default', $smsGateway->is_default) ? 'checked' : '' }} class="mr-2">
                        <span class="text-sm text-gray-700">Set as Default</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('sms-gateways.index') }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Update Gateway
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

