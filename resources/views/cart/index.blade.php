<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-2xl font-bold">Your Cart</h2>
                        <div class="space-x-2">
                            <a href="{{ route('buyer.dashboard') }}" class="px-3 py-2 bg-gray-200 text-gray-800 rounded">Continue Shopping</a>
                            @if($items->count())
                            <form method="POST" action="{{ route('cart.clear') }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-2 bg-red-600 text-white rounded">Clear Cart</button>
                            </form>
                            @endif
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
                    @endif

                    @if(!$items->count())
                        <p>Your cart is empty.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left">
                                <thead>
                                    <tr>
                                        <th class="py-2 px-3">Product</th>
                                        <th class="py-2 px-3">Price</th>
                                        <th class="py-2 px-3">Discount</th>
                                        <th class="py-2 px-3">Delivery</th>
                                        <th class="py-2 px-3">Qty</th>
                                        <th class="py-2 px-3">Line Total</th>
                                        <th class="py-2 px-3">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        <tr class="border-t">
                                            <td class="py-2 px-3">
                                                <div class="font-semibold">{{ optional($item->product)->name ?? 'Product' }}</div>
                                            </td>
                                            <td class="py-2 px-3">₹{{ number_format($item->price, 2) }}</td>
                                            <td class="py-2 px-3">{{ $item->discount ? $item->discount.'%' : '-' }}</td>
                                            <td class="py-2 px-3">{{ $item->delivery_charge ? '₹'.number_format($item->delivery_charge,2) : 'Free' }}</td>
                                            <td class="py-2 px-3">
                                                <form method="POST" action="{{ route('cart.update', $item) }}" class="inline-flex items-center space-x-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" min="1" max="10" name="quantity" value="{{ $item->quantity }}" class="w-16 border rounded px-2 py-1" />
                                                    <button class="px-2 py-1 bg-indigo-600 text-white rounded">Update</button>
                                                </form>
                                            </td>
                                            <td class="py-2 px-3">
                                                @php
                                                    $price = (float)$item->price;
                                                    $disc = (float)$item->discount;
                                                    $qty = (int)$item->quantity;
                                                    $delivery = (float)$item->delivery_charge;
                                                    $base = $price * $qty;
                                                    $less = $disc > 0 ? ($base * ($disc/100)) : 0;
                                                    $lineTotal = $base - $less + $delivery;
                                                @endphp
                                                ₹{{ number_format($lineTotal, 2) }}
                                            </td>
                                            <td class="py-2 px-3">
                                                <form method="POST" action="{{ route('cart.remove', $item) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="px-3 py-1 bg-gray-200 text-gray-800 rounded">Remove</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-900 rounded">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                                <div>
                                    <div>Subtotal: ₹{{ number_format($totals['subtotal'], 2) }}</div>
                                    <div>Discount: -₹{{ number_format($totals['discountTotal'], 2) }}</div>
                                    <div>Delivery: ₹{{ number_format($totals['deliveryTotal'], 2) }}</div>
                                    <div class="font-bold text-lg">Total: ₹{{ number_format($totals['total'], 2) }}</div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('cart.checkout.page') }}" class="px-6 py-3 bg-amber-500 text-white rounded">Checkout</a>
                                    <a href="{{ route('buyer.dashboard') }}" class="px-6 py-3 bg-gray-200 text-gray-800 rounded">Continue Shopping</a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
