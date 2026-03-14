{{-- resources/views/audit/show.blade.php --}}
@extends('layout')

@section('title', 'Audit Log Details')
@section('page-title', 'Audit Log Details')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 p-6">
    @auth
        @include('components.sidebar')
    @endauth

    <main class="lg:ml-64">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <a href="{{ route('audit.index') }}" 
                       class="text-blue-600 hover:text-blue-800 flex items-center mb-4">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Audit Trail
                    </a>
                    <h1 class="text-3xl font-bold text-gray-900">Audit Log Details</h1>
                    <p class="text-gray-600 mt-2">Complete details of this activity record</p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Log Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information Card -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Activity Information
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Timestamp</label>
                                <p class="text-lg font-medium text-gray-900">
                                    {{ $log->logged_at->format('Y-m-d H:i:s') }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $log->logged_at->diffForHumans() }}
                                </p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-600">User</label>
                                <div class="flex items-center mt-1">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="text-blue-600 font-medium">
                                            {{ substr($log->user_name ?? 'S', 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $log->user_name ?? 'System' }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ $log->user_email ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Action Type</label>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium mt-1
                                    @if($log->action_type == 'create') bg-green-100 text-green-800
                                    @elseif($log->action_type == 'update') bg-blue-100 text-blue-800
                                    @elseif($log->action_type == 'delete') bg-red-100 text-red-800
                                    @elseif($log->action_type == 'login' || $log->action_type == 'logout') bg-purple-100 text-purple-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($log->action_type) }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Right Column -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Module</label>
                                <p class="text-lg font-medium text-gray-900">
                                    {{ ucfirst($log->module ?? 'System') }}
                                </p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Severity</label>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium mt-1
                                    @if($log->severity == 'info') bg-blue-100 text-blue-800
                                    @elseif($log->severity == 'warning') bg-yellow-100 text-yellow-800
                                    @elseif($log->severity == 'error') bg-red-100 text-red-800
                                    @elseif($log->severity == 'critical') bg-red-100 text-red-800 border border-red-300
                                    @else bg-gray-100 text-gray-800 @endif">
                                    @if($log->severity == 'critical')
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    @endif
                                    {{ ucfirst($log->severity) }}
                                </span>
                            </div>
                            
                            @if($log->table_name && $log->record_id)
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Affected Record</label>
                                <p class="text-sm text-gray-900">
                                    {{ ucfirst($log->table_name) }} #{{ $log->record_id }}
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Description Card -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Activity Description
                    </h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-900">{{ $log->description }}</p>
                    </div>
                </div>

                <!-- Data Changes (if available) -->
                @if($log->old_data || $log->new_data || $log->changes)
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                        Data Changes
                    </h3>
                    
                    @if($log->changes && count($log->changes) > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Field</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Old Value</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">New Value</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($log->changes as $field => $change)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                        {{ ucfirst(str_replace('_', ' ', $field)) }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        <div class="bg-red-50 p-2 rounded">
                                            {{ is_array($change['old']) ? json_encode($change['old']) : ($change['old'] ?? 'null') }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        <div class="bg-green-50 p-2 rounded">
                                            {{ is_array($change['new']) ? json_encode($change['new']) : ($change['new'] ?? 'null') }}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-8 text-gray-500">
                        <p>No detailed change information available</p>
                    </div>
                    @endif
                </div>
                @endif

                <!-- Raw Data (for debugging) -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                        </svg>
                        Technical Details
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">IP Address</label>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <code class="text-sm text-gray-900">{{ $log->user_ip ?? 'N/A' }}</code>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">User Agent</label>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <code class="text-sm text-gray-900 break-all">{{ $log->user_agent ?? 'N/A' }}</code>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Context Information -->
            <div class="space-y-6">
                <!-- Related Actions -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="{{ route('audit.index') }}?user_id={{ $log->user_id }}"
                           class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200">
                            <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="text-sm font-medium text-gray-900">
                                View All Activities by This User
                            </span>
                        </a>
                        
                        <a href="{{ route('audit.index') }}?module={{ $log->module }}"
                           class="flex items-center p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200">
                            <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            <span class="text-sm font-medium text-gray-900">
                                View All Activities in {{ ucfirst($log->module) }}
                            </span>
                        </a>
                        
                        @if($log->table_name && $log->record_id)
                        <div class="p-3 bg-yellow-50 rounded-lg">
                            <p class="text-sm font-medium text-gray-900 mb-1">Record ID</p>
                            <code class="text-xs text-gray-700 bg-white p-2 rounded">
                                {{ $log->table_name }} #{{ $log->record_id }}
                            </code>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Timeline -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Activity Timeline</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3 mt-1">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Activity Logged</p>
                                <p class="text-xs text-gray-500">{{ $log->logged_at->format('Y-m-d H:i:s') }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-3 mt-1">
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Viewed Now</p>
                                <p class="text-xs text-gray-500">{{ now()->format('Y-m-d H:i:s') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Information -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">System Info</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs font-medium text-gray-500">Log ID</p>
                            <p class="text-sm text-gray-900 font-mono">{{ $log->id }}</p>
                        </div>
                        
                        <div>
                            <p class="text-xs font-medium text-gray-500">Reference ID</p>
                            <p class="text-sm text-gray-900 font-mono">{{ $log->reference_id ?? 'N/A' }}</p>
                        </div>
                        
                        <div>
                            <p class="text-xs font-medium text-gray-500">Created At</p>
                            <p class="text-sm text-gray-900">{{ $log->created_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                        
                        <div>
                            <p class="text-xs font-medium text-gray-500">Updated At</p>
                            <p class="text-sm text-gray-900">{{ $log->updated_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection