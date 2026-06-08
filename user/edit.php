<?php include 'user_action.php' ?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Edit User - Warung Averroes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #d97706;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.12);
        }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom); }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 flex min-h-screen">

    <!-- SideNavBar -->
    <?php require_once '../layout/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">

        <!-- TopNavBar -->
        <?php
        $page_name = "user";
        require_once '../layout/topnavbar.php';
        ?>

        <!-- Scrollable Canvas -->
        <div class="flex-1 overflow-y-auto bg-slate-100 p-6">
            <div class="max-w-2xl mx-auto">

                <!-- Header -->
                <div class="mb-6">
                    <div class="inline-flex items-center gap-2 text-xs font-medium text-slate-500 bg-white border border-slate-200 rounded-full px-3 py-1 mb-3">
                        <span class="material-symbols-outlined text-base text-amber-500">manage_accounts</span>
                        User Management
                    </div>
                    <h1 class="text-2xl font-semibold text-slate-800">Edit user</h1>
                    <p class="text-sm text-slate-500 mt-1">Perbarui informasi pengguna yang ada.</p>
                </div>

                <!-- Form Card -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <form action="user_action.php?aksi=update" method="post">
                        <input type="hidden" name="id" value="<?= $data['id'] ?>">

                        <div class="p-6 space-y-5">

                            <!-- Nama User -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                                    Nama User <span class="text-amber-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="nama"
                                    value="<?= $data['nama'] ?>"
                                    placeholder="e.g. Budi Santoso"
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg bg-slate-50 text-slate-800 transition"
                                />
                            </div>

                            <!-- Alamat -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                                    Alamat
                                </label>
                                <input
                                    type="text"
                                    name="alamat"
                                    value="<?= $data['alamat'] ?>"
                                    placeholder="Jl. Contoh No. 1, Malang"
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg bg-slate-50 text-slate-800 transition"
                                />
                            </div>

                            <!-- No HP -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                                    No. HP
                                </label>
                                <input
                                    type="text"
                                    name="no_hp"
                                    value="<?= $data['no_hp'] ?>"
                                    placeholder="08xx-xxxx-xxxx"
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg bg-slate-50 text-slate-800 transition"
                                />
                            </div>

                            <!-- Divider -->
                            <div class="border-t border-slate-100 !mt-6 !mb-1"></div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Akun & Akses</p>

                            <!-- Username + Password -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                                        Username <span class="text-amber-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="username"
                                        value="<?= $data['username'] ?>"
                                        placeholder="username"
                                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg bg-slate-50 text-slate-800 transition"
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                                        Password <span class="text-amber-500">*</span>
                                    </label>
                                    <input
                                        type="password"
                                        name="password"
                                        value="<?= $data['password'] ?>"
                                        placeholder="••••••••"
                                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg bg-slate-50 text-slate-800 transition"
                                    />
                                </div>
                            </div>

                            <!-- Role -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                                    Role <span class="text-amber-500">*</span>
                                </label>
                                <select
                                    name="id_role"
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg bg-slate-50 text-slate-800 transition"
                                >
                                    <option value="">Pilih role</option>
                                    <?php
                                    $roles = showDataRole($conn);
                                    while ($r = $roles->fetch_assoc()) {
                                        $selected = ($r['id'] == $data['id_role']) ? 'selected' : '';
                                        echo "<option value='{$r['id']}' {$selected}>{$r['nama']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                        </div>

                        <!-- Divider -->
                        <div class="border-t border-slate-100"></div>

                        <!-- Footer Actions -->
                        <div class="px-6 py-4 flex items-center justify-end gap-3">
                            <a
                                href="index.php"
                                class="px-5 py-2.5 text-sm font-medium text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50 transition"
                            >
                                Batal
                            </a>
                            <button
                                type="submit"
                                class="flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition"
                            >
                                <span class="material-symbols-outlined text-base">save</span>
                                Simpan perubahan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>

    </main>

    <!-- BottomNavBar (Mobile Only) -->
    <nav class="md:hidden fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-2 pb-safe h-16 bg-white border-t border-slate-200 shadow-sm">
        <a class="flex flex-col items-center justify-center text-slate-400 hover:text-amber-500 transition" href="#">
            <span class="material-symbols-outlined">shopping_cart</span>
            <span class="text-[10px] font-semibold">POS</span>
        </a>
        <a class="flex flex-col items-center justify-center text-amber-600 bg-amber-50 rounded-2xl px-4 py-1" href="#">
            <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1">inventory</span>
            <span class="text-[10px] font-semibold">Stock</span>
        </a>
        <a class="flex flex-col items-center justify-center text-slate-400 hover:text-amber-500 transition" href="#">
            <span class="material-symbols-outlined">receipt_long</span>
            <span class="text-[10px] font-semibold">Orders</span>
        </a>
        <a class="flex flex-col items-center justify-center text-slate-400 hover:text-amber-500 transition" href="#">
            <span class="material-symbols-outlined">menu</span>
            <span class="text-[10px] font-semibold">More</span>
        </a>
    </nav>

</body>
</html>