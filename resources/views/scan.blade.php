
@extends('layouts.app')

@section('title', 'Scan Sampah - EcoScan AI')

@section('header')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 inline-flex items-center gap-2 rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                <span class="h-2 w-2 animate-pulse rounded-full bg-green-500"></span>
                EcoScan AI
            </div>

            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                Kenali Sampahmu dengan
                <span class="text-emerald-300">AI</span>
            </h1>

            <p class="mt-2 max-w-2xl text-sm text-green-50 sm:text-base">
                Masukkan satu benda ke tengah kotak hijau untuk memindai otomatis.
            </p>
        </div>
    </div>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-3">

    {{-- AREA SCAN --}}
    <section
        id="scanPanel"
        data-store-url="{{ route('scan.store') }}"
        class="relative overflow-hidden rounded-3xl border border-green-100 bg-white p-5 shadow-sm sm:p-7 lg:col-span-2"
    >
        @csrf

        {{-- Dekorasi --}}
        <div class="pointer-events-none absolute -right-20 -top-20 h-48 w-48 rounded-full bg-green-100 opacity-60 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-20 -left-20 h-48 w-48 rounded-full bg-emerald-100 opacity-50 blur-3xl"></div>

        {{-- Error Laravel --}}
        @if ($errors->any())
            <div class="relative mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold">⚠️ Terjadi kesalahan</p>
                <p class="mt-1">{{ $errors->first() }}</p>
            </div>
        @endif

        {{-- Judul --}}
        <div class="relative mb-6 text-center">
            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-green-100 text-2xl">
                ♻️
            </div>

            <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">
                Scan Sampah dengan Kamera
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Pastikan seluruh benda terlihat di dalam kotak hijau.
            </p>
        </div>

        <div class="relative">
            <div class="mb-3 flex items-center justify-between gap-3 rounded-xl border border-green-100 bg-green-50 p-3">
                <p id="cameraStatus" class="text-sm font-medium text-green-800" aria-live="polite">
                    Menyiapkan pratinjau kamera...
                </p>
                <div class="flex shrink-0 gap-2">
                    <button type="button" id="btnRetryCamera" class="hidden rounded-lg bg-green-700 px-3 py-2 text-xs font-semibold text-white">Coba lagi</button>
                    <button type="button" id="btnStopCamera" class="rounded-lg border border-green-200 bg-white px-3 py-2 text-xs font-semibold text-green-800">Matikan kamera</button>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-2xl bg-black shadow-lg">
                <video
                    id="video"
                    autoplay
                    playsinline
                    muted
                    class="mx-auto max-h-[60vh] w-full object-contain"
                ></video>
                <div id="scanTarget" aria-hidden="true" hidden
                    style="position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);pointer-events:none;border:3px solid #4ade80;box-shadow:0 0 0 100vmax rgba(0,0,0,.42)"></div>
            </div>

        </div>

        <canvas id="canvas" class="hidden"></canvas>

        <p class="relative mt-3 text-center text-xs text-gray-400">
            Kosongkan kotak saat kamera mulai, lalu tunjukkan sampah di tengah.
        </p>
    </section>

    {{-- SIDEBAR TIPS --}}
    <aside class="h-fit space-y-4">

        {{-- Tips --}}
        <div class="rounded-3xl border border-green-100 bg-gradient-to-br from-green-50 to-emerald-50 p-6">

            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-600 text-xl text-white shadow-sm">
                    💡
                </div>

                <div>
                    <p class="font-bold text-green-900">
                        Tips Scanning
                    </p>

                    <p class="text-xs text-green-700">
                        Agar hasil AI lebih akurat
                    </p>
                </div>
            </div>

            <div class="space-y-4">

                <div class="flex gap-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-sm shadow-sm">
                        ☀️
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-green-900">
                            Pencahayaan cukup
                        </p>

                        <p class="mt-0.5 text-xs leading-relaxed text-green-700">
                            Hindari foto yang terlalu gelap atau terlalu terang.
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-sm shadow-sm">
                        🗑️
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-green-900">
                            Satu jenis sampah
                        </p>

                        <p class="mt-0.5 text-xs leading-relaxed text-green-700">
                            Sebaiknya hanya satu objek sampah dalam satu foto.
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-sm shadow-sm">
                        🔎
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-green-900">
                            Objek terlihat jelas
                        </p>

                        <p class="mt-0.5 text-xs leading-relaxed text-green-700">
                            Dekatkan kamera dan pastikan objek tidak tertutup.
                        </p>
                    </div>
                </div>

            </div>
        </div>

        {{-- INFO AI --}}
        <div class="rounded-3xl border border-gray-100 bg-white p-6 shadow-sm">

            <div class="mb-3 flex items-center gap-2">
                <span class="text-lg">🤖</span>

                <p class="font-bold text-gray-900">
                    Cara Kerja AI
                </p>
            </div>

            <div class="space-y-3 text-xs text-gray-500">

                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-green-100 font-bold text-green-700">
                        1
                    </span>

                    <span>Posisikan benda di tengah kotak hijau</span>
                </div>

                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-green-100 font-bold text-green-700">
                        2
                    </span>

                    <span>AI memeriksa objek di tengah secara otomatis</span>
                </div>

                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-green-100 font-bold text-green-700">
                        3
                    </span>

                    <span>Hasil disimpan hanya jika ada deteksi</span>
                </div>

            </div>
        </div>
    </aside>
