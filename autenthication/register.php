<?php include './action.php' ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register - Warung Averroes</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-zinc-50 flex items-center justify-center p-4">

  <div class="w-full max-w-sm bg-white border border-zinc-200 rounded-xl p-8">
    <h2 class="text-lg font-medium text-zinc-900 mb-1">Daftar</h2>
    <p class="text-sm text-zinc-500 mb-6">Buat akun Warung padang jaya kamu.</p>

    <form action="action.php?aksi=register" method="post" class="space-y-4">
      <div>
        <label class="block text-xs text-zinc-500 mb-1">Nama Lengkap</label>
        <input type="text" name="nama" placeholder="John Doe"
          class="w-full h-10 px-3 text-sm bg-zinc-50 border border-zinc-200 rounded-md text-zinc-900 placeholder:text-zinc-400 outline-none focus:border-green-600 focus:ring-2 focus:ring-green-600/10" />
      </div>
      <div>
        <label class="block text-xs text-zinc-500 mb-1">Alamat</label>
        <input type="text" name="alamat" placeholder="Jl. Contoh No. 1"
          class="w-full h-10 px-3 text-sm bg-zinc-50 border border-zinc-200 rounded-md text-zinc-900 placeholder:text-zinc-400 outline-none focus:border-green-600 focus:ring-2 focus:ring-green-600/10" />
      </div>
      <div>
        <label class="block text-xs text-zinc-500 mb-1">No. HP</label>
        <input type="text" name="no_hp" placeholder="081234567890"
          class="w-full h-10 px-3 text-sm bg-zinc-50 border border-zinc-200 rounded-md text-zinc-900 placeholder:text-zinc-400 outline-none focus:border-green-600 focus:ring-2 focus:ring-green-600/10" />
      </div>
      <div>
        <label class="block text-xs text-zinc-500 mb-1">Username</label>
        <input type="text" name="username" placeholder="johndoe"
          class="w-full h-10 px-3 text-sm bg-zinc-50 border border-zinc-200 rounded-md text-zinc-900 placeholder:text-zinc-400 outline-none focus:border-green-600 focus:ring-2 focus:ring-green-600/10" />
      </div>
      <div>
        <label class="block text-xs text-zinc-500 mb-1">Password</label>
        <input type="password" name="password" placeholder="••••••••"
          class="w-full h-10 px-3 text-sm bg-zinc-50 border border-zinc-200 rounded-md text-zinc-900 placeholder:text-zinc-400 outline-none focus:border-green-600 focus:ring-2 focus:ring-green-600/10" />
      </div>

      <button type="submit"
        class="w-full h-10 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md transition-colors">
        Buat Akun
      </button>
    </form>

    <p class="text-center text-xs text-zinc-500 mt-5">
      Sudah punya akun? <a href="login.php" class="text-green-600 font-medium hover:underline">Masuk</a>
    </p>
  </div>

</body>
</html>