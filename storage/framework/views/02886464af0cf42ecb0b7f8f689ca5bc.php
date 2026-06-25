<?php if (isset($component)) { $__componentOriginal6bad92b5b8d182b2c036e8714f678c56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6bad92b5b8d182b2c036e8714f678c56 = $attributes; } ?>
<?php $component = App\View\Components\Layout\Seller::resolve(['title' => 'Edit Profil Toko'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.seller'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Seller::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .shadow-level-1 { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .shadow-level-2 { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); }
    </style>

    
    <div class="mb-lg">
        <h2 class="font-headline-md text-headline-md text-primary mb-2">Profil Toko Saya</h2>
        <p class="font-body-sm text-on-surface-variant">Kelola informasi akun dan profil toko Anda</p>
    </div>

    <form action="<?php echo e(route('seller.profile.update')); ?>" method="POST" enctype="multipart/form-data" class="space-y-lg">
        <?php echo csrf_field(); ?>

        
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 p-md">
            <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                <span class="material-symbols-outlined text-accent" style="font-variation-settings: 'FILL' 1;">person</span>
                <h3 class="font-headline-sm text-headline-sm text-primary">Informasi Akun</h3>
            </div>
            <div class="space-y-md">
                <?php if (isset($component)) { $__componentOriginal380f71552d26da11981188819389cf5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal380f71552d26da11981188819389cf5c = $attributes; } ?>
<?php $component = App\View\Components\Ui\Input::resolve(['name' => 'name','label' => 'Nama','value' => old('name', $user->name),'required' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $attributes = $__attributesOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__attributesOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $component = $__componentOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__componentOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
            </div>
        </div>

        
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 p-md">
            <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                <span class="material-symbols-outlined text-accent" style="font-variation-settings: 'FILL' 1;">store</span>
                <h3 class="font-headline-sm text-headline-sm text-primary">Profil Toko</h3>
            </div>
            <div class="space-y-md">
                <?php if (isset($component)) { $__componentOriginal380f71552d26da11981188819389cf5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal380f71552d26da11981188819389cf5c = $attributes; } ?>
<?php $component = App\View\Components\Ui\Input::resolve(['name' => 'store_name','label' => 'Nama Toko','value' => old('store_name', $user->sellerProfile?->store_name)] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $attributes = $__attributesOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__attributesOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $component = $__componentOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__componentOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <?php if (isset($component)) { $__componentOriginal380f71552d26da11981188819389cf5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal380f71552d26da11981188819389cf5c = $attributes; } ?>
<?php $component = App\View\Components\Ui\Input::resolve(['name' => 'whatsapp','label' => 'WhatsApp','value' => old('whatsapp', $user->sellerProfile?->whatsapp),'placeholder' => '081234567890'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $attributes = $__attributesOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__attributesOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $component = $__componentOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__componentOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal380f71552d26da11981188819389cf5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal380f71552d26da11981188819389cf5c = $attributes; } ?>
<?php $component = App\View\Components\Ui\Input::resolve(['name' => 'city','label' => 'Kota','value' => old('city', $user->sellerProfile?->city)] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $attributes = $__attributesOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__attributesOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $component = $__componentOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__componentOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-label-md text-label-md text-on-surface mb-xs">Alamat</label>
                    <textarea
                        name="address"
                        rows="3"
                        class="w-full px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline focus:border-accent focus:ring-1 focus:ring-accent/30 transition-colors font-body-sm text-body-sm"
                        placeholder="Alamat lengkap toko..."
                    ><?php echo e(old('address', $user->sellerProfile?->address)); ?></textarea>
                </div>
            </div>
        </div>

        
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 p-md">
            <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                <span class="material-symbols-outlined text-accent" style="font-variation-settings: 'FILL' 1;">photo_camera</span>
                <h3 class="font-headline-sm text-headline-sm text-primary">Foto Profil</h3>
            </div>
            <div class="flex items-center gap-md">
                <img
                    src="<?php echo e($user->sellerProfile?->photo_path ? Storage::url($user->sellerProfile->photo_path) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=C8892A&color=fff&size=80'); ?>"
                    alt="<?php echo e($user->name); ?>"
                    class="w-20 h-20 rounded-full object-cover border-2 border-accent/30"
                >
                <div>
                    <input type="file" name="photo" accept="image/*" class="hidden" id="photo-upload" />
                    <label for="photo-upload" class="cursor-pointer">
                        <span class="inline-flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg font-label-md text-label-md text-primary hover:bg-surface-container transition-colors">
                            <span class="material-symbols-outlined text-[18px]">upload</span>
                            Ganti Foto
                        </span>
                    </label>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-2">JPG, PNG maksimal 2MB</p>
                </div>
            </div>
        </div>

        
        <div class="flex justify-end gap-sm">
            <a href="<?php echo e(route('seller.dashboard')); ?>" class="inline-flex items-center justify-center gap-2 px-6 py-3 border border-outline-variant rounded-lg font-label-md text-label-md text-primary hover:bg-surface-container transition-colors">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[18px]">save</span>
                Simpan Perubahan
            </button>
        </div>
    </form>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6bad92b5b8d182b2c036e8714f678c56)): ?>
<?php $attributes = $__attributesOriginal6bad92b5b8d182b2c036e8714f678c56; ?>
<?php unset($__attributesOriginal6bad92b5b8d182b2c036e8714f678c56); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6bad92b5b8d182b2c036e8714f678c56)): ?>
<?php $component = $__componentOriginal6bad92b5b8d182b2c036e8714f678c56; ?>
<?php unset($__componentOriginal6bad92b5b8d182b2c036e8714f678c56); ?>
<?php endif; ?>
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/seller/profile/edit.blade.php ENDPATH**/ ?>