</div>

<dialog
    id="scanResult"
    aria-labelledby="scanResultTitle"
    aria-describedby="scanResultDescription"
    class="m-auto max-h-[90vh] w-11/12 max-w-3xl overflow-y-auto rounded-3xl border border-green-100 bg-white p-0 shadow-2xl backdrop:bg-black/60"
>
    <header class="flex items-center gap-4 bg-gradient-to-r from-green-800 to-emerald-600 px-5 py-5 text-white sm:px-7">
        <span id="resultIcon" aria-hidden="true" class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white/20 text-xl">✓</span>
        <div>
            <h2 id="scanResultTitle" class="text-2xl font-bold">Hasil Scan</h2>
            <p id="scanResultDescription" class="mt-1 text-sm text-green-50">Hasil pemindaian berhasil disimpan.</p>
        </div>
    </header>

    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">
        <figure class="min-w-0">
            <figcaption class="mb-2 text-sm font-semibold text-gray-900">Foto hasil scan</figcaption>
            <div class="overflow-hidden rounded-2xl border border-green-100 bg-gray-900">
                <img id="scanResultPhoto" alt="Foto sampah yang dianalisis YOLO" class="h-44 w-full object-contain sm:h-64">
            </div>
        </figure>

        <section>
            <h3 class="mb-2 text-sm font-semibold text-gray-900">Tingkat keyakinan YOLO</h3>
            <ul class="space-y-2">
                @foreach ([
                    'Organik' => ['🌿', 'bg-emerald-50 text-emerald-900', 'bg-emerald-600'],
                    'Anorganik' => ['♻️', 'bg-sky-50 text-sky-900', 'bg-sky-600'],
                    'Residu' => ['🗑️', 'bg-amber-50 text-amber-900', 'bg-amber-600'],
                    'B3' => ['⚠️', 'bg-rose-50 text-rose-900', 'bg-rose-600'],
                ] as $category => [$icon, $cardClass, $barClass])
                    <li data-category="{{ $category }}" class="rounded-xl px-3 py-2 {{ $cardClass }}">
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="flex items-center gap-2 font-semibold">
                                <span aria-hidden="true">{{ $icon }}</span>
                                {{ $category }}
                            </span>
                            <span data-score class="text-right tabular-nums"></span>
                        </div>
                        <div aria-hidden="true" class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-black/10">
                            <div data-score-bar class="h-full rounded-full {{ $barClass }}"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <form method="dialog" class="flex justify-end border-t border-green-100 px-5 py-4 sm:px-7">
        <button autofocus class="w-full rounded-xl bg-green-700 px-6 py-3 text-sm font-semibold text-white hover:bg-green-800 sm:w-auto">
            Tutup Hasil
        </button>
    </form>
