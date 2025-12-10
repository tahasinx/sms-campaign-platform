@extends('layouts.app')

@section('title', 'List Details - Bulk SMS Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('contact-groups.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">
            <i class="fas fa-arrow-left mr-2"></i> Back to Lists
        </a>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('import_stats'))
            @php $stats = session('import_stats'); @endphp
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                <strong>Import Summary:</strong>
                <ul class="list-disc list-inside mt-2 text-sm">
                    <li>Imported: {{ $stats['imported'] }} contact(s)</li>
                    @if($stats['skipped'] > 0)
                        <li>Skipped: {{ $stats['skipped'] }} row(s)</li>
                    @endif
                    @if(!empty($stats['errors']) && count($stats['errors']) > 0)
                        <li>Errors: {{ count($stats['errors']) }}</li>
                    @endif
                </ul>
            </div>
        @endif
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $contactGroup->name }}</h1>
                <div class="mt-2 flex items-center space-x-4">
                    <span class="px-2 py-1 text-xs rounded-full 
                        {{ $contactGroup->list_type === 'internal' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                        {{ ucfirst($contactGroup->list_type) }}
                    </span>
                    <span class="text-sm text-gray-600">{{ $stats['total_contacts'] }} contacts</span>
                </div>
            </div>
            <div class="flex space-x-3">
                <button onclick="document.getElementById('importModal').classList.remove('hidden')" 
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-upload mr-2"></i> Import CSV
                </button>
                <a href="{{ route('contact-groups.export', $contactGroup) }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    <i class="fas fa-download mr-2"></i> Export CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total Contacts</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_contacts'] }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-users text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Self Duplicates</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $stats['self_duplicates'] }}</p>
                    <p class="text-xs text-gray-500">Against Property</p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fas fa-copy text-2xl text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Comparative Duplicates</p>
                    <p class="text-2xl font-bold text-orange-600">{{ $stats['comparative_duplicates'] }}</p>
                    <p class="text-xs text-gray-500">Against Property</p>
                </div>
                <div class="p-3 bg-orange-100 rounded-lg">
                    <i class="fas fa-exchange-alt text-2xl text-orange-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total DNC</p>
                    <p class="text-2xl font-bold text-red-600">{{ $stats['dnc_count'] }}</p>
                    <p class="text-xs text-gray-500">Against Contact</p>
                </div>
                <div class="p-3 bg-red-100 rounded-lg">
                    <i class="fas fa-ban text-2xl text-red-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Contacts Table -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold">Contacts in List</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone Number</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Company</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($contacts as $contact)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $contact->first_name }} {{ $contact->last_name }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $contact->phone_number }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $contact->email ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $contact->company ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($contact->is_active)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('contacts.show', $contact) }}" class="text-blue-600 hover:text-blue-900">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">No contacts in this list</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">
            {{ $contacts->links() }}
        </div>
    </div>
</div>

<!-- Import Modal -->
<div id="importModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold">Import Contacts to List</h3>
            <button onclick="document.getElementById('importModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>

        @if(session('import_stats'))
            @php $stats = session('import_stats'); @endphp
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                <strong>Import Summary:</strong>
                <ul class="list-disc list-inside mt-2 text-sm">
                    <li>Imported: {{ $stats['imported'] }} contact(s)</li>
                    @if($stats['skipped'] > 0)
                        <li>Skipped: {{ $stats['skipped'] }} row(s)</li>
                    @endif
                    @if(!empty($stats['errors']) && count($stats['errors']) > 0)
                        <li>Errors: {{ count($stats['errors']) }}</li>
                    @endif
                </ul>
            </div>
        @endif

        <form action="{{ route('contact-groups.import', $contactGroup) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">CSV File *</label>
                    <input type="file" name="file" accept=".csv,.txt" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Max file size: 10MB. Format: CSV or TXT</p>
                </div>

                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="skip_header" value="1" checked class="mr-2">
                        <span class="text-sm text-gray-700">Skip first row (header row)</span>
                    </label>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                    <p class="text-xs text-blue-800 font-semibold mb-2">CSV Format:</p>
                    <p class="text-xs text-blue-800">
                        Column 1: Phone Number (required)<br>
                        Column 2: First Name (optional)<br>
                        Column 3: Last Name (optional)<br>
                        Column 4: Email (optional)<br>
                        Column 5: Company (optional)
                    </p>
                    <p class="text-xs text-blue-800 mt-2">
                        Example:<br>
                        <code>+1234567890,John,Doe,john@example.com,Company Name</code>
                    </p>
                    <a href="{{ route('contacts.download-sample') }}" class="text-xs text-blue-600 hover:underline mt-2 inline-block">
                        <i class="fas fa-download mr-1"></i> Download Sample CSV
                    </a>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <p class="text-xs text-yellow-800">
                        <i class="fas fa-info-circle mr-1"></i>
                        Contacts will be added to "<strong>{{ $contactGroup->name }}</strong>" list.
                        Existing contacts will be updated if phone number matches.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')" 
                        class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-upload mr-2"></i> Import to List
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
