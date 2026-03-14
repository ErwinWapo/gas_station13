@extends('layout')

@section('page-title', 'Add New Supplier')
@section('page-description', 'Add a new fuel supplier to your system')

@section('content')
<div class="min-h-screen bg-gray-50">
    @auth
        @include('components.sidebar')
    @endauth

    <main class="lg:ml-64">
        <!-- Header -->
        <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 shadow-xl border-b border-emerald-500/20">
            <div class="px-6 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white">Add New Supplier</h1>
                        <p class="text-emerald-100 mt-2 text-lg opacity-90">Register a new fuel supplier to your inventory system</p>
                    </div>
                    <a href="{{ route('supplier.index') }}" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg transition-all duration-200 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>Back to Suppliers</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Form -->
        <div class="p-6">
            <div class="max-w-4xl mx-auto">
                <!-- Form Card -->
                <div class="card bg-white rounded-2xl shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900">Supplier Information</h2>
                        <p class="text-gray-600 mt-1">Fill in the details below to add a new supplier</p>
                    </div>
                    
                    <form action="{{ route('supplier.store') }}" method="POST" class="p-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Company Information -->
                            <div class="space-y-6">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    Company Details
                                </h3>
                                
                                <!-- Supplier Name -->
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Supplier Name *
                                    </label>
                                    <input type="text" 
                                           name="name" 
                                           id="name"
                                           value="{{ old('name') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200"
                                           placeholder="e.g., PetroGas Inc."
                                           required>
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Contact Person -->
                                <div>
                                    <label for="contact_person" class="block text-sm font-medium text-gray-700 mb-1">
                                        Contact Person *
                                    </label>
                                    <input type="text" 
                                           name="contact_person" 
                                           id="contact_person"
                                           value="{{ old('contact_person') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200"
                                           placeholder="e.g., John Doe"
                                           required>
                                    @error('contact_person')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Email -->
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                        Email Address *
                                    </label>
                                    <input type="email" 
                                           name="email" 
                                           id="email"
                                           value="{{ old('email') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200"
                                           placeholder="e.g., contact@petrogas.com"
                                           required>
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Phone -->
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                        Phone Number *
                                    </label>
                                    <input type="tel" 
                                           name="phone" 
                                           id="phone"
                                           value="{{ old('phone') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200"
                                           placeholder="e.g., +63 912 345 6789"
                                           required>
                                    @error('phone')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Address & Fuel Types -->
                            <div class="space-y-6">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Location & Products
                                </h3>
                                
                                <!-- Address -->
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                                        Full Address *
                                    </label>
                                    <textarea name="address" 
                                              id="address" 
                                              rows="3"
                                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200"
                                              placeholder="Enter complete address"
                                              required>{{ old('address') }}</textarea>
                                    @error('address')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Fuel Types -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Fuel Types Supplied *
                                    </label>
                                    <div class="grid grid-cols-2 gap-3">
                                        @php
                                            $fuelTypes = ['premium', 'regular', 'diesel', 'unleaded'];
                                        @endphp
                                        @foreach($fuelTypes as $type)
                                        <label class="flex items-center space-x-2 cursor-pointer">
                                            <input type="checkbox" 
                                                   name="fuel_types[]" 
                                                   value="{{ $type }}"
                                                   {{ is_array(old('fuel_types')) && in_array($type, old('fuel_types')) ? 'checked' : '' }}
                                                   class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                            <span class="text-sm text-gray-700 capitalize">{{ $type }}</span>
                                        </label>
                                        @endforeach
                                    </div>
                                    @error('fuel_types')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Initial Performance Rating -->
                                <div>
                                    <label for="performance_rating" class="block text-sm font-medium text-gray-700 mb-1">
                                        Initial Performance Rating
                                    </label>
                                    <div class="flex items-center space-x-4">
                                        <input type="range" 
                                               name="performance_rating" 
                                               id="performance_rating"
                                               value="{{ old('performance_rating', 80) }}"
                                               min="0" 
                                               max="100"
                                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer"
                                               oninput="updateRatingValue(this.value)">
                                        <span id="ratingValue" class="text-lg font-bold text-emerald-600 min-w-[40px]">{{ old('performance_rating', 80) }}%</span>
                                    </div>
                                    @error('performance_rating')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contract Details -->
                        <div class="mt-8 pt-8 border-t border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Contract Information
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Contract Start -->
                                <div>
                                    <label for="contract_start" class="block text-sm font-medium text-gray-700 mb-1">
                                        Contract Start Date *
                                    </label>
                                    <input type="date" 
                                           name="contract_start" 
                                           id="contract_start"
                                           value="{{ old('contract_start') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200"
                                           required>
                                    @error('contract_start')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Contract End -->
                                <div>
                                    <label for="contract_end" class="block text-sm font-medium text-gray-700 mb-1">
                                        Contract End Date *
                                    </label>
                                    <input type="date" 
                                           name="contract_end" 
                                           id="contract_end"
                                           value="{{ old('contract_end') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200"
                                           required>
                                    @error('contract_end')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Payment Terms -->
                                <div class="md:col-span-2">
                                    <label for="payment_terms" class="block text-sm font-medium text-gray-700 mb-1">
                                        Payment Terms *
                                    </label>
                                    <input type="text" 
                                           name="payment_terms" 
                                           id="payment_terms"
                                           value="{{ old('payment_terms') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200"
                                           placeholder="e.g., Net 30, 50% advance, COD"
                                           required>
                                    @error('payment_terms')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Status -->
                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                        Status *
                                    </label>
                                    <select name="status" 
                                            id="status"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200">
                                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Notes -->
                                <div class="md:col-span-2">
                                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                                        Additional Notes
                                    </label>
                                    <textarea name="notes" 
                                              id="notes" 
                                              rows="3"
                                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200"
                                              placeholder="Any special instructions or notes about this supplier...">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="mt-8 pt-8 border-t border-gray-200 flex justify-end space-x-4">
                            <a href="{{ route('supplier.index') }}" 
                               class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200 font-medium">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition-all duration-200 font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                <span>Add Supplier</span>
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Help Section -->
                <div class="mt-6 card bg-emerald-50 rounded-2xl border border-emerald-200 p-6">
                    <h3 class="text-lg font-semibold text-emerald-900 mb-3 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Tips for Adding Suppliers
                    </h3>
                    <ul class="space-y-2 text-emerald-800">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 mr-2 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Ensure all contact information is accurate for smooth communication</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 mr-2 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Select all fuel types this supplier can provide to your station</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 mr-2 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Set realistic contract dates and clear payment terms</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 mr-2 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Initial performance rating helps track supplier reliability from the start</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
// Update rating value display
function updateRatingValue(value) {
    document.getElementById('ratingValue').textContent = value + '%';
}

// Set default dates
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    const oneYearLater = new Date();
    oneYearLater.setFullYear(oneYearLater.getFullYear() + 1);
    const oneYearLaterStr = oneYearLater.toISOString().split('T')[0];
    
    // Set default dates if not already set
    if (!document.getElementById('contract_start').value) {
        document.getElementById('contract_start').value = today;
    }
    if (!document.getElementById('contract_end').value) {
        document.getElementById('contract_end').value = oneYearLaterStr;
    }
    
    // Validate end date is after start date
    document.getElementById('contract_end').addEventListener('change', function() {
        const startDate = new Date(document.getElementById('contract_start').value);
        const endDate = new Date(this.value);
        
        if (endDate <= startDate) {
            alert('Contract end date must be after the start date');
            this.value = oneYearLaterStr;
        }
    });
});
</script>
@endsection