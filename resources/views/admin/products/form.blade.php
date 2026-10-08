<div>
    <label for="name" class="block text-sm font-medium mb-1">Nama Produk</label>
    <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required
           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
</div>

<div>
    <label for="description" class="block text-sm font-medium mb-1">Deskripsi</label>
    <textarea id="description" name="description" rows="3"
              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label for="price" class="block text-sm font-medium mb-1">Harga (Rp)</label>
        <input type="number" id="price" name="price" value="{{ old('price', $product->price ?? '') }}" min="0" required
               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
    </div>

    <div>
        <label for="stock" class="block text-sm font-medium mb-1">Stok</label>
        <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required
               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
    </div>
</div>

<label class="flex items-center gap-2 text-sm">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300">
    Produk aktif (tampil di katalog)
</label>
