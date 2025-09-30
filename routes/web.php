<?php
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;

//use App\Http\Controllers\BuyerController;
Route::get('/', function () {
    $categories = \App\Models\Category::all();
    $products = \App\Models\Product::latest()->paginate(12);
    return view('index', compact('categories', 'products'));
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/otp/verify-page', function (Request $request) {
    $user_id = $request->query('user_id');
    $type = $request->query('type', 'email');
    return view('auth.verify-otp', ['user_id' => $user_id, 'type' => $type]);
})->name('otp.verify.page');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/seller/category-subcategory/create', [SellerController::class, 'createCategorySubcategory'])->name('seller.createCategorySubcategory');
    Route::post('/seller/category-subcategory/store', [SellerController::class, 'storeCategorySubcategory'])->name('seller.storeCategorySubcategory');
    Route::get('/seller/subcategory/add-multiple', [SellerController::class, 'addMultipleSubcategories'])->name('seller.addMultipleSubcategories');
    Route::post('/seller/subcategory/store-multiple', [SellerController::class, 'storeMultipleSubcategories'])->name('seller.storeMultipleSubcategories');
    // Optionally remove old separate forms if not needed:
    // Route::get('/seller/category/create', [SellerController::class, 'createCategory'])->name('seller.createCategory');
    // Route::post('/seller/category/store', [SellerController::class, 'storeCategory'])->name('seller.storeCategory');
    // Route::get('/seller/subcategory/create', [SellerController::class, 'createSubcategory'])->name('seller.createSubcategory');
    // Route::post('/seller/subcategory/store', [SellerController::class, 'storeSubcategory'])->name('seller.storeSubcategory');
    Route::get('/seller/product/create', [SellerController::class, 'createProduct'])->name('seller.createProduct');
    Route::post('/seller/product/store', [SellerController::class, 'storeProduct'])->name('seller.storeProduct');
    Route::get('/seller/product/{product}/edit', [SellerController::class, 'editProduct'])->name('seller.editProduct');
    Route::put('/seller/product/{product}', [SellerController::class, 'updateProduct'])->name('seller.updateProduct');
    Route::get('/seller/transactions', [SellerController::class, 'transactions'])->name('seller.transactions');
    // Store products only (no profile)
    Route::get('/store/{seller}', [SellerController::class, 'storeProducts'])->name('store.products');
    // Cart routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/checkout', [CartController::class, 'showCheckout'])->name('cart.checkout.page');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
});
Route::post('/otp/send', [OtpController::class, 'send'])->name('otp.send');
Route::post('/otp/verify', [OtpController::class, 'verify'])->name('otp.verify');
// Product details and reviews
Route::get('/product/{id}', [\App\Http\Controllers\ProductController::class, 'show'])->name('product.details');
Route::post('/product/{id}/review', [\App\Http\Controllers\ProductController::class, 'addReview'])->middleware(['auth', 'verified'])->name('product.addReview');
Route::get('/seller/dashboard', [SellerController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])->name('seller.dashboard');

// Seller profile pages
Route::get('/seller/profile/{seller}', [SellerController::class, 'publicProfileBySeller'])
    ->name('seller.publicProfile');
Route::get('/seller/my-profile', [SellerController::class, 'myProfile'])
    ->middleware(['auth', 'verified'])->name('seller.profile');
Route::post('/seller/update-profile', [SellerController::class, 'updateProfile'])
    ->middleware(['auth', 'verified'])->name('seller.updateProfile');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/buyer/dashboard', [BuyerController::class, 'index'])->name('buyer.dashboard');
    Route::get('/buyer/category/{category_id}', [BuyerController::class, 'productsByCategory'])->name('buyer.productsByCategory');
    Route::get('/buyer/subcategory/{subcategory_id}', [BuyerController::class, 'productsBySubcategory'])->name('buyer.productsBySubcategory');
});

Route::get('/admin/dashboard', [AdminController::class, 'transactions']);
Route::get('/admin/manageuser', [AdminController::class, 'users']);
Route::delete('/admin/users/{id}', [AdminController::class, 'destroy'])->name('admin.users.delete');

// Admin Logout
Route::get('/admin/logout', function () {
    session()->forget('is_admin');
    return redirect('/'); // redirect to the index page
})->name('admin.logout');

Route::get('/admin/orders',[AdminController::class,'orders']);
Route::get('/admin/products',[AdminController::class,'products']);

Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    // Hardcoded admin credentials
    if ($request->email === 'admin@swive.co.in' && $request->password === 'swivel') {
        // Store admin session manually
        session(['is_admin' => true]);
        return redirect('/admin/dashboard');
    }

    return back()->withErrors(['email' => 'Invalid admin credentials']);
})->name('admin.login.submit');

Route::get('/admin/dashboard', function () {
    if (!session('is_admin')) {
        return redirect()->route('admin.login');
    }

    return app(AdminController::class)->transactions();
})->name('admin.dashboard');

require __DIR__ . '/auth.php';
