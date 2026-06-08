<?php include 'user_action.php'; ?>
<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Inventory Management - Warung Averroes</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "outline-variant": "#bbcabf",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f2f4f6",
                        "on-tertiary": "#ffffff",
                        "secondary-fixed-dim": "#b7c8e1",
                        "primary-container": "#10b981",
                        "surface-bright": "#f7f9fb",
                        "on-secondary-fixed": "#0b1c30",
                        "on-error": "#ffffff",
                        "surface-tint": "#006c49",
                        "secondary-fixed": "#d3e4fe",
                        "surface-container-high": "#e6e8ea",
                        "primary": "#006c49",
                        "outline": "#6c7a71",
                        "tertiary-fixed-dim": "#ffb95f",
                        "tertiary": "#855300",
                        "surface-container-highest": "#e0e3e5",
                        "on-secondary-fixed-variant": "#38485d",
                        "on-tertiary-container": "#523200",
                        "error": "#ba1a1a",
                        "primary-fixed-dim": "#4edea3",
                        "on-primary-container": "#00422b",
                        "on-background": "#191c1e",
                        "surface-container": "#eceef0",
                        "on-surface": "#191c1e",
                        "primary-fixed": "#6ffbbe",
                        "on-primary": "#ffffff",
                        "on-secondary-container": "#54647a",
                        "surface-variant": "#e0e3e5",
                        "on-tertiary-fixed-variant": "#653e00",
                        "background": "#f7f9fb",
                        "error-container": "#ffdad6",
                        "surface": "#f7f9fb",
                        "on-primary-fixed-variant": "#005236",
                        "surface-dim": "#d8dadc",
                        "tertiary-container": "#e29100",
                        "inverse-primary": "#4edea3",
                        "inverse-on-surface": "#eff1f3",
                        "tertiary-fixed": "#ffddb8",
                        "on-tertiary-fixed": "#2a1700",
                        "inverse-surface": "#2d3133",
                        "secondary": "#505f76",
                        "on-secondary": "#ffffff",
                        "on-error-container": "#93000a",
                        "on-surface-variant": "#3c4a42",
                        "on-primary-fixed": "#002113",
                        "secondary-container": "#d0e1fb"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "xs": "4px",
                        "sm": "8px",
                        "lg": "24px",
                        "md": "16px",
                        "base": "4px",
                        "margin": "24px",
                        "gutter": "16px",
                        "xl": "32px"
                    },
                    "fontFamily": {
                        "price-display": ["Inter"],
                        "headline-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "label-lg": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-sm": ["Inter"]
                    },
                    "fontSize": {
                        "price-display": ["40px", {
                            "lineHeight": "48px",
                            "letterSpacing": "-0.03em",
                            "fontWeight": "800"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "label-md": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "label-lg": ["14px", {
                            "lineHeight": "20px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "600"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .pb-safe {
            padding-bottom: env(safe-area-inset-bottom);
        }
    </style>
</head>

<body class="bg-slate-500 text-on-surface flex min-h-screen">
    <!-- SideNavBar (Shared Component) -->
    <?php
    require_once '../layout/sidebar.php';
    ?>
    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-slate-500">
        <!-- TopNavBar (Shared Component) -->
        <?php
        $page_name = "user";
        require_once '../layout/topnavbar.php';
        ?>
        <!-- Scrollable Canvas -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6 bg-slate-500">

            <!-- Controls: Search & Actions -->
           <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-100 p-4 rounded-xl shadow-sm border border-slate-300">
                <div class="flex flex-1 items-center space-x-3">

                    <select class="py-2.5 px-4 rounded-lg border border-slate-200 bg-white text-body-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <option>All Categories</option>
                        <option>Food</option>
                        <option>Drinks</option>
                        <option>Staple</option>
                        <option>Dairy</option>
                    </select>
                    <select class="py-2.5 px-4 rounded-lg border border-slate-200 bg-white text-body-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <option>All Stock Levels</option>
                        <option>In Stock</option>
                        <option>Low Stock</option>
                        <option>Out of Stock</option>
                    </select>
                </div>
                <a href="insert.php"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg flex items-center justify-center gap-2 shadow transition">
                    <span class="material-symbols-outlined">add</span>
                    <span>Add Product</span>
                </a>
            </div>
            <!-- Inventory Table -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100">
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider">Nama user</th>
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider">alamat</th>
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider">no hp</th>
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider">username</th>
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider">role</th>
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php

                            $data = readUser($conn);
                            $no = 1;

                            while ($row = $data->fetch_assoc()) {
                            ?>
                                <!-- Low Stock Item -->
                                <tr class="hover:bg-yellow-200 transition-colors">
                                    <td class="px-6 py-4">
                                        <p><?= $no++ ?></p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1"><?= $row['nama'] ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1"><?= $row['alamat'] ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 bg-yellow-50 text-red-700 text-label-md rounded-full"><?= $row['no_hp'] ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1"><?= $row['username'] ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 bg-yellow-50 text-red-700 text-label-md rounded-full"><?= $row['nama_role'] ?></span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            <a href="edit.php?aksi=edit&id=<?= $row['id']; ?>"
                                                class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 hover:bg-amber-100 text-amber-600 transition">
                                                <span class="material-symbols-outlined">edit_square</span>
                                            </a>
                                            <a href="user_action.php?aksi=delete&id=<?= $row['id']; ?>"
                                                class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 hover:bg-red-100 text-red-600 transition"
                                                onclick="return confirm('Yakin mau hapus produk ini?')">
                                                <span class="material-symbols-outlined">delete</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                            }

                            ?>


                        </tbody>
                    </table>
                </div>

            </div>
        </div>
        <!-- BottomNavBar (Shared Component Mobile Only) -->
        <nav class="md:hidden fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-2 pb-safe h-16 bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 shadow-[0_-2px_10px_rgba(0,0,0,0.05)]">
            <a class="flex flex-col items-center justify-center text-slate-500 dark:text-slate-400 hover:text-emerald-500" href="#">
                <span class="material-symbols-outlined" data-icon="shopping_cart">shopping_cart</span>
                <span class="text-[10px] font-semibold">POS</span>
            </a>
            <a class="flex flex-col items-center justify-center bg-emerald-100 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-100 rounded-2xl px-4 py-1" href="#">
                <span class="material-symbols-outlined" data-icon="inventory" style="font-variation-settings: 'FILL' 1;">inventory</span>
                <span class="text-[10px] font-semibold">Stock</span>
            </a>
            <a class="flex flex-col items-center justify-center text-slate-500 dark:text-slate-400 hover:text-emerald-500" href="#">
                <span class="material-symbols-outlined" data-icon="receipt_long">receipt_long</span>
                <span class="text-[10px] font-semibold">Orders</span>
            </a>
            <a class="flex flex-col items-center justify-center text-slate-500 dark:text-slate-400 hover:text-emerald-500" href="#">
                <span class="material-symbols-outlined" data-icon="menu">menu</span>
                <span class="text-[10px] font-semibold">More</span>
            </a>
        </nav>
    </main>
</body>

</html>