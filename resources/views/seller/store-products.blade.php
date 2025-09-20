<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="h5 mb-4">Products from {{ $seller->store_name ?? $seller->name }}</h2>
                    @if($products->count())
                        <div class="row g-3">
                            @foreach($products as $p)
                                <div class="col-md-6 col-lg-4">
                                    <a href="{{ route('product.details', $p->id) }}" class="card h-100 text-decoration-none text-dark">
                                        @if($p->image)
                                            <img src="{{ asset('storage/'.$p->image) }}" class="card-img-top" alt="{{ $p->name }}">
                                        @endif
                                        <div class="card-body">
                                            <h6 class="card-title">{{ $p->name }}</h6>
                                            <div class="fw-semibold">₹{{ number_format($p->price,2) }}</div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">{{ $products->links() }}</div>
                    @else
                        <p>No products found for this store.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
