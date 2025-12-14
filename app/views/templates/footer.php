<script>
        // Cari elemen flash message
        const flashMessage = document.getElementById('flash-message');

        if (flashMessage) {
            // Set waktu tunggu (misal 3000ms = 3 detik)
            setTimeout(() => {
                
                // 1. Ubah opacity jadi 0 (efek fade out)
                flashMessage.classList.remove('opacity-100');
                flashMessage.classList.add('opacity-0');
                
                // 2. Tunggu transisi selesai (500ms sesuai class duration-500), baru hapus dari DOM
                setTimeout(() => {
                    flashMessage.remove();
                }, 500);
                
            }, 3000);
        }
    </script>
</body>
</html>