<x-layouts.admin title="Products">
    <section class="panel-content">
        <div class="panel-heading"><div><p class="eyebrow">CATALOG</p><h1>Products</h1></div><a class="panel-button link-button" href="{{ route('admin.products.create') }}">Add product</a></div>
        <div class="table-wrap"><table><thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Compare at</th><th>Featured</th><th></th></tr></thead><tbody>
        @forelse($products as $product)
            <tr><td class="product-cell"><img src="{{ $product->image }}" alt=""><span>{{ $product->name }}</span></td><td>{{ $product->category }}</td><td>${{ number_format($product->price, 2) }}</td><td>{{ $product->compare_at_price ? '$'.number_format($product->compare_at_price, 2) : '—' }}</td><td>{{ $product->is_featured ? 'Yes' : 'No' }}</td><td><a href="{{ route('admin.products.edit', $product) }}">Edit</a></td></tr>
        @empty<tr><td colspan="6">No products in catalog.</td></tr>@endforelse
        </tbody></table></div>
        {{ $products->links() }}
    </section>
</x-layouts.admin>
