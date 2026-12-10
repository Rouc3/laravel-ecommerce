<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} — MacaTL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-editorial { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#0f1115] text-slate-100 min-h-screen antialiased">
    {{-- Top Minimal Header --}}
    <header class="border-b border-slate-800/80">
        <div class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
            <a href="{{ route('products.index') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition">
                ← Back to Catalog
            </a>
            <a href="{{ route('products.index') }}" class="font-editorial text-2xl font-bold text-white">MacaTL</a>
            <a href="{{ route('products.edit', $product) }}" class="text-xs font-semibold text-sky-400 hover:text-sky-300">
                Edit Shoe
            </a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-12">
        <div class="grid md:grid-cols-2 gap-10 items-start">
            {{-- Studio Product Image --}}
            <div class="bg-[#171a21] rounded-2xl border border-slate-800/80 overflow-hidden aspect-square">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                     class="w-full h-full object-cover">
            </div>

            {{-- Editorial Details --}}
            <div class="space-y-6 pt-2">
                <div class="space-y-2">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-sky-400">
                        {{ $product->category->name }}
                    </p>
                    <h1 class="text-3xl font-bold text-white leading-tight">{{ $product->name }}</h1>
                    <p class="text-2xl font-semibold text-slate-200 pt-1">₱{{ number_format($product->price, 2) }}</p>
                </div>

                <div class="flex items-center gap-3 text-xs">
                    @if($product->stock > 0)
                        <span class="px-3 py-1 rounded-full bg-emerald-950/80 border border-emerald-800 text-emerald-300 font-semibold">
                            In Stock • {{ $product->stock }} pairs ready
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full bg-rose-950/80 border border-rose-800 text-rose-300 font-semibold">
                            Out of Stock
                        </span>
                    @endif
                </div>

                {{-- Decorative Size Selector Chips --}}
                <div class="space-y-2.5 pt-2">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Available US Sizes</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['US 7', 'US 8', 'US 8.5', 'US 9', 'US 9.5', 'US 10', 'US 11'] as $size)
                            <span class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-[#171a21] border border-slate-800 text-slate-300">
                                {{ $size }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-slate-800/80 pt-5 space-y-2">
                    <h2 class="text-[11px] font-bold uppercase tracking-[0.18em] text-slate-500">Product Description</h2>
                    <p class="text-sm leading-relaxed text-slate-300">{{ $product->description }}</p>
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <a href="{{ route('products.edit', $product) }}"
                       class="bg-white text-slate-950 hover:bg-slate-200 text-xs font-bold px-6 py-3 rounded-lg transition">
                        Edit Product Details
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="border border-slate-800 hover:border-slate-700 text-slate-300 text-xs font-semibold px-5 py-3 rounded-lg transition">
                        Continue Browsing
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>