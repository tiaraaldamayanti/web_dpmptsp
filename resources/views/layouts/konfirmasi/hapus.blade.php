{{-- layouts/konfirmasi/hapus.blade.php --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Cari semua tombol hapus
    const deleteButtons = document.querySelectorAll('.btn-hapus');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            let form = this.closest('form');
            let nama = this.dataset.nama || 'data ini'; 

            Swal.fire({
                icon: 'warning',
                title: 'Yakin Hapus?',
                html: `<span style="font-size:15px;">Apakah Anda yakin ingin menghapus <strong>${nama}</strong>?</span>`,
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                reverseButtons: true, 
                customClass: {
                    title: 'swal-title',
                    htmlContainer: 'swal-text'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); 
                }
            });
        });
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
        background-color: #d33 !important;
        border-radius: 6px !important;
        padding: 6px 20px !important;
        font-size: 14px !important;
    }
    .swal2-cancel {
        background-color: #6c757d !important;
        border-radius: 6px !important;
        padding: 6px 20px !important;
        font-size: 14px !important;
    }
</style>
