@extends('layouts.atasan')

@section('title', 'Formulir Pengajuan Cuti Baru')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fa-solid fa-file-signature"></i> Formulir Pengajuan Cuti Baru
        </h2>
    </div>
    <div class="card-body">
        <form action="{{ route('atasan.cuti.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                {{-- Validasi Error Messages --}}
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Jenis Cuti --}}
                <div class="form-group full-width">
                    <label for="jenis_cuti">Jenis Cuti yang Diambil</label>
                    <div class="input-group">
                        <span class="input-group-icon">
                            <i class="fa-solid fa-clipboard-list"></i>
                        </span>
                        <select id="jenis_cuti" name="jenis_cuti" class="form-control" required>
                            <option value="">Pilih Jenis Cuti</option>
                            <option value="tahunan">1. Cuti Tahunan</option>
                            <option value="besar">2. Cuti Besar</option>
                            <option value="sakit">3. Cuti Sakit</option>
                            <option value="melahirkan">4. Cuti Melahirkan</option>
                            <option value="alasan_penting">5. Cuti Karena Alasan Penting</option>
                            <option value="diluar_tanggungan_negara">6. Cuti Di Luar Tanggungan Negara</option>
                        </select>
                    </div>
                </div>
                {{-- Tanggal Mulai Cuti --}}
                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai Cuti</label>
                    <div class="input-group">
                        <span class="input-group-icon">
                            <i class="fa-solid fa-calendar-plus"></i>
                        </span>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control" required>
                    </div>
                </div>

                {{-- Tanggal Selesai Cuti --}}
                <div class="form-group">
                    <label for="tanggal_selesai">Tanggal Terakhir Cuti</label>
                    <div class="input-group">
                        <span class="input-group-icon">
                            <i class="fa-solid fa-calendar-minus"></i>
                        </span>
                        <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="form-control" required>
                    </div>
                </div>

                {{-- Lama Cuti --}}
                <div class="form-group full-width">
                    <label for="lama_cuti">Lama Cuti (Hari)</label>
                    <div class="input-group">
                        <span class="input-group-icon">
                            <i class="fa-solid fa-clock"></i>
                        </span>
                        <input type="number" id="lama_cuti" name="lama_cuti" class="form-control readonly"
                            placeholder="Otomatis terhitung" readonly>
                    </div>
                    <small class="form-text">
                        <i class="fa-solid fa-info-circle"></i> Otomatis terhitung dari tanggal mulai dan selesai.
                    </small>
                </div>

                {{-- Alamat Selama Cuti --}}
                <div class="form-group full-width">
                    <label for="alamat">Alamat Selama Menjalankan Cuti</label>
                    <div class="input-group">
                        <span class="input-group-icon textarea-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <textarea id="alamat" name="alamat" rows="3" class="form-control textarea-with-icon"
                            placeholder="Masukkan alamat lengkap" required></textarea>
                    </div>
                </div>

                {{-- Alasan Cuti --}}
                <div class="form-group full-width">
                    <label for="alasan">Alasan Cuti</label>
                    <div class="input-group">
                        <span class="input-group-icon textarea-icon">
                            <i class="fa-solid fa-comments"></i>
                        </span>
                        <textarea id="alasan" name="alasan" rows="4" class="form-control textarea-with-icon"
                            placeholder="Jelaskan alasan Anda mengajukan cuti" required></textarea>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('atasan.dashboard') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Card Styling */
.card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    border: none;
    overflow: hidden;
    max-width: 1000px;
    margin: 20px auto;
}

.card-header {
    background: white;
    color: #333;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #dee2e6;
}

.card-title {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-title i {
    color: #d32f2f;
}

.card-body {
    padding: 1.25rem;
}

/* Form Grid Layout */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 0;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #495057;
    font-size: 0.85rem;
}

/* Input Group & Icons */
.input-group {
    position: relative;
}

.input-group-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    z-index: 4;
    pointer-events: none;
}

.input-group .textarea-icon {
    top: 1rem;
    transform: translateY(0);
}

