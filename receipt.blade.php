@extends('layout')

@section('page-title', 'Invoice')

@section('content')
<div class="p-6 lg:ml-64">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold">RFV Gasoline</h2>
                <p class="text-sm text-gray-600">123 Station Rd, Your City</p>
                <p class="text-sm text-gray-600">Phone: (000) 000-0000</p>
            </div>
            <div class="text-right">
                <h3 class="text-lg font-medium">Invoice</h3>
                <p class="text-sm text-gray-600">{{ $invoiceNumber }}</p>
                <p class="text-sm text-gray-600">{{ now()->format('Y-m-d H:i') }}</p>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-600">Bill To:</p>
                <p class="font-medium">{{ $sale->customer_name ?? 'Walk-in Customer' }}</p>
                @if(!empty($sale->vehicle_plate))
                <p class="text-sm text-gray-600">Plate: {{ $sale->vehicle_plate }}</p>
                @endif
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">Payment:</p>
                <p class="font-medium">{{ ucfirst($sale->payment_method ?? 'cash') }}</p>
            </div>
        </div>

        <table class="w-full mb-6">
            <thead>
                <tr class="text-left text-sm text-gray-600">
                    <th>Item</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t">
                    <td class="py-3">{{ ucfirst($sale->fuel_type ?? 'Fuel') }}</td>
                    <td class="py-3 text-right">{{ $sale->quantity ?? '-' }}</td>
                    <td class="py-3 text-right">{{ number_format($sale->price_per_liter ?? 0, 2) }}</td>
                    <td class="py-3 text-right">{{ number_format($amount, 2) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td></td>
                    <td></td>
                    <td class="text-right text-sm text-gray-600">Tax ({{ $taxRate }}%)</td>
                    <td class="text-right font-medium">{{ number_format($tax, 2) }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td class="text-right font-semibold">Total</td>
                    <td class="text-right font-semibold">{{ number_format($total, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="flex justify-between items-center">
            <div class="text-sm text-gray-600">Thank you for your business.</div>
            <div>
                <a href="javascript:window.print()" class="px-4 py-2 bg-blue-600 text-white rounded">Print</a>
                <a href="{{ route('billing.invoice', $sale->id) }}?download=pdf" class="px-4 py-2 bg-gray-800 text-white rounded ml-2">Download PDF</a>
            </div>
        </div>
    </div>
</div>
@endsection
