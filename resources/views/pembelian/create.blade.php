@extends('layout.app')

@section('content')
<div class="p-8">

<h2 class="text-2xl font-bold mb-6">Tambah Pembelian</h2>

<form action="{{ route('pembelian.store') }}" method="POST">
@csrf

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('pembelian.index') }}" class="px-4 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-md transition-colors flex items-center">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i> Kembali
        </a>
    </div>
<div class="grid grid-cols-3 gap-6">

<!-- PRODUK -->
<div class="col-span-2 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" style="max-height: 650px; overflow-y: auto;">
    @foreach($produk as $item)
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm text-center flex flex-col h-full">
            
            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_produk }}" class="w-32 h-32 object-cover mx-auto rounded-lg mb-3">
            
            <h3 class="font-bold text-gray-900 mb-1 line-clamp-2" title="{{ $item->nama_produk }}">
                {{ $item->nama_produk }}
            </h3>
            <p class="text-sm text-gray-400 mb-2">Stok: {{ $item->stok }}</p>
            
            <div class="mt-auto pt-4">
                <p class="text-blue-600 font-bold mb-4">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                <div class="flex items-center justify-center space-x-4">
                    <button class="w-8 h-8 rounded-full border border-gray-200 hover:bg-gray-100 transition-colors" onclick="kurang({{ $item->id }})">-</button>
                    <span class="font-medium text-lg w-6 text-center" id="qty-{{ $item->id }}">0</span>
                    <button class="w-8 h-8 rounded-full bg-blue-600 text-white hover:bg-blue-700 transition-colors" onclick="tambah({{ $item->id }}, {{ $item->harga }}, '{{ $item->nama_produk }}')">+</button>
                </div>
            </div>

        </div>
    @endforeach
</div>


<!-- KERANJANG -->
<div class="bg-white p-4 rounded shadow col-span-1" style="max-height: 650px; overflow-y: auto;">
    <h3 class="font-bold mb-3">Keranjang</h3>

    <div id="cart"></div>

<div class="border-t pt-3 mt-3">
    <div class="flex justify-between text-gray-600">
        <span>Total Awal</span>
        <span id="total_awal">Rp 0</span>
    </div>
    <div id="display_diskon" class="flex justify-between text-red-500 hidden">
        <span>Diskon (10%)</span>
        <span id="nominal_diskon">- Rp 0</span>
    </div>
    <div class="flex justify-between font-bold text-lg mt-1">
        <span>Total Akhir</span>
        <span id="total_akhir">Rp 0</span>
    </div>
</div>

    <input type="hidden" name="total_harga" id="totalInput">
    <input type="hidden" name="total_bayar" id="bayarInput">

<select name="status" id="status" onchange="toggleMemberField()" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors mt-4" required>
        <option value="member">Member</option>
        <option value="non-member" selected>Non-Member</option>
    </select>

<div id="memberFieldsContainer" class="hidden">
    <div class="mt-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">No Telepon</label>
        <div class="flex gap-2">
            <input type="number" id="no_hp" name="no_hp" class="flex-1 border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-blue-500 outline-none" placeholder="8123...">
            <button type="button" onclick="handleCekMember()" class="bg-gray-800 text-white px-3 py-2 rounded-md text-sm hover:bg-black transition-colors">
                Cek
            </button>
        </div>
        <p id="memberStatus" class="text-xs mt-1 font-medium"></p>
    </div>

    <div class="mt-3">
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Member</label>
        <input type="text" id="nama_pembeli" name="nama_pembeli" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-blue-500 outline-none">
    </div>

    <div class="mt-3">
        <label class="block text-sm font-medium text-gray-700 mb-1">Poin Saat Ini</label>
        <input type="number" id="point_of_sale" name="point_of_sale" value="0" min="0" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-blue-500 outline-none mb-2" readonly>
    </div>
    
    <div class="mt-3">
        <label class="block text-sm font-medium text-gray-700 mb-1">Poin yang Dipakai</label>
        <input type="number" id="pakai_poin" name="pakai_poin" value="0" min="0" max="0" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-blue-500 outline-none" placeholder="Masukkan poin yang ingin dipakai">
        <small class="text-xs text-gray-500">1 poin = Rp 1</small>
    </div>
