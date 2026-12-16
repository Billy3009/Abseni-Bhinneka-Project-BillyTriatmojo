@extends('siswa.layout')

@section('title', 'Scan Absensi')

@section('content')

<section class="hero">
    <h1>Scan Absensi 📷</h1>
    <p>
        Lakukan pemindaian QR Code untuk mencatat kehadiranmu.
        Pastikan kamu berada di sesi pembelajaran yang sedang berlangsung.
    </p>
</section>

<div class="card scan-card">
    <div class="scan-header">
        <div>
            <strong>Pemindai QR Code</strong>
            <p>Arahkan kamera ke QR Code yang ditampilkan guru.</p>
        </div>
        <span class="badge b-blue">ABSENSI</span>
    </div>

    <div class="scanner-area">
        <div class="scanner-icon">
            <i class="bi bi-qr-code-scan"></i>
        </div>

        <h3>Siap melakukan scan?</h3>
        <p>
            Area kamera akan ditampilkan di sini.
            Izinkan akses kamera untuk mulai memindai QR Code.
        </p>

        <div id="reader" style="width:100%; max-width:400px; margin:auto;"></div>

<div id="scan-status" class="alert alert-info mt-3">
    Kamera belum dimulai.
</div>

<button type="button" id="start-scan" class="btn btn-primary">
    <i class="bi bi-camera-video"></i>
    Aktifkan Kamera
</button>

<button type="button" id="stop-scan" class="btn btn-secondary" style="display:none;">
    Matikan Kamera
</button>
    </div>

    <div class="scan-info">
        <div class="info-icon">
            <i class="bi bi-info-circle"></i>
        </div>
        <div>
            <strong>Informasi pemindaian</strong>
            <p>
                Gunakan QR Code yang diberikan oleh guru.
                Setiap QR Code memiliki token absensi yang harus valid
                agar kehadiranmu dapat tercatat.
            </p>
        </div>
    </div>
</div>

<div class="scan-steps">
    <h2 class="judul">Cara melakukan absensi</h2>

    <div class="card">
        <div class="step-item">
            <span class="step-number">1</span>
            <div>
                <strong>Siapkan QR Code</strong>
                <p>Minta guru menampilkan QR Code sesi absensi.</p>
            </div>
        </div>

        <div class="step-item">
            <span class="step-number">2</span>
            <div>
                <strong>Arahkan kamera</strong>
                <p>Arahkan kamera ke QR Code hingga berhasil terbaca.</p>
            </div>
        </div>

        <div class="step-item">
            <span class="step-number">3</span>
            <div>
                <strong>Tunggu konfirmasi</strong>
                <p>Pastikan sistem berhasil mencatat kehadiranmu.</p>
            </div>
        </div>
    </div>
</div>

<div class="scan-footer">
    <a href="{{ route('siswa.dashboard') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Beranda
    </a>
</div>

