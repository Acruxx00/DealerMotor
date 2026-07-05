<!-- Di dalam <form> -->

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-2">Varian Warna & Stok</label>
    <div id="warna-container">
        <!-- Baris default pertama -->
        <div class="flex gap-2 mb-2 warna-row">
            <input type="text" name="warna[]" placeholder="Contoh: Hitam Doff" required
                class="flex-1 px-3 py-2 border border-gray-200 rounded-xl text-sm">
            <input type="number" name="stok_warna[]" placeholder="Stok" min="0" required
                class="w-24 px-3 py-2 border border-gray-200 rounded-xl text-sm">
            <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 px-2">✕</button>
        </div>
    </div>
    <button type="button" onclick="addWarnaRow()" class="mt-2 text-sm text-primary-600 font-semibold hover:text-primary-700">
        + Tambah Warna
    </button>
</div>

<script>
    function addWarnaRow() {
        const container = document.getElementById('warna-container');
        const row = document.createElement('div');
        row.className = 'flex gap-2 mb-2 warna-row';
        row.innerHTML = `
        <input type="text" name="warna[]" placeholder="Contoh: Merah Racing" required 
               class="flex-1 px-3 py-2 border border-gray-200 rounded-xl text-sm">
        <input type="number" name="stok_warna[]" placeholder="Stok" min="0" required 
               class="w-24 px-3 py-2 border border-gray-200 rounded-xl text-sm">
        <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 px-2">✕</button>
    `;
        container.appendChild(row);
    }
</script>