</div>
    <div id="inputProduk"></div>

    <button type="button" onclick="openModal()" class="mt-4 w-full bg-blue-600 text-white py-2 rounded">
        Proses
    </button>
</div>

</div>

<!-- MODAL -->
<div id="modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center">
<div class="bg-white p-6 rounded w-80">

    <h3 class="font-bold mb-3">Pembayaran</h3>

    <input 
            type="number" 
            id="bayar" 
            name="total_bayar" 
            class="w-full border p-2 mb-2" 
            placeholder="Uang bayar"
            required
        >

    <p id="warning" class="text-red-500 hidden">Uang kurang!</p>

    <div class="flex justify-end gap-2 mt-3">
        <button type="button" onclick="closeModal()">Batal</button>
        <button type="submit" onclick="return cekBayar()" class="bg-blue-600 text-white px-4 py-1 rounded">
            Bayar
        </button>
    </div>

</div>
</div>

</form>
</div>

<script>
let cart = {};
let total = 0;

// Fungsi Menghitung Total & Diskon
function hitungTotal() {
    const statusMember = document.getElementById('status').value;
    const displayDiskon = document.getElementById('display_diskon');

    let diskonMember = 0;
    let diskonPoin = 0;

    let poinDipakai = parseInt(document.getElementById('pakai_poin')?.value) || 0;
    let poinTersedia = parseInt(document.getElementById('point_of_sale')?.value) || 0;

    // Update max poin yang bisa dipakai
    const poinInput = document.getElementById('pakai_poin');
    if (poinInput) {
        poinInput.max = poinTersedia;
    }

    // Validasi poin tidak boleh lebih dari yang dimiliki
    if (poinDipakai > poinTersedia) {
        poinDipakai = poinTersedia;
        if (poinInput) poinInput.value = poinTersedia;
    }

    // Diskon member 10%
    if (statusMember === 'member') {
        diskonMember = total * 0.1;
        displayDiskon.classList.remove('hidden');
    } else {
        displayDiskon.classList.add('hidden');
    }

    // Diskon poin (1 poin = Rp 1)
    diskonPoin = poinDipakai;

    // Total diskon gabungan
    let totalDiskon = diskonMember + diskonPoin;

    // Total akhir
    let totalAkhir = total - totalDiskon;
    if (totalAkhir < 0) totalAkhir = 0;

    document.getElementById('total_awal').innerText = "Rp " + total.toLocaleString('id-ID');
    document.getElementById('nominal_diskon').innerText = "- Rp " + totalDiskon.toLocaleString('id-ID');
    document.getElementById('total_akhir').innerText = "Rp " + totalAkhir.toLocaleString('id-ID');
    
    document.getElementById('totalInput').value = total; // TOTAL ASLI (sebelum diskon)
}

// Fungsi Toggle Member (Gabungan)
function toggleMemberField() {
    const statusSelect = document.getElementById('status').value;
    const memberContainer = document.getElementById('memberFieldsContainer');

    if (statusSelect === 'member') {
        memberContainer.classList.remove('hidden');
    } else {
        memberContainer.classList.add('hidden');
        
        // Reset semua field member
        document.getElementById('no_hp').value = '';
        document.getElementById('nama_pembeli').value = '';
        document.getElementById('point_of_sale').value = '';
        document.getElementById('pakai_poin').value = '0'; // Reset poin
        document.getElementById('memberStatus').innerText = '';
    }

    hitungTotal();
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
        }
        render();
    }
}

