@extends('layouts.app')

@section('title', 'Deteksi')

@section('content')
    <div class="home">
        <!-- HERO SECTION -->
        <section class="hero">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Deteksi Dini Diabetes Mellitus</h1>
                    <p>Sistem ini membantu Anda mendeteksi risiko diabetes mellitus secara dini melalui analisis faktor
                        risiko.</p>
                    <div class="hero-buttons">
                        <a href="{{ route('data-pribadi') }}" class="btn-primary">Mulai Deteksi</a>
                        <a href="#" class="btn-outline">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="{{ asset('img/desain-interface-sistem-deteksi-dini-diabetes-mellitus-1.png') }}"
                        alt="Tes Gula Darah">
                </div>
            </div>
        </section>

        <form action="{{ route('deteksi.store') }}" method="POST">
            @csrf
            {{-- Step 1 --}}
            <section class="detail-pribadi" id="step-1">
                <div class="detail-header">
                    <span>Progres</span>
                    <span class="progress-count" id="progress-text">1/3</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" id="progress-fill" style="width: 33%;"></div>
                </div>

                <h2 class="form-title">Detail Pribadi</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama">
                    </div>

                    <div class="form-group">
                        <label for="usia" class="font-weight-bold fw-bold">Usia</label>
                        <input type="number" name="usia" id="usia" class="form-control"
                            placeholder="Masukkan usia (tahun)" required>

                        <!-- Hasil kategori usia (hanya tampilan, tidak masuk database) -->
                        <div id="kategori-box" class="kategori-wrapper mt-2" style="display: none;">
                            <small id="kategori-usia" class="form-text"></small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="fw-bold">Jenis Kelamin</label>
                        <select name="jenis_kelamin">
                            <option value="">Pilih</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="fw-bold">Nomor Telepon</label>
                        <input type="tel" name="telepon">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-primary-next" id="next-btn-1">Selanjutnya</button>
                </div>
            </section>

            {{-- Step 2 --}}
            <section class="detail-pribadi" id="step-2" style="display:none;">
                <div class="detail-header">
                    <span>Progres</span>
                    <span class="progress-count" id="progress-text-2">2/3</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 66%;"></div>
                </div>

                <h2 class="form-title">Pengukuran Fisik</h2>
                <div class="form-grid">
                    <!-- Aktivitas -->
                    <div class="form-group d-flex">
                        <label class="fw-bold">Aktivitas</label>
                        <select name="aktivitas" class="form-control" required>
                            <option value="">-- Pilih Aktivitas --</option>
                            <option value="cukup">Cukup</option>
                            <option value="kurang">Kurang</option>
                        </select>
                    </div>

                    <!-- Tekanan Darah -->
                    <div class="form-group tekanan-darah-group">
                        <label class="fw-bold">Tekanan Darah (mmHg)</label>
                        <input type="text" name="tekanan_darah" id="tekanan_darah" placeholder="contoh: 120/80"
                            class="form-control">

                        <!-- Kategori Tekanan Darah -->
                        <div id="tekanan-kategori-box" class="mt-2" style="display:none;">
                            <small id="tekanan-kategori" class="badge"></small>
                        </div>
                    </div>

                    <!-- Tinggi, Berat, IMT -->
                    <div class="form-group-row d-flex gap-3 ">
                        <div class="form-group flex-fill" style="min-width: 200px; max-width: 160px;">
                            <label class="fw-bold">Tinggi Badan (cm)</label>
                            <input type="number" step="0.1" name="tinggi_badan" id="tinggi_badan"
                                placeholder="contoh: 170" class="form-control">
                        </div>
                        <div class="form-group flex-fill" style="min-width: 220px; max-width: 160px;">
                            <label class="fw-bold">Berat Badan (kg)</label>
                            <input type="number" step="0.1" name="berat_badan" id="berat_badan"
                                placeholder="contoh: 65" class="form-control">
                        </div>
                        <div class="form-group flex-fill" style="min-width: 220px; max-width: 250px;">
                            <label class="fw-bold">Index Massa Tubuh</label>
                            <div class="d-flex align-items-center gap-2">
                                <!-- Input IMT -->
                                <input type="number" step="0.01" name="imt" id="imt" class="form-control"
                                    readonly>

                                <!-- Kategori IMT di sebelah kanan -->
                                <div id="imt-kategori-box" style="display:none;">
                                    <small id="imt-kategori"
                                        style="padding:6px 12px; font-size:14px; font-weight:bold; border-radius:6px; display:inline-block;">
                                    </small>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>


                <div class="form-actions" style="justify-content: space-between;">
                    <button type="button" class="btn-secondary" id="prev-btn-2">Sebelumnya</button>
                    <button type="button" class="btn-primary-next" id="next-btn-2">Selanjutnya</button>
                </div>
            </section>

            {{-- Step 3 --}}
            <section class="detail-pribadi" id="step-3" style="display:none;">
                <div class="detail-header">
                    <span>Progres</span>
                    <span class="progress-count">3/3</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 100%;"></div>
                </div>

                <h2 class="form-title">Riwayat Kesehatan</h2>

                <div class="form-grid">
                    <!-- Pertanyaan 1 -->
                    <div class="form-group">
                        <label class="fw-bold mb-2">
                            Apakah Anda pernah didiagnosis memiliki tekanan darah tinggi (Hipertensi)?
                        </label>
                        <div class="radio-group d-flex gap-4">
                            <label><input type="radio" name="hipertensi" value="Ya"> Ya</label>
                            <label><input type="radio" name="hipertensi" value="Tidak"> Tidak</label>
                        </div>
                    </div>

                    <!-- Hasil Laboratorium -->
                    <div class="form-group">
                        <label class="fw-bold mb-2">Gula Darah</label>
                        <div class="d-flex flex-column gap-2">
                            <input type="number" name="gula_darah" class="form-control"
                                placeholder="Masukkan hasil (mg/dL)" min="0">
                            <small class="form-text text-muted">
                                Nilai normal biasanya <strong>70–140 mg/dL</strong>.
                                Konsultasikan ke dokter jika hasil jauh di luar rentang normal.
                            </small>
                        </div>
                    </div>

                    <!-- Pertanyaan 2 -->
                    <div class="form-group">
                        <label class="fw-bold mb-2">
                            Apakah Anda pernah didiagnosis memiliki penyakit jantung (Kardiovaskular)?
                        </label>
                        <div class="radio-group d-flex gap-4">
                            <label><input type="radio" name="kardiovaskular" value="Ya"> Ya</label>
                            <label><input type="radio" name="kardiovaskular" value="Tidak"> Tidak</label>
                        </div>
                    </div>
                </div>

                <!-- Tombol Navigasi -->
                <div class="form-actions d-flex justify-content-between mt-4">
                    <button type="button" class="btn-secondary" id="prev-btn-3">Sebelumnya</button>
                    <button type="submit" class="btn-primary-next">Lihat Hasil</button>
                </div>
            </section>



            <!-- INFO CARDS -->
            <section class="cards-container">
                <div class="box">
                    <div class="overlap-group">
                        <div class="rectangle-wrapper">
                            <div class="rectangle"></div>
                        </div>
                        <div class="text-wrapper">Apa itu Diabetes?</div>
                        <p class="description">
                            Diabetes mellitus adalah kondisi kronis yang ditandai dengan kadar gula darah tinggi karena
                            tubuh
                            tidak dapat memproduksi atau menggunakan insulin dengan baik.
                        </p>
                        <div class="learn-link">
                            Pelajari lebih lanjut
                            <img class="vector" src="{{ asset('img/row.png') }}" alt="arrow" />
                        </div>
                    </div>
                </div>

                <div class="box">
                    <div class="overlap-group">
                        <div class="rectangle-wrapper">
                            <div class="rectangle"></div>
                        </div>
                        <div class="text-wrapper">Faktor Risiko</div>
                        <ul class="description">
                            <li>Kelebihan berat badan</li>
                            <li>Tensi darah tinggi</li>
                            <li>Kadar gula darah tinggi</li>
                        </ul>
                        <div class="learn-link">
                            Pelajari lebih lanjut
                            <img class="vector" src="{{ asset('img/row.png') }}" alt="arrow" />
                        </div>
                    </div>
                </div>

                <div class="box">
                    <div class="overlap-group">
                        <div class="rectangle-wrapper">
                            <div class="rectangle"></div>
                        </div>
                        <div class="text-wrapper">Pencegahan</div>
                        <ul class="description">
                            <li>Pola makan sehat</li>
                            <li>Olahraga secara teratur</li>
                            <li>Pemeriksaan rutin</li>
                        </ul>
                        <div class="learn-link">
                            Pelajari lebih lanjut
                            <img class="vector" src="{{ asset('img/row.png') }}" alt="arrow" />
                        </div>
                    </div>
                </div>
            </section>
    </div>


    <script>
        document.getElementById('usia').addEventListener('input', function() {
            let usia = parseInt(this.value);
            let kategori = '';
            let warna = 'bg-secondary text-white'; // default warna

            if (isNaN(usia) || usia <= 0) {
                document.getElementById('kategori-box').style.display = 'none';
                return;
            } else if (usia < 18) {
                kategori = 'Anak-anak / Remaja';
                warna = 'bg-info text-dark';
            } else if (usia >= 18 && usia <= 40) {
                kategori = 'Dewasa Awal';
                warna = 'bg-success text-white';
            } else if (usia >= 41 && usia <= 59) {
                kategori = 'Dewasa Akhir';
                warna = 'bg-primary text-white';
            } else if (usia >= 60 && usia <= 74) {
                kategori = 'Lansia Awal';
                warna = 'bg-warning text-dark';
            } else if (usia >= 75 && usia <= 90) {
                kategori = 'Lansia Akhir';
                warna = 'bg-danger text-white';
            } else if (usia > 90) {
                kategori = 'Manula';
                warna = 'bg-dark text-white';
            }

            let kategoriBox = document.getElementById('kategori-box');
            let kategoriUsia = document.getElementById('kategori-usia');

            kategoriBox.style.display = 'block';
            kategoriUsia.textContent = kategori;
            kategoriUsia.className = `form-text ${warna}`;
        });

        document.getElementById('tekanan_darah').addEventListener('input', function() {
            let value = this.value.trim();
            let kategoriBox = document.getElementById('tekanan-kategori-box');
            let kategoriLabel = document.getElementById('tekanan-kategori');

            if (!value.includes("/")) {
                kategoriBox.style.display = "none";
                return;
            }

            let parts = value.split("/");
            let sistolik = parseInt(parts[0]);
            let diastolik = parseInt(parts[1]);

            if (isNaN(sistolik) || isNaN(diastolik)) {
                kategoriBox.style.display = "none";
                return;
            }

            let kategori = "";
            let warna = "bg-secondary text-white";

            // Kategori sederhana
            if (sistolik < 120 && diastolik < 80) {
                kategori = "Normal";
                warna = "bg-success text-white";
            } else if ((sistolik >= 120 && sistolik <= 139) || (diastolik >= 85 && diastolik <= 89)) {
                kategori = "Pra-Hipertensi";
                warna = "bg-info text-dark";
            } else if ((sistolik >= 140 && sistolik <= 159) || (diastolik >= 90 && diastolik <= 99)) {
                kategori = "Hipertensi Tingkat 1";
                warna = "bg-warning text-dark";
            } else if (sistolik >= 160 || diastolik >= 100) {
                kategori = "Hipertensi Tingkat 2";
                warna = "bg-danger text-white";
            }

            kategoriBox.style.display = "block";
            kategoriLabel.textContent = kategori;
            kategoriLabel.className = `badge ${warna}`;
        });

        function updateIMT() {
            let tb = parseFloat(document.getElementById('tinggi_badan').value);
            let bb = parseFloat(document.getElementById('berat_badan').value);
            let imtInput = document.getElementById('imt');
            let kategoriBox = document.getElementById('imt-kategori-box');
            let kategoriLabel = document.getElementById('imt-kategori');

            if (!isNaN(tb) && !isNaN(bb) && tb > 0) {
                let tinggiMeter = tb / 100;
                let imt = bb / (tinggiMeter * tinggiMeter);
                imtInput.value = imt.toFixed(2);

                let kategori = "";
                let warna = "bg-secondary text-white";

                if (imt < 18.5) {
                    kategori = "Kurus";
                    warna = "bg-info text-dark";
                } else if (imt >= 18.5 && imt <= 25.0) {
                    kategori = "Normal";
                    warna = "bg-success text-white";
                } else if (imt > 25.0) {
                    kategori = "Gemuk";
                    warna = "bg-warning text-dark";
                }

                kategoriBox.style.display = "block";
                kategoriLabel.textContent = kategori;
                kategoriLabel.className = `badge ${warna}`;
            } else {
                imtInput.value = "";
                kategoriBox.style.display = "none";
            }
        }

        // jalankan ketika TB atau BB diubah
        document.getElementById('tinggi_badan').addEventListener('input', updateIMT);
        document.getElementById('berat_badan').addEventListener('input', updateIMT);




        document.addEventListener("DOMContentLoaded", function() {
            const tinggiInput = document.getElementById("tinggi_badan");
            const beratInput = document.getElementById("berat_badan");
            const imtInput = document.getElementById("imt");

            function hitungIMT() {
                let tinggi = parseFloat(tinggiInput.value);
                let berat = parseFloat(beratInput.value);

                if (!isNaN(tinggi) && !isNaN(berat) && tinggi > 0) {
                    let tinggiMeter = tinggi / 100;
                    let imt = berat / (tinggiMeter * tinggiMeter);
                    imtInput.value = imt.toFixed(2);
                } else {
                    imtInput.value = "";
                }
            }

            tinggiInput.addEventListener("input", hitungIMT);
            beratInput.addEventListener("input", hitungIMT);
        });
    </script>
@endsection
