<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MacaTL — Modern Footwear & Sneaker Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-editorial { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#0f1115] text-slate-100 min-h-screen antialiased selection:bg-sky-500 selection:text-white">

    {{-- FULL-BLEED EDITORIAL HERO SECTION (Inspired by Mixtas) --}}
    <header class="relative w-full h-[520px] sm:h-[580px] overflow-hidden bg-[#182232]">
        {{-- Background Editorial Sneaker Image + Moody Slate-Blue Gradient Overlay --}}
        <img src="https://images.unsplash.com/photo-1552346154-21d32810aba3?auto=format&fit=crop&w=1800&q=80"
             alt="MacaTL Hero Footwear"
             class="absolute inset-0 w-full h-full object-cover object-center opacity-55 scale-105">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0f172a]/95 via-[#1e293b]/70 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#0f1115] via-transparent to-black/30"></div>

        {{-- Top Navigation Bar --}}
        <nav class="relative z-20 max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
            {{-- Left Links --}}
            <div class="hidden md:flex items-center gap-7 text-xs font-medium tracking-wide text-slate-200">
                <a href="{{ route('products.index') }}" class="hover:text-white transition">Home</a>
                <a href="#catalog" class="hover:text-white transition">Shop</a>
                <a href="#collections" class="hover:text-white transition">Collections</a>
                <button type="button" onclick="document.getElementById('addModal').classList.remove('hidden')"
                        class="text-sky-400 hover:text-sky-300 font-semibold transition">
                    + Add Shoe
                </button>
            </div>

            {{-- Centered Brand Wordmark --}}
            <a href="{{ route('products.index') }}" class="font-editorial text-2xl sm:text-3xl font-bold tracking-tight text-white">
                MacaTL
            </a>

            {{-- Right Utility Icons + Quick Add Button --}}
            <div class="flex items-center gap-4">
                <form method="GET" action="{{ route('products.index') }}#catalog" class="hidden sm:flex items-center bg-white/10 backdrop-blur-md border border-white/15 rounded-full px-3.5 py-1.5">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search shoes..."
                           class="bg-transparent text-xs text-white placeholder-slate-300 focus:outline-none w-32 lg:w-44">
                    <button type="submit" class="text-slate-300 hover:text-white text-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                    </button>
                </form>

                <button type="button" onclick="document.getElementById('addModal').classList.remove('hidden')"
                        class="bg-white text-slate-950 hover:bg-slate-200 text-xs font-bold px-4 py-2 rounded-full transition shadow-lg">
                    + Manage / Add
                </button>

                <a href="#catalog" class="relative text-slate-200 hover:text-white" title="Total Pairs Listed">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    <span class="absolute -top-1.5 -right-2 bg-sky-500 text-white text-[10px] font-bold px-1.5 rounded-full">
                        {{ $products->total() }}
                    </span>
                </a>
            </div>
        </nav>

        {{-- Hero Left-Aligned Editorial Copy --}}
        <div class="relative z-10 max-w-7xl mx-auto px-6 h-[calc(100%-88px)] flex flex-col justify-center">
            <div class="max-w-lg space-y-4">
                <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-sky-300">
                    URBAN EDGE • CURATED FOOTWEAR
                </p>
                <h1 class="text-4xl sm:text-5xl font-bold tracking-tight text-white leading-[1.12]">
                    Footwear for the <br>Modern Stride
                </h1>
                <p class="text-sm text-slate-300 max-w-md leading-relaxed">
                    Discover everyday runners, court icons, and elevated street silhouettes curated at MacaTL Shoe Store.
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="#catalog"
                       class="bg-white text-slate-950 hover:bg-slate-200 text-xs font-bold px-6 py-3 rounded transition shadow-md">
                        Discover Now
                    </a>
                    <button type="button" onclick="document.getElementById('addModal').classList.remove('hidden')"
                            class="bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 text-white text-xs font-semibold px-5 py-3 rounded transition">
                        + Add New Pair
                    </button>
                </div>
            </div>
        </div>
    </header>

    {{-- FLASH ALERTS --}}
    <div class="max-w-7xl mx-auto px-6 pt-6">
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-950/80 border border-emerald-800/80 text-emerald-300 text-sm font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-xs text-emerald-400 hover:text-white">×</button>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-950/80 border border-rose-800/80 text-rose-300 text-sm">
                <p class="font-bold mb-1">Please fix the following before saving:</p>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- NEW ARRIVALS / STOREFRONT CATALOG SECTION --}}
    <main id="catalog" class="max-w-7xl mx-auto px-6 py-14 space-y-10">
        {{-- Centered Section Heading & Horizontal Category Tabs --}}
        <div class="text-center space-y-5">
            <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-white">New Arrivals</h2>

            {{-- Category Filter Tabs (Matches Mixtas Minimalist Uppercase Nav) --}}
            <div class="flex flex-wrap items-center justify-center gap-6 sm:gap-8 text-[11px] font-bold uppercase tracking-[0.18em]">
                <a href="{{ route('products.index') }}#catalog"
                   class="pb-1.5 border-b-2 transition {{ !request('category') ? 'text-white border-white' : 'text-slate-500 border-transparent hover:text-slate-300' }}">
                    ALL SHOES
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->id, 'search' => request('search')]) }}#catalog"
                       class="pb-1.5 border-b-2 transition {{ request('category') == $category->id ? 'text-white border-white' : 'text-slate-500 border-transparent hover:text-slate-300' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            {{-- Mobile / Inline Search & Count Bar --}}
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2 max-w-3xl mx-auto">
                <form method="GET" action="{{ route('products.index') }}#catalog" class="flex w-full sm:flex-1 gap-2">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Filter by model name or description..."
                           class="w-full bg-[#161920] border border-slate-800 text-slate-200 placeholder-slate-500 rounded-lg px-3.5 py-2 text-xs focus:outline-none focus:border-slate-600">
                    <button class="bg-[#1e222b] hover:bg-slate-700 text-slate-200 px-4 py-2 rounded-lg text-xs font-semibold transition">
                        Search
                    </button>
                    @if(request('search') || request('category'))
                        <a href="{{ route('products.index') }}#catalog"
                           class="px-3.5 py-2 rounded-lg text-xs border border-slate-800 text-slate-400 hover:text-white transition">
                            Reset
                        </a>
                    @endif
                </form>
                <span class="text-xs text-slate-500">
                    Showing <strong class="text-slate-300">{{ $products->count() }}</strong> of <strong class="text-slate-300">{{ $products->total() }}</strong> pairs
                </span>
            </div>
        </div>

        {{-- 4-Column Minimalist Studio Product Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-x-6 gap-y-10">
            @forelse($products as $product)
                <div class="group flex flex-col justify-between">
                    <div>
                        {{-- Clean Studio Card Frame --}}
                        <a href="{{ route('products.show', $product) }}" class="block relative bg-[#171a21] rounded-lg overflow-hidden aspect-square border border-slate-800/70 group-hover:border-slate-700 transition">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                            @if($product->stock == 0)
                                <span class="absolute top-3 left-3 bg-rose-600 text-white text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded">
                                    Sold Out
                                </span>
                            @elseif($product->stock <= 5)
                                <span class="absolute top-3 left-3 bg-amber-500/90 text-slate-950 text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded">
                                    Low Stock ({{ $product->stock }})
                                </span>
                            @endif
                        </a>

                        {{-- Minimalist Metadata Below Card (Matches Reference) --}}
                        <div class="pt-3.5 space-y-1">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-500">
                                {{ $product->category->name }}
                            </p>
                            <a href="{{ route('products.show', $product) }}" class="block text-sm font-medium text-slate-100 group-hover:text-sky-400 transition truncate">
                                {{ $product->name }}
                            </a>
                            <div class="flex items-center justify-between pt-0.5">
                                <p class="text-xs font-semibold text-slate-300">₱{{ number_format($product->price, 2) }}</p>
                                <span class="text-[11px] text-slate-500">{{ $product->stock }} in stock</span>
                            </div>
                        </div>
                    </div>

                    {{-- Subtle Admin Edit / Delete Row --}}
                    <div class="mt-3 pt-2.5 border-t border-slate-800/70 flex items-center justify-between text-[11px]">
                        <a href="{{ route('products.edit', $product) }}" class="text-slate-400 hover:text-white font-medium transition">
                            Edit Pair
                        </a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Remove {{ addslashes($product->name) }} from MacaTL?')">
                            @csrf @method('DELETE')
                            <button class="text-slate-500 hover:text-rose-400 font-medium transition">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-[#151820] rounded-2xl border border-dashed border-slate-800 space-y-3">
                    <p class="text-slate-400 text-sm">No shoes found in this view yet.</p>
                    <button type="button" onclick="document.getElementById('addModal').classList.remove('hidden')"
                            class="bg-white text-slate-950 text-xs font-bold px-5 py-2.5 rounded-lg hover:bg-slate-200 transition">
                        + Add Your First Pair
                    </button>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="pt-4">
            {{ $products->links() }}
        </div>
    </main>

    {{-- ASYMMETRICAL EDITORIAL BENTO BANNERS (Inspired by Mixtas Bottom Section) --}}
    <section id="collections" class="max-w-7xl mx-auto px-6 pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- Left Tall Feature Card --}}
            <div class="lg:col-span-5 relative h-[420px] rounded-xl overflow-hidden bg-[#191d26] border border-slate-800/80 group">
                <img src="https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?auto=format&fit=crop&w=900&q=80"
                     alt="Court Classics"
                     class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:scale-105 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-b from-[#0f1115]/85 via-[#0f1115]/30 to-transparent"></div>
                <div class="relative z-10 p-8 space-y-3 max-w-xs">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-sky-400">COURT HERITAGE</p>
                    <h3 class="text-2xl font-bold text-white leading-snug">Where Retro Meets Modern Street</h3>
                    <div class="pt-2">
                        <a href="#catalog" class="inline-block bg-white text-slate-950 text-xs font-bold px-5 py-2.5 rounded hover:bg-slate-200 transition">
                            Shop Now
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right Stacked Bento Grid --}}
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                {{-- Top Wide Card --}}
                <div class="sm:col-span-2 relative h-[200px] rounded-xl overflow-hidden bg-[#191d26] border border-slate-800/80 group">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1100&q=80"
                         alt="Performance Runners"
                         class="absolute inset-0 w-full h-full object-cover opacity-45 group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#0f1115]/90 via-[#0f1115]/55 to-transparent"></div>
                    <div class="relative z-10 p-7 flex flex-col justify-center h-full space-y-2 max-w-sm">
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">DAILY PERFORMANCE</p>
                        <h3 class="text-xl font-bold text-white">Engineered Runners for Every Pace</h3>
                        <div class="pt-1">
                            <a href="#catalog" class="inline-block bg-white text-slate-950 text-xs font-bold px-4 py-2 rounded hover:bg-slate-200 transition">
                                Shop Now
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Bottom Left Card --}}
                <div class="relative h-[200px] rounded-xl overflow-hidden bg-[#171b24] border border-slate-800/80 p-6 flex flex-col justify-between group">
                    <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=700&q=80"
                         alt="City Sneakers"
                         class="absolute inset-0 w-full h-full object-cover opacity-35 group-hover:scale-105 transition duration-700">
                    <div class="relative z-10 text-right ml-auto max-w-[180px] space-y-2">
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">URBAN STRIDES</p>
                        <h4 class="text-base font-bold text-white leading-snug">Chic Footwear for City Living</h4>
                        <a href="#catalog" class="inline-block bg-white text-slate-950 text-[11px] font-bold px-4 py-1.5 rounded hover:bg-slate-200 transition">
                            Shop Now
                        </a>
                    </div>
                </div>

                {{-- Bottom Right Promo Card (Matches Mixtas Textured Slate-Blue Promo Tile) --}}
                <div class="relative h-[200px] rounded-xl overflow-hidden bg-gradient-to-br from-[#27384c] to-[#17212e] border border-slate-700/60 p-6 flex flex-col items-center justify-center text-center space-y-2">
                    <p class="text-xs font-medium text-slate-200">Season End Archive Sale</p>
                    <p class="font-editorial text-4xl font-bold text-white tracking-tight">50% OFF</p>
                    <div class="pt-1">
                        <button type="button" onclick="document.getElementById('addModal').classList.remove('hidden')"
                                class="bg-white text-slate-950 text-[11px] font-bold px-5 py-2 rounded hover:bg-slate-200 transition">
                            + Add Inventory
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MINIMAL FOOTER --}}
    <footer class="border-t border-slate-800/80 bg-[#0b0d10] py-8 px-6 text-xs text-slate-500">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            <span class="font-editorial text-lg font-bold text-white">MacaTL</span>
            <p>© {{ date('Y') }} MacaTL Shoe Store. Curated Footwear Catalog & Inventory System.</p>
            <button type="button" onclick="document.getElementById('addModal').classList.remove('hidden')" class="text-slate-300 hover:text-white font-semibold">
                + Add Shoe to Catalog
            </button>
        </div>
    </footer>

    {{-- MODAL: ADD NEW SHOE FORM (Opens on click or automatically if validation errors exist) --}}
    <div id="addModal" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#151821] border border-slate-800 rounded-2xl max-w-xl w-full p-6 sm:p-8 shadow-2xl space-y-5 relative">
            <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-sky-400">MacaTL Inventory</p>
                    <h2 class="text-lg font-bold text-white">Add New Shoe to Store</h2>
                </div>
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')"
                        class="text-slate-400 hover:text-white text-xl font-bold px-2">×</button>
            </div>

            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="grid sm:grid-cols-2 gap-3.5">
                @csrf
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Shoe Model / Name (e.g. Nike Dunk Low)" required
                       class="bg-[#0f1115] border border-slate-800 text-slate-100 placeholder-slate-500 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                <select name="category_id" required
                        class="bg-[#0f1115] border border-slate-800 text-slate-100 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                    <option value="">-- Select Shoe Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="Price (₱)" required
                       class="bg-[#0f1115] border border-slate-800 text-slate-100 placeholder-slate-500 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                <input type="number" name="stock" value="{{ old('stock') }}" placeholder="Pairs in Stock" required
                       class="bg-[#0f1115] border border-slate-800 text-slate-100 placeholder-slate-500 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Shoe Photo (JPG, PNG, WEBP)</label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required
                           class="w-full bg-[#0f1115] border border-slate-800 text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700 rounded-lg px-3 py-2 text-xs">
                </div>
                <textarea name="description" rows="3" placeholder="Shoe Description (sizing, colorway, materials...)" required
                          class="bg-[#0f1115] border border-slate-800 text-slate-100 placeholder-slate-500 rounded-lg px-3.5 py-2.5 text-sm sm:col-span-2 focus:outline-none focus:border-sky-500">{{ old('description') }}</textarea>
                <div class="sm:col-span-2 flex items-center justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')"
                            class="px-4 py-2.5 rounded-lg text-xs font-semibold text-slate-400 hover:text-white">
                        Cancel
                    </button>
                    <button class="bg-white hover:bg-slate-200 text-slate-950 px-6 py-2.5 rounded-lg font-bold text-xs transition">
                        + Publish Shoe
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>