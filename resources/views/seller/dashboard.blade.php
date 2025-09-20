
<x-app-layout>
    <div class="py-12 bg-gradient-to-br from-purple-100 via-blue-50 to-pink-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-center justify-center">
                    <span class="material-icons text-4xl text-indigo-500 mb-2">inventory_2</span>
                    <div class="text-lg font-bold">Products</div>
                    <div class="text-2xl text-indigo-700">{{ $products->count() }}</div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-center justify-center">
                    <span class="material-icons text-4xl text-pink-500 mb-2">shopping_cart</span>
                    <div class="text-lg font-bold">Orders</div>
                    <div class="text-2xl text-pink-700">{{ \App\Models\Order::where('seller_id', Auth::id())->count() }}</div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-center justify-center">
                    <span class="material-icons text-4xl text-green-500 mb-2">attach_money</span>
                    <div class="text-lg font-bold">Revenue</div>
                    <div class="text-2xl text-green-700">₹{{ number_format(\App\Models\Order::where('seller_id', Auth::id())->sum('amount'),2) }}</div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-center justify-center">
                    <span class="material-icons text-4xl text-yellow-500 mb-2">star_rate</span>
                    <div class="text-lg font-bold">Reviews</div>
                    <div class="text-2xl text-yellow-700">{{ \App\Models\Review::whereIn('product_id', $products->pluck('id'))->count() }}</div>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                        <h2 class="text-3xl font-extrabold tracking-tight text-indigo-700">Seller Dashboard</h2>
                        <div class="flex gap-2">
                            <a href="{{ route('seller.createProduct') }}" class="btn btn-warning font-semibold shadow transition hover:scale-105 hover:bg-yellow-400">Add Product</a>
                            <a href="{{ route('seller.createCategorySubcategory') }}" class="btn btn-outline-secondary font-semibold shadow transition hover:scale-105 hover:bg-indigo-100">Add Category & Subcategory</a>
                            <a href="{{ route('seller.profile') }}" class="btn btn-outline-secondary font-semibold shadow transition hover:scale-105 hover:bg-pink-100">My Profile</a>
                            <a href="{{ route('seller.transactions') }}" class="btn btn-outline-secondary font-semibold shadow transition hover:scale-105 hover:bg-green-100">Transactions</a>
                        </div>
                    </div>
                    @if(isset($products) && $products->count())
                        <div class="overflow-x-auto">
                            <table class="table table-hover align-middle rounded-xl overflow-hidden">
                                <thead class="bg-gradient-to-r from-indigo-100 to-pink-100">
                                    <tr>
                                        <th class="px-4 py-2">Image</th>
                                        <th class="px-4 py-2">Name</th>
                                        <th class="px-4 py-2">Category</th>
                                        <th class="px-4 py-2">Subcategory</th>
                                        <th class="px-4 py-2">Price</th>
                                        <th class="px-4 py-2">Discount</th>
                                        <th class="px-4 py-2">Delivery</th>
                                        <th class="px-4 py-2">Created</th>
                                        <th class="px-4 py-2">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($products as $p)
                                    <tr class="hover:bg-indigo-50 transition">
                                        <td class="px-4 py-2">
                                            <div class="flex justify-center items-center">
                                                @if($p->image)
                                                    <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->name }}" class="h-20 w-20 object-cover rounded-xl shadow border-2 border-indigo-100" />
                                                @else
                                                    <span class="material-icons text-gray-400 text-4xl">image_not_supported</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-2 font-bold text-indigo-700">{{ $p->name }}</td>
                                        <td class="px-4 py-2">{{ optional($p->category)->name ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ optional($p->subcategory)->name ?? '-' }}</td>
                                        <td class="px-4 py-2">₹{{ number_format($p->price, 2) }}</td>
                                        <td class="px-4 py-2">{{ $p->discount ? $p->discount.'%' : '-' }}</td>
                                        <td class="px-4 py-2">{{ $p->delivery_charge ? '₹'.number_format($p->delivery_charge,2) : 'Free' }}</td>
                                        <td class="px-4 py-2">{{ $p->created_at?->format('d M Y') }}</td>
                                        <td class="px-4 py-2">
                                            <a href="{{ route('seller.editProduct', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="mb-0 text-center text-lg text-gray-500">You haven’t added any products yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