<style>
    .scan-card {
        padding: 22px;
        margin-bottom: 24px;
    }

    .scan-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
    }

    .scan-header strong {
        font-size: 18px;
    }

    .scan-header p {
        color: #718096;
        font-size: 13px;
        margin-top: 5px;
    }

    .scanner-area {
        background: #f5f8ff;
        border: 1px dashed #b8ccf5;
        border-radius: 18px;
        padding: 30px 18px;
        text-align: center;
    }

    .scanner-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        border-radius: 16px;
        background: #e3edff;
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .scanner-area h3 {
        font-size: 18px;
        font-weight: 700;
        color: #243b63;
    }

    .scanner-area > p {
        max-width: 350px;
        margin: 8px auto 22px;
        color: #718096;
        font-size: 13px;
    }

    .scan-frame {
        width: 190px;
        height: 190px;
        margin: 0 auto 22px;
        border-radius: 18px;
        background: white;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #a4b4cc;
        font-size: 55px;
    }

    .corner {
        position: absolute;
        width: 28px;
        height: 28px;
        border-color: #0d6efd;
        border-style: solid;
    }

    .top-left {
        top: 0;
        left: 0;
        border-width: 4px 0 0 4px;
        border-radius: 8px 0 0 0;
    }

    .top-right {
        top: 0;
        right: 0;
        border-width: 4px 4px 0 0;
        border-radius: 0 8px 0 0;
    }

    .bottom-left {
        bottom: 0;
        left: 0;
        border-width: 0 0 4px 4px;
        border-radius: 0 0 0 8px;
    }

    .bottom-right {
        bottom: 0;
        right: 0;
        border-width: 0 4px 4px 0;
        border-radius: 0 0 8px 0;
    }

    .scan-info {
        display: flex;
        gap: 12px;
        padding: 16px;
        margin-top: 20px;
        border-radius: 14px;
        background: #edf5ff;
    }

    .info-icon {
        color: #0d6efd;
        font-size: 20px;
    }

    .scan-info strong {
        font-size: 14px;
        color: #24436d;
    }

    .scan-info p {
        margin: 5px 0 0;
        font-size: 13px;
        color: #64748b;
        line-height: 1.6;
    }

    .step-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 12px 0;
    }

    .step-item + .step-item {
        border-top: 1px solid #edf0f5;
    }

    .step-number {
        min-width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #e8f0ff;
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }

    .step-item strong {
        font-size: 14px;
    }

    .step-item p {
        margin: 4px 0 0;
        font-size: 13px;
        color: #718096;
    }

    .scan-footer {
        text-align: center;
        margin: 20px 0;
    }

    @media (max-width: 576px) {
        .scan-card {
            padding: 16px;
        }

        .scan-frame {
            width: 170px;
            height: 170px;
        }
    }
</style>


<script src="https://unpkg.com/html5-qrcode"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const scanner = new Html5Qrcode("reader");

    const startButton = document.getElementById('start-scan');
    const stopButton = document.getElementById('stop-scan');
    const status = document.getElementById('scan-status');

    let isScanning = false;
    let isProcessing = false;

    startButton.addEventListener('click', async function () {

        if (isScanning) return;

        try {
            status.textContent = 'Meminta izin kamera...';

            await scanner.start(
                { facingMode: "environment" },
                {
                    fps: 10,
                    qrbox: { width: 230, height: 230 }
                },

                async function (decodedText) {

                    if (isProcessing) return;

                    isProcessing = true;

                    status.textContent = 'QR Code berhasil terbaca. Memproses...';

                    try {
                        await scanner.stop();
                        isScanning = false;

                        let token = decodedText.trim();

                        // Jika QR berisi URL, ambil token dari URL.
                        if (token.startsWith('http://') ||
                            token.startsWith('https://')) {

                            const url = new URL(token);

                            const match = url.pathname.match(
                                /\/scan-absensi\/([^/]+)/
                            );

                            if (!match) {
                                throw new Error('Format QR Code tidak valid.');
                            }

                            token = decodeURIComponent(match[1]);
                        }

                        window.location.href =
                            "{{ url('/scan-absensi') }}/" +
                            encodeURIComponent(token);

                    } catch (error) {
                        isProcessing = false;
                        status.textContent = error.message;
                    }
                }
            );

            isScanning = true;

            startButton.style.display = 'none';
            stopButton.style.display = 'inline-block';

            status.textContent = 'Kamera aktif. Arahkan ke QR Code guru.';

        } catch (error) {
            status.textContent =
                'Kamera gagal dibuka: ' + error;
        }
    });

    stopButton.addEventListener('click', async function () {

        if (!isScanning) return;

        await scanner.stop();

        isScanning = false;
        isProcessing = false;

        startButton.style.display = 'inline-block';
        stopButton.style.display = 'none';

        status.textContent = 'Kamera berhasil dimatikan.';
    });

});
</script>

@endsection
```