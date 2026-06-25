<?php if (isset($component)) { $__componentOriginal5ac366728813be882195f7eca26527ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5ac366728813be882195f7eca26527ba = $attributes; } ?>
<?php $component = App\View\Components\Layout\Admin::resolve(['title' => 'Laba Rugi'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Admin::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .fin-table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }
        .fin-table th, .fin-table td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e2d8d3;
        }
        .fin-table tr:last-child td {
            border-bottom: none;
        }
        .row-hover:hover {
            background-color: rgba(61, 28, 2, 0.02);
            transition: background-color 0.2s ease;
        }
        .shadow-ambient {
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
        .shadow-ambient-hover:hover {
            box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
    </style>

    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-lg gap-4">
        <div>
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Laporan Laba & Rugi</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Periode <?php echo e(\Carbon\Carbon::parse($dateFrom)->format('d M')); ?> - <?php echo e(\Carbon\Carbon::parse($dateTo)->format('d M Y')); ?></p>
        </div>
        <div class="flex gap-3">
            <button class="flex items-center gap-2 px-4 py-2 border border-primary-container text-primary-container rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
                Download PDF
            </button>
            <button class="flex items-center gap-2 px-4 py-2 border border-primary-container text-primary-container rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-[18px]">table_chart</span>
                Export Excel
            </button>
        </div>
    </div>

    
    <form action="<?php echo e(route('admin.reports.profit-loss')); ?>" method="GET" class="bg-white rounded-xl shadow-ambient p-md mb-lg flex flex-col sm:flex-row gap-4 items-end">
        <div class="flex-1">
            <label class="font-label-sm text-label-sm text-on-surface-variant mb-2 block">Dari Tanggal</label>
            <input type="date" name="date_from" value="<?php echo e($dateFrom); ?>" class="w-full px-4 py-2.5 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm transition-all" />
        </div>
        <div class="flex-1">
            <label class="font-label-sm text-label-sm text-on-surface-variant mb-2 block">Sampai Tanggal</label>
            <input type="date" name="date_to" value="<?php echo e($dateTo); ?>" class="w-full px-4 py-2.5 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm transition-all" />
        </div>
        <button type="submit" class="bg-primary-container hover:bg-primary-container/90 text-white px-6 py-2.5 rounded-lg font-label-md transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">search</span>
            Tampilkan
        </button>
    </form>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-lg mb-lg">
        
        <div class="bg-white rounded-xl shadow-ambient p-lg relative overflow-hidden shadow-ambient-hover transition-all">
            <div class="absolute top-0 right-0 w-32 h-32 bg-accent/5 rounded-full -mr-16 -mt-16"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="material-symbols-outlined text-accent text-3xl">payments</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Total Pendapatan</p>
                <p class="font-headline-md text-headline-md text-primary">Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></p>
            </div>
        </div>

        
        <div class="bg-white rounded-xl shadow-ambient p-lg relative overflow-hidden shadow-ambient-hover transition-all">
            <div class="absolute top-0 right-0 w-32 h-32 bg-on-surface-variant/5 rounded-full -mr-16 -mt-16"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="material-symbols-outlined text-on-surface-variant text-3xl">inventory</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Total HPP</p>
                <p class="font-headline-md text-headline-md text-on-surface-variant">Rp <?php echo e(number_format($totalHpp, 0, ',', '.')); ?></p>
            </div>
        </div>

        
        <div class="bg-white rounded-xl shadow-ambient p-lg relative overflow-hidden shadow-ambient-hover transition-all">
            <div class="absolute top-0 right-0 w-32 h-32 <?php echo e($grossProfit >= 0 ? 'bg-success/5' : 'bg-error/5'); ?> rounded-full -mr-16 -mt-16"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="material-symbols-outlined <?php echo e($grossProfit >= 0 ? 'text-success' : 'text-error'); ?> text-3xl"><?php echo e($grossProfit >= 0 ? 'trending_up' : 'trending_down'); ?></span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Laba Kotor</p>
                <p class="font-headline-md text-headline-md <?php echo e($grossProfit >= 0 ? 'text-success' : 'text-error'); ?>">Rp <?php echo e(number_format($grossProfit, 0, ',', '.')); ?></p>
                <?php $margin = $totalRevenue > 0 ? round(($grossProfit / $totalRevenue) * 100, 1) : 0; ?>
                <p class="text-xs text-on-surface-variant mt-2">Margin: <?php echo e($margin); ?>%</p>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-xl shadow-ambient border border-surface-dim overflow-hidden">
        <div class="p-md border-b border-surface-dim bg-surface">
            <h3 class="font-headline-sm text-headline-sm text-primary">Rincian Laporan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="fin-table font-body-md text-body-md">
                <tbody>
                    <tr class="row-hover">
                        <td class="font-label-md text-label-md text-primary">Pendapatan</td>
                        <td class="text-right font-label-md text-label-md text-primary">Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></td>
                    </tr>
                    <tr class="row-hover">
                        <td class="pl-8 text-on-surface-variant">Harga Pokok Penjualan (HPP)</td>
                        <td class="text-right text-on-surface-variant">(Rp <?php echo e(number_format($totalHpp, 0, ',', '.')); ?>)</td>
                    </tr>
                    <tr class="bg-surface-container-low/50">
                        <td class="font-label-md text-label-md text-primary font-bold">Laba Kotor</td>
                        <td class="text-right font-label-md text-label-md <?php echo e($grossProfit >= 0 ? 'text-success' : 'text-error'); ?> font-bold">Rp <?php echo e(number_format($grossProfit, 0, ',', '.')); ?></td>
                    </tr>
                    <tr class="row-hover">
                        <td class="text-on-surface-variant">Margin Laba Kotor</td>
                        <td class="text-right text-on-surface-variant"><?php echo e($margin); ?>%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5ac366728813be882195f7eca26527ba)): ?>
<?php $attributes = $__attributesOriginal5ac366728813be882195f7eca26527ba; ?>
<?php unset($__attributesOriginal5ac366728813be882195f7eca26527ba); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5ac366728813be882195f7eca26527ba)): ?>
<?php $component = $__componentOriginal5ac366728813be882195f7eca26527ba; ?>
<?php unset($__componentOriginal5ac366728813be882195f7eca26527ba); ?>
<?php endif; ?>
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/admin/reports/profit-loss.blade.php ENDPATH**/ ?>