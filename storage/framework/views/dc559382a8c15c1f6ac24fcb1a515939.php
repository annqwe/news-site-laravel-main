<header style="background:#222; color:#fff; padding:15px;">
    <div style="max-width:1200px; margin:0 auto; display:flex; justify-content:space-between; align-items:center;">
        <a href="/" style="color:#fff; font-size:22px; font-weight:bold; text-decoration:none;">📰 Новостной сайт</a>

        <nav style="display:flex; align-items:center; gap:15px;">
            <a href="/" style="color:#fff; text-decoration:none;">Главная</a>
            <a href="/category" style="color:#fff; text-decoration:none;">Категория</a>

            <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->isJournalist() || auth()->user()->isAdmin()): ?>
                    <a href="/journalist" style="color:#fff; text-decoration:none;">Журналист</a>
                <?php endif; ?>

                <?php if(auth()->user()->isAdmin()): ?>
                    <a href="/admin" style="color:#fff; text-decoration:none;">Админ</a>
                <?php endif; ?>

                <span style="color:#aaa;"><?php echo e(auth()->user()->name); ?> (<?php echo e(auth()->user()->role->name); ?>)</span>

                <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" style="background:transparent; color:#fff; border:1px solid #fff; padding:5px 10px; border-radius:4px; cursor:pointer;">
                        Выйти
                    </button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" style="color:#fff; text-decoration:none;">Вход</a>
                <a href="<?php echo e(route('register')); ?>" style="color:#fff; text-decoration:none;">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header><?php /**PATH C:\Users\US\Desktop\news-site-laravel-main\resources\views/components/header.blade.php ENDPATH**/ ?>