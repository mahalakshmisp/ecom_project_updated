<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class SellerController extends Controller
{
    public function storeProducts(\App\Models\Seller $seller)
    {
        $products = \App\Models\Product::with(['category','subcategory'])
            ->where('seller_id', $seller->id)
            ->latest()->paginate(12);
        return view('seller.store-products', compact('seller','products'));
    }
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $seller = \App\Models\Seller::where('email', $user->email)->firstOrFail();
        $seller->update($request->only([
            'store_name', 'gst_number', 'store_address', 'store_contact'
        ]));
        return redirect()->route('seller.profile')->with('success', 'Store info updated!');
    }
    public function dashboard()
    {
        $products = Product::with(['category','subcategory'])
            ->where('seller_id', Auth::id())
            ->latest()
            ->get();
        return view('seller.dashboard', compact('products'));
    }
    public function addMultipleSubcategories()
    {
        $categories = Category::all();
        return view('seller.add-multiple-subcategories', compact('categories'));
    }

    public function storeMultipleSubcategories(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'subcategory_names' => 'required|array|min:1',
            'subcategory_names.*' => 'required|string|max:255',
        ]);
        foreach ($request->subcategory_names as $name) {
            $unique_id = Str::upper(Str::random(2)) . rand(0,9);
                // Subcategory creation logic removed
        }
        return redirect()->route('seller.dashboard')->with('success', 'Subcategories added!');
    }
    // Merged Category & Subcategory Form
    public function createCategorySubcategory()
    {
    $categories = \App\Models\Category::all();
    return view('seller.create-category-subcategory', compact('categories'));
    }

    public function storeCategorySubcategory(Request $request)
    {
        $request->validate([
            'subcategory_name' => 'required|string|max:255',
            'existing_category' => 'nullable|exists:categories,id',
            'category_name' => 'required_without:existing_category|string|max:255',
            'category_unique_id' => 'required_without:existing_category|string|max:3',
        ]);

        // Normalize names for case-insensitive check
        $subcategory_name = trim(mb_strtolower($request->subcategory_name));
        if ($request->filled('existing_category')) {
            $category_id = $request->input('existing_category');
            $category = Category::find($category_id);
        } else {
            // Check if category name exists (case-insensitive)
            $existingCat = Category::whereRaw('LOWER(name) = ?', [mb_strtolower($request->category_name)])->first();
            if ($existingCat) {
                return redirect()->back()->withErrors(['category_name' => 'Category name already added!'])->withInput();
            }
            $category = Category::create([
                'name' => strtoupper($request->category_name),
                'unique_id' => strtoupper($request->category_unique_id),
            ]);
            $category_id = $category->id;
        }

        // Check if subcategory exists for this category (case-insensitive)
        $exists = Subcategory::where('category_id', $category_id)
            ->whereRaw('LOWER(name) = ?', [$subcategory_name])
            ->exists();
        if ($exists) {
            return redirect()->back()->withErrors(['subcategory_name' => 'Subcategory name already added!'])->withInput();
        }

        $subcat_unique_id = Str::upper(Str::random(2)) . rand(0,9);
        Subcategory::create([
            'name' => strtoupper($request->subcategory_name),
            'unique_id' => $subcat_unique_id,
            'category_id' => $category_id,
        ]);
        return redirect()->route('seller.createCategorySubcategory')->with('success', 'Category and Subcategory added!');
    }
    // Category Form
    public function createCategory()
    {
        return view('seller.create-category');
    }

    // Product Form
    public function createProduct()
    {
        $categories = Category::all();
        $subcategories = Subcategory::all();
        return view('seller.create-product', compact('categories', 'subcategories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'required|exists:subcategories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'delivery_charge' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gift_option' => 'required|in:yes,no',
            'stock' => 'required|integer|min:0',
        ]);
        $unique_id = Str::upper(Str::random(2)) . rand(0,9);
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }
        Product::create([
            'name' => $request->name,
            'unique_id' => $unique_id,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'seller_id' => Auth::id(),
            'image' => $imagePath,
            'description' => $request->description,
            'price' => $request->price,
            'discount' => $request->discount ?? 0,
            'delivery_charge' => $request->delivery_charge ?? 0,
            'gift_option' => $request->gift_option,
            'stock' => $request->stock,
        ]);
        return redirect()->route('seller.dashboard')->with('success', 'Product added!');
    }

    public function editProduct(Product $product)
    {
        // Ensure only owner can edit
        if ($product->seller_id !== Auth::id()) {
            abort(403);
        }
        $categories = Category::all();
        $subcategories = Subcategory::all();
        return view('seller.edit-product', compact('product','categories','subcategories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        if ($product->seller_id !== Auth::id()) {
            abort(403);
        }
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'required|exists:subcategories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'delivery_charge' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $data = $request->only(['name','category_id','subcategory_id','description','price','discount','delivery_charge']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);
        return redirect()->route('seller.dashboard')->with('success', 'Product updated!');
    }

    // Seller profile pages
    public function myProfile()
    {
        $user = Auth::user();
        // Resolve Seller model by email or create a bridge if needed
        $seller = \App\Models\Seller::where('email', $user->email)->first();
        if (!$seller) {
            abort(404, 'Seller profile not found');
        }
        $products = Product::with(['category','subcategory'])
            ->where('seller_id', $user->id)
            ->latest()->get();
        return view('seller.profile', compact('seller','products'));
    }

    public function publicProfileBySeller(\App\Models\Seller $seller)
    {
        // We assume products.seller_id references users.id and that the seller's email ties to user.
        $user = \App\Models\User::where('email', $seller->email)->first();
        $products = $user
            ? Product::with(['category','subcategory'])->where('seller_id', $user->id)->latest()->get()
            : collect();
        return view('seller.profile', compact('seller','products'));
    }

    // Transactions page for seller
    public function transactions()
    {
        $sellerId = Auth::id();
        $orders = Order::with(['product'])
            ->where('seller_id', $sellerId)
            ->latest()
            ->paginate(15);
        return view('seller.transactions', compact('orders'));
    }
}
