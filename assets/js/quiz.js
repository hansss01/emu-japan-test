document.addEventListener("DOMContentLoaded", () => {

    /*
    ==========================================
    1. FILTER OTOMATIS (ON CHANGE)
    ==========================================
    */
    const filterForm = document.getElementById("filterForm");

    if (filterForm) {
        const selects = filterForm.querySelectorAll("select");
        selects.forEach(select => {
            // Ketika dropdown diubah, form akan langsung disubmit otomatis
            select.addEventListener("change", () => {
                filterForm.submit();
            });
        });
    }

    /*
    ==========================================
    2. RESET PROGRESS
    ==========================================
    */
    const resetBtn = document.getElementById("btnResetProgress");

    if (resetBtn) {
        resetBtn.addEventListener("click", () => {
            const confirm1 = confirm("Semua progress quiz akan dihapus.\n\nLanjutkan?");
            if (!confirm1) return; // return di sini aman karena di dalam function listener

            const confirm2 = confirm("Progress tidak dapat dikembalikan.\n\nYakin ingin reset?");
            if (!confirm2) return;

            // Buat form post untuk action reset
            const form = document.createElement("form");
            form.method = "POST";

            // Gunakan BASE_URL agar link menuju rute yang tepat
            form.action = (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + "quiz/reset-progress";

            document.body.appendChild(form);
            form.submit();
        });
    }

});