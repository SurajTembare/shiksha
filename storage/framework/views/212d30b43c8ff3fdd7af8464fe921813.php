<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Progress - Shiksha</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f5f5f5; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:white; padding:20px; display:flex; justify-content:space-between; align-items:center; position:fixed; top:0; left:0; right:0; z-index:100; }
        .navbar h1 { font-size:1.5rem; }
        .nav-links { display:flex; gap:18px; align-items:center; }
        .nav-links a { color:white; text-decoration:none; font-weight:600; }
        .logout-btn { background:#ff6b6b; border:none; color:white; padding:10px 18px; border-radius:8px; cursor:pointer; }
        .logout-btn:hover { background:#ff5252; }
        .page { max-width:1160px; margin:100px auto 40px; padding:0 24px; }
        .hero { background:white; padding:30px; border-radius:16px; box-shadow:0 12px 30px rgba(15,23,42,0.08); margin-bottom:24px; }
        .hero h2 { color:#0f172a; margin-bottom:10px; }
        .hero p { color:#475569; margin-bottom:24px; }
        .stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px; }
        .stat-card { background:#eef2ff; padding:24px; border-radius:16px; }
        .stat-card h3 { color:#1d4ed8; margin-bottom:8px; }
        .stat-card p { color:#334155; font-size:0.95rem; }
        .progress-list { display:grid; gap:20px; margin-top:24px; }
        .course-card { background:white; border-radius:16px; box-shadow:0 12px 30px rgba(15,23,42,0.08); overflow:hidden; }
        .course-card header { padding:24px; background:#eef2ff; }
        .course-card header h3 { margin-bottom:10px; color:#1e293b; }
        .course-card header p { color:#475569; }
        .course-card .course-meta { display:flex; flex-wrap:wrap; gap:12px; color:#64748b; margin-top:12px; }
        .course-card .course-meta span { background:#f8fafc; padding:8px 12px; border-radius:999px; font-size:0.85rem; }
        .course-card .progress-track { padding:24px; }
        .progress-bar { width:100%; height:16px; border-radius:999px; background:#e2e8f0; overflow:hidden; margin-top:12px; }
        .progress-fill { height:100%; border-radius:999px; background:#667eea; }
        .progress-value { display:flex; justify-content:space-between; margin-top:10px; color:#475569; font-size:0.95rem; }
        .empty-state { background:white; padding:40px; border-radius:16px; text-align:center; box-shadow:0 12px 30px rgba(15,23,42,0.08); }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🎓 Shiksha</h1>
        <div class="nav-links">
            <a href="<?php echo e(route('student.dashboard')); ?>">Dashboard</a>
            <a href="<?php echo e(route('student.courses')); ?>">Courses</a>
            <a href="<?php echo e(route('student.my_courses')); ?>">My Courses</a>
            <a href="<?php echo e(route('student.profile')); ?>">My Profile</a>
            <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>

    <main class="page">
        <section class="hero">
            <h2>Your Learning Progress</h2>
            <p>Track completed lectures, enrolled course progress, and see how much of your learning path is finished.</p>
            <div class="stats">
                <div class="stat-card">
                    <h3><?php echo e($courses->count()); ?></h3>
                    <p>Enrolled courses</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo e($totalLectures); ?></h3>
                    <p>Total lectures across enrolled courses</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo e($completedLectures); ?></h3>
                    <p>Lectures completed</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo e($completionRate); ?>%</h3>
                    <p>Overall completion rate</p>
                </div>
            </div>
        </section>

        <?php if($courses->isEmpty()): ?>
            <div class="empty-state">
                <h3>No enrolled courses yet</h3>
                <p>Enroll in a course to begin tracking your progress.</p>
                <a href="<?php echo e(route('student.courses')); ?>" style="display:inline-block;margin-top:20px;padding:12px 24px;background:#667eea;color:#fff;border-radius:12px;text-decoration:none;">Browse Courses</a>
            </div>
        <?php else: ?>
            <div class="progress-list">
                <?php $__currentLoopData = $courseProgress; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $progress): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="course-card">
                        <header>
                            <h3><?php echo e($progress->course->title); ?></h3>
                            <p><?php echo e(\Illuminate\Support\Str::limit($progress->course->description, 120)); ?></p>
                            <div class="course-meta">
                                <span><?php echo e($progress->completed); ?> / <?php echo e($progress->total); ?> lectures completed</span>
                                <span>Progress: <?php echo e($progress->rate); ?>%</span>
                            </div>
                        </header>
                        <div class="progress-track">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?php echo e($progress->rate); ?>%;"></div>
                            </div>
                            <div class="progress-value">
                                <span><?php echo e($progress->rate); ?>% Complete</span>
                                <span><?php echo e($progress->completed); ?> of <?php echo e($progress->total); ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
<?php /**PATH D:\shiksha\resources\views/student/progress.blade.php ENDPATH**/ ?>