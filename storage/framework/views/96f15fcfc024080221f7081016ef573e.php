<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title ?? 'Kopi Miring'); ?> - Kopi Miring</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined' !important;
            font-weight: normal !important;
            font-style: normal !important;
            font-size: 24px;
            line-height: 1 !important;
            letter-spacing: normal !important;
            text-transform: none !important;
            display: inline-block;
            white-space: nowrap !important;
            word-wrap: normal !important;
            direction: ltr !important;
            -webkit-font-smoothing: antialiased !important;
            -moz-osx-font-smoothing: grayscale !important;
            text-rendering: optimizeLegibility !important;
            font-feature-settings: 'liga' !important;
        }

        [x-cloak] { display: none !important; }

        .safe-area-bottom {
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }

        @media (max-width: 767px) {
            .hide-scrollbar::-webkit-scrollbar {
                display: none;
            }
            .hide-scrollbar {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }
        }

        /* Print Styles Fallback */
        @media print {
            .print\:hidden {
                display: none !important;
            }
            .print\:p-0 {
                padding: 0 !important;
            }
            .print\:bg-white {
                background-color: #ffffff !important;
            }
            .print\:overflow-visible {
                overflow: visible !important;
            }
            
            body, html, main {
                background-color: #ffffff !important;
                color: #000000 !important;
                height: auto !important;
                min-height: auto !important;
            }
            
            .h-screen { height: auto !important; min-height: auto !important; }
            .overflow-hidden { overflow: visible !important; }
            .w-\[300px\] { display: none !important; }
            
            * {
                box-shadow: none !important;
            }

            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; page-break-after: auto; }
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md antialiased min-h-screen">
    <?php echo e($slot); ?>

</body>
</html>
<?php /**PATH /Users/user/Projects/pos-kopi-miring/resources/views/layouts/guest.blade.php ENDPATH**/ ?>