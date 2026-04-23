<?php
require_once __DIR__ . '/../config/functions.php';
$flash = getFlash();
$appName = 'PPDB SMK IT Amal Islami';
$tahunAjaran = '2025/2026';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' | ' : '' ?><?= $appName ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        primary: { 50:'#eff6ff',100:'#dbeafe',200:'#bfdbfe',300:'#93c5fd',400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a' },
                        school: { DEFAULT:'#1e3a8a', light:'#2563eb', dark:'#0f172a' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-link { @apply flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200; }
        .sidebar-link:hover { @apply bg-white/10 text-white; }
        .sidebar-link.active { @apply bg-white text-blue-900 shadow-lg font-bold; }
        .card-hover { @apply transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5; }

        @media print {
            #sidebar, #overlay, #menuBtn, header, .no-print { display: none !important; }
            .lg\:ml-64 { margin-left: 0 !important; }
            body { background: white !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            main { padding: 0 !important; }
            .shadow-sm, .shadow-md, .shadow-lg, .shadow-xl, .shadow-2xl { box-shadow: none !important; }
        }
    </style>
    <?php if (isset($extraHead)) echo $extraHead; ?>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

<?php if ($flash): ?>
<div id="flash-msg" class="fixed top-4 right-4 z-[9999] max-w-sm">
    <?php if ($flash['type'] === 'success'): ?>
    <div class="flex items-center gap-3 bg-green-500 text-white px-5 py-3.5 rounded-xl shadow-lg text-sm font-medium">
        <i class="fa-solid fa-circle-check text-lg"></i>
        <?= sanitize($flash['message']) ?>
    </div>
    <?php elseif ($flash['type'] === 'error'): ?>
    <div class="flex items-center gap-3 bg-red-500 text-white px-5 py-3.5 rounded-xl shadow-lg text-sm font-medium">
        <i class="fa-solid fa-circle-xmark text-lg"></i>
        <?= sanitize($flash['message']) ?>
    </div>
    <?php else: ?>
    <div class="flex items-center gap-3 bg-blue-500 text-white px-5 py-3.5 rounded-xl shadow-lg text-sm font-medium">
        <i class="fa-solid fa-circle-info text-lg"></i>
        <?= sanitize($flash['message']) ?>
    </div>
    <?php endif; ?>
</div>
<script>setTimeout(() => { const el = document.getElementById('flash-msg'); if(el) el.style.opacity = '0', el.style.transition='opacity 0.5s', setTimeout(()=>el.remove(),500); }, 3500);</script>
<?php endif; ?>
