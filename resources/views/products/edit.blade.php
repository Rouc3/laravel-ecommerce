<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit {{ $product->name }} — MacaTL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-editorial { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#0f1115] text-slate-100 min-h-screen antialiased">
    <header class="border-b border-slate-800/80">
        <div class="max-w-3xl mx-auto px-6 py-5 flex items-center justify-between">
            <a href="{{ route('products.index') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition">
                ← Back to Store
            </a>
            <span class="font-editorial text-2xl font-bold text-white">MacaTL</span>
            <span class="text-xs text-slate-500">Edit Item</span>
        </div>
    </header>

    <main class="max-w-2xl mx-auto px-6 py-10">
        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data"
              class="bg-[#151821] p-7 rounded-2xl border border-slate-800 space-y-5 shadow-2xl">
            @csrf
            @method('PUT')

            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-sky-400">Catalog Management</p>
                <h1 class="text-xl font-bold text-white">Update Shoe Details</h1>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Shoe Name</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full bg-[#0f1115] border border-slate-800 text-slate-100 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Category</label>
                <select name="category_id" required
                        class="w-full bg-[#0f1115] border border-slate-800 text-slate-100 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Price (₱)</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required
                           class="w-full bg-[#0f1115] border border-slate-800 text-slate-100 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Pairs in Stock</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required
                           class="w-full bg-[#0f1115] border border-slate-800 text-slate-100 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                </div>
            </div>

            <div class="flex items-center gap-4 bg-[#0f1115] p-3.5 rounded-xl border border-slate-800">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-20 h-20 object-cover rounded-lg border border-slate-800">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Replace Photo (Optional)</label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                           class="w-full text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 text-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Description</label>
                <textarea name="description" rows="3" required
                          class="w-full bg-[#0f1115] border border-slate-800 text-slate-100 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-500">{{ old('description', $product->description) }}</textarea>
            </div>

            <button class="w-full bg-white hover:bg-slate-200 text-slate-950 py-2.5 rounded-lg font-bold text-xs transition">
                Save Changes
            </button>
        </form>
    </main>
</body>
</html>