<x-layouts.admin :title="$editing ? 'Edit product' : 'Add product'">
    <section class="panel-content narrow-panel">
        <div class="panel-heading"><div><p class="eyebrow">CATALOG</p><h1>{{ $editing ? 'Edit product' : 'Add product' }}</h1></div><a class="secondary-button" href="{{ route('admin.products') }}">Back to products</a></div>
        <form class="panel-form" method="POST" action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}">
            @csrf @if($editing) @method('PUT') @endif
            <label>Product name<input name="name" value="{{ old('name', $product->name) }}" required></label>
            <label>Slug (leave blank to generate)<input name="slug" value="{{ old('slug', $product->slug) }}"></label>
            <label>Category<input name="category" value="{{ old('category', $product->category) }}" required></label>
            <label>Description<textarea name="description" rows="4" required>{{ old('description', $product->description) }}</textarea></label>
            <div class="checkout-fields"><label>Price<input type="number" step="0.01" min="0.01" name="price" value="{{ old('price', $product->price) }}" required></label><label>Compare-at price<input type="number" step="0.01" min="0.01" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}"></label></div>
            <label>Image URL<input type="url" name="image" value="{{ old('image', $product->image) }}" required></label>
            <div class="checkout-fields"><label>Badge<input name="badge" value="{{ old('badge', $product->badge) }}"></label><label>Rating (1–5)<input type="number" min="1" max="5" name="rating" value="{{ old('rating', $product->rating ?: 5) }}" required></label></div>
            <label class="inline-check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Featured product</label>
            <button class="panel-button">{{ $editing ? 'Save changes' : 'Create product' }}</button>
        </form>
    </section>
</x-layouts.admin>
