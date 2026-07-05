<?= $this->include('templates/view_defaults') ?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Tambah Pelanggan Offline</h1>
    <p class="text-sm text-gray-500 mb-6">Isi data pelanggan yang datang langsung ke showroom. Password default: NIK pelanggan.</p>

    <form method="post" action="<?= base_url('/admin/pelanggan/store') ?>" class="bg-white rounded-2xl border border-gray-100 p-6 space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
            <input type="text" name="nama_lengkap" value="<?= old('nama_lengkap') ?>" required maxlength="100"
                oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')"
                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">NIK <span class="text-red-500">*</span></label>
            <input type="text" name="nik" value="<?= old('nik') ?>" required maxlength="16"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16)"
                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50" placeholder="16 digit">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nomor Telepon <span class="text-red-500">*</span></label>
            <input type="text" name="no_telepon" value="<?= old('no_telepon') ?>" required maxlength="14"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 14)"
                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50" placeholder="12-14 digit">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="<?= old('email') ?>" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat Jalan <span class="text-red-500">*</span></label>
            <textarea name="alamat" rows="2" required maxlength="100" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 resize-none"><?= old('alamat') ?></textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Provinsi <span class="text-red-500">*</span></label>
                <select name="provinsi" id="provinsi" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                    <option value="">-- Pilih Provinsi --</option>
                    <option value="DKI Jakarta" <?= old('provinsi') == 'DKI Jakarta' ? 'selected' : '' ?>>DKI Jakarta</option>
                    <option value="Jawa Barat" <?= old('provinsi') == 'Jawa Barat' ? 'selected' : '' ?>>Jawa Barat</option>
                    <option value="Jawa Tengah" <?= old('provinsi') == 'Jawa Tengah' ? 'selected' : '' ?>>Jawa Tengah</option>
                    <option value="DI Yogyakarta" <?= old('provinsi') == 'DI Yogyakarta' ? 'selected' : '' ?>>DI Yogyakarta</option>
                    <option value="Jawa Timur" <?= old('provinsi') == 'Jawa Timur' ? 'selected' : '' ?>>Jawa Timur</option>
                    <option value="Banten" <?= old('provinsi') == 'Banten' ? 'selected' : '' ?>>Banten</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Kabupaten/Kota <span class="text-red-500">*</span></label>
                <select name="kabupaten" id="kabupaten" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                    <option value="">-- Pilih Kabupaten --</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Kecamatan <span class="text-red-500">*</span></label>
                <input type="text" name="kecamatan" value="<?= old('kecamatan') ?>" required placeholder="Kecamatan"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Kelurahan <span class="text-red-500">*</span></label>
                <input type="text" name="kelurahan" value="<?= old('kelurahan') ?>" required placeholder="Kelurahan"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Kode Pos <span class="text-red-500">*</span></label>
            <input type="text" name="kode_pos" value="<?= old('kode_pos') ?>" required maxlength="5" placeholder="12345"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 5)"
                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
        </div>

        <script>
            const dataWilayah = {
                "DKI Jakarta": ["Jakarta Pusat", "Jakarta Utara", "Jakarta Barat", "Jakarta Selatan", "Jakarta Timur", "Kepulauan Seribu"],
                "Jawa Barat": ["Bandung", "Bekasi", "Bogor", "Ciamis", "Cianjur", "Cirebon", "Garut", "Indramayu", "Karawang", "Kuningan", "Majalengka", "Pangandaran", "Purwakarta", "Subang", "Sukabumi", "Sumedang", "Tasikmalaya", "Banjar", "Cimahi", "Depok"],
                "Jawa Tengah": ["Banjarnegara", "Banyumas", "Batang", "Blora", "Boyolali", "Brebes", "Cilacap", "Demak", "Grobogan", "Jepara", "Karanganyar", "Kebumen", "Kendal", "Klaten", "Kudus", "Magelang", "Pati", "Pekalongan", "Pemalang", "Purbalingga", "Purworejo", "Rembang", "Semarang", "Sragen", "Sukoharjo", "Tegal", "Temanggung", "Wonogiri", "Wonosobo", "Salatiga", "Surakarta"],
                "DI Yogyakarta": ["Bantul", "Gunungkidul", "Kulon Progo", "Sleman", "Yogyakarta"],
                "Jawa Timur": ["Bangkalan", "Banyuwangi", "Blitar", "Bojonegoro", "Bondowoso", "Gresik", "Jember", "Jombang", "Kediri", "Lamongan", "Lumajang", "Madiun", "Magetan", "Malang", "Mojokerto", "Nganjuk", "Ngawi", "Pacitan", "Pamekasan", "Pasuruan", "Ponorogo", "Probolinggo", "Sampang", "Sidoarjo", "Situbondo", "Sumenep", "Trenggalek", "Tuban", "Tulungagung", "Batu", "Surabaya"],
                "Banten": ["Lebak", "Pandeglang", "Serang", "Tangerang", "Cilegon", "Tangerang Selatan"]
            };

            document.getElementById('provinsi').addEventListener('change', function() {
                const kabSelect = document.getElementById('kabupaten');
                const prov = this.value;
                kabSelect.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';
                if (dataWilayah[prov]) {
                    dataWilayah[prov].forEach(kab => {
                        const opt = document.createElement('option');
                        opt.value = kab;
                        opt.textContent = kab;
                        kabSelect.appendChild(opt);
                    });
                }
            });

            // Trigger change if old value exists
            window.addEventListener('DOMContentLoaded', () => {
                const provSelect = document.getElementById('provinsi');
                if (provSelect.value) {
                    provSelect.dispatchEvent(new Event('change'));
                    const kabSelect = document.getElementById('kabupaten');
                    kabSelect.value = "<?= old('kabupaten') ?>";
                }
            });
        </script>
        <button type="submit" class="bg-primary-600 text-white px-8 py-3 rounded-xl font-semibold text-sm hover:bg-primary-700 transition">Simpan Pelanggan</button>
    </form>
</div>