// Fungsi Render Keranjang
function render(){
    let html = '';
    let input = '';
    total = 0; // Reset total
    
    // ✅ RESET COUNTER i = 0 DI SINI
    let i = 0;

    // Konversi Object ke Array untuk kontrol lebih baik
    const cartArray = Object.values(cart);
    
    cartArray.forEach(function(item) {
        let sub = item.qty * item.harga;
        total += sub;

        html += `<div class="flex justify-between text-sm mb-1">
            <span>${item.nama} (x${item.qty})</span>
            <span>Rp ${sub.toLocaleString('id-ID')}</span>
        </div>`;

        // ✅ PASTIKAN INDEX MULAI DARI 0 SETIAP RENDER
        input += `
        <input type="hidden" name="produk[${i}][id]" value="${item.id}">
        <input type="hidden" name="produk[${i}][qty]" value="${item.qty}">
        <input type="hidden" name="produk[${i}][harga]" value="${item.harga}">
        `;

        // Update angka qty di card produk
        const qtyElement = document.getElementById('qty-'+item.id);
        if(qtyElement) {
            qtyElement.innerText = item.qty;
        }
        
        i++; // Increment per item
    });

    // ✅ DEBUG: Console log untuk memastikan array benar
    console.log('Cart Items:', cartArray.length);
    console.log('Generated Inputs:', input);

    document.getElementById('cart').innerHTML = html;
    document.getElementById('inputProduk').innerHTML = input;
    
    hitungTotal(); 
}

// Fungsi Buka/Tutup Modal
function openModal(){
    if(Object.keys(cart).length === 0){
        alert('Pilih produk dulu!');
        return;
    }
    document.getElementById('modal').classList.remove('hidden');
}

function closeModal(){
    document.getElementById('modal').classList.add('hidden');
    document.getElementById('warning').classList.add('hidden'); // Sembunyikan warning
}

// Fungsi Cek Pembayaran
function cekBayar(){
    // Ambil uang bayar dan total akhir
    let bayar = parseInt(document.getElementById('bayar').value) || 0;
    let totalAkhir = parseInt(document.getElementById('totalInput').value) || 0;

    // Cek uangnya cukup atau tidak
    if(bayar < totalAkhir){
        document.getElementById('warning').innerText = "Uang kurang! Total: Rp " + totalAkhir.toLocaleString('id-ID');
        document.getElementById('warning').classList.remove('hidden');
        return false; // Batalkan submit
    }

    document.getElementById('bayarInput').value = bayar;
    return true; // Lanjutkan submit
}

// Fungsi Cek Member via AJAX
async function handleCekMember() {
    const noHp = document.getElementById('no_hp').value;
    const statusMsg = document.getElementById('memberStatus');
    const inputNama = document.getElementById('nama_pembeli');
    const inputPoin = document.getElementById('point_of_sale');

    if (!inputNama || !inputPoin) {
        console.error("Element tidak ditemukan!");
        return;
    }

    statusMsg.innerText = "Mengecek...";
    statusMsg.className = "text-xs mt-1 font-medium text-gray-500";

    

    try {
        const response = await fetch(`/pembeli/cek/${noHp}`, {
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error("HTTP error " + response.status);
        }

        const data = await response.json(); 

        if (data.exists) {
            if (inputNama) inputNama.value = data.nama;
            if (inputPoin) inputPoin.value = data.poin;
            statusMsg.innerText = "✅ Member Ditemukan";
            statusMsg.className = "text-xs mt-1 font-medium text-green-600";
        } else {
            inputNama.value = "";
            inputPoin.value = 0;
            inputNama.focus();
            statusMsg.innerText = "❌ Belum Member. Silahkan isi Nama untuk daftar otomatis.";
            statusMsg.className = "text-xs mt-1 font-medium text-orange-600";
        }

    } catch (error) {
        console.error("Error:", error);
        statusMsg.innerText = "Terjadi kesalahan koneksi.";
        statusMsg.className = "text-xs mt-1 font-medium text-red-600";
    }
    console.log({
    noHp: document.getElementById('no_hp'),
    nama: document.getElementById('nama_pembeli'),
    poin: document.getElementById('point_of_sale'),
    status: document.getElementById('memberStatus'),
});
}
document.addEventListener('DOMContentLoaded', function () {
    // Event listener untuk poin yang dipakai
    const pakaiPoinInput = document.getElementById('pakai_poin');
    if (pakaiPoinInput) {
        pakaiPoinInput.addEventListener('input', hitungTotal);
    }
    
    // Event listener untuk poin tersedia (auto update max)
    const pointOfSaleInput = document.getElementById('point_of_sale');
    if (pointOfSaleInput) {
        pointOfSaleInput.addEventListener('input', function() {
            const maxPoin = parseInt(this.value) || 0;
            document.getElementById('pakai_poin').max = maxPoin;
            hitungTotal();
        });
    }
});
</script>
@endsection