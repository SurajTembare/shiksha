<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - Shiksha</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; display:flex; justify-content:space-between; align-items:center; position:fixed; inset:0 0 auto 0; z-index:100; }
        .navbar h1 { font-size:1.5rem; }
        .nav-links { display:flex; align-items:center; gap:18px; }
        .nav-links a { color:white; text-decoration:none; font-weight:600; }
        .nav-links a:hover { text-decoration:underline; }
        .logout-btn { background:#ff6b6b; border:none; color:white; padding:10px 18px; border-radius:8px; cursor:pointer; }
        .page { max-width:1140px; margin: 100px auto 40px; padding: 0 24px; }
        .header { margin-bottom:28px; }
        .header h2 { color:#1e293b; font-size:2rem; margin-bottom:10px; }
        .header p { color:#475569; }
        .course-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:24px; }
        .course-card { background:white; border-radius:16px; box-shadow:0 12px 30px rgba(15,23,42,0.08); overflow:hidden; }
        .course-card header { padding:24px; background:#eef2ff; }
        .course-card header h3 { margin-bottom:10px; font-size:1.3rem; color:#3730a3; }
        .course-card header p { color:#475569; font-size:0.95rem; }
        .course-card footer { padding:20px 24px 24px; }
        .course-meta { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:16px; color:#64748b; }
        .course-meta span { background:#f8fafc; padding:8px 12px; border-radius:999px; font-size:0.85rem; }
        .lecture-row { display:flex; justify-content:space-between; padding:14px 0; border-top:1px solid #e2e8f0; }
        .lecture-row:first-child { border-top:none; }
        .lecture-label { color:#0f172a; font-weight:600; }
        .lecture-badge { background:#dbeafe; color:#1d4ed8; padding:5px 10px; border-radius:999px; font-size:0.8rem; }
        .btn-link { display:inline-block; margin-top:12px; background:#667eea; color:white; padding:10px 18px; border-radius:10px; text-decoration:none; }
        .empty { background:white; border-radius:16px; padding:40px; text-align:center; box-shadow:0 12px 30px rgba(15,23,42,0.08); }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🎓 Shiksha</h1>
        <div class="nav-links">
            <a href="<?php echo e(route('student.dashboard')); ?>">Dashboard</a>
            <a href="<?php echo e(route('student.profile')); ?>">My Profile</a>
            <a href="<?php echo e(route('student.courses')); ?>">Courses</a>
            <a href="<?php echo e(route('student.my_courses')); ?>">My Courses</a>
            <a href="<?php echo e(route('student.profile')); ?>" style="font-weight:700;"><?php echo e(auth()->user()->name); ?></a>
            <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>

    <main class="page">
        <div class="header">
            <h2>My Enrolled Courses</h2>
            <p>Continue learning from the courses you enrolled in. Free lectures are available instantly; paid courses unlock all lessons once enrolled.</p>
        </div>

        <?php if($courses->isEmpty()): ?>
            <div class="empty">
                <h3>No enrolled courses yet</h3>
                <p>Enroll in a paid course to see it here.</p>
                <a href="<?php echo e(route('student.courses')); ?>" class="btn-link">Browse Courses</a>
            </div>
        <?php else: ?>
            <div class="course-grid">
                <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="course-card">
                        <header>
                            <h3><?php echo e($course->title); ?></h3>
                            <p><?php echo e(\Illuminate\Support\Str::limit($course->description, 120)); ?></p>
                        </header>
                        <footer>
                            <div class="course-meta">
                                <span>Category: <?php echo e($course->category); ?></span>
                                <span>Duration: <?php echo e($course->duration); ?></span>
                                <span><?php echo e($course->formattedPrice()); ?></span>
                            </div>

                            <?php $__currentLoopData = $course->lectures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lecture): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="lecture-row">
                                    <div>
                                        <div class="lecture-label"><?php echo e($lecture->order); ?>. <?php echo e($lecture->title); ?></div>
                                        <div style="color:#64748b; font-size:0.88rem;"><?php echo e($lecture->isFree() ? 'Free' : 'Paid'); ?> lecture</div>
                                    </div>
                                    <a href="<?php echo e(route('courses.lecture', [$course, $lecture])); ?>" class="lecture-badge">Watch</a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </footer>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
<?php /**PATH D:\shiksha\resources\views/student/my_courses.blade.php ENDPATH**/ ?>