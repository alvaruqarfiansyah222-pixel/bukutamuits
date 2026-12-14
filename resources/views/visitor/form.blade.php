
@extends('layouts.app')

@section('title', 'Formulir '.ucfirst($type))

@section('content')
<div class="form-shell mx-auto">

    <a href="{{ route('home') }}" class="back-link">← Kembali</a>

    <div class="mb-4 mt-3">
        <div class="eyebrow">FORMULIR KUNJUNGAN</div>
        <h1 class="h2 fw-bold">Data {{ ucfirst($type) }}</h1>
        <p class="text-secondary">Lengkapi data berikut dengan benar.</p>
    </div>

    <form method="POST" action="{{ route('visit.store') }}" class="panel" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="visitor_type" value="{{ $type }}">

        <div class="mb-3">
            <label class="form-label">Nama lengkap *</label>
            <input class="form-control" name="name"
                value="{{ old('name') }}" required maxlength="150"
                placeholder="Masukkan nama lengkap">
        </div>

        @if($type === 'mahasiswa')

            <div class="mb-3">
                <label class="form-label">NRP *</label>
                <input class="form-control" name="nrp"
                    value="{{ old('nrp') }}" required
                    placeholder="Masukkan NRP">
            </div>

            <div class="mb-3">
                <label class="form-label">Departemen / Jurusan *</label>
                <input class="form-control" name="department"
                    value="{{ old('department', 'Teknik Perkapalan') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Program studi</label>
                <input class="form-control" name="study_program"
                    value="{{ old('study_program') }}"
                    placeholder="Program studi">
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor WhatsApp *</label>
                <input class="form-control" type="tel" name="phone"
                    value="{{ old('phone') }}" required maxlength="30"
                    placeholder="Contoh: 081234567890">
                <div class="form-text">Gunakan nomor WhatsApp yang aktif.</div>
            </div>

        @else

            <div class="mb-3">
                <label class="form-label">Asal instansi / perusahaan *</label>
                <input class="form-control" name="origin"
                    value="{{ old('origin') }}" required
                    placeholder="Nama instansi atau perusahaan">
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor WhatsApp *</label>
                <input class="form-control" type="tel" name="phone"
                    value="{{ old('phone') }}" required maxlength="30"
                    placeholder="Contoh: 081234567890">
                <div class="form-text">Gunakan nomor WhatsApp yang aktif.</div>
            </div>

            
<div class="mb-3">
    <label class="form-label">Foto wajah *</label>

    <div class="mb-2">
        <button type="button" class="btn btn-primary" id="openCamera">
            Buka Kamera
        </button>
    </div>

    <video id="cameraPreview"
           autoplay
           playsinline
           style="display:none; width:100%; max-width:400px; border-radius:12px;">
    </video>

    <canvas id="photoCanvas" style="display:none;"></canvas>

    <img id="photoPreview"
         alt="Pratinjau foto wajah"
         style="display:none; width:100%; max-width:400px; border-radius:12px;">

    <div class="mt-2">
        <button type="button" class="btn btn-success"
                id="capturePhoto" style="display:none;">
            Ambil Foto
        </button>

        <button type="button" class="btn btn-warning"
                id="retakePhoto" style="display:none;">
            Foto Ulang
        </button>
    </div>

    <input class="form-control mt-3"
           type="file"
           name="photo"
           id="photo"
           accept="image/jpeg,image/png,image/webp"
           required>

    <div class="form-text">
        Gunakan kamera laptop untuk mengambil foto wajah.
        Maksimal 10 MB. Jika kamera tidak tersedia, pilih foto dari file.
    </div>