</dialog>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const scanPanel = document.getElementById('scanPanel');
    const scanResult = document.getElementById('scanResult');
    const scanResultPhoto = document.getElementById('scanResultPhoto');
    const categoryResults = scanResult.querySelectorAll('[data-category]');
    const formatPercentage = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 });
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const btnRetryCamera = document.getElementById('btnRetryCamera');
    const btnStopCamera = document.getElementById('btnStopCamera');
    const cameraStatus = document.getElementById('cameraStatus');

    let stream = null;
    let monitor;
    const scanTarget = document.getElementById('scanTarget');
    const centerRatio = 0.84;

    function updateTarget() {
        if (!video.videoWidth || !video.videoHeight || !stream) return;
        // object-contain can leave bars on either side of the preview.
        const scale = Math.min(video.clientWidth / video.videoWidth, video.clientHeight / video.videoHeight);
        const size = Math.min(video.videoWidth, video.videoHeight) * centerRatio * scale;
        scanTarget.style.width = scanTarget.style.height = size + 'px';
        scanTarget.hidden = false;
    }

    new ResizeObserver(updateTarget).observe(video);
    video.addEventListener('resize', updateTarget);

    function drawCenter(limit) {
        const side = Math.min(video.videoWidth, video.videoHeight) * centerRatio;
        const size = Math.min(limit, Math.round(side));
        if (canvas.width !== size || canvas.height !== size) {
            canvas.width = canvas.height = size;
        }
        const context = canvas.getContext('2d', { willReadFrequently: true });
        context.drawImage(video, (video.videoWidth - side) / 2, (video.videoHeight - side) / 2,
            side, side, 0, 0, size, size);
        return context;
    }
    let isScanning = false;
    let isCameraPaused = false;

    function setCameraStatus(message, isError = false) {
        cameraStatus.textContent = message;
        cameraStatus.classList.toggle('text-red-700', isError);
        cameraStatus.classList.toggle('text-green-800', !isError);
    }

    function stopCamera(message = 'Kamera mati. Tekan “Nyalakan kamera” untuk melanjutkan.') {
        scanTarget.hidden = true;
        clearInterval(monitor);

        if (stream) {
            stream.getTracks().forEach(function (track) {
                track.stop();
            });

            stream = null;
        }

        video.srcObject = null;
        isCameraPaused = true;
        btnStopCamera.textContent = 'Nyalakan kamera';
        btnRetryCamera.classList.add('hidden');
        setCameraStatus(message);
    }


