@extends('layout.app')

@section('content')
<div class="h-full flex flex-col bg-gray-50/50">
    <!-- Header -->
    <div class="p-8 pb-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center text-sm text-gray-400 mb-2 space-x-2">
                <a href="{{ route('pembelian.index') }}" class="hover:text-blue-600 transition-colors flex items-center">
                    <i data-lucide="history" class="w-3 h-3 mr-1"></i> Riwayat
                </a>
                <span>&rsaquo;</span>
                <span class="text-gray-600 font-medium">Transaksi Baru</span>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Point of Sale (POS)</h2>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-white px-4 py-2 rounded-xl border border-gray-100 shadow-sm flex items-center">
                <i data-lucide="calendar" class="w-4 h-4 text-gray-400 mr-2"></i>
                <span class="text-sm font-semibold text-gray-600">{{ now()->translatedFormat('d F Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <form id="posForm" action="{{ route('pembelian.store') }}" method="POST" class="flex-1 flex flex-col lg:flex-row p-8 pt-0 gap-8 overflow-hidden">
        @csrf
        
        <!-- Left Section: Product Selection -->
        <div class="flex-1 flex flex-col min-h-0">
            <div class="mb-4 relative">
                <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                <input type="text" id="productSearch" onkeyup="filterProducts()" placeholder="Cari nama produk..." class="w-full pl-11 pr-4 py-3 bg-white border border-gray-100 rounded-2xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition-all text-sm">
            </div>

            <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar">
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4" id="productList">
                    @foreach($produk as $item)
                        <div class="product-card group bg-white border border-gray-100 rounded-2xl p-4 shadow-sm hover:shadow-xl hover:shadow-blue-900/5 transition-all flex flex-col h-full" data-name="{{ strtolower($item->nama_produk) }}">
                            <div class="relative mb-3 bg-gray-50 rounded-xl overflow-hidden aspect-square flex items-center justify-center">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <i data-lucide="image" class="w-8 h-8 text-gray-200"></i>
                                @endif
                                @if($item->stok <= 5)
                                    <div class="absolute top-2 right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded-lg animate-pulse shadow-lg">
                                        STOK TIPIS
                                    </div>
                                @endif
                            </div>
                            
                            <h3 class="text-sm font-bold text-gray-900 line-clamp-2 mb-1 min-h-[40px]">{{ $item->nama_produk }}</h3>
                            <div class="flex items-center justify-between mt-auto pt-3 border-t border-gray-50">
                                <div class="text-xs font-medium text-gray-400">Stok: <span class="text-gray-900">{{ $item->stok }}</span></div>
                                <div class="text-xs font-bold text-blue-600">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                            </div>

                            <div class="mt-4 flex items-center justify-center space-x-4 bg-gray-50 p-2 rounded-xl border border-gray-100">
                                <button type="button" onclick="kurang({{ $item->id }})" class="w-8 h-8 rounded-lg bg-white border border-gray-200 text-gray-400 hover:text-red-600 hover:border-red-100 transition-all flex items-center justify-center shadow-sm">
                                    <i data-lucide="minus" class="w-4 h-4"></i>
                                </button>
                                <span class="font-bold text-gray-900 min-w-[20px] text-center" id="qty-{{ $item->id }}">0</span>
                                <button type="button" onclick="tambah({{ $item->id }}, {{ $item->harga }}, '{{ $item->nama_produk }}')" class="w-8 h-8 rounded-lg bg-blue-600 text-white hover:bg-blue-700 shadow-md shadow-blue-200 transition-all flex items-center justify-center">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Section: Cart & Member -->
        <div class="w-full lg:w-[400px] flex flex-col gap-6 h-full overflow-y-auto pb-8 pr-1">
            
            <!-- Cart List -->
            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm p-6 flex flex-col border-b-4 border-b-blue-600">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <i data-lucide="shopping-bag" class="w-5 h-5 mr-2 text-blue-600"></i>
                        Keranjang
                    </h3>
                    <button type="button" onclick="resetCart()" class="text-[11px] font-bold text-red-500 hover:text-red-700 underline px-2 py-1 transition-colors">RESET</button>
                </div>

                <div id="cart" class="space-y-4 max-h-[300px] overflow-y-auto mb-6 pr-2 custom-scrollbar min-h-[100px]">
                    <!-- Cart items rendered via JS -->
                    <div class="flex flex-col items-center justify-center py-10 opacity-20">
                        <i data-lucide="shopping-cart" class="w-10 h-10 mb-2"></i>
                        <p class="text-xs font-medium">Keranjang Kosong</p>
                    </div>
                </div>

                <div class="border-t border-dashed border-gray-100 pt-6 space-y-3">
                    <div class="flex justify-between items-center text-sm text-gray-400">
                        <span>Subtotal</span>
                        <span id="total_awal" class="font-semibold text-gray-600">Rp 0</span>
                    </div>
                    <div id="display_diskon" class="flex justify-between items-center text-sm text-red-500 hidden bg-red-50 p-2 rounded-xl">
                        <span class="flex items-center">
                            <i data-lucide="percent" class="w-3 h-3 mr-1.5"></i> Potongan Diskon
                        </span>
                        <span id="nominal_diskon" class="font-bold">- Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center py-4 px-2 bg-blue-50 rounded-2xl mt-2 border border-blue-100">
                        <span class="text-sm font-bold text-blue-800">TOTAL AKHIR</span>
                        <span id="total_akhir" class="text-xl font-black text-blue-600">Rp 0</span>
                    </div>
                </div>

                <input type="hidden" name="total_harga" id="totalInput">
                <input type="hidden" name="total_akhir" id="totalAkhirInput">
                <input type="hidden" name="total_bayar" id="bayarInput">
                <div id="inputProduk"></div>
            </div>

            <!-- Member Selection -->
            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-5 flex items-center">
                    <i data-lucide="users" class="w-5 h-5 mr-2 text-gray-400"></i>
                    Status Pelanggan
                </h3>
                
                <div class="flex p-1 bg-gray-50 rounded-xl mb-6 ring-1 ring-gray-100">
                    <button type="button" onclick="setVisitStatus('non-member')" id="btn-non-member" class="flex-1 py-2 text-xs font-bold rounded-lg transition-all btn-status active-status bg-white text-blue-600 shadow-sm border border-gray-100">
                        NON MEMBER
                    </button>
                    <button type="button" onclick="setVisitStatus('member')" id="btn-member" class="flex-1 py-2 text-xs font-bold rounded-lg transition-all btn-status text-gray-400 hover:text-gray-600">
                        MEMBER
                    </button>
                </div>

                <select name="status" id="status" class="hidden">
                    <option value="non-member" selected>non-member</option>
                    <option value="member">member</option>
                </select>

                <div id="memberFieldsContainer" class="hidden space-y-4 animate-in fade-in slide-in-from-top-4 duration-300">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">No Hp Member</label>
                        <div class="flex gap-2">
                            <input type="number" id="no_hp" name="no_hp" class="flex-1 bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all placeholder:text-gray-300" placeholder="8123...">
                            <button type="button" onclick="handleCekMember()" class="bg-blue-600 text-white px-5 rounded-xl text-sm font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all flex items-center">
                                <i data-lucide="search" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <p id="memberStatus" class="text-[10px] mt-2 font-bold uppercase"></p>
                    </div>

                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Member</label>
                            <input type="text" id="nama_pembeli" name="nama_pembeli" class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:border-blue-500 outline-none transition-all font-semibold text-gray-700">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Poin Tersedia</label>
                                <div class="bg-orange-50 border border-orange-100 p-2.5 rounded-xl flex items-center">
                                    <i data-lucide="award" class="w-4 h-4 text-orange-500 mr-2"></i>
                                    <input type="number" id="point_of_sale" name="point_of_sale" value="0" readonly class="bg-transparent text-sm font-black text-orange-700 outline-none w-full">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Pakai Poin</label>
                                <div class="bg-blue-50 border border-blue-100 p-2 text-center rounded-xl">
                                    <input type="number" id="pakai_poin" name="pakai_poin" value="0" min="0" class="bg-transparent text-sm font-black text-blue-700 outline-none w-full text-center" placeholder="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <button type="button" onclick="openModal()" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-black text-lg shadow-xl shadow-blue-200 transition-all flex items-center justify-center group overflow-hidden relative">
                        <span class="relative z-10 flex items-center">
                             PROSES BAYAR <i data-lucide="arrow-right" class="ml-2 w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                        <div class="absolute inset-0 bg-white/10 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal Pembayaran -->
<div id="modal" class="hidden fixed inset-0 z-50 bg-gray-900/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-sm overflow-hidden transform transition-all scale-95 opacity-0 duration-300" id="modalContainer">
        <div class="p-8 text-center bg-gray-50/50 border-b border-gray-100">
            <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i data-lucide="banknote" class="w-8 h-8 text-blue-600"></i>
            </div>
            <h3 class="text-xl font-black text-gray-900 uppercase">Input Pembayaran</h3>
            <p class="text-xs text-gray-400 mt-1 uppercase tracking-widest font-bold">Masukkan jumlah uang dari pelanggan</p>
        </div>

        <div class="p-8 space-y-6">
            <div class="text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Tagihan Anda</p>
                <div class="text-3xl font-black text-blue-600" id="modalTotalAkhirDisplay">Rp 0</div>
            </div>

            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 text-center">Jumlah Bayar (Tunai)</label>
                <div class="relative">
                    <span class="absolute left-6 top-1/2 -translate-y-1/2 text-xl font-black text-gray-300">Rp</span>
                    <input type="number" id="bayar" class="w-full bg-gray-50 border-2 border-transparent focus:border-blue-500 focus:bg-white rounded-2xl px-14 py-5 text-2xl font-black text-gray-900 outline-none transition-all placeholder:text-gray-200" placeholder="0" required autofocus>
                </div>
                <p id="warning" class="text-[11px] text-red-500 mt-3 font-bold flex items-center justify-center animate-bounce hidden">
                    <i data-lucide="alert-circle" class="w-3 h-3 mr-1"></i> Uang pembayaran kurang!
                </p>
            </div>
        </div>

        <div class="p-8 pt-0 flex gap-3">
            <button type="button" onclick="closeModal()" class="flex-1 py-4 text-sm font-bold text-gray-400 hover:text-gray-900 transition-colors uppercase tracking-widest">
                BATAL
            </button>
            <button type="button" onclick="validateAndSubmit()" class="flex-[2] py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black shadow-xl shadow-blue-200 transition-all uppercase tracking-widest">
                BAYAR SEKARANG
            </button>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    
    .active-status {
        background-color: white !important;
        color: #2563eb !important;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        border: 1px solid #f1f5f9;
    }
</style>

<script>
let cart = {};
let total = 0;

// Filter Products
function filterProducts() {
    const query = document.getElementById('productSearch').value.toLowerCase();
    const cards = document.querySelectorAll('.product-card');
    cards.forEach(card => {
        const name = card.getAttribute('data-name');
        card.style.display = name.includes(query) ? 'flex' : 'none';
    });
}

// Visit Status Toggle
function setVisitStatus(status) {
    document.getElementById('status').value = status;
    const btnMember = document.getElementById('btn-member');
    const btnNonMember = document.getElementById('btn-non-member');
    
    if (status === 'member') {
        btnMember.classList.add('active-status', 'bg-white', 'text-blue-600', 'shadow-sm', 'border', 'border-gray-100');
        btnMember.classList.remove('text-gray-400');
        btnNonMember.classList.remove('active-status', 'bg-white', 'text-blue-600', 'shadow-sm', 'border', 'border-gray-100');
        btnNonMember.classList.add('text-gray-400');
        document.getElementById('memberFieldsContainer').classList.remove('hidden');
    } else {
        btnNonMember.classList.add('active-status', 'bg-white', 'text-blue-600', 'shadow-sm', 'border', 'border-gray-100');
        btnNonMember.classList.remove('text-gray-400');
        btnMember.classList.remove('active-status', 'bg-white', 'text-blue-600', 'shadow-sm', 'border', 'border-gray-100');
        btnMember.classList.add('text-gray-400');
        document.getElementById('memberFieldsContainer').classList.add('hidden');
        resetMemberFields();
    }
    hitungTotal();
}

function resetMemberFields() {
    document.getElementById('no_hp').value = '';
    document.getElementById('nama_pembeli').value = '';
    document.getElementById('point_of_sale').value = '0';
    document.getElementById('pakai_poin').value = '0';
    document.getElementById('memberStatus').innerText = '';
}

function resetCart() {
    if(confirm('Reset semua pesanan?')) {
        cart = {};
        document.querySelectorAll('[id^="qty-"]').forEach(el => el.innerText = '0');
        render();
    }
}

// Core Logic
function hitungTotal() {
    const statusMember = document.getElementById('status').value;
    const displayDiskon = document.getElementById('display_diskon');

    let diskonMember = 0;
    let diskonPoin = 0;

    let poinDipakai = parseInt(document.getElementById('pakai_poin')?.value) || 0;
    let poinTersedia = parseInt(document.getElementById('point_of_sale')?.value) || 0;

    const poinInput = document.getElementById('pakai_poin');
    if (poinInput) poinInput.max = poinTersedia;

    if (poinDipakai > poinTersedia) {
        poinDipakai = poinTersedia;
        if (poinInput) poinInput.value = poinTersedia;
    }

    if (statusMember === 'member') {
        diskonMember = total * 0.1;
        displayDiskon.classList.remove('hidden');
    } else {
        displayDiskon.classList.add('hidden');
    }

    diskonPoin = poinDipakai;
    let totalDiskon = diskonMember + diskonPoin;
    let totalAkhir = total - totalDiskon;
    if (totalAkhir < 0) totalAkhir = 0;

    document.getElementById('total_awal').innerText = "Rp " + total.toLocaleString('id-ID');
    document.getElementById('nominal_diskon').innerText = "- Rp " + totalDiskon.toLocaleString('id-ID');
    document.getElementById('total_akhir').innerText = "Rp " + totalAkhir.toLocaleString('id-ID');
    
    document.getElementById('totalInput').value = total;
    document.getElementById('totalAkhirInput').value = totalAkhir;
}

function tambah(id, harga, nama){
    if(!cart[id]) {
        cart[id] = {id, harga, nama, qty:0};
    }
    cart[id].qty++;
    render();
}

function kurang(id){
    if(cart[id] && cart[id].qty > 0){
        cart[id].qty--;
        if(cart[id].qty <= 0) {
            delete cart[id];
            const qtyEl = document.getElementById('qty-'+id);
            if(qtyEl) qtyEl.innerText = '0';
        }
        render();
    }
}

function render(){
    let html = '';
    let input = '';
    total = 0;
    let i = 0;

    const cartArray = Object.values(cart);
    
    if(cartArray.length === 0) {
        html = `<div class="flex flex-col items-center justify-center py-10 opacity-20">
                    <i data-lucide="shopping-cart" class="w-10 h-10 mb-2"></i>
                    <p class="text-xs font-medium">Keranjang Kosong</p>
                </div>`;
    } else {
        cartArray.forEach(function(item) {
            let sub = item.qty * item.harga;
            total += sub;

            html += `<div class="flex items-center justify-between p-3 bg-gray-50 rounded-2xl animate-in fade-in slide-in-from-right-4 duration-300">
                <div class="flex-1 pr-3">
                    <p class="text-xs font-bold text-gray-900 line-clamp-1">${item.nama}</p>
                    <p class="text-[10px] text-gray-400 mt-1">${item.qty} x Rp ${item.harga.toLocaleString('id-ID')}</p>
                </div>
                <div class="text-xs font-black text-gray-800">
                    Rp ${sub.toLocaleString('id-ID')}
                </div>
            </div>`;

            input += `
            <input type="hidden" name="produk[${i}][id]" value="${item.id}">
            <input type="hidden" name="produk[${i}][qty]" value="${item.qty}">
            <input type="hidden" name="produk[${i}][harga]" value="${item.harga}">
            `;

            const qtyElement = document.getElementById('qty-'+item.id);
            if(qtyElement) qtyElement.innerText = item.qty;
            i++;
        });
    }

    document.getElementById('cart').innerHTML = html;
    document.getElementById('inputProduk').innerHTML = input;
    lucide.createIcons();
    hitungTotal(); 
}

// Modal Logic
function openModal(){
    if(Object.keys(cart).length === 0){
        alert('Pilih produk dulu!');
        return;
    }
    const totalAkhirText = document.getElementById('total_akhir').innerText;
    document.getElementById('modalTotalAkhirDisplay').innerText = totalAkhirText;
    
    const modal = document.getElementById('modal');
    const container = document.getElementById('modalContainer');
    
    modal.classList.remove('hidden');
    setTimeout(() => {
        container.classList.remove('scale-95', 'opacity-0');
        document.getElementById('bayar').focus();
    }, 10);
}

function closeModal(){
    const modal = document.getElementById('modal');
    const container = document.getElementById('modalContainer');
    
    container.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        document.getElementById('warning').classList.add('hidden');
    }, 300);
}

function validateAndSubmit() {
    let bayar = parseInt(document.getElementById('bayar').value) || 0;
    let totalAkhir = parseInt(document.getElementById('totalAkhirInput').value) || 0;

    if(bayar < totalAkhir){
        document.getElementById('warning').innerText = "❌ Uang kurang! Tagihan: Rp " + totalAkhir.toLocaleString('id-ID');
        document.getElementById('warning').classList.remove('hidden');
        return;
    }

    document.getElementById('bayarInput').value = bayar;
    document.getElementById('posForm').submit();
}

// AJAX Member Lookup
async function handleCekMember() {
    const noHp = document.getElementById('no_hp').value;
    const statusMsg = document.getElementById('memberStatus');
    const inputNama = document.getElementById('nama_pembeli');
    const inputPoin = document.getElementById('point_of_sale');

    if (!noHp) return;

    statusMsg.innerText = "⏳ Mengecek...";
    statusMsg.className = "text-[10px] mt-2 font-bold uppercase text-gray-400";

    try {
        const response = await fetch(`/pembeli/cek/${noHp}`, {
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) throw new Error("Network Response Error");
        const data = await response.json(); 

        if (data.exists) {
            inputNama.value = data.nama;
            inputPoin.value = data.poin;
            statusMsg.innerText = "✅ Member Aktif";
            statusMsg.className = "text-[10px] mt-2 font-bold uppercase text-green-600";
        } else {
            inputNama.value = "";
            inputPoin.value = 0;
            inputNama.focus();
            statusMsg.innerText = "✨ Pelanggan Baru (Auto-Daftar)";
            statusMsg.className = "text-[10px] mt-2 font-bold uppercase text-orange-500";
        }
        hitungTotal();

    } catch (error) {
        statusMsg.innerText = "❌ Gangguan Koneksi";
        statusMsg.className = "text-[10px] mt-2 font-bold uppercase text-red-600";
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const pakaiPoinInput = document.getElementById('pakai_poin');
    if (pakaiPoinInput) {
        pakaiPoinInput.addEventListener('input', hitungTotal);
    }
    lucide.createIcons();
});
</script>
@endsection