</div>


        @endif

        <div class="mb-3">
            <label class="form-label">Keperluan kunjungan *</label>

            <select class="form-select" name="purpose" id="purpose" required>
                <option value="">Pilih keperluan</option>

                @foreach([
                    'Mengurus surat',
                    'Konsultasi administrasi',
                    'Keperluan akademik',
                    'Meminta tanda tangan',
                    'Mengumpulkan berkas',
                    'Kunjungan kerja',
                    'Kerja sama perusahaan',
                    'Pertemuan dengan dosen',
                    'Keperluan lainnya'
                ] as $purpose)

                    <option value="{{ $purpose }}"
                        @selected(old('purpose') === $purpose)>
                        {{ $purpose }}
                    </option>

                @endforeach
            </select>
        </div>

        @if($type === 'mahasiswa')

            <div class="mb-3" id="letterLevelBox" style="display:none;">
                <label class="form-label">Jenjang mahasiswa *</label>

                <select class="form-select" name="letter_level" id="letter_level">
                    <option value="">Pilih jenjang</option>

                    <option value="S1" @selected(old('letter_level') === 'S1')>S1</option>
                    <option value="S2" @selected(old('letter_level') === 'S2')>S2</option>
                    <option value="S3" @selected(old('letter_level') === 'S3')>S3</option>
                </select>
            </div>

            <div class="mb-3" id="letterTypeBox" style="display:none;">
                <label class="form-label">Jenis surat *</label>

                <select class="form-select" name="letter_type" id="letter_type">
                    <option value="">Pilih jenis surat</option>
                </select>
            </div>

            <div class="mb-3" id="otherLetterBox" style="display:none;">
                <label class="form-label">Jelaskan surat yang ingin diajukan *</label>

                <textarea
                    class="form-control"
                    name="other_letter_description"
                    id="other_letter_description"
                    rows="3"
                    maxlength="1000"
                    placeholder="Contoh: Surat keterangan aktif kuliah">{{ old('other_letter_description') }}</textarea>
            </div>

        @endif

        <div class="mb-3">
            <label class="form-label">Bertemu dengan</label>

            <input class="form-control" name="meeting_with"
                value="{{ old('meeting_with') }}"
                placeholder="Nama dosen / petugas (jika ada)">
        </div>

        <div class="mb-4">
            <label class="form-label">Keterangan tambahan</label>

            <textarea class="form-control" name="notes" rows="3"
                placeholder="Opsional">{{ old('notes') }}</textarea>
        </div>

        <button class="btn btn-primary w-100 py-2">
            Kirim Data Kunjungan
        </button>

        <div class="small text-secondary mt-3">
            Tanda * wajib diisi. Data digunakan untuk pencatatan kunjungan TU.
        </div>

    </form>
</div>

@if($type === 'mahasiswa')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const purpose = document.getElementById('purpose');
    const level = document.getElementById('letter_level');
    const letterType = document.getElementById('letter_type');

    const levelBox = document.getElementById('letterLevelBox');
    const typeBox = document.getElementById('letterTypeBox');
    const otherBox = document.getElementById('otherLetterBox');

    const otherDescription = document.getElementById('other_letter_description');

    const letters = [
        'Surat permohonan keringanan UKT/SPP',
        'Surat permohonan Kerja Praktik (KP) / Magang / Internship Program',
        'Surat permohonan pengambilan data Tugas Akhir (TA)',
        'Surat permohonan dispensasi tidak mengikuti kuliah',
        'Surat permohonan kegiatan MBKM (Konversi Nilai)',
        'Surat permohonan penambahan/penghapusan mata kuliah',
        'Surat permohonan surat keterangan tidak pernah terkena sanksi',
        'Surat permohonan mengundurkan diri mahasiswa',
        'Surat permohonan surat keterangan lulus Tugas Akhir (TA)',
        'Surat permohonan peminjaman ruang dan fasilitas lainnya di DPT dan di luar DPT',
        'Surat permohonan kunjungan ke perusahaan',
        'Permohonan surat lainnya'
    ];

    const oldLetterType = @json(old('letter_type', ''));

    function updateLetterOptions(selectedType = '') {

        letterType.innerHTML = '<option value="">Pilih jenis surat</option>';

        letters.forEach(function (item) {

            const option = document.createElement('option');

            option.value = item;
            option.textContent = item;

            if (item === selectedType) {
                option.selected = true;
            }

            letterType.appendChild(option);

        });

    }

    function updateForm() {

        const isLetter = purpose.value === 'Mengurus surat';

        levelBox.style.display = isLetter ? 'block' : 'none';

        const hasLevel = isLetter && level.value !== '';

        typeBox.style.display = hasLevel ? 'block' : 'none';

        level.required = isLetter;
        letterType.required = hasLevel;

        const isOtherLetter =
            hasLevel && letterType.value === 'Permohonan surat lainnya';

        otherBox.style.display = isOtherLetter ? 'block' : 'none';

        otherDescription.required = isOtherLetter;

        if (!isOtherLetter) {
            otherDescription.value = '';
        }

        if (!isLetter) {

            level.value = '';
            letterType.innerHTML = '<option value="">Pilih jenis surat</option>';

        }

    }

    purpose.addEventListener('change', function () {

        updateForm();

    });

    level.addEventListener('change', function () {

        updateLetterOptions();
        updateForm();

    });

    letterType.addEventListener('change', function () {

        updateForm();

    });

    // Memulihkan pilihan jika validasi sebelumnya gagal
    if (level.value) {
        updateLetterOptions(oldLetterType);
    }

    updateForm();

});
</script>

