
<x-app-layout>
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="bg-white rounded shadow-sm p-3 mb-3">
                    <img src="{{ asset('storage/'.$product->image) }}" class="img-fluid rounded mb-3" alt="{{ $product->name }}">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        @php
                            $sampleImages = [
                                'FASHION & CLOTHING' => 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=80&q=80',
                                'ELECTRONICS' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=80&q=80',
                                'HOME' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=80&q=80',
                                'BEAUTY' => 'https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?auto=format&fit=crop&w=80&q=80',
                                'SPORTS' => 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=80&q=80',
                            ];
                            $catName = optional($product->category)->name;
                            $catImg = optional($product->category)->image ?? ($catName ? ($sampleImages[strtoupper($catName)] ?? 'https://via.placeholder.com/80') : 'https://via.placeholder.com/80');
                        @endphp
                        <span class="badge bg-primary d-flex align-items-center" style="gap:6px;">
                            <img src="{{ $catImg }}" alt="{{ $catName }}" style="height:22px;width:22px;object-fit:cover;border-radius:6px;box-shadow:0 2px 8px #232f3e22;"> {{ $catName }}
                        </span>
                        <span class="badge bg-secondary">{{ optional($product->subcategory)->name }}</span>
                        <span class="badge bg-success">Stock: {{ $product->stock }}</span>
                        @if($product->gift_option == 'yes')
                            <span class="badge bg-info">Gift Available</span>
                        @endif
                    </div>
                    <h2 class="fw-bold mb-2">{{ $product->name }}</h2>
                    <div class="mb-2 fs-5 text-dark">₹{{ number_format($product->price,2) }}
                        @if($product->discount > 0)
                            <span class="text-danger ms-2">{{ $product->discount }}% off</span>
                        @endif
                    </div>
                    <div class="mb-2 text-muted">Delivery: {{ $product->delivery_charge ? '₹'.number_format($product->delivery_charge,2) : 'Free' }}</div>
                    <form method="POST" action="{{ route('cart.add') }}" class="mt-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="d-flex align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2" style="background:#f3f4f6;border-radius:24px;padding:8px 16px;width:max-content;">
                                <button type="button" class="btn btn-light border rounded-circle px-3 py-1" style="font-size:1.5rem;" onclick="var q=document.getElementById('cartQty');if(q.value>1)q.value--">-</button>
                                <input type="number" id="cartQty" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control text-center border-0" style="width:48px;font-size:1.3rem;background:transparent;box-shadow:none;">
                                <button type="button" class="btn btn-light border rounded-circle px-3 py-1" style="font-size:1.5rem;" id="cartQtyPlus">+</button>
                            </div>
                            <button type="submit" class="btn btn-primary flex-fill">Add to Cart</button>
                        </div>
                    </form>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var plusBtn = document.getElementById('cartQtyPlus');
                            var qtyInput = document.getElementById('cartQty');
                            var maxStock = parseInt("{{ $product->stock }}");
                            if(plusBtn && qtyInput) {
                                plusBtn.addEventListener('click', function() {
                                    if(parseInt(qtyInput.value) < maxStock) qtyInput.value = parseInt(qtyInput.value) + 1;
                                });
                            }
                        });
                    </script>
                    </form>
                </div>
            </div>
            <div class="col-md-6">
                <div class="bg-white rounded shadow-sm p-3 mb-3">
                    <h5 class="mb-2">Store Information</h5>
                    <div class="mb-1"><strong>{{ $seller->store_name }}</strong></div>
                    <div class="mb-1">GST: {{ $seller->gst_number ?? 'N/A' }}</div>
                    <div class="mb-1">Address: {{ $seller->store_address ?? 'N/A' }}</div>
                    <div class="mb-1">Contact: {{ $seller->store_contact ?? 'N/A' }}</div>
                    <a href="{{ route('store.products', $seller->id) }}" class="btn btn-outline-primary mt-2">View Store Products</a>
                </div>
                <div class="bg-white rounded shadow-sm p-3">
                    <h5 class="mb-3">Product Reviews</h5>
                    @auth
                    <form method="POST" action="{{ route('product.addReview', $product->id) }}" class="mb-3">
                        @csrf
                        <div class="mb-2">
                            <label for="rating" class="form-label">Rating</label>
                            <select name="rating" id="rating" class="form-select w-auto d-inline-block">
                                @for($i=1;$i<=5;$i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-2">
                            <label for="comment" class="form-label">Comment</label>
                            <textarea name="comment" id="comment" class="form-control" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Submit Review</button>
                    </form>
                    @endauth
                    @if($reviews->count())
                        @foreach($reviews as $review)
                            <div class="border rounded p-2 mb-2 bg-light">
                                <strong>{{ $review->user->name }}</strong> - <span class="text-warning">{{ str_repeat('★', $review->rating) }}</span>
                                <div>{{ $review->comment }}</div>
                                <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                            </div>
                        @endforeach
                    @else
                        <p>No reviews yet.</p>
                    @endif
                </div>
            </div>
        </div>
        <hr>
        <h4 class="mb-3">Other Products from this Store</h4>
        <div class="other-products-shelf mb-4" style="overflow-x:auto;white-space:nowrap;padding-bottom:8px;">
            @php
                $user = Auth::user();
                $filteredOtherProducts = $otherProducts;
                if ($user && isset($user->sex)) {
                    $sex = strtolower($user->sex);
                    $filteredOtherProducts = $otherProducts->filter(function($prod) use ($sex) {
                        $cat = strtolower(optional($prod->category)->name ?? '');
                        if ($sex === 'female') {
                            return str_contains($cat, 'women') || str_contains($cat, 'beauty') || str_contains($cat, 'fashion');
                        } elseif ($sex === 'male') {
                            return str_contains($cat, 'men') || str_contains($cat, 'electronics') || str_contains($cat, 'sports');
                        }
                        return true;
                    });
                }
            @endphp
            @forelse($filteredOtherProducts as $op)
                <a href="{{ route('product.details', $op->id) }}" class="card d-inline-block text-decoration-none text-dark shadow-sm me-3" style="min-width:200px;max-width:220px;vertical-align:top;">
                    @if($op->image)
                        <img src="{{ asset('storage/'.$op->image) }}" class="card-img-top" alt="{{ $op->name }}" style="height:140px;object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <h6 class="card-title">{{ $op->name }}</h6>
                        <div class="fw-semibold">₹{{ number_format($op->price,2) }}</div>
                    </div>
                </a>
            @empty
                <p class="mb-0">No other products from this store.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
