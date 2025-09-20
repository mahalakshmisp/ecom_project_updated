
<x-app-layout>
    <div class="py-12 bg-gradient-to-br from-pink-100 via-purple-50 to-blue-100 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-2xl shadow-xl bg-white p-8 mb-8 flex flex-col md:flex-row gap-8 items-center">
                <div class="flex-1">
                    <h2 class="text-3xl font-extrabold text-pink-700 mb-2">Seller Profile</h2>
                    <div class="text-gray-500 mb-1">{{ $seller->name }} &middot; {{ $seller->city }}, {{ $seller->state }}</div>
                    <div class="text-gray-500 mb-1">Email: {{ $seller->email }} &middot; Phone: {{ $seller->phone }}</div>
                    <div class="mt-4 grid grid-cols-2 gap-4">
                        <div class="bg-pink-50 rounded-xl p-4">
                            <strong class="block text-pink-700">Store Name:</strong>
                            <span class="text-gray-700">{{ $seller->store_name ?? 'N/A' }}</span>
                        </div>
                        <div class="bg-purple-50 rounded-xl p-4">
                            <strong class="block text-purple-700">GST Number:</strong>
                            <span class="text-gray-700">{{ $seller->gst_number ?? 'N/A' }}</span>
                        </div>
                        <div class="bg-blue-50 rounded-xl p-4">
                            <strong class="block text-blue-700">Store Address:</strong>
                            <span class="text-gray-700">{{ $seller->store_address ?? 'N/A' }}</span>
                        </div>
                        <div class="bg-yellow-50 rounded-xl p-4">
                            <strong class="block text-yellow-700">Store Contact:</strong>
                            <span class="text-gray-700">{{ $seller->store_contact ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
                @auth
                    @if(Auth::user()->email === $seller->email)
                        <div class="flex flex-col gap-4 items-center">
                            <a href="{{ route('seller.createProduct') }}" class="btn btn-warning font-semibold shadow w-full">Add Product</a>
                            <form method="POST" action="{{ route('seller.updateProfile') }}" class="w-full bg-gray-50 rounded-xl p-4 mt-2">
                                @csrf
                                <div class="mb-2">
                                    <label for="store_name" class="form-label font-bold">Store Name</label>
                                    <input type="text" id="store_name" name="store_name" value="{{ old('store_name', $seller->store_name) }}" class="form-control rounded-lg" />
                                </div>
                                <div class="mb-2">
                                    <label for="gst_number" class="form-label font-bold">GST Number (optional)</label>
                                    <input type="text" id="gst_number" name="gst_number" value="{{ old('gst_number', $seller->gst_number) }}" class="form-control rounded-lg" />
                                </div>
                                <div class="mb-2">
                                    <label for="store_address" class="form-label font-bold">Store Address</label>
                                    <input type="text" id="store_address" name="store_address" value="{{ old('store_address', $seller->store_address) }}" class="form-control rounded-lg" />
                                </div>
                                <div class="mb-2">
                                    <label for="store_contact" class="form-label font-bold">Store Contact</label>
                                    <input type="text" id="store_contact" name="store_contact" value="{{ old('store_contact', $seller->store_contact) }}" class="form-control rounded-lg" />
                                </div>
                                <button type="submit" class="btn btn-primary w-full">Update Store Info</button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h6 class="mb-6 text-2xl font-bold text-indigo-700">Products</h6>
                @if($products->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products->sortByDesc('created_at') as $p)
                    <div class="bg-gradient-to-br from-indigo-50 via-pink-50 to-purple-50 rounded-xl shadow h-full flex flex-col">
                        <div class="w-full flex justify-center items-center pt-4">
                            @if($p->image)
                                <img src="{{ asset('storage/'.$p->image) }}" class="rounded-xl shadow h-32 w-32 object-cover border-2 border-pink-200" alt="{{ $p->name }}">
                            @else
                                <span class="material-icons text-gray-400 text-6xl">image_not_supported</span>
                            @endif
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <h6 class="font-bold text-lg text-indigo-700 mb-1">{{ $p->name }}</h6>
                            <div class="text-gray-500 mb-2">{{ optional($p->category)->name }} / {{ optional($p->subcategory)->name }}</div>
                            <div class="font-bold text-pink-700">₹{{ number_format($p->price,2) }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                    <p class="mb-0 text-center text-lg text-gray-500">No products yet.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
