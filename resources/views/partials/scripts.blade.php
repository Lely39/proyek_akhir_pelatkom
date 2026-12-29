{{-- Library JavaScript dan fungsi halaman --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    // DataTables: pencarian, pengurutan, dan pembagian halaman pada tabel
    if (typeof DataTable !== 'undefined' && document.querySelector('.datatable')) {
        new DataTable('.datatable', {order: [], language: {search: 'Cari:', emptyTable: 'Belum ada data.', zeroRecords: 'Data tidak ditemukan.'}});
    }

    // Notifikasi dari server memakai SweetAlert2
    if (typeof Swal !== 'undefined') {
        @if (session('success')) Swal.fire({icon: 'success', text: @json(session('success'))}); @endif
        @if (session('error')) Swal.fire({icon: 'error', text: @json(session('error'))}); @endif
    }

    // Konfirmasi sebelum membatalkan/menghapus data (delegasi agar tetap jalan di semua halaman DataTables)
    document.addEventListener('submit', async event => {
        const form = event.target.closest('form[data-confirm]');
        if (!form) {
            return;
        }
        event.preventDefault();

        const pesan = form.dataset.confirm;
        if (typeof Swal !== 'undefined') {
            const result = await Swal.fire({
                icon: 'warning',
                text: pesan,
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Batal',
            });
            if (result.isConfirmed) {
                HTMLFormElement.prototype.submit.call(form);
            }
        } else if (window.confirm(pesan)) {
            HTMLFormElement.prototype.submit.call(form);
        }
    });
</script>
<script>
    // Ikon mata di dalam setiap input password
    const mata = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
    const mataCoret = mata.replace('</svg>', '<path d="M4 4l16 16"/></svg>');

    document.querySelectorAll('input[type="password"]').forEach(input => {
        const box = document.createElement('span');
        box.className = 'password-box';
        input.before(box);
        box.append(input);

        const tombol = document.createElement('button');
        tombol.type = 'button'; // agar tidak mengirim form
        tombol.innerHTML = mata;
        tombol.setAttribute('aria-label', 'Tampilkan password');
        box.append(tombol);

        tombol.addEventListener('click', () => {
            const tersembunyi = input.type === 'password';
            input.type = tersembunyi ? 'text' : 'password';
            tombol.innerHTML = tersembunyi ? mataCoret : mata;
            tombol.setAttribute('aria-label', tersembunyi ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });
</script>
