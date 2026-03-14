@extends('layout')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50/30 p-6">
    @auth
        @include('components.sidebar')
    @endauth

    <main class="lg:ml-64">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Add New Fuel</h1>
                    <p class="text-gray-600 mt-2">Add new fuel type to inventory</p>
                </div>
                <a href="{{ route('inventory.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Inventory
                </a>
            </div>
        </div>

        <!-- Status Alert -->
        @if(session('status'))
            <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-4 rounded-2xl shadow-lg mb-6 flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-semibold">{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- CREATE FORM SECTION -->
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
                <form action="{{ route('inventory.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 gap-6">
                        <!-- Fuel Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fuel Type *</label>
                            <select name="fuel_type" required 
                                    class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                <option value="">Select Fuel Type</option>
                                <option value="Premium Gasoline" {{ old('fuel_type') == 'Premium Gasoline' ? 'selected' : '' }}>Premium Gasoline</option>
                                <option value="Regular Gasoline" {{ old('fuel_type') == 'Regular Gasoline' ? 'selected' : '' }}>Regular Gasoline</option>
                                <option value="Diesel" {{ old('fuel_type') == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="Unleaded " {{ old('fuel_type') == 'Unleaded Gasoline' ? 'selected' : '' }}>Unleaded</option>
                            </select>
                            @error('fuel_type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tank Level -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Current Tank Level (Liters) *
                            </label>
                            <input type="number" name="tank_level" required 
                                   class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Enter current tank level"
                                   min="0"
                                   step="0.01"
                                   value="{{ old('tank_level') }}">
                            @error('tank_level')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Min Stock -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Minimum Stock Level (Liters) *
                            </label>
                            <input type="number" name="min_stock" required 
                                   class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Enter minimum stock level"
                                   min="0"
                                   step="0.01"
                                   value="{{ old('min_stock') }}">
                            @error('min_stock')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Max Stock -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Maximum Stock Level (Liters) *
                            </label>
                            <input type="number" name="max_stock" required 
                                   class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Enter maximum stock level"
                                   min="0"
                                   step="0.01"
                                   value="{{ old('max_stock') }}">
                            @error('max_stock')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price per Liter (Optional) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Price per Liter (₱)
                            </label>
                            <input type="number" name="price_per_liter" 
                                   class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Enter price per liter"
                                   min="0"
                                   step="0.01"
                                   value="{{ old('price_per_liter') }}">
                            @error('price_per_liter')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ route('inventory.index') }}" 
                           class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-900 rounded-xl hover:shadow transition-all duration-200 font-medium">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-900 rounded-xl hover:shadow transition-all duration-200 font-medium">
                            Add to Inventory
                        </button>
                    </div>
                </form>
            </div>

            <!-- Form Tips -->
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">
                <h4 class="text-lg font-semibold text-blue-800 mb-3">📝 Form Guidelines</h4>
                <ul class="space-y-2 text-blue-700">
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>All fields marked with * are required</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Minimum stock level should be lower than maximum stock level</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Current tank level can be anywhere between 0 and maximum stock level</span>
                    </li>
                </ul>
            </div>
        </div>
    </main>
</div>
@endsection