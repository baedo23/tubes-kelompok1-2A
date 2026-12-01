document.addEventListener('DOMContentLoaded', () => {
    // 1. Auto-hide notifikasi alert setelah 4.5 detik
    document.querySelectorAll('.alert-auto-dismiss').forEach(alertEl => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
            bsAlert.close();
        }, 4500);
    });

    // 2. Pencarian instan pada tabel data
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('#dataTable tbody tr').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }

    // 3. Kalkulasi otomatis estimasi berat limbah (Kg) pada form FoodSurplus
    const portionsInput = document.getElementById('initial_portions');
    const weightInput = document.getElementById('weight_per_portion');
    const totalKgPreview = document.getElementById('totalKgPreview');

    function updateWeightPreview() {
        if (!portionsInput || !weightInput || !totalKgPreview) return;
        const p = parseFloat(portionsInput.value) || 0;
        const w = parseFloat(weightInput.value) || 0;
        totalKgPreview.textContent = ((p * w) / 1000).toFixed(2) + ' Kg';
    }

    if (portionsInput && weightInput) {
        portionsInput.addEventListener('input', updateWeightPreview);
        weightInput.addEventListener('input', updateWeightPreview);
        updateWeightPreview();
    }

    // 4. Pratinjau foto bukti penyaluran sebelum upload
    const photoInput = document.getElementById('proof_photo');
    const photoPreview = document.getElementById('photoPreview');
    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                photoPreview.src = URL.createObjectURL(file);
                photoPreview.classList.remove('d-none');
            }
        });
    }
});