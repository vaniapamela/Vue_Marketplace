@extends('index')

@section('title', 'Kontak - Vue Marketplace')

@section('content')
<section class="max-w-4xl mx-auto bg-gradient-to-br from-blue-50 to-white p-10 rounded-3xl shadow-2xl mt-10 border border-blue-100">
    <h2 class="text-4xl font-bold mb-4 text-center text-blue-800">Hubungi Kami</h2>
    <p class="text-gray-600 mb-10 text-center">Kami senang mendengar dari Anda. Kirim pertanyaan, saran, atau pesan di bawah ini.</p>

    <form id="contact-form" class="space-y-6">
        <div class="relative">
            <label for="name" class="block text-sm font-semibold text-gray-800 mb-1">Nama Lengkap</label>
            <div class="relative">
                <i class="fas fa-user absolute left-3 top-3.5 text-gray-400"></i>
                <input id="name" name="name" type="text" required
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-2xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white transition-all duration-300 hover:shadow-md">
            </div>
            <p class="mt-1 text-sm text-red-600 hidden" id="err-name"></p>
        </div>

        <div class="relative">
            <label for="email" class="block text-sm font-semibold text-gray-800 mb-1">Email</label>
            <div class="relative">
                <i class="fas fa-envelope absolute left-3 top-3.5 text-gray-400"></i>
                <input id="email" name="email" type="email" required
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-2xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white transition-all duration-300 hover:shadow-md">
            </div>
            <p class="mt-1 text-sm text-red-600 hidden" id="err-email"></p>
        </div>

        <div class="relative">
            <label for="phone" class="block text-sm font-semibold text-gray-800 mb-1">No. Telepon</label>
            <div class="relative">
                <i class="fas fa-phone absolute left-3 top-3.5 text-gray-400"></i>
                <input id="phone" name="phone" type="tel" required pattern="^[0-9+\-\s()]{6,20}$"
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-2xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white transition-all duration-300 hover:shadow-md">
            </div>
            <p class="mt-1 text-sm text-red-600 hidden" id="err-phone"></p>
        </div>

        <div class="relative">
            <label for="message" class="block text-sm font-semibold text-gray-800 mb-1">Pesan</label>
            <textarea id="message" name="message" rows="5" required
                class="w-full px-4 py-3 border border-gray-300 rounded-2xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white transition-all duration-300 hover:shadow-md resize-none"></textarea>
            <p class="mt-1 text-sm text-red-600 hidden" id="err-message"></p>
        </div>

        <div class="flex items-center justify-center gap-5 pt-4">
            <button type="submit"
                class="relative bg-gradient-to-r from-blue-400 to-blue-600 text-white px-8 py-3 rounded-2xl font-semibold shadow-lg transition-all duration-300 
                       hover:from-blue-500 hover:to-blue-700 hover:shadow-blue-300 hover:scale-105 active:scale-95">
                <i class="fas fa-paper-plane mr-2"></i>Kirim Pesan
            </button>

            <button type="button" id="reset-btn"
                class="relative bg-gradient-to-r from-gray-200 to-gray-300 text-gray-800 px-8 py-3 rounded-2xl font-semibold shadow-lg transition-all duration-300 
                       hover:from-gray-300 hover:to-gray-400 hover:shadow-gray-300 hover:scale-105 active:scale-95">
                <i class="fas fa-undo mr-2"></i>Reset
            </button>
        </div>  

        <p id="form-success" class="text-green-600 text-sm text-center hidden mt-4">Terima kasih, pesan Anda telah dikirim.</p>
    </form> 
</section>

<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contact-form');
    const nameEl = document.getElementById('name');
    const emailEl = document.getElementById('email');
    const phoneEl = document.getElementById('phone');
    const messageEl = document.getElementById('message');

    const errName = document.getElementById('err-name');
    const errEmail = document.getElementById('err-email');
    const errPhone = document.getElementById('err-phone');
    const errMessage = document.getElementById('err-message');
    const successEl = document.getElementById('form-success');
    const resetBtn = document.getElementById('reset-btn');

    function clearErrors() {
        [errName, errEmail, errPhone, errMessage].forEach(e => {
            e.textContent = '';
            e.classList.add('hidden');
        });
        successEl.classList.add('hidden');
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearErrors();

        let valid = true;
        const name = nameEl.value.trim();
        const email = emailEl.value.trim();
        const phone = phoneEl.value.trim();
        const message = messageEl.value.trim();

        if (!name) {
            errName.textContent = 'Nama wajib diisi.';
            errName.classList.remove('hidden');
            valid = false;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email || !emailRegex.test(email)) {
            errEmail.textContent = 'Masukkan email yang valid.';
            errEmail.classList.remove('hidden');
            valid = false;
        }

        const phoneRegex = /^[0-9+\-\s()]{6,20}$/;
        if (!phone || !phoneRegex.test(phone)) {
            errPhone.textContent = 'Masukkan nomor telepon yang valid.';
            errPhone.classList.remove('hidden');
            valid = false;
        }

        if (!message) {
            errMessage.textContent = 'Pesan tidak boleh kosong.';
            errMessage.classList.remove('hidden');
            valid = false;
        }

        if (!valid) return;

        successEl.classList.remove('hidden');
        form.reset();
    });

    resetBtn.addEventListener('click', () => {
        form.reset();
        clearErrors();
    });
});
</script>
@endsection
