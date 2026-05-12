<?php
include 'role_action.php';
// $dataTim = showDataTim($conn);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>role</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

    <div class="max-w-xl mx-auto mt-12 bg-white p-8 rounded-2xl shadow-lg">

        <!-- Title -->
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            data role
        </h1>

        <!-- Form -->
        <form action="role_action.php?aksi=insert" method="post">
            <!-- Nama -->
            <div class="mb-2">
                <label class="block text-gray-900 mb-1">nama</label>
                <input type="text" name="nama_player"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    placeholder="Masukkan nama pemain">
            </div>
            <!-- Tim -->
            <div class="flex flex-col gap-xs ">
                <label class="font-label-md text-on-surface-variant mb-2">Category</label>
                <select class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option>admin</option>
                    <option>kasir</option>
                    <option>costumer</option>
                </select>
            </div>

            <!-- Button -->
            <div class="flex justify-between items-center pt-4">
                <a href="index.php"
                    class="text-gray-500 hover:text-gray-700">
                    ← Kembali
                </a>

                <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition">
                    Simpan
                </button>
            </div>

        </form>
    </div>

</body>

</html>