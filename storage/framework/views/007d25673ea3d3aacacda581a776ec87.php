<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Shiksha</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .container { width: 100%; max-width: 420px; background: white; border-radius: 20px; padding: 36px; box-shadow: 0 24px 80px rgba(0,0,0,0.16); }
        h2 { color: #334155; margin-bottom: 18px; text-align: center; }
        p { color: #475569; margin-bottom: 24px; line-height: 1.6; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #334155; }
        input { width: 100%; padding: 14px 16px; border: 1px solid #d1d5db; border-radius: 12px; margin-bottom: 16px; }
        button { width: 100%; padding: 14px 16px; border: none; border-radius: 12px; background: #667eea; color: white; font-weight: 700; cursor: pointer; }
        .message { background: #eef2ff; border: 1px solid #c7d2fe; color: #3730a3; padding: 14px 16px; border-radius: 12px; margin-bottom: 16px; }
        .links { text-align: center; margin-top: 18px; }
        .links a { color: #667eea; text-decoration: none; }
        .error { color: #dc2626; font-size: 0.95rem; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Forgot your password?</h2>
        <p>Enter your email address and we will generate a reset link for your account.</p>

        <?php if(session('status')): ?>
            <div class="message"><?php echo e(session('status')); ?></div>
        <?php endif; ?>
        <?php if(session('resetUrl')): ?>
            <div class="message">Reset link: <a href="<?php echo e(session('resetUrl')); ?>"><?php echo e(session('resetUrl')); ?></a></div>
        <?php endif; ?>

        <form action="<?php echo e(route('password.email')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <button type="submit">Generate reset link</button>
        </form>

        <div class="links">
            <p><a href="<?php echo e(route('login')); ?>">Back to login</a></p>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\shiksha\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>