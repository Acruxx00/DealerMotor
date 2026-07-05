<div class="min-h-[calc(100vh-200px)] flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-2xl">

        <!-- Header Form -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Buat Akun Baru</h1>
            <p class="text-gray-500 text-sm mt-1">Daftar untuk membeli motor secara online</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <form action="<?= base_url('/register') ?>" method="post" enctype="multipart/form-data">

                <!-- Nama Lengkap -->
                <div class="mb-4">
                    <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap"
                        value="<?= old('nama_lengkap') ?>"
                        required
                        maxlength="100"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white transition"
                        placeholder="Hanya huruf dan spasi"
                        oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                    <p class="text-xs text-gray-400 mt-1">Sesuai KTP, hanya huruf dan spasi</p>
                </div>

                <!-- NIK & No Telepon (2 kolom) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="nik" class="block text-sm font-medium text-gray-700 mb-1.5">
                            NIK (KTP) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nik" id="nik"
                            value="<?= old('nik') ?>"
                            required
                            maxlength="16"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white transition"
                            placeholder="16 digit NIK"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16)">
                        <p class="text-xs text-gray-400 mt-1">Tepat 16 digit angka</p>
                    </div>
                    <div>
                        <label for="no_telepon" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nomor Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="no_telepon" id="no_telepon"
                            value="<?= old('no_telepon') ?>"
                            required
                            maxlength="14"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white transition"
                            placeholder="08xxxxxxxxxx"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 14)">
                        <p class="text-xs text-gray-400 mt-1">12-14 digit angka</p>
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" id="email"
                        value="<?= old('email') ?>"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white transition"
                        placeholder="nama@email.com">
                    <p class="text-xs text-gray-400 mt-1">Gunakan email aktif</p>
                </div>

                <!-- Alamat -->
                <div class="mb-4">
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Alamat Jalan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="alamat" id="alamat" rows="2" required maxlength="100"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white transition resize-none"
                        placeholder="Jl. Nama Jalan No. XX, RT/RW"><?= old('alamat') ?></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="provinsi" class="block text-sm font-medium text-gray-700 mb-1.5">Provinsi <span class="text-red-500">*</span></label>
                        <select name="provinsi" id="provinsi" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                            <option value="">-- Pilih Provinsi --</option>
                            <option value="DKI Jakarta" <?= old('provinsi') == 'DKI Jakarta' ? 'selected' : '' ?>>DKI Jakarta</option>
                            <option value="Jawa Barat" <?= old('provinsi') == 'Jawa Barat' ? 'selected' : '' ?>>Jawa Barat</option>
                            <option value="Banten" <?= old('provinsi') == 'Banten' ? 'selected' : '' ?>>Banten</option>
                        </select>
                    </div>
                    <div>
                        <label for="kabupaten" class="block text-sm font-medium text-gray-700 mb-1.5">Kabupaten/Kota <span class="text-red-500">*</span></label>
                        <select name="kabupaten" id="kabupaten" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                            <option value="">-- Pilih Kabupaten --</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="kecamatan" class="block text-sm font-medium text-gray-700 mb-1.5">Kecamatan <span class="text-red-500">*</span></label>
                        <input type="text" name="kecamatan" id="kecamatan" value="<?= old('kecamatan') ?>" required placeholder="Kecamatan"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                    </div>
                    <div>
                        <label for="kelurahan" class="block text-sm font-medium text-gray-700 mb-1.5">Kelurahan <span class="text-red-500">*</span></label>
                        <input type="text" name="kelurahan" id="kelurahan" value="<?= old('kelurahan') ?>" required placeholder="Kelurahan"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="kode_pos" class="block text-sm font-medium text-gray-700 mb-1.5">Kode Pos <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_pos" id="kode_pos" value="<?= old('kode_pos') ?>" required maxlength="5" placeholder="12345"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 5)"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                </div>

                <script>
                    const dataWilayah = {
                        "DKI Jakarta": ["Jakarta Pusat", "Jakarta Utara", "Jakarta Barat", "Jakarta Selatan", "Jakarta Timur", "Kepulauan Seribu"],
                        "Jawa Barat": ["Bekasi", "Bogor", "Depok"],
                        "Banten": ["Tangerang", "Tangerang Selatan"]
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

                <!-- Password & Konfirmasi (2 kolom) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password" id="password"
                            required minlength="8"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white transition"
                            placeholder="Minimal 8 karakter">
                    </div>
                    <div>
                        <label for="password_confirm" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password_confirm" id="password_confirm"
                            required minlength="8"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white transition"
                            placeholder="Ulangi password">
                    </div>
                </div>

                <!-- Upload Foto KTP -->
                <div class="mb-4">
                    <label for="foto_ktp" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Upload Foto KTP <span class="text-red-500">*</span>
                    </label>
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center hover:border-primary-400 transition cursor-pointer"
                        onclick="document.getElementById('foto_ktp').click()">
                        <input type="file" name="foto_ktp" id="foto_ktp"
                            accept="image/jpeg,image/jpg,image/png"
                            required
                            class="hidden"
                            onchange="previewKTP(this)">
                        <div id="ktpPreviewArea">
                            <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-sm text-gray-500">Klik untuk upload foto KTP</p>
                            <p class="text-xs text-gray-400 mt-1">Format: JPG, JPEG, PNG | Maks: 2MB</p>
                        </div>
                        <div id="ktpPreviewImg" class="hidden">
                            <img id="ktpImage" src="" alt="Preview KTP" class="max-h-40 mx-auto rounded-lg shadow">
                            <p id="ktpFileName" class="text-sm text-gray-600 mt-2 font-medium"></p>
                            <button type="button" onclick="removeKTP(event)"
                                class="text-xs text-red-500 hover:text-red-700 mt-1 font-medium">
                                Hapus & Upload Ulang
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-amber-600 mt-1">
                        <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                        Pastikan foto jelas dan sesuai KTP asli. Upload selain KTP akan ditolak sistem.
                    </p>
                </div>

                <!-- Pernyataan KTP -->
                <div class="mb-6">
                    <label class="flex items-start space-x-3 cursor-pointer group">
                        <input type="checkbox" name="ktp_declaration" value="1" required
                            class="mt-1 w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                        <span class="text-sm text-gray-600 group-hover:text-gray-800 transition">
                            Saya menyatakan bahwa foto yang saya upload adalah <strong>fotokopi KTP asli</strong> saya
                            dan data yang saya isi adalah benar sesuai identitas diri.
                        </span>
                    </label>
                </div>

                <!-- Submit -->
                <button type="submit" id="submitBtn"
                    class="w-full bg-primary-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-primary-700 active:scale-[0.98] transition-all shadow-md shadow-red-200">
                    Daftar Akun
                </button>
            </form>

            <!-- Link Login -->
            <p class="text-center text-sm text-gray-500 mt-6">
                Sudah punya akun?
                <a href="<?= base_url('/login') ?>" class="text-primary-600 font-semibold hover:text-primary-700">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>
</div>

<script>
    // Hitung karakter alamat
    const alamatField = document.getElementById('alamat');
    const alamatCount = document.getElementById('alamatCount');
    if (alamatField && alamatCount) {
        alamatField.addEventListener('input', function() {
            alamatCount.textContent = this.value.length + '/100';
            if (this.value.length > 100) {
                alamatCount.classList.add('text-red-500');
            } else {
                alamatCount.classList.remove('text-red-500');
            }
        });
    }

    // Preview foto KTP
    function previewKTP(input) {
        const previewArea = document.getElementById('ktpPreviewArea');
        const previewImg = document.getElementById('ktpPreviewImg');
        const img = document.getElementById('ktpImage');
        const fileName = document.getElementById('ktpFileName');

        if (input.files && input.files[0]) {
            const file = input.files[0];

            // Cek tipe file
            if (!file.type.match(/image\/(jpeg|jpg|png)/)) {
                input.value = '';
                alert('Format file tidak didukung. Hanya JPG, JPEG, atau PNG.');
                return;
            }

            // Cek ukuran (2MB)
            if (file.size > 2 * 1024 * 1024) {
                input.value = '';
                alert('Ukuran file melebihi 2MB.');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                fileName.textContent = file.name;
                previewArea.classList.add('hidden');
                previewImg.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    // Hapus preview KTP
    function removeKTP(e) {
        e.stopPropagation();
        const input = document.getElementById('foto_ktp');
        const previewArea = document.getElementById('ktpPreviewArea');
        const previewImg = document.getElementById('ktpPreviewImg');

        input.value = '';
        img.src = '';
        previewArea.classList.remove('hidden');
        previewImg.classList.add('hidden');
    }

    // Validasi real-time NIK (tepat 16 digit saat submit)
    document.querySelector('form').addEventListener('submit', function(e) {
        const nik = document.getElementById('nik').value;
        if (nik.length !== 16) {
            e.preventDefault();
            alert('NIK harus terdiri dari tepat 16 digit angka.');
            document.getElementById('nik').focus();
            return;
        }

        const telp = document.getElementById('no_telepon').value;
        if (telp.length < 12 || telp.length > 14) {
            e.preventDefault();
            alert('Nomor telepon harus terdiri dari 12-14 digit angka.');
            document.getElementById('no_telepon').focus();
            return;
        }

        const alamat = document.getElementById('alamat').value;
        if (alamat.length > 100) {
            e.preventDefault();
            alert('Alamat maksimal 100 karakter.');
            document.getElementById('alamat').focus();
            return;
        }
    });
</script>