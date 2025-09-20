<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                        <!-- Sidebar: Categories and Subcategories -->
                        <aside class="md:col-span-3">
                            @php
                                $cats = isset($categories) ? $categories : collect();
                                $subsGrouped = isset($subsByCategory) ? $subsByCategory : collect();
                            @endphp
                            <h3 class="text-lg font-semibold mb-3">Categories</h3>
                            <ul class="space-y-2">
                                @foreach($cats as $cat)
                                    <li>
                                        <a href="{{ route('buyer.productsByCategory', $cat->id) }}"
                                           class="block px-3 py-2 rounded {{ (isset($activeCategoryId) && $activeCategoryId === $cat->id) ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-gray-900' }}">
                                            {{ $cat->name }}
                                        </a>
                                        @php $catSubs = $subsGrouped instanceof \Illuminate\Support\Collection ? $subsGrouped->get($cat->id, collect()) : collect(); @endphp
                                        @if($catSubs && count($catSubs))
                                            <ul class="ms-3 mt-1 space-y-1">
                                                @foreach($catSubs as $sub)
                                                    <li>
                                                        <a href="{{ route('buyer.productsBySubcategory', $sub->id) }}"
                                                           class="block px-3 py-1 rounded text-sm {{ (isset($activeSubcategoryId) && $activeSubcategoryId === $sub->id) ? 'bg-amber-500 text-white' : 'bg-gray-50 dark:bg-gray-800' }}">
                                                            {{ $sub->name }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </aside>

                        <!-- Main content: Product grid -->
                        <section class="md:col-span-9">
                            <!-- Breadcrumbs and header -->
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                                <div>
                                    <nav class="text-sm text-gray-500">
                                        <a href="{{ route('home') }}" class="hover:underline">Home</a>
                                        @isset($category)
                                            <span class="mx-1">›</span>
                                            <span class="font-semibold text-gray-800">{{ $category->name }}</span>
                                        @endisset
                                        @isset($subcategory)
                                            <span class="mx-1">›</span>
                                            <a href="{{ route('buyer.productsByCategory', $subcategory->category_id) }}" class="hover:underline">{{ optional($categories->firstWhere('id',$subcategory->category_id))->name }}</a>
                                            <span class="mx-1">›</span>
                                            <span class="font-semibold text-gray-800">{{ $subcategory->name }}</span>
                                        @endisset
                                    </nav>
                                    <h2 class="text-2xl font-bold mt-1">
                                        @isset($category)
                                            {{ $category->name }}
                                        @endisset
                                        @isset($subcategory)
                                            {{ $subcategory->name }}
                                        @endisset
                                        @if(!isset($category) && !isset($subcategory))
                                            Products
                                        @endif
                                    </h2>
                                    <div class="text-sm text-gray-500">{{ $products->total() }} results</div>
                                </div>
                                <!-- Sorting and filters summary -->
                                <form method="GET" class="flex items-center gap-2">
                                    <input type="hidden" name="price_min" value="{{ $filters['price_min'] ?? '' }}" />
                                    <input type="hidden" name="price_max" value="{{ $filters['price_max'] ?? '' }}" />
                                    <input type="hidden" name="discount_min" value="{{ $filters['discount_min'] ?? '' }}" />
                                    <input type="hidden" name="free_delivery" value="{{ $filters['free_delivery'] ?? '' }}" />
                                    <label class="text-sm text-gray-600">Sort by</label>
                                    <select name="sort" class="border rounded px-2 py-1" onchange="this.form.submit()">
                                        <option value="" {{ ($filters['sort'] ?? '')==='' ? 'selected' : '' }}>Relevance</option>
                                        <option value="newest" {{ ($filters['sort'] ?? '')==='newest' ? 'selected' : '' }}>Newest</option>
                                        <option value="price_asc" {{ ($filters['sort'] ?? '')==='price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                        <option value="price_desc" {{ ($filters['sort'] ?? '')==='price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                    </select>
                                </form>
                            </div>

                            <!-- Inline filter bar (collapsible on mobile could be added later) -->
                            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">
                                <div>
                                    <label class="block text-sm text-gray-600 mb-1">Min Price</label>
                                    <input type="number" step="0.01" name="price_min" value="{{ $filters['price_min'] ?? '' }}" class="w-full border rounded px-2 py-1" />
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-600 mb-1">Max Price</label>
                                    <input type="number" step="0.01" name="price_max" value="{{ $filters['price_max'] ?? '' }}" class="w-full border rounded px-2 py-1" />
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-600 mb-1">Min Discount (%)</label>
                                    <input type="number" step="1" min="0" name="discount_min" value="{{ $filters['discount_min'] ?? '' }}" class="w-full border rounded px-2 py-1" />
                                </div>
                                <div class="flex items-end">
                                    <label class="inline-flex items-center space-x-2">
                                        <input type="checkbox" name="free_delivery" value="1" {{ !empty($filters['free_delivery']) ? 'checked' : '' }} />
                                        <span class="text-sm">Free Delivery</span>
                                    </label>
                                </div>
                                <div class="md:col-span-4">
                                    <button class="px-4 py-2 bg-indigo-600 text-white rounded">Apply Filters</button>
                                    @if(isset($category))
                                        <a href="{{ route('buyer.productsByCategory', $activeCategoryId) }}" class="ml-2 text-sm text-gray-600">Clear</a>
                                    @elseif(isset($activeSubcategoryId))
                                        <a href="{{ route('buyer.productsBySubcategory', $activeSubcategoryId) }}" class="ml-2 text-sm text-gray-600">Clear</a>
                                    @endif
                                </div>
                            </form>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                @forelse($products as $product)
                                    <a href="{{ route('product.details', $product->id) }}" class="border rounded-lg p-4 bg-gray-50 dark:bg-gray-900 flex flex-col hover:shadow-lg transition-all duration-150" style="text-decoration:none; color:inherit;">
                                        <div class="mb-2">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-40 object-cover rounded">
                                            @else
                                                <div class="w-full h-40 bg-gray-200 rounded"></div>
                                            @endif
                                        </div>
                                        <h4 class="font-bold text-lg">{{ $product->name }}</h4>
                                        <p class="text-sm text-gray-600 flex-1">{{ $product->description }}</p>
                                        <div class="mt-2 text-sm">
                                            @php
                                                $discounted = $product->discount > 0 ? ($product->price * (1 - $product->discount/100)) : $product->price;
                                            @endphp
                                            <div class="flex items-center gap-2">
                                                <span class="text-lg font-bold">₹{{ number_format($discounted, 2) }}</span>
                                                @if($product->discount > 0)
                                                    <span class="line-through text-gray-400">₹{{ number_format($product->price, 2) }}</span>
                                                    <span class="text-green-600 font-semibold">{{ $product->discount }}% off</span>
                                                @endif
                                            </div>
                                            <div class="text-gray-600">Delivery: {{ $product->delivery_charge ? '₹'.number_format($product->delivery_charge,2) : 'Free' }}</div>
                                        </div>
                                        <div class="mt-3">
                                            @auth
                                                <form method="POST" action="{{ route('cart.add') }}">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <button type="submit" class="w-full px-4 py-2 bg-amber-500 text-white rounded">Add to Cart</button>
                                                </form>
                                            @else
                                                <a href="{{ route('login') }}" class="w-full inline-block text-center px-4 py-2 bg-amber-500 text-white rounded">Login to add to cart</a>
                                            @endauth
                                        </div>
                                    </a>
                                    </div>
                                @empty
                                    <p>No products found.</p>
                                @endforelse
                            </div>
                            <div class="mt-6">{{ $products->links() }}</div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
