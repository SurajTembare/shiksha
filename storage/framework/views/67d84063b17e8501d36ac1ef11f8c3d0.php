<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Shiksha</title>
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
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar h2 {
            margin-bottom: 30px;
            text-align: center;
            border-bottom: 2px solid rgba(255,255,255,0.3);
            padding-bottom: 15px;
        }
        .sidebar ul {
            list-style: none;
        }
        .sidebar li {
            margin-bottom: 10px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .sidebar a:hover {
            background-color: rgba(255,255,255,0.2);
        }
        .sidebar a.active {
            background-color: rgba(255,255,255,0.3);
            border-left: 4px solid white;
        }
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 30px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .header h1 {
            color: #333;
        }
        .logout-btn {
            padding: 10px 20px;
            background-color: #ff6b6b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .logout-btn:hover {
            background-color: #ff5252;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card h3 {
            color: #667eea;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        .card p {
            color: #666;
            font-size: 2rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>🎓 Shiksha Admin</h2>
            <ul>
                <li><a href="<?php echo e(route('admin.dashboard')); ?>" class="active">📊 Dashboard</a></li>
                <li><a href="<?php echo e(route('admin.courses.index')); ?>">📚 Courses</a></li>
                <li><a href="<?php echo e(route('admin.courses.create')); ?>">➕ Add Course</a></li>
                <li><a href="<?php echo e(route('admin.lectures.index')); ?>">🎥 Lectures</a></li>
                <li><a href="<?php echo e(route('admin.lectures.create')); ?>">➕ Add Lecture</a></li>
                <li><a href="<?php echo e(route('home')); ?>" target="_blank">🌐 View Website</a></li>
            </ul>
            <form action="<?php echo e(route('logout')); ?>" method="POST" style="margin-top: 30px;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="width: 100%; padding: 10px; background: rgba(255,255,255,0.2); color: white; border: none; border-radius: 5px; cursor: pointer;">Logout</button>
            </form>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>Admin Dashboard</h1>
                <p style="color: #666;">Welcome, <?php echo e(auth()->user()->name); ?></p>
            </div>

            <div class="dashboard-grid">
                <div class="card">
                    <h3>Courses</h3>
                    <p><?php echo e($courseCount ?? 0); ?></p>
                </div>
                <div class="card">
                    <h3>Lectures</h3>
                    <p><?php echo e($lectureCount ?? 0); ?></p>
                </div>
                <div class="card">
                    <h3>Students</h3>
                    <p><?php echo e($studentCount ?? 0); ?></p>
                </div>
            </div>

            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <h2>Quick Links</h2>
                <ul style="list-style: none; margin-top: 15px;">
                    <li style="margin-bottom: 10px;"><a href="<?php echo e(route('admin.courses.index')); ?>" style="color: #667eea; text-decoration: none;">View all Courses →</a></li>
                    <li style="margin-bottom: 10px;"><a href="<?php echo e(route('admin.lectures.index')); ?>" style="color: #667eea; text-decoration: none;">View all Lectures →</a></li>
                    <li><a href="<?php echo e(route('admin.courses.create')); ?>" style="color: #667eea; text-decoration: none;">Create New Course →</a></li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\shiksha\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>