<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dealer Motor Terpercaya - Beli Motor Online & Offline">
    <title><?= $title ?? 'Dealer Motor' ?></title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            200: '#fecaca',
                            300: '#fca5a5',
                            400: '#f87171',
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                            800: '#991b1b',
                            900: '#7f1d1d',
                        },
                        dark: '#111827',
                    }
                }
            }
        }
    </script>
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #999;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #666;
        }

        /* Transisi halus */
        .nav-link {
            transition: color 0.2s, border-color 0.2s;
        }

        .nav-link:hover {
            color: #dc2626;
        }

        /* Animasi fade in */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.3s ease-out;
        }

        /* Input focus */
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #dc2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15) !important;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <!-- ============================================= -->
    <!-- FLASH MESSAGE (muncul jika ada session flash) -->
    <!-- ============================================= -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-600 text-white px-6 py-3 text-center text-sm font-medium fade-in">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-600 text-white px-6 py-3 text-center text-sm font-medium fade-in">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('warning')): ?>
        <div class="bg-yellow-500 text-white px-6 py-3 text-center text-sm font-medium fade-in">
            <?= session()->getFlashdata('warning') ?>
        </div>
    <?php endif; ?>

    <!-- ============================================= -->
    <!-- NAVBAR -->
    <!-- ============================================= -->
    <?= $this->include('templates/navbar') ?>

    <!-- ============================================= -->
    <!-- KONTEN UTAMA -->
    <!-- ============================================= -->
    <main class="flex-1">