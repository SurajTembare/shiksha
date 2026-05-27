<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Shiksha</title>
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
        .container {
            display: flex;
            min-height: 100vh;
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
            align-items: center;
            gap: 20px;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 600;
        }
        .nav-links a:hover {
            text-decoration: underline;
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
            width: 100%;
        }
        .welcome {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .welcome h2 {
            color: #667eea;
            margin-bottom: 10px;
        }
        .welcome p {
            color: #666;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .card h3 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }
        .card p {
            color: #666;
            line-height: 1.6;
        }
        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🎓 Shiksha</h1>
        <div class="nav-links">
            <a href="<?php echo e(route('student.dashboard')); ?>">Dashboard</a>
            <a href="<?php echo e(route('student.profile')); ?>">My Profile</a>
            <a href="<?php echo e(route('student.courses')); ?>">Courses</a>
            <a href="<?php echo e(route('student.my_courses')); ?>">My Courses</a>
            <a href="<?php echo e(route('student.profile')); ?>" style="font-weight:700;"><?php echo e(auth()->user()->name); ?></a>
            <form action="<?php echo e(route('logout')); ?>" method="POST" style="display: inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="welcome">
            <h2>Welcome to Your Student Dashboard</h2>
            <p>Access courses, lectures, and track your competitive exam preparation progress.</p>
        </div>

        <div class="dashboard-grid">
            <a href="<?php echo e(route('student.courses')); ?>" style="text-decoration: none;">
                <div class="card">
                    <div class="card-icon">📚</div>
                    <h3>Browse Courses</h3>
                    <p>Explore all available courses for competitive exam preparation. Choose courses that match your goals.</p>
                </div>
            </a>

            <a href="<?php echo e(route('student.profile')); ?>" style="text-decoration: none;">
                <div class="card">
                    <div class="card-icon">👤</div>
                    <h3>My Profile</h3>
                    <p>View and edit your student profile, upload a profile image, and manage your account details.</p>
                </div>
            </a>

            <a href="<?php echo e(route('student.my_courses')); ?>" style="text-decoration: none;">
                <div class="card">
                    <div class="card-icon">🎓</div>
                    <h3>My Courses</h3>
                    <p>View courses you have enrolled in and continue watching lessons from your learning list.</p>
                </div>
            </a>

            <a href="<?php echo e(route('student.progress')); ?>" style="text-decoration: none;">
                <div class="card">
                    <div class="card-icon">📊</div>
                    <h3>My Progress</h3>
                    <p>Track your learning progress, completed lectures, and overall performance in various courses.</p>
                </div>
            </a>

            <div class="card">
                <div class="card-icon">🎯</div>
                <h3>My Certificates</h3>
                <p>View certificates earned upon completing courses and achieving milestones.</p>
            </div>

            <div class="card">
                <div class="card-icon">❓</div>
                <h3>FAQs & Support</h3>
                <p>Get answers to common questions and reach out to our support team for assistance.</p>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\shiksha\resources\views/student/dashboard.blade.php ENDPATH**/ ?>