@endif

@if($type === 'tamu')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const openCamera = document.getElementById('openCamera');
    const capturePhoto = document.getElementById('capturePhoto');
    const retakePhoto = document.getElementById('retakePhoto');

    const video = document.getElementById('cameraPreview');
    const canvas = document.getElementById('photoCanvas');
    const preview = document.getElementById('photoPreview');
    const photoInput = document.getElementById('photo');

    let cameraStream = null;

    // Membuka kamera laptop
    async function startCamera() {
        try {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                throw new Error('Browser tidak mendukung akses kamera atau halaman tidak menggunakan koneksi aman (HTTPS/localhost).');
            }

            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user' },
                    audio: false
                });
            } catch (firstError) {
                // Fallback untuk webcam laptop yang tidak mendukung facingMode.
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: true,
                    audio: false
                });
            }

            video.srcObject = cameraStream;
            video.style.display = 'block';
            preview.style.display = 'none';

            capturePhoto.style.display = 'inline-block';
            retakePhoto.style.display = 'none';

            await video.play();

        } catch (error) {
            console.error('Gagal membuka kamera:', error);
            let message = 'Kamera tidak dapat dibuka. Pastikan kamera terhubung dan tidak sedang digunakan aplikasi lain.';
            if (error.name === 'NotAllowedError' || error.name === 'PermissionDeniedError') {
                message = 'Izin kamera ditolak. Klik ikon pengaturan di samping alamat website, izinkan akses Kamera, lalu muat ulang halaman.';
            } else if (error.name === 'NotFoundError' || error.name === 'DevicesNotFoundError') {
                message = 'Kamera tidak ditemukan. Periksa kamera laptop atau gunakan Choose File.';
            } else if (error.name === 'NotReadableError' || error.name === 'TrackStartError') {
                message = 'Kamera sedang digunakan aplikasi lain. Tutup aplikasi tersebut lalu coba lagi.';
            } else if (!window.isSecureContext) {
                message = 'Akses kamera memerlukan HTTPS atau localhost. Buka website melalui http://127.0.0.1 atau HTTPS.';
            }
            alert(message);
        }
    }

    // Menghentikan kamera
    function stopCamera() {
        if (cameraStream) {
            cameraStream.getTracks().forEach(track => track.stop());
            cameraStream = null;
        }

        video.srcObject = null;
        video.style.display = 'none';
    }

    // Tombol buka kamera
    openCamera.addEventListener('click', startCamera);

    // Mengambil foto
    capturePhoto.addEventListener('click', function () {

        if (!video.videoWidth || !video.videoHeight) {
            alert('Kamera belum siap. Coba lagi.');
            return;
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        const context = canvas.getContext('2d');

        context.drawImage(
            video,
            0,
            0,
            canvas.width,
            canvas.height
        );

        canvas.toBlob(function (blob) {

            if (!blob) {
                alert('Gagal mengambil foto. Silakan coba lagi.');
                return;
            }

            if (blob.size > 10 * 1024 * 1024) {
                alert('Ukuran foto lebih dari 10 MB. Silakan ambil foto ulang.');
                return;
            }

            const photoFile = new File(
                [blob],
                'foto-wajah.jpg',
                { type: 'image/jpeg' }
            );

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(photoFile);

            photoInput.files = dataTransfer.files;

            preview.src = URL.createObjectURL(blob);
            preview.style.display = 'block';

            stopCamera();

            capturePhoto.style.display = 'none';
            retakePhoto.style.display = 'inline-block';

        }, 'image/jpeg', 0.85);

    });

    // Mengambil ulang foto
    retakePhoto.addEventListener('click', function () {
        photoInput.value = '';
        preview.style.display = 'none';
        startCamera();
    });

    // Jika pengunjung meninggalkan halaman, kamera dihentikan
    window.addEventListener('beforeunload', stopCamera);

});
</script>


@endif

@endsection
