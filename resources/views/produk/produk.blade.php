@extends('index')

@section('title', 'Daftar Produk - Vue Marketplace')

@section('content')
<section class="mb-12">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Produk Terbaru</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @php
        $products = [
            ['name' => 'Laptop Pro X', 'desc' => 'Laptop performa tinggi untuk kerja dan gaming.', 'img' => 'https://picsum.photos/300?1'],
            ['name' => 'Headset Sonic', 'desc' => 'Headset nyaman dengan suara jernih.', 'img' => 'https://picsum.photos/300?2'],
            ['name' => 'Keyboard RGB', 'desc' => 'Keyboard mekanik dengan lampu RGB dinamis.', 'img' => 'https://picsum.photos/300?3'],
            ['name' => 'Mouse Wireless', 'desc' => 'Mouse ergonomis tanpa kabel.', 'img' => 'https://picsum.photos/300?4'],
            ['name' => 'Monitor 27"', 'desc' => 'Monitor full HD dengan refresh rate tinggi.', 'img' => 'https://picsum.photos/300?5'],
            ['name' => 'Smartwatch Fit', 'desc' => 'Pantau aktivitas dan detak jantung kamu.', 'img' => 'https://picsum.photos/300?6'],
            ['name' => 'Speaker Bass', 'desc' => 'Suara dalam dan jernih untuk ruangan besar.', 'img' => 'https://picsum.photos/300?7'],
            ['name' => 'Kamera Mirrorless', 'desc' => 'Kamera ringan dengan hasil profesional.', 'img' => 'https://picsum.photos/300?8'],
        ];
        @endphp

        @foreach ($products as $p)
        <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden flex flex-col">
            <img src="{{ $p['img'] }}" alt="{{ $p['name'] }}" class="h-40 w-full object-cover">
            <div class="p-5 flex flex-col flex-grow">
                <h3 class="font-semibold text-lg text-gray-800 mb-1">{{ $p['name'] }}</h3>
                <p class="text-sm text-gray-500 flex-grow">{{ $p['desc'] }}</p>
                <button data-product="{{ $p['name'] }}" class="add-btn mt-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-medium py-2 rounded-lg transition-all duration-300 hover:from-blue-600 hover:to-indigo-700 hover:scale-105">Tambah ke Keranjang</button>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section>
    <h2 class="text-2xl font-bold mb-4 text-gray-800">Keranjang Belanja</h2>
    <div id="cart" class="bg-white p-6 rounded-2xl shadow-lg">
        <p id="empty" class="text-gray-500 text-center">Keranjang masih kosong.</p>
        <ul id="cart-list" class="divide-y hidden"></ul>

        <div id="cart-summary" class="mt-5 hidden">
            <div class="flex justify-between text-sm text-gray-700 mb-3">
                <span>Total item</span>
                <span id="total-count" class="font-semibold">0</span>
            </div>
            <div class="flex justify-end">
                <button id="clear-cart" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300">Kosongkan</button>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    const cart = {};
    const addButtons = document.querySelectorAll('.add-btn');
    const cartList = document.getElementById('cart-list');
    const emptyEl = document.getElementById('empty');
    const cartSummary = document.getElementById('cart-summary');
    const totalCountEl = document.getElementById('total-count');
    const clearBtn = document.getElementById('clear-cart');

    function renderCart() {
        const items = Object.keys(cart);
        if (items.length === 0) {
            emptyEl.classList.remove('hidden');
            cartList.classList.add('hidden');
            cartSummary.classList.add('hidden');
            return;
        }

        emptyEl.classList.add('hidden');
        cartList.classList.remove('hidden');
        cartSummary.classList.remove('hidden');

        cartList.innerHTML = '';
        let totalCount = 0;
        items.forEach(name => {
            const qty = cart[name];
            totalCount += qty;

            const li = document.createElement('li');
            li.className = 'py-3 flex items-center justify-between';
            li.innerHTML = `
                <div>
                    <div class="font-medium text-gray-800">${name}</div>
                    <div class="text-sm text-gray-500">Jumlah: ${qty}</div>
                </div>
                <div class="flex items-center gap-2">
                    <button data-name="${name}" class="decrease px-2 py-1 bg-gray-200 rounded text-sm hover:bg-gray-300">-</button>
                    <button data-name="${name}" class="increase px-2 py-1 bg-gray-200 rounded text-sm hover:bg-gray-300">+</button>
                    <button data-name="${name}" class="remove px-2 py-1 bg-red-100 text-red-600 rounded text-sm hover:bg-red-200">Hapus</button>
                </div>
            `;
            cartList.appendChild(li);
        });

        totalCountEl.textContent = totalCount;

        cartList.querySelectorAll('.increase').forEach(btn => {
            btn.onclick = () => {
                const name = btn.dataset.name;
                cart[name] = (cart[name] || 0) + 1;
                renderCart();
            };
        });
        cartList.querySelectorAll('.decrease').forEach(btn => {
            btn.onclick = () => {
                const name = btn.dataset.name;
                if (!cart[name]) return;
                cart[name]--;
                if (cart[name] <= 0) delete cart[name];
                renderCart();
            };
        });
        cartList.querySelectorAll('.remove').forEach(btn => {
            btn.onclick = () => {
                const name = btn.dataset.name;
                delete cart[name];
                renderCart();
            };
        });
    }

    addButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const product = btn.dataset.product;
            cart[product] = (cart[product] || 0) + 1;
            renderCart();
        });
    });

    clearBtn.addEventListener('click', () => {
        for (const k in cart) delete cart[k];
        renderCart();
    });

    renderCart();
</script>
@endsection
