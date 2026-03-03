<?php
$nama = "";  // Default kosong

if (isset($_POST['tombol'])) {
    $nama = "BAHLIL";  // Muncul setelah diklik
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Button Toggle Nama</title>
    <style>
        .container { display: flex; align-items: center; gap: 15px; margin: 20px; }
        button { padding: 10px 20px; font-size: 16px; cursor: pointer; background: #4CAF50; color: white; border: none; border-radius: 5px; }
        #nama { font-size: 18px; font-weight: bold; color: #2196F3; transition: opacity 0.3s; } /* tambah transisi biar smooth */
        .hidden { display: none; } /* class untuk hide */
    </style>
</head>
<body>

<div class="container">
    <button onclick="toggleNama()">Klik untuk Tampilkan/Hilangkan Nama</button>
    <span id="nama">Bahlil</span>  <!-- nama langsung ada, tapi bisa di-hide awal -->
</div>

<script>
    function toggleNama() {
        var elemen = document.getElementById("nama");
        
        // Toggle pakai class hidden (lebih bersih daripada inline style)
        if (elemen.classList.contains("hidden")) {
            elemen.classList.remove("hidden");
            // Optional: ubah teks button kalau mau
            // event.target.innerHTML = "Sembunyikan Nama";
        } else {
            elemen.classList.add("hidden");
            // event.target.innerHTML = "Tampilkan Nama";
        }
        
        // Alternatif pakai style langsung (kalau ga mau class)
        // elemen.style.display = (elemen.style.display === "none") ? "inline" : "none";
    }
</script>

</body>
</html>