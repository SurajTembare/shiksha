<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shiksha - Competitive Exam Prep</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #334155;
            min-height: 100vh;
        }
        .page-header {
            padding: 40px 20px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
        }
        .page-header h1 {
            font-size: 3rem;
            margin-bottom: 10px;
        }
        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        .nav-buttons {
            margin-top: 25px;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .nav-buttons a {
            display: inline-block;
            padding: 12px 28px;
            border-radius: 999px;
            font-weight: 700;
            color: #1e293b;
            background: white;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .nav-buttons a:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.14);
        }
        .content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px 80px;
        }
        .stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 30px;
        }
        .stat-card {
            background: white;
            flex: 1 1 240px;
            min-width: 240px;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            text-align: center;
        }
        .stat-card h2 {
            font-size: 2.75rem;
            color: #334155;
        }
        .stat-card p {
            color: #64748b;
            margin-top: 10px;
            line-height: 1.7;
        }
        .courses-grid {
            display: grid;
            gap: 24px;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            margin-top: 40px;
        }
        .course-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 18px 50px rgba(15, 23, 42, 0.08);
            position: relative;
            overflow: hidden;
        }
        .course-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.05));
            pointer-events: none;
        }
        .course-card h3 {
            margin-bottom: 14px;
            font-size: 1.45rem;
            color: #0f172a;
            position: relative;
        }
        .course-card p {
            color: #475569;
            line-height: 1.75;
            position: relative;
        }
        .course-meta {
            display: flex;
            justify-content: space-between;
            margin-top: 18px;
            gap: 12px;
            flex-wrap: wrap;
            position: relative;
        }
        .course-meta span {
            font-size: 0.95rem;
            color: #64748b;
        }
        .footer-note {
            margin-top: 50px;
            text-align: center;
            color: #64748b;
        }
    </style>
</head>
<body>
    <header class="page-header">
        <h1>Shiksha</h1>
        <p>Explore competitive exam courses, track progress, and prepare smarter.</p>
        <div class="nav-buttons">
            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('login')); ?>">Login</a>
                <a href="<?php echo e(route('register')); ?>">Student Register</a>
                <a href="<?php echo e(route('admin.login')); ?>">Admin Login</a>
            <?php else: ?>
                <?php if(auth()->user()->isAdmin()): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>">Admin Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo e(route('student.dashboard')); ?>">Student Dashboard</a>
                <?php endif; ?>
                <a href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;"><?php echo csrf_field(); ?></form>
            <?php endif; ?>
        </div>
    </header>

    <main class="content">
        <div class="stats">
            <div class="stat-card">
                <h2><?php echo e($courses->count()); ?></h2>
                <p>Available courses to help you prepare for competitive exams.</p>
            </div>
            <div class="stat-card">
                <h2>100+</h2>
                <p>Expert-designed lessons and lectures to support your learning journey.</p>
            </div>
            <div class="stat-card">
                <h2>24/7</h2>
                <p>Access your study materials anytime from anywhere.</p>
            </div>
        </div>

        <section class="courses-grid">
            <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="course-card">
                    <h3><?php echo e($course->title); ?></h3>
                    <p><?php echo e(Str::limit($course->description, 140)); ?></p>
                    <div class="course-meta">
                        <span>Category: <?php echo e($course->category); ?></span>
                        <span>Duration: <?php echo e($course->duration); ?></span>
                    </div>
                    <div style="margin-top: 15px;">
                        <a href="<?php echo e(route('courses.show', $course)); ?>" class="course-link">View Preview</a>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <article class="course-card">
                    <h3>No courses available yet</h3>
                    <p>The admin has not added any courses. Please check back later.</p>
                </article>
            <?php endif; ?>
        </section>

        <div class="footer-note">
            <p>Welcome to the Shiksha website preview. This page displays the current course offerings.</p>
        </div>
    </main>
</body>
</html>
<?php /**PATH D:\shiksha\resources\views/welcome.blade.php ENDPATH**/ ?>