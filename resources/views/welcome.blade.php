<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Oplink') }} — Everyday essentials</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-authenticated="{{ Auth::check() ? '1' : '0' }}">
    <header class="site-header">
        <a class="brand" href="{{ route('store.index') }}" aria-label="Oplink home">
            <span class="brand-mark">O</span>
            <span>OPLINK</span>
        </a>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="active" href="{{ route('store.index') }}">Shop</a>
            <a href="#featured">New arrivals</a>
            <a href="#featured">Collections</a>
        </nav>
        <div class="header-actions">
            <button class="icon-button" id="searchToggle" type="button" aria-label="Search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l5 5"/></svg>
            </button>
            @auth
                <a class="account-link" href="{{ route('dashboard') }}">Account</a>
            @else
                <a class="account-link" href="{{ route('login') }}">Sign in</a>
            @endauth
            <button class="cart-button" id="cartButton" type="button" aria-label="Open shopping cart">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.2 10.2h10.7l2-7H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                <span>Cart</span>
                <span class="cart-count" id="cartCount">0</span>
            </button>
        </div>
    </header>

    <main>
        <section class="search-panel" id="searchPanel" aria-label="Search products">
            <form method="GET" action="{{ route('store.index') }}">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search products..." autocomplete="off">
                <button type="submit">Search</button>
            </form>
        </section>

        <section class="hero">
            <div class="hero-copy">
                <p class="eyebrow">AUTUMN / WINTER 2026</p>
                <h1>Objects for<br><em>everyday</em> living.</h1>
                <p class="hero-description">Thoughtfully selected essentials for work, travel and the spaces in between.</p>
                <a class="primary-button" href="#featured">Shop the collection <span>→</span></a>
            </div>
            <div class="hero-image" role="img" aria-label="Modern headphones">
                <span class="hero-shape"></span>
                <img src="https://images.unsplash.com/photo-1484704849700-f032a568e944?auto=format&fit=crop&w=1200&q=90" alt="Premium headphones">
                <div class="hero-card">
                    <span>Featured</span>
                    <strong>Aura Headphones</strong>
                    <small>From $129</small>
                </div>
            </div>
        </section>

        <section class="products-section" id="featured">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">CURATED FOR YOU</p>
                    <h2>Popular right now</h2>
                </div>
                <div class="category-filters" aria-label="Filter products">
                    <a class="{{ !request('category') || request('category') === 'All' ? 'active' : '' }}" href="{{ route('store.index') }}">All</a>
                    @foreach($categories as $category)
                        <a class="{{ request('category') === $category ? 'active' : '' }}" href="{{ route('store.index', ['category' => $category]) }}">{{ $category }}</a>
                    @endforeach
                </div>
            </div>

            @if($products->isEmpty())
                <div class="empty-state">No products found. Try another search.</div>
            @else
                <div class="product-grid">
                    @foreach($products as $product)
                        <article class="product-card" data-product-id="{{ $product->id }}">
                            <button class="product-image open-product" type="button"
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-category="{{ $product->category }}"
                                data-description="{{ $product->description }}"
                                data-price="{{ number_format($product->price, 2) }}"
                                data-compare="{{ $product->compare_at_price ? number_format($product->compare_at_price, 2) : '' }}"
                                data-image="{{ $product->image }}"
                                data-rating="{{ $product->rating }}"
                                aria-label="View {{ $product->name }}">
                                @if($product->badge)<span class="product-badge">{{ $product->badge }}</span>@endif
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy">
                            </button>
                            <div class="product-info">
                                <div>
                                    <p>{{ $product->category }}</p>
                                    <h3>{{ $product->name }}</h3>
                                </div>
                                <div class="price">
                                    <strong>${{ number_format($product->price, 2) }}</strong>
                                    @if($product->compare_at_price)<del>${{ number_format($product->compare_at_price, 2) }}</del>@endif
                                </div>
                            </div>
                            <button class="quick-add" type="button" data-add-id="{{ $product->id }}" data-add-name="{{ $product->name }}" data-add-price="{{ $product->price }}" data-add-image="{{ $product->image }}">Add to cart</button>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    <div class="modal-backdrop" id="productModal" aria-hidden="true">
        <div class="product-modal" role="dialog" aria-modal="true" aria-labelledby="modalName">
            <button class="modal-close" type="button" data-close-modal aria-label="Close product details">×</button>
            <div class="modal-image-wrap"><img id="modalImage" src="" alt=""></div>
            <div class="modal-details">
                <p class="eyebrow" id="modalCategory"></p>
                <h2 id="modalName"></h2>
                <div class="modal-rating" id="modalRating"></div>
                <p class="modal-description" id="modalDescription"></p>
                <div class="modal-price"><strong id="modalPrice"></strong><del id="modalCompare"></del></div>
                <div class="quantity-row">
                    <span>Quantity</span>
                    <div class="quantity">
                        <button type="button" id="decreaseQuantity" aria-label="Decrease quantity">−</button>
                        <span id="modalQuantity">1</span>
                        <button type="button" id="increaseQuantity" aria-label="Increase quantity">+</button>
                    </div>
                </div>
                <button class="modal-add" id="modalAdd" type="button">Add to cart</button>
            </div>
        </div>
    </div>

    <aside class="cart-drawer" id="cartDrawer" aria-hidden="true">
        <div class="cart-header">
            <h2>Your cart</h2>
            <button type="button" id="closeCart" aria-label="Close cart">×</button>
        </div>
        <div class="cart-items" id="cartItems"></div>
        <div class="cart-footer">
            <div><span>Subtotal</span><strong id="cartSubtotal">$0.00</strong></div>
            <button type="button" id="checkoutButton">Checkout</button>
        </div>
    </aside>
    <div class="drawer-backdrop" id="drawerBackdrop"></div>
    <footer class="store-footer"><span>© {{ date('Y') }} OPLINK</span><a href="{{ route('admin.login') }}">Admin access</a></footer>

    <div class="modal-backdrop" id="checkoutModal" aria-hidden="true">
        <div class="checkout-modal" role="dialog" aria-modal="true" aria-labelledby="checkoutTitle">
            <button class="modal-close" type="button" id="closeCheckout" aria-label="Close checkout">×</button>
            <div class="checkout-form-wrap">
                <p class="eyebrow">CHECKOUT</p>
                <h2 id="checkoutTitle">Delivery details</h2>
                @guest
                    <div class="checkout-login">
                        <p>Sign in or create an account before placing an order.</p>
                        <a href="{{ route('login') }}">Sign in</a>
                        <a href="{{ route('register') }}">Create account</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('checkout.store') }}" id="checkoutForm">
                        @csrf
                        <label>Full name<input name="customer_name" value="{{ Auth::user()->name }}" required></label>
                        <label>Email<input type="email" name="email" value="{{ Auth::user()->email }}" required></label>
                        <label>Phone<input name="phone" required></label>
                        <label>Address<input name="address" required></label>
                        <div class="checkout-fields">
                            <label>City<input name="city" required></label>
                            <label>Postal code<input name="postal_code" required></label>
                        </div>
                        <div class="checkout-summary">
                            <span>Subtotal</span><strong id="checkoutSubtotal">$0.00</strong>
                            <span>Shipping</span><strong>Free</strong>
                            <span>Payment</span><strong>No payment required</strong>
                        </div>
                        <button class="modal-add" type="submit">Place order</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</body>
</html>
