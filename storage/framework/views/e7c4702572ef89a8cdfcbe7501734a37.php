<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Practise developer interviews with experienced engineers and team leads.">
    <title><?php echo $__env->yieldContent('title', 'LurnBurst — Practise. Improve. Get Hired.'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>
<header class="nav"><a class="brand" href="<?php echo e(route('home')); ?>">Lurn<span>Burst</span></a><nav><a href="<?php echo e(route('home')); ?>#find">Find Interviews</a><a href="<?php echo e(route('home')); ?>#how">How it works</a><a href="<?php echo e(route('home')); ?>#join">Become an Interviewer</a></nav><a class="btn btn-small" href="<?php echo e(route('home')); ?>#find">Explore interviews</a></header>
<?php if(session('success')): ?><div class="notice"><?php echo e(session('success')); ?></div><?php endif; ?>
<main><?php echo $__env->yieldContent('content'); ?></main>
<footer class="footer"><a class="brand" href="<?php echo e(route('home')); ?>">Lurn<span>Burst</span></a><p>Real developers. Real interviews. Real confidence.</p><small>© <?php echo e(date('Y')); ?> LurnBurst. Demo starter — replace sample profiles before launch.</small></footer>
<script src="<?php echo e(asset('js/app.js')); ?>" defer></script>
</body></html>
<?php /**PATH C:\xampp8.2\htdocs\lurnburst-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>