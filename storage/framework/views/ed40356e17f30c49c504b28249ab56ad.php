<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Error'); ?> - Kopi Miring</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1..200&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1f0a00',
                        'primary-container': '#3d1c02',
                        surface: '#fff8f5',
                        'surface-container': '#f7ece7',
                        'surface-container-low': '#fcf1ec',
                        'surface-container-lowest': '#ffffff',
                        'on-surface': '#1f1b18',
                        'on-surface-variant': '#51443c',
                        outline: '#83746b',
                        'outline-variant': '#d5c3b9',
                        accent: '#C8892A',
                        'brand-accent': '#C8892A',
                        'brand-coral': '#E07A5F',
                        error: '#ba1a1a',
                        success: '#2E7D32',
                    },
                    fontFamily: {
                        'headline-md': ['Playfair Display'],
                        'body-md': ['Inter'],
                        'label-md': ['Inter'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-surface text-on-surface font-body-md antialiased min-h-screen flex items-center justify-center">
    <div class="text-center max-w-md px-4">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</body>
</html>
<?php /**PATH /Users/user/Projects/pos-kopi-miring/resources/views/errors/minimal.blade.php ENDPATH**/ ?>