async function startCamera() {
    btnRetryCamera.classList.add('hidden');
    btnStopCamera.textContent = 'Matikan kamera';
    setCameraStatus('Mencari kamera DroidCam...');

    if (!navigator.mediaDevices?.getUserMedia) {
        isCameraPaused = true;
        btnRetryCamera.classList.remove('hidden');
        btnStopCamera.textContent = 'Nyalakan kamera';
        setCameraStatus('Browser tidak mendukung akses kamera. Gunakan HTTPS.', true);
        return;
    }

    try {
        // 1. Minta izin kamera terlebih dahulu
        const initialStream = await navigator.mediaDevices.getUserMedia({
            video: { width: { ideal: 640 }, height: { ideal: 480 } },
            audio: false
        });

        // 2. Cari seluruh perangkat kamera
        const devices = await navigator.mediaDevices.enumerateDevices();

        const cameras = devices.filter(
            device => device.kind === 'videoinput'
        );

        console.table(cameras.map(camera => ({
            label: camera.label,
            deviceId: camera.deviceId
        })));

        // 3. Cari kamera DroidCam
        const droidCam = cameras.find(camera =>
            camera.label.toLowerCase().includes('droidcam')
        );

        if (droidCam) {
            const currentTrack = initialStream.getVideoTracks()[0];
            const currentDeviceId = currentTrack?.getSettings().deviceId;

            // 4. Pastikan menggunakan DroidCam, bukan kamera lain
            if (currentDeviceId !== droidCam.deviceId) {
                initialStream.getTracks().forEach(track => track.stop());

                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        deviceId: {
                            exact: droidCam.deviceId
                        },
                        width: { ideal: 1280 },
                        height: { ideal: 720 }
                    },
                    audio: false
                });
            } else {
                stream = initialStream;
            }

            console.log('Kamera terpilih:', droidCam.label);

        } else {
            // Jika DroidCam tidak ditemukan, gunakan kamera default
            stream = initialStream;

            console.warn(
                'DroidCam tidak ditemukan. Menggunakan kamera default.',
                cameras
            );
        }

        // 5. Tampilkan video
        video.srcObject = stream;
        video.muted = true;
        video.autoplay = true;
        video.playsInline = true;

        await video.play();

        if (!video.videoWidth || !video.videoHeight) {
            await new Promise((resolve, reject) => {
                video.addEventListener('loadedmetadata', resolve, {
                    once: true
                });

                video.addEventListener('error', reject, {
                    once: true
                });
            });
        }

        console.log('Resolusi kamera:', video.videoWidth, video.videoHeight);

        isCameraPaused = false;
        updateTarget();
        startMonitoring();

    } catch (error) {
        console.error('Camera Error:', error);

        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }

        video.srcObject = null;
        isCameraPaused = true;

        btnRetryCamera.classList.remove('hidden');
        btnStopCamera.textContent = 'Nyalakan kamera';

        setCameraStatus(
            `Kamera gagal dibuka: ${error.name} - ${error.message}`,
            true
        );
    }
}


    function startMonitoring() {
        clearInterval(monitor);
        let background, attempts = 0, next = 0;
        const ready = 'Siap. Masukkan sampah ke tengah kotak hijau.';
        setCameraStatus('Kosongkan kotak sebentar…');
        monitor = setInterval(async () => {
            if (!stream || isCameraPaused || isScanning || scanResult.open || video.readyState < 2) return;
            const pixels = drawCenter(48).getImageData(0, 0, 48, 48).data;
            // Some webcams return black frames while auto-exposure starts.
            let brightest = 0;
            for (let i = 0; i < pixels.length; i += 4) {
                brightest = Math.max(brightest, pixels[i], pixels[i+1], pixels[i+2]);
            }
            if (brightest < 24) {
                background = null;
                attempts = next = 0;
                setCameraStatus('Kamera terlalu gelap. Periksa lensa dan pencahayaan.');
                return;
            }
            if (!background) {
                background = pixels;
                setCameraStatus(ready);
                return;
            }

            const scene = measureScene(pixels, background);
            if (scene.center < 0.05) {
                if (attempts) setCameraStatus(ready);
                attempts = next = 0;
                return;
            }
            // A global camera adjustment or camera shake should not trigger a scan.
            if (scene.center < 0.12 || scene.center < scene.border + 0.08) return;
            const now = performance.now();
            if (now < next) return;
            if (attempts >= 3) return;
            const outcome = await scanObject(++attempts);
            if (outcome === 'failed') attempts = 3;
            // Leave the response visible even on slow devices.
            next = performance.now() + 1200;
        }, 80);
    }

    function measureScene(pixels, reference) {
        // Estimate white balance and exposure shifts from the outer four pixels.
        const offsets = [[], [], []];
        for (let y = 0; y < 48; y += 2) {
            for (let x = 0; x < 48; x += 2) {
                if (x >= 4 && x < 44 && y >= 4 && y < 44) continue;
                const i = (y * 48 + x) * 4;
                for (let c = 0; c < 3; c++) offsets[c].push(pixels[i+c] - reference[i+c]);
            }
        }
        const shift = offsets.map(values => values.sort((a, b) => a - b)[values.length >> 1]);
        let center = 0, border = 0;
        for (let y = 0; y < 48; y++) {
            for (let x = 0; x < 48; x++) {
                const middle = x >= 12 && x < 36 && y >= 12 && y < 36;
                if (!middle && x >= 4 && x < 44 && y >= 4 && y < 44) continue;
                const i = (y * 48 + x) * 4;
                let diff = 0;
                for (let c = 0; c < 3; c++) {
                    diff += Math.abs(pixels[i+c] - reference[i+c] - shift[c]);
                }
                if (diff <= 72) continue;
                if (middle) center++;
                else border++;
            }
        }
        return { center: center / 576, border: border / 704 };
    }


    async function scanObject(attempt) {
        const activeStream = stream;
        if (!activeStream || isCameraPaused || isScanning || scanResult.open || !video.videoWidth) return;

        isScanning = true;

        setCameraStatus(`Menganalisis foto (${attempt}/3)…`);
        const waiting = setTimeout(() => {
            if (stream === activeStream) setCameraStatus('Menunggu respons server. Periksa terminal Laravel dan YOLO jika ini berulang.');
        }, 3500);
        try {
            const result = await scanFrame(activeStream);
            if (!result || stream !== activeStream) return;
            const { data, file } = result;
            if (data.code === 'no_detection') {
                const hint = data.message || 'Coba ubah sudut benda.';
                setCameraStatus(attempt === 3 ? hint + ' Keluarkan benda lalu masukkan lagi.' : hint);
                return;
            }

            for (const row of categoryResults) {
                const category = data.categories?.find(item => item.name === row.dataset.category);
                const confidence = category?.confidence ?? 0;
                row.querySelector('[data-score]').textContent = confidence > 0
                    ? `${formatPercentage.format(confidence)}%` : 'Tidak terdeteksi';
                row.querySelector('[data-score-bar]').style.width = `${confidence}%`;
            }
            scanResultPhoto.src = data.annotated_image || URL.createObjectURL(file);
            stopCamera('Scan berhasil disimpan. Tekan “Nyalakan kamera” untuk scan berikutnya.');
            scanResult.showModal();
        } catch (error) {
            if (stream === activeStream) {
                const message = error.name === 'TimeoutError' ? 'Server belum merespons dalam 20 detik. Periksa riwayat sebelum mencoba lagi.' : error.message;
                setCameraStatus(`Scan gagal: ${message} Keluarkan benda untuk memulai lagi.`, true);
            }
            return 'failed';
        } finally {
            clearTimeout(waiting);
            isScanning = false;
        }
    }

    async function scanFrame(activeStream) {
        drawCenter(768);
        const blob = await new Promise(function (resolve) {
            canvas.toBlob(resolve, 'image/jpeg', 0.92);
        });

        if (stream !== activeStream) return null;
        if (!blob) {
            throw new Error('Foto gagal diambil.');
        }

        const file = new File([blob], 'scan.jpg', { type: 'image/jpeg' });
        const formData = new FormData();
        formData.append('image', file);
        formData.append('center_only', '1');

        const response = await fetch(scanPanel.dataset.storeUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': scanPanel.querySelector('input[name="_token"]').value,
                'Accept': 'application/json'
            },
            signal: AbortSignal.timeout(20000),
            body: formData
        });

        if (response.redirected || response.status === 401 || response.status === 419) {
            throw new Error('Sesi habis. Muat ulang halaman dan masuk kembali.');
        }
        const data = await response.json().catch(() => {
            throw new Error(`Respons Laravel tidak valid (HTTP ${response.status}).`);
        });
        if (!response.ok && !(response.status === 422 && data.code === 'no_detection')) {
            throw new Error(data.message || 'Foto gagal dianalisis atau disimpan.');
        }
        return { data, file };
    }

    btnStopCamera.addEventListener('click', function () {
        if (stream) {
            stopCamera();
            return;
        }

        startCamera();
    });

    btnRetryCamera.addEventListener('click', startCamera);

    scanResult.addEventListener('close', function () {
        if (scanResultPhoto.src.startsWith('blob:')) {
            URL.revokeObjectURL(scanResultPhoto.src);
        }
        scanResultPhoto.removeAttribute('src');
    });

    window.addEventListener('beforeunload', function () {

        if (stream) {
            stream.getTracks().forEach(function (track) {
                track.stop();
            });
        }
    });

    startCamera();

});
</script>
@endsection
