{{-- layouts/konfirmasi/edit.blade.php --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Cari semua form yang ada tombol dengan class "btn-edit"
    const forms = document.querySelectorAll('form');

    forms.forEach(form => {
        const btnEdit = form.querySelector('.btn-edit');
        if (btnEdit) {
            btnEdit.addEventListener('click', function (e) {
                e.preventDefault(); // cegah submit langsung

                Swal.fire({
                    icon: 'question',
                    title: 'Yakin Update?',
                    html: `<span style="font-size:15px;">Apakah Anda yakin ingin memperbarui data ini?</span>`,
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Update',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#0d6efd',
                    cancelButtonColor: '#d33',
                    reverseButtons: true, // 🔄 tombol Ya di kiri, Batal di kanan
                    customClass: {
                        title: 'swal-title',
                        htmlContainer: 'swal-text'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); // submit form setelah konfirmasi
                    }
                });
            });
        }
    });
});
</script>

<style>
    .swal2-popup {
        border-radius: 12px !important;
        padding: 1.5rem 1.2rem !important;
    }
    .swal-title {
        font-size: 20px !important;
        font-weight: 600;
    }
    .swal-text {
        font-size: 15px !important;
        color: #444;
    }
    .swal2-confirm {
        background-color: #0d6efd !important;
        border-radius: 6px !important;
        padding: 6px 20px !important;
        font-size: 14px !important;
    }
    .swal2-cancel {
        background-color: #d33 !important;
        border-radius: 6px !important;
        padding: 6px 20px !important;
        font-size: 14px !important;
    }
</style>
