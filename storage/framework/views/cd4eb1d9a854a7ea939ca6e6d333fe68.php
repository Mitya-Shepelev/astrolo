<?php $__env->startSection('body'); ?>

    <body class="login">
        <?php echo $__env->yieldContent('content'); ?>

        <!-- BEGIN: JS Assets-->
        <?php echo app('Illuminate\Foundation\Vite')('resources/js/app.js'); ?>
        <!-- END: JS Assets-->

        <?php echo $__env->yieldContent('script'); ?>
    </body>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\astrolo\resources\views////layout/login.blade.php ENDPATH**/ ?>