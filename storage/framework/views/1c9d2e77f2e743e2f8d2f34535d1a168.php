<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Courses - Shiksha</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
        }
        .navbar h1 {
            font-size: 1.5rem;
        }
        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .nav-links a:hover {
            background-color: rgba(255,255,255,0.2);
        }
        .logout-btn {
            padding: 10px 20px;
            background-color: #ff6b6b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .logout-btn:hover {
            background-color: #ff5252;
        }
        .main-content {
            margin-top: 80px;
            padding: 30px;
        }
        .header {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .header h2 {
            color: #667eea;
            margin-bottom: 10px;
        }
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }
        .course-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .course-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
        }
        .course-header h3 {
            margin-bottom: 10px;
        }
        .course-body {
            padding: 20px;
        }
        .course-body p {
            color: #666;
            margin-bottom: 10px;
            line-height: 1.6;
        }
        .course-meta {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            font-size: 0.9rem;
            color: #999;
        }
        .btn-enroll {
            display: block;
            background-color: #667eea;
            color: white;
            text-align: center;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 15px;
            transition: background-color 0.3s;
        }
        .btn-enroll:hover {
            background-color: #764ba2;
        }
        .empty {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🎓 Shiksha</h1>
        <div class="nav-links">
            <a href="<?php echo e(route('student.dashboard')); ?>">Dashboard</a>
            <a href="<?php echo e(route('student.courses')); ?>">Courses</a>
            <span style="margin-right: 20px;"><?php echo e(auth()->user()->name); ?></span>
            <form action="<?php echo e(route('logout')); ?>" method="POST" style="display: inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>📚 Available Courses</h2>
            <p>Choose from our wide range of courses designed to help you succeed in competitive exams.</p>
        </div>

        <div class="courses-grid">
            <?php $enrollments = $enrollments ?? []; ?>
            <?php $__empty_1 = true; $__currentLoopData = $courses ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $enrollment = $enrollments[$course->id] ?? null;
                ?>

                <div class="course-card">
                    <div class="course-header">
                        <h3><?php echo e($course->title); ?></h3>
                    </div>
                    <div class="course-body">
                        <p><?php echo e(substr($course->description, 0, 100)); ?>...</p>
                        <div class="course-meta">
                            <span>📂 <?php echo e($course->category); ?></span>
                            <span>⏱️ <?php echo e($course->duration); ?></span>
                        </div>
                        <div class="course-meta" style="margin-top: 10px;">
                            <strong><?php echo e($course->formattedPrice()); ?></strong>
                        </div>

                        <?php if($course->isPaid() && ! $enrollment): ?>
                            <form method="POST" action="<?php echo e(route('student.courses.enroll', $course)); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-enroll">Enroll / Purchase</button>
                            </form>
                        <?php else: ?>
                            <a href="<?php echo e(route('courses.show', $course)); ?>" class="btn-enroll">View Course</a>

                            <!-- <?php if($course->lectures->count()): ?>
                                <div style="margin-top:15px;">
                                    <h4>Lectures</h4>
                                    <ul>
                                        <?php $__currentLoopData = $course->lectures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lecture): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $isNew = false;
                                                if($enrollment && isset($enrollment->created_at)){
                                                    $isNew = $lecture->created_at > $enrollment->created_at;
                                                }
                                            ?>
                                            <li>
                                                <?php echo e($lecture->title); ?>

                                                <?php if($isNew): ?>
                                                    <span style="color: #fff; background: #28a745; padding:2px 6px; border-radius:4px; font-size:.8rem;">NEW</span>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?> -->
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty" style="grid-column: 1/-1;">
                    <h3>No Courses Available Yet</h3>
                    <p>Check back soon for new courses!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\shiksha\resources\views/student/courses.blade.php ENDPATH**/ ?>