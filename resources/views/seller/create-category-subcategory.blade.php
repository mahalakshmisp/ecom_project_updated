<x-app-layout>
    <div class="max-w-xl mx-auto py-8">
        <h2 class="text-2xl font-bold mb-6">Add Category & Subcategory</h2>
        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    document.getElementById('category_name').value = '';
                    document.getElementById('category_unique_id').value = '';
                    document.getElementById('existing_category').selectedIndex = 0;
                    document.getElementById('subcategory_name').value = '';
                });
            </script>
        @endif
        <form method="POST" action="{{ route('seller.storeCategorySubcategory') }}">
            @csrf
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const catNameDiv = document.getElementById('catNameDiv');
                const catIdDiv = document.getElementById('catIdDiv');
                const categoryNameInput = document.getElementById('category_name');
                const categoryIdInput = document.getElementById('category_unique_id');
                const existingCat = document.getElementById('existing_category');
                function toggleFields() {
                    if (existingCat && existingCat.value) {
                        if (catNameDiv) catNameDiv.style.display = 'none';
                        if (catIdDiv) catIdDiv.style.display = 'none';
                        if (categoryNameInput) categoryNameInput.disabled = true;
                        if (categoryIdInput) categoryIdInput.disabled = true;
                    } else {
                        if (catNameDiv) catNameDiv.style.display = '';
                        if (catIdDiv) catIdDiv.style.display = '';
                        if (categoryNameInput) categoryNameInput.disabled = false;
                        if (categoryIdInput) categoryIdInput.disabled = false;
                    }
                }
                if (existingCat) existingCat.addEventListener('change', toggleFields);
                toggleFields();
            });
            </script>
            <div class="mb-4" id="catNameDiv">
                <x-input-label for="category_name" :value="__('Category Name')" />
                <x-text-input id="category_name" name="category_name" type="text" class="block w-full mt-1 text-uppercase" style="text-transform:uppercase;" />
                <x-input-error :messages="$errors->get('category_name')" class="mt-2" />
            </div>
            <div class="mb-4" id="catIdDiv">
                <x-input-label for="category_unique_id" :value="__('Category ID')" />
                <x-text-input id="category_unique_id" name="category_unique_id" type="text" class="block w-full mt-1 text-uppercase" style="text-transform:uppercase;" maxlength="3" />
                <x-input-error :messages="$errors->get('category_unique_id')" class="mt-2" />
            </div>
            <div class="mb-4">
                <x-input-label for="existing_category" :value="__('Or select existing category')" />
                <select id="existing_category" name="existing_category" class="block w-full mt-1">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }} (ID: {{ $cat->unique_id }})</option>
                    @endforeach
                </select>
            </div>
            <!-- Category Description removed -->
            <hr class="my-4">
            <div class="mb-4">
                <x-input-label for="subcategory_name" :value="__('Subcategory Name')" />
                <x-text-input id="subcategory_name" name="subcategory_name" type="text" class="block w-full mt-1 text-uppercase" style="text-transform:uppercase;" required />
                <x-input-error :messages="$errors->get('subcategory_name')" class="mt-2" />
            </div>
            <!-- Subcategory Description removed -->
            <x-primary-button class="w-full">Add Category & Subcategory</x-primary-button>
        </form>
    </div>
</x-app-layout>
