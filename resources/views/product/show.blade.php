<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Product</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded shadow">
            @if($product->image)
                <div class="mb-4 text-center">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="mx-auto w-64 h-64 object-cover rounded-lg shadow">
                </div>
            @endif

            <div class="space-y-2">
                <p><strong>Nama Produk:</strong> {{ $product->name }}</p>
                <p><strong>File Gambar:</strong> <span class="text-gray-700">{{ $product->image ?? '-' }}</span></p>
                <p><strong>Deskripsi:</strong> {{ $product->descriptions }}</p>
                <p><strong>Harga:</strong> {{ $product->format_price }}</p>
                <p><strong>Stok:</strong> {{ $product->stock }} Pcs</p>
            </div>

            <div class="mt-4">
                <a href="{{ route('product.index') }}" class="text-blue-600 hover:text-blue-900">← Kembali ke Daftar Product</a>
            </div>
        </div>
    </div>
</x-app-layout>