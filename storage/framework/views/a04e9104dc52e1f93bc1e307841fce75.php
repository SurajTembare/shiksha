<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Admin Panel</title>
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
        .btn-add {
            padding: 10px 20px;
            background-color: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-add:hover {
            background-color: #764ba2;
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
        .table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #667eea;
            color: white;
            padding: 15px;
            text-align: left;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .actions {
            display: flex;
            gap: 10px;
        }
        .btn-edit, .btn-delete {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
        }
        .btn-edit {
            background-color: #4CAF50;
            color: white;
        }
        .btn-edit:hover {
            background-color: #45a049;
        }
        .btn-delete {
            background-color: #ff6b6b;
            color: white;
        }
        .btn-delete:hover {
            background-color: #ff5252;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>🎓 Shiksha Admin</h2>
            <ul>
                <li><a href="<?php echo e(route('admin.dashboard')); ?>">📊 Dashboard</a></li>
                <li><a href="<?php echo e(route('admin.courses.index')); ?>" class="active">📚 Courses</a></li>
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
                <h1>📚 Manage Courses</h1>
                <a href="<?php echo e(route('admin.courses.create')); ?>" class="btn-add">➕ Add New Course</a>
            </div>

            <?php if(session('success')): ?>
                <div class="success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <div class="table-container">
                <table>
                    <thead>
                                <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Duration</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($course->title); ?></td>
                                <td><?php echo e($course->category); ?></td>
                                <td><?php echo e($course->duration); ?></td>
                                <td><?php echo e($course->formattedPrice()); ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="<?php echo e(route('courses.show', $course)); ?>" class="btn-edit">👁️ Preview</a>
                                        <a href="<?php echo e(route('admin.courses.edit', $course)); ?>" class="btn-edit">✏️ Edit</a>
                                        <form action="<?php echo e(route('admin.courses.destroy', $course)); ?>" method="POST" style="display: inline;">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn-delete" onclick="return confirm('Are you sure?')">🗑️ Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color: #999;">No courses found. <a href="<?php echo e(route('admin.courses.create')); ?>">Create one</a></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\shiksha\resources\views/admin/courses/index.blade.php ENDPATH**/ ?>