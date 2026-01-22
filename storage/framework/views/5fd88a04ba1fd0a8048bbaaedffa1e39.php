<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Cá Nhân</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('home')); ?>">Quang Phúc</a>
            <div class="navbar-nav">
                <a class="nav-link" href="<?php echo e(route('home')); ?>">Trang chủ</a>
                <a class="nav-link" href="<?php echo e(route('projects')); ?>">Dự án</a>
                <a class="nav-link" href="<?php echo e(route('contact')); ?>">Liên hệ</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <footer class="bg-light text-center py-3 mt-5">
        <p>&copy; 2026 Portfolio by Me. Built with Laravel.</p>
    </footer>

</body>
</html><?php /**PATH D:\laragon\www\web-ai-lab-1\resources\views/layouts/master.blade.php ENDPATH**/ ?>