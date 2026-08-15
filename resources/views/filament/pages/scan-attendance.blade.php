<x-filament-panels::page>
    <!-- Tempat Kamera Scanner -->
    <div class="flex justify-center">
        <div id="reader" style="width: 100%; max-width: 500px;" class="overflow-hidden rounded-lg shadow-md border border-gray-300 dark:border-gray-700"></div>
    </div>

    <!-- Script Pemindai & Suara Bip -->
    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
        // Fungsi Suara "Bip"
        function playBeepSound() {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();

                oscillator.type = 'sine';
                oscillator.frequency.setValueAtTime(800, audioCtx.currentTime);
                gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);

                oscillator.connect(gainNode);
                gainNode.connect(audioCtx.destination);

                oscillator.start();
                oscillator.stop(audioCtx.currentTime + 0.15);
            } catch (e) {
                console.log('Audio diblokir browser');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            let lastScanned = '';
            let isProcessing = false;

            function onScanSuccess(decodedText, decodedResult) {
                if (isProcessing || decodedText === lastScanned) return;

                isProcessing = true;
                lastScanned = decodedText;

                // Bunyikan Suara "Bip"
                playBeepSound();

                // Kirim ke Backend
                @this.call('processScan', decodedText).then(() => {
                    setTimeout(() => {
                        isProcessing = false;
                        lastScanned = '';
                    }, 3000);
                });
            }

            let html5QrcodeScanner = new Html5QrcodeScanner(
                "reader",
                { fps: 10, qrbox: { width: 250, height: 250 } },
                /* verbose= */ false
            );

            html5QrcodeScanner.render(onScanSuccess);
        });
    </script>
</x-filament-panels::page>