/* Form Control General Styling */
.form-control {
    display: block;
    width: 100%;
    padding: 0.6rem 0.8rem 0.6rem 45px;
    font-size: 0.85rem;
    font-weight: 400;
    line-height: 1.4;
    color: #495057;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: 6px;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    box-sizing: border-box;
    height: calc(1.4em + 1.2rem + 2px);
    /* Menyesuaikan tinggi otomatis */
}

.form-control:focus {
    color: #495057;
    background-color: #fff;
    border-color: #d32f2f;
    outline: 0;
    box-shadow: 0 0 0 0.15rem rgba(211, 47, 47, 0.2);
}

.form-control.readonly {
    background-color: #f8f9fa;
    cursor: not-allowed;
}

.textarea-with-icon {
    padding-top: 0.8rem;
    resize: vertical;
    min-height: 80px;
    height: auto;
}

/* Select Dropdown Styling */
select.form-control {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.75rem center;
    background-repeat: no-repeat;
    background-size: 1.2em 1.2em;
    padding-right: 2.5rem;
    cursor: pointer;
}

/* Date Input Styling */
input[type="date"].form-control {
    padding-right: 10px;
    cursor: pointer;
    position: relative;
}

input[type="date"]::-webkit-calendar-picker-indicator {
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

/* Form Text Helper */
.form-text {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 0.4rem;
    font-size: 0.75rem;
    color: #6c757d;
}

/* Form Actions & Buttons */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0.8rem;
    margin-top: 1.25rem;
    padding-top: 1.25rem;
    border-top: 1px solid #e9ecef;
}

.btn {
    padding: 0.6rem 1.5rem;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-primary {
    background: #d32f2f;
    color: white;
}

.btn-primary:hover {
    background: #b71c1c;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

/* Responsive */
@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
        gap: 0.8rem;
    }

    .card-body {
        padding: 1rem;
    }

    .form-actions {
        flex-direction: column-reverse;
        gap: 0.6rem;
    }

    .btn {
        width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');
    const lamaCuti = document.getElementById('lama_cuti');

    const today = new Date().toISOString().split('T')[0];
    tanggalMulai.setAttribute('min', today);

    // Fungsi untuk membuat seluruh area input tanggal bisa diklik untuk membuka kalender
    function makeInputClickable(input) {
        if (input.showPicker) {
            input.addEventListener('click', function(e) {
                // Mencegah bug di beberapa browser
                e.preventDefault();
                this.showPicker();
            });
        }
    }

    makeInputClickable(tanggalMulai);
    makeInputClickable(tanggalSelesai);

    // Fungsi untuk menghitung durasi
    function calculateDuration() {
        if (tanggalMulai.value && tanggalSelesai.value) {
            const startDate = new Date(tanggalMulai.value);
            const endDate = new Date(tanggalSelesai.value);

            if (endDate >= startDate) {
                let count = 0;
                let currentDate = new Date(startDate);

                while (currentDate <= endDate) {
                    const day = currentDate.getDay();
                    // getDay(): 0 = Minggu, 6 = Sabtu
                    if (day !== 0 && day !== 6) {
                        count++;
                    }
                    currentDate.setDate(currentDate.getDate() + 1);
                }

                lamaCuti.value = count;
            } else {
                lamaCuti.value = '';
            }
        } else {
            lamaCuti.value = '';
        }
    }

    // Event listener untuk tanggal mulai
    tanggalMulai.addEventListener('change', function() {
        // Set tanggal minimal untuk tanggal selesai
        tanggalSelesai.setAttribute('min', this.value);
        // Jika tanggal selesai sudah diisi dan lebih kecil dari tanggal mulai baru, kosongkan
        if (tanggalSelesai.value && new Date(tanggalSelesai.value) < new Date(this.value)) {
            tanggalSelesai.value = '';
        }
        calculateDuration();
    });

    // Event listener untuk tanggal selesai
    tanggalSelesai.addEventListener('change', calculateDuration);
});
</script>
@endsection