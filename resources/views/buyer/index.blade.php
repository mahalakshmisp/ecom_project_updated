<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="text-2xl font-bold mb-4">Browse Products</h2>
                    <div class="mb-6">
                        <h3 class="font-semibold mb-2">Categories</h3>
                        <ul class="flex flex-wrap gap-2">
                            @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('buyer.productsByCategory', $category->id) }}" class="px-3 py-1 bg-indigo-600 text-white rounded">{{ $category->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <div class="border rounded-lg p-4 bg-gray-50 dark:bg-gray-900">
                                <h4 class="font-bold text-lg mb-2">{{ $product->name }}</h4>
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="mb-2 w-full h-32 object-cover rounded">
                                @endif
                                <p>{{ $product->description }}</p>
                                <div class="mt-2">
                                    <span class="font-semibold">Price:</span> ₹{{ $product->price }}
                                    @if($product->discount > 0)
                                        <span class="ml-2 text-green-600">Discount: {{ $product->discount }}%</span>
                                    @endif
                                    <span class="ml-2">Delivery: ₹{{ $product->delivery_charge }}</span>
                                </div>
                                @auth
                                <form method="POST" action="{{ route('cart.add') }}" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="px-4 py-2 bg-amber-500 text-white rounded">Add to Cart</button>
                                </form>
                                @endauth
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6">{{ $products->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
