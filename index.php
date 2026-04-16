<?php
// [ BAGIAN 1: LOGIKA PHP ]
function hitungFPB($a, $b) {
    $a = abs($a);
    $b = abs($b);
    
    // LOGIKA INTI: Menggunakan sisa bagi (modulus) secara berulang.
    // Hasil sisa bagi menjadi pembagi baru sampai sisanya 0.
    while ($b != 0) {
        $sisa = $a % $b;
        $a = $b;
        $b = $sisa;
    }
    
    return $a;
}

// Inisialisasi variabel agar tidak error saat pertama kali dibuka
$hasil_fpb = null;
$angka1 = '';
$angka2 = '';
$langkah = [];
$is_relatif_prima = false;
$error = '';

/**
 * Memproses data saat tombol "Hitung FPB" diklik (Metode POST)
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Menangkap input dari form HTML
    $angka1 = trim($_POST['angka1'] ?? '');
    $angka2 = trim($_POST['angka2'] ?? '');
    
    // Validasi input: memastikan field tidak kosong dan berupa angka
    if ($angka1 === '' || $angka2 === '') {
        $error = 'Kedua angka harus diisi!';
    } elseif (!is_numeric($angka1) || !is_numeric($angka2)) {
        $error = 'Masukkan angka yang valid!';
    } elseif (intval($angka1) == 0 && intval($angka2) == 0) {
        $error = 'Kedua angka tidak boleh nol bersamaan!';
    } else {
        $a = intval($angka1);
        $b = intval($angka2);
        
        $temp_a = abs($a);
        $temp_b = abs($b);
        $step = 1;
        
        // LOGIKA EUCLIDEAN: Mencari FPB dengan pembagian berulang hingga sisa = 0.
        // Langkah ini disimpan agar bisa ditampilkan dalam tabel hasil.
        while ($temp_b != 0) {
            $quotient = intdiv($temp_a, $temp_b);
            $remainder = $temp_a % $temp_b;
            $langkah[] = [
                'step' => $step,
                'a' => $temp_a,
                'b' => $temp_b,
                'quotient' => $quotient,
                'remainder' => $remainder
            ];
            $temp_a = $temp_b;
            $temp_b = $remainder;
            $step++;
        }
        
        $hasil_fpb = hitungFPB($a, $b);
        
        // RELATIF PRIMA: Jika faktor persekutuan terbesarnya hanya 1.
        $is_relatif_prima = ($hasil_fpb == 1);
    }
}
?>

<!-- [ BAGIAN 2: STRUKTUR HTML ]-->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator FPB - Algoritma Euclidean</title>
    
    <!-- Link Font & CSS Eksternal -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

<!-- [ BAGIAN 3: JAVASCRIPT / FITUR INTERAKTIF ]-->
<script>
    // Fungsi untuk menambah/kurang nilai input secara manual (+) (-)
    function stepValue(id, change) {
        const input = document.getElementById(id);
        const currentVal = parseInt(input.value) || 0;
        input.value = currentVal + change;
    }

    // Mencegah munculnya pop-up konfirmasi saat halaman di-refresh
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }

    // EFEK INTERAKTIF: Menggerakkan cahaya di background sesuai posisi kursor.
    document.addEventListener('mousemove', (e) => {
        const glow = document.getElementById('cursor-glow');
        if (glow) {
            requestAnimationFrame(() => {
                glow.style.left = `${e.clientX}px`;
                glow.style.top = `${e.clientY}px`;
            });
        }
    });
</script>

</head>
<body>

    <!-- Dekosari Cahaya Latar (Glow Background) -->
    <div class="ambient-glow glow-1"></div>
    <div class="ambient-glow glow-2"></div>
    <div id="cursor-glow" class="cursor-glow"></div>

    <div class="page-wrapper">
        
        <!-- Header: Judul Aplikasi -->
        <div class="header">
            <div class="badge">
                <span class="badge-dot"></span>
                KRIPTOGRAFI
            </div>
            <h1>Kalkulator FPB</h1>
            <p>Menghitung Faktor Persekutuan Terbesar menggunakan <span>Algoritma Euclidean</span></p>
        </div>

        <!-- Wadah Utama (Card) -->
        <div class="card">
            <div class="card-inner">
                
                <!-- Form untuk Input Nilai A dan B -->
                <form method="POST" action="" id="fpb-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="angka1" class="form-label">Nilai A</label>
                            <div class="input-control">
                                <button type="button" class="btn-step step-down" onclick="stepValue('angka1', -1)">−</button>
                                <input type="number" id="angka1" name="angka1" placeholder="0" value="<?= htmlspecialchars($angka1) ?>" required class="form-input">
                                <button type="button" class="btn-step step-up" onclick="stepValue('angka1', 1)">+</button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="angka2" class="form-label">Nilai B</label>
                            <div class="input-control">
                                <button type="button" class="btn-step step-down" onclick="stepValue('angka2', -1)">−</button>
                                <input type="number" id="angka2" name="angka2" placeholder="0" value="<?= htmlspecialchars($angka2) ?>" required class="form-input">
                                <button type="button" class="btn-step step-up" onclick="stepValue('angka2', 1)">+</button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="btn-hitung" class="btn-submit">
                        Hitung FPB
                    </button>
                </form>

                <!-- Menampilkan pesan error jika ada -->
                <?php if ($error): ?>
                <div class="error-box">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p><?= htmlspecialchars($error) ?></p>
                </div>
                <?php endif; ?>

                <!-- Bagian Hasil Perhitungan (Muncul hanya jika proses berhasil) -->
                <?php if ($hasil_fpb !== null): ?>
                <div class="result-section">
                    
                    <div class="divider">
                        <div class="divider-line"></div>
                        <span class="divider-text">Hasil</span>
                        <div class="divider-line"></div>
                    </div>

                    <!-- Tampilan Nilai FPB Akhir -->
                    <div class="fpb-display">
                        <p class="fpb-label">FPB ( <?= htmlspecialchars($angka1) ?> , <?= htmlspecialchars($angka2) ?> )</p>
                        <p class="fpb-value"><?= $hasil_fpb ?></p>
                    </div>

                    <!-- Status Relatif Prima -->
                    <div class="status-badge-wrap">
                        <?php if ($is_relatif_prima): ?>
                        <div class="status-badge status-prima">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                            Kedua angka RELATIF PRIMA
                        </div>
                        <?php else: ?>
                        <div class="status-badge status-not-prima">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            TIDAK RELATIF PRIMA
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Tabel Langkah-langkah Algoritma Euclidean -->
                    <?php if (!empty($langkah)): ?>
                    <div class="steps-section">
                        <p class="steps-title">Langkah Euclidean</p>
                        <div class="steps-table-wrap">
                            <table class="steps-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>a</th>
                                        <th>b</th>
                                        <th>a mod b</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($langkah as $i => $step): ?>
                                    <tr style="animation-delay: <?= $i * 0.08 ?>s">
                                        <td><?= $step['step'] ?></td>
                                        <td class="col-a"><?= $step['a'] ?></td>
                                        <td class="col-b"><?= $step['b'] ?></td>
                                        <td class="col-r"><?= $step['remainder'] ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <tr class="row-final">
                                        <td colspan="4">
                                            Sisa = 0 → FPB ditemukan = <strong><?= $hasil_fpb ?></strong>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Bagian Bawah (Footer) -->
            <footer class="footer">
                <div class="footer-line"></div>
                <p class="footer-name">Mohammad Dimas Al Fateh</p>
                <p class="footer-subtitle">Tugas Praktikum 2</p>
                
                <!-- Link Media Sosial -->
                <div class="footer-socials">
                    <a href="https://github.com/xzdmasz" class="social-link" target="_blank" rel="noopener noreferrer">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/in/alpateeh" class="social-link" target="_blank" rel="noopener noreferrer">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="https://www.instagram.com/alpateeh_?igsh=MWd0Nmhmdmdnanoxbw==" class="social-link" target="_blank" rel="noopener noreferrer">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                </div>

                <p class="footer-copy">© 2026 Mohammad Dimas Alfateh. All rights reserved.</p>
            </footer>
        </div>
    </div>

</body>
</html>
