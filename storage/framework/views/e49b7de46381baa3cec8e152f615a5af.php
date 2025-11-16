<?php $__env->startSection('body'); ?>

    <body class="py-5 md:py-0">
        <?php echo $__env->yieldContent('content'); ?>

        <!-- BEGIN: JS Assets-->
        <script src="https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/markerclusterer.js" defer>
        </script>
        
        <?php echo app('Illuminate\Foundation\Vite')('resources/js/app.js'); ?>
        <!-- END: JS Assets-->

        <?php echo $__env->yieldContent('script'); ?>

    </body>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\astrolo\resources\views////layout/main.blade.php ENDPATH**/ ?>