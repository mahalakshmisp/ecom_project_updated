<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="h5 m-0">Transactions</h2>
                        <div class="btn-group">
                            <a class="btn btn-outline-secondary btn-sm" href="{{ route('seller.dashboard') }}">Dashboard</a>
                            <a class="btn btn-outline-secondary btn-sm" href="{{ route('seller.createProduct') }}">Add Product</a>
                            <a class="btn btn-outline-secondary btn-sm" href="{{ route('seller.createCategorySubcategory') }}">Add Category & Subcategory</a>
                            <a class="btn btn-outline-secondary btn-sm" href="{{ route('seller.profile') }}">My Profile</a>
                        </div>
                    </div>

                    @if($orders->count())
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Product</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Paid At</th>
                                        <th>Reference</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td>#{{ $order->id }}</td>
                                            <td>{{ optional($order->product)->name ?? '-' }}</td>
                                            <td>₹{{ number_format($order->amount, 2) }}</td>
                                            <td>
                                                @if($order->status === 'paid')
                                                    <span class="badge bg-success">Purchased</span>
                                                @elseif($order->status === 'pending')
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @elseif($order->status === 'failed')
                                                    <span class="badge bg-danger">Failed</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $order->paid_at ? $order->paid_at->format('d M Y, h:i A') : '-' }}</td>
                                            <td>{{ $order->payment_reference ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{ $orders->links() }}
                    @else
                        <p class="mb-0">No transactions found yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
