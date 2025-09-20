<x-app-layout>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="rounded-4 shadow-xl bg-gradient-to-br from-indigo-50 via-pink-50 to-purple-50 border-0">
        <div class="card-body p-5">
          <div class="text-center mb-4">
            <span class="material-icons" style="font-size:3rem;color:#ff9900;">shopping_cart_checkout</span>
            <h2 class="fw-bold mt-2 mb-0" style="color:#232f3e;">Checkout</h2>
          </div>
          <form id="checkout-form" method="POST" action="{{ route('cart.checkout') }}">
            @csrf
            <div class="row g-4 mb-4">
              <div class="col-md-6">
                <h5 class="fw-semibold mb-3"><span class="material-icons align-middle text-primary">location_on</span> Delivery Address</h5>
                <div class="mb-3">
                  <label class="form-label"><span class="material-icons align-middle text-secondary">home</span> Select Address</label>
                  <select name="address" class="form-select">
                    @foreach($addresses as $addr)
                      <option value="{{ $addr }}">{{ $addr }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label"><span class="material-icons align-middle text-info">edit_location_alt</span> Or enter new address</label>
                  <input type="text" name="new_address" class="form-control @error('new_address') is-invalid @enderror" placeholder="Flat, Street, Area" value="{{ old('new_address') }}">
                  @error('new_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                  <label class="form-label"><span class="material-icons align-middle text-warning">apartment</span> Address Type</label>
                  <select name="address_type" class="form-select @error('address_type') is-invalid @enderror">
                    <option value="home" {{ old('address_type')=='home' ? 'selected' : '' }}>Home</option>
                    <option value="office" {{ old('address_type')=='office' ? 'selected' : '' }}>Office</option>
                    <option value="other" {{ old('address_type')=='other' ? 'selected' : '' }}>Other</option>
                  </select>
                  @error('address_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="button" class="btn btn-outline-primary w-100 mb-2 d-flex align-items-center justify-content-center gap-2" onclick="getLocation()">
                  <span class="material-icons">my_location</span> Use Current Location
                </button>
              </div>
              <div class="col-md-6">
                <h5 class="fw-semibold mb-3"><span class="material-icons align-middle text-success">map</span> Location Details</h5>
                <div class="mb-3">
                  <label class="form-label">City</label>
                  <input type="text" name="city" id="city" class="form-control @error('city') is-invalid @enderror" placeholder="City" value="{{ old('city', $user->city) }}">
                  @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                  <label class="form-label">State</label>
                  <input type="text" name="state" id="state" class="form-control @error('state') is-invalid @enderror" placeholder="State" value="{{ old('state', $user->state) }}">
                  @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                  <label class="form-label">Pincode</label>
                  <input type="text" name="pincode" id="pincode" class="form-control @error('pincode') is-invalid @enderror" placeholder="Pincode" value="{{ old('pincode', $user->pincode) }}">
                  @error('pincode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>
            </div>
            <div class="row g-4 mb-4">
              <div class="col-md-6">
                <h5 class="fw-semibold mb-3"><span class="material-icons align-middle text-indigo-700">receipt_long</span> Order Summary</h5>
                <ul class="list-group mb-2 rounded-3 shadow-sm">
                  @foreach($items as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                      <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                      <span>₹{{ number_format($item->price * $item->quantity, 2) }}</span>
                    </li>
                  @endforeach
                </ul>
                <div class="mb-2"><span class="material-icons align-middle text-muted">calculate</span> Subtotal: ₹{{ number_format($totals['subtotal'],2) }}</div>
                <div class="mb-2"><span class="material-icons align-middle text-danger">discount</span> Discount: -₹{{ number_format($totals['discountTotal'],2) }}</div>
                <div class="mb-2"><span class="material-icons align-middle text-info">local_shipping</span> Delivery: ₹{{ number_format($totals['deliveryTotal'],2) }}</div>
                <div class="fw-bold"><span class="material-icons align-middle text-success">payments</span> Total: ₹{{ number_format($totals['total'],2) }}</div>
              </div>
              <div class="col-md-6">
                <h5 class="fw-semibold mb-3"><span class="material-icons align-middle text-warning">credit_card</span> Payment Method</h5>
                <div class="mb-3">
                  <select name="payment_method" class="form-select">
                    <option value="razorpay">Razorpay (Demo)</option>
                    <option value="stripe">Stripe (Demo)</option>
                    <option value="cod">Cash on Delivery</option>
                  </select>
                </div>
                <div id="payment-gateway" class="mb-2"></div>
                <button type="submit" class="btn btn-success w-100 py-2 fw-bold d-flex align-items-center justify-content-center gap-2" style="background:#ff9900;border:none;color:#232f3e;">
                  <span class="material-icons">shopping_bag</span> Pay & Place Order
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
// Demo: Show payment gateway info
const select = document.querySelector('select[name="payment_method"]');
const gatewayDiv = document.getElementById('payment-gateway');
if (select && gatewayDiv) {
  select.addEventListener('change', function() {
    if (this.value === 'razorpay') {
      gatewayDiv.innerHTML = '<div class="alert alert-info">Razorpay test mode: Payment will be simulated.</div>';
    } else if (this.value === 'stripe') {
      gatewayDiv.innerHTML = '<div class="alert alert-info">Stripe test mode: Payment will be simulated.</div>';
    } else {
      gatewayDiv.innerHTML = '';
    }
  });
}

// Geolocation autofill
function getLocation() {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(pos) {
      const lat = pos.coords.latitude;
      const lon = pos.coords.longitude;
      fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`)
        .then(res => res.json())
        .then(data => {
          if (data.address) {
            document.querySelector('input[name="new_address"]').value = data.display_name || '';
            document.getElementById('city').value = data.address.city || data.address.town || data.address.village || '';
            document.getElementById('state').value = data.address.state || '';
            document.getElementById('pincode').value = data.address.postcode || '';
          }
        });
    }, function() {
      alert('Unable to fetch location.');
    });
  } else {
    alert('Geolocation is not supported by your browser.');
  }
}
</script>
</x-app-layout>
