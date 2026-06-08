<?php
include("activesidebar.php");
?>
<aside class="hidden md:flex flex-col p-4 space-y-2 h-screen w-64 bg-slate-800 border-r border-slate-700">
    <div class="flex items-center space-x-3 px-2 mb-8">
        <div class="w-10 h-10 rounded-xl overflow-hidden shadow-lg">
            <img src="../layout/foto/add a heading.png" alt="Logo">
        </div>
        <div>
            <h1 class="text-lg font-bold text-white leading-tight">
                Warung Padang
            </h1>

            <p class="text-xs text-slate-200">
                ADMIN NIZHAR
            </p>
        </div>
    </div>
    <nav class="flex-1 space-y-1">

        <a class="<?= active_sidebar("role") ?>" href="../role/index.php">
            <span class="material-symbols-outlined">badge</span>
            <span>Role</span>
        </a>
        <a class="<?= active_sidebar("produk") ?>" href="../produk/index.php">
            <span class="material-symbols-outlined">inventory_2</span>
            <span>Produk</span>
        </a>
        <a class="<?= active_sidebar("user") ?>" href="../user/index.php">
            <span class="material-symbols-outlined">group</span>
            <span>User</span>
        </a>

        <a class="<?= active_sidebar("transaksi") ?>" href="../transaksi/index.php">
            <span class="material-symbols-outlined">receipt_long</span>
            <span>Transaksi</span>
        </a>
        <a class="<?= active_sidebar("category") ?>" href="../category/index.php">
            <span class="material-symbols-outlined">grid_view</span>
            <span>Category</span>
        </a>
        <a class="<?= active_sidebar("detail_transaksi") ?>" href="../detail_transaksi/index.php">
            <span class="material-symbols-outlined">receipt_long</span>
            <span>Detail Transaksi</span>
        </a>
    </nav>
    <div class="pt-4 border-t border-slate-700 space-y-1">
        <button class="w-full text-left flex items-center space-x-3 px-3 py-2.5 text-yellow-300 hover:bg-slate-700 hover:text-white rounded-lg transition">
            <span class="material-symbols-outlined">help</span>
            <span>Support</span>
        </button>

        <button class="w-full text-left flex items-center space-x-3 px-3 py-2.5 text-red-500 hover:bg-slate-700 hover:text-white rounded-lg transition">
            <span class="material-symbols-outlined">logout</span>
            <span>Logout</span>
        </button>
    </div>
</aside>