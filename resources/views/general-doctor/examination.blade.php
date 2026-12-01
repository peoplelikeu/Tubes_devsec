<div class="form-group">
    <label>Keputusan Pemeriksaan</label>

    <div class="radio-group">
        <div class="radio-item">
            <input
                type="radio"
                id="result_done"
                name="result"
                value="Selesai"
                {{ old('result', 'Selesai') === 'Selesai' ? 'checked' : '' }}
                required
            >
            <label for="result_done">Pemeriksaan Selesai</label>
        </div>

        <div class="radio-item">
            <input
                type="radio"
                id="result_referral"
                name="result"
                value="Dirujuk"
                {{ old('result') === 'Dirujuk' ? 'checked' : '' }}
            >
            <label for="result_referral">Rujuk ke Dokter Spesialis</label>
        </div>
    </div>
</div>

<div id="referral-section"
     style="display: {{ old('result') === 'Dirujuk' ? 'block' : 'none' }};">

    <div class="form-group">
        <label for="specialist_id">Dokter Spesialis Tujuan</label>

        <select id="specialist_id" name="specialist_id">
            <option value="">-- Pilih dokter spesialis --</option>

            @foreach ($specialists as $specialist)
                <option
                    value="{{ $specialist->id }}"
                    {{ old('specialist_id') == $specialist->id ? 'selected' : '' }}
                >
                    {{ $specialist->name }}
                </option>
            @endforeach
        </select>

        <p class="hint">Wajib dipilih jika pasien dirujuk.</p>
    </div>

    <div class="form-group">
        <label for="referral_notes">Catatan Rujukan</label>

        <textarea
            id="referral_notes"
            name="referral_notes"
            placeholder="Jelaskan alasan dan informasi rujukan..."
        >{{ old('referral_notes') }}</textarea>
    </div>
</div>

<script>
    // Mengatur tampilan formulir rujukan berdasarkan keputusan dokter.
    const resultRadios = document.querySelectorAll('input[name="result"]');
    const referralSection = document.getElementById('referral-section');
    const specialistSelect = document.getElementById('specialist_id');

    function toggleReferral() {
        const isReferral = document.getElementById('result_referral').checked;

        referralSection.style.display = isReferral ? 'block' : 'none';
        specialistSelect.required = isReferral;
    }

    resultRadios.forEach(radio => {
        radio.addEventListener('change', toggleReferral);
    });

    toggleReferral();
</script>