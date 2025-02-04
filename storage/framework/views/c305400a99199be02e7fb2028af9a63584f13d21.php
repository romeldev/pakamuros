

<?php $__env->startSection('content'); ?>
    <?php
        $user = Auth::user()->append(['ApellidosNombres','ApiTokenAuthorization']);
        $user->IdMedico = $user->medico? $user->medico->IdMedico: null;

        $maestras = Modules\Repo\Models\Repo::maestras();

        $empleado = Modules\Common\Models\Empleado::find($user->IdEmpleado);

        $roles = $empleado->roles->map(function($x) {
            return [
                'IdRol' => $x->IdRol,
                'Nombre' => $x->Nombre,
            ];
        });
    ?>

    <app-component
        :user="<?php echo e(json_encode($user)); ?>"
        :roles="<?php echo e($roles->toJson()); ?>"

        :items="<?php echo e(json_encode($user->BarItems()->get())); ?>"
        :groups="<?php echo e(json_encode($user->BarGroups()->pluck('Clave')->toArray())); ?>"
        :cargos="<?php echo e(json_encode($user->cargos->pluck('Cargo')->toArray())); ?>"
        :specials="<?php echo e(json_encode($user->SpecialPermissions()->get())); ?>"
        :reportes="<?php echo e(json_encode($user->ReportPermissions()->get())); ?>"
        :env="<?php echo e(json_encode(config("app.env"))); ?>"
        :maestras="<?php echo e(json_encode($maestras)); ?>"
        :config="<?php echo e(json_encode(App\System::config())); ?>"
    />
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.spa', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\developer\laravel\pakamuros-deploy\resources\views/spa.blade.php ENDPATH**/ ?>