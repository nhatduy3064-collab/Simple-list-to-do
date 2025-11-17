<?php
require_once 'config/SessionManager.php';
require_once 'models/TaskModel.php';

SessionManager::requireLogin();

$currentUserId = SessionManager::getCurrentUserId();
$currentUsername = SessionManager::getCurrentUsername();

$taskModel = new TaskModel();

$statusFilter = $_GET['status'] ?? 'all';
$sortBy = $_GET['sort'] ?? 'due_date';

$allTasks = $taskModel->getAllTasksForUser($currentUserId, $statusFilter, $sortBy);

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $taskTitle = trim($_POST['title'] ?? '');
                $taskDescription = trim($_POST['description'] ?? '');
                $dueDate = $_POST['due_date'] ?? '';
                
                if (!empty($taskTitle)) {
                    $taskModel->createNewTask($currentUserId, $taskTitle, $taskDescription, $dueDate);
                    $successMessage = 'Task created successfully!';
                    header('Location: index.php?status=' . $statusFilter . '&sort=' . $sortBy);
                    exit();
                } else {
                    $errorMessage = 'Task title is required.';
                }
                break;
                
            case 'update':
                $taskId = $_POST['task_id'] ?? 0;
                $taskTitle = trim($_POST['title'] ?? '');
                $taskDescription = trim($_POST['description'] ?? '');
                $dueDate = $_POST['due_date'] ?? '';
                $taskStatus = $_POST['status'] ?? 'pending';
                
                if (!empty($taskTitle)) {
                    $taskModel->updateTask($taskId, $currentUserId, $taskTitle, $taskDescription, $dueDate, $taskStatus);
                    $successMessage = 'Task updated successfully!';
                    header('Location: index.php?status=' . $statusFilter . '&sort=' . $sortBy);
                    exit();
                }
                break;
                
            case 'delete':
                $taskId = $_POST['task_id'] ?? 0;
                $taskModel->deleteTask($taskId, $currentUserId);
                $successMessage = 'Task deleted successfully!';
                header('Location: index.php?status=' . $statusFilter . '&sort=' . $sortBy);
                exit();
                break;
        }
    }
}

$allTasks = $taskModel->getAllTasksForUser($currentUserId, $statusFilter, $sortBy);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks - TaskFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .task-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            border-radius: 15px;
        }
        .task-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .status-badge {
            font-size: 0.75rem;
            padding: 0.35rem 0.75rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(0,0,0,0.2);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-check2-square me-2"></i>TaskFlow
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Xin chào, <?php echo htmlspecialchars($currentUsername); ?>!</span>
                <a class="btn btn-outline-light btn-sm" href="logout.php">
                    <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                </a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white fw-bold">
                <i class="bi bi-list-task me-2"></i>Danh sách công việc
            </h2>
            <button type="button" class="btn btn-light btn-lg" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                <i class="bi bi-plus-circle me-2"></i>Thêm công việc mới
            </button>
        </div>
        
        <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i><?php echo htmlspecialchars($successMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($errorMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-2"></i><?php echo htmlspecialchars($errorMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="card mb-4" style="background: rgba(255,255,255,0.95); border-radius: 15px;">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Lọc theo trạng thái</label>
                        <form method="GET">
                            <select name="status" class="form-select" onchange="this.form.submit()">
                                <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>Tất cả</option>
                                <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Chờ xử lý</option>
                                <option value="in_progress" <?php echo $statusFilter === 'in_progress' ? 'selected' : ''; ?>>Đang thực hiện</option>
                                <option value="completed" <?php echo $statusFilter === 'completed' ? 'selected' : ''; ?>>Hoàn thành</option>
                            </select>
                            <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sortBy); ?>">
                        </form>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Sắp xếp theo</label>
                        <form method="GET">
                            <select name="sort" class="form-select" onchange="this.form.submit()">
                                <option value="due_date" <?php echo $sortBy === 'due_date' ? 'selected' : ''; ?>>Ngày hết hạn</option>
                                <option value="created_at" <?php echo $sortBy === 'created_at' ? 'selected' : ''; ?>>Ngày tạo</option>
                                <option value="title" <?php echo $sortBy === 'title' ? 'selected' : ''; ?>>Tiêu đề</option>
                            </select>
                            <input type="hidden" name="status" value="<?php echo htmlspecialchars($statusFilter); ?>">
                        </form>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Tổng: <strong><?php echo count($allTasks); ?></strong> công việc
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (empty($allTasks)): ?>
            <div class="card text-center py-5" style="background: rgba(255,255,255,0.95); border-radius: 15px;">
                <div class="card-body">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                    <h5 class="mt-3 text-muted">Chưa có công việc nào</h5>
                    <p class="text-muted">Nhấn nút "Thêm công việc mới" để bắt đầu!</p>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($allTasks as $task): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card task-card h-100 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title mb-0 fw-bold"><?php echo htmlspecialchars($task['title']); ?></h5>
                                    <span class="badge status-badge bg-<?php 
                                        echo $task['status'] === 'completed' ? 'success' : 
                                            ($task['status'] === 'in_progress' ? 'warning' : 'secondary'); 
                                    ?>">
                                        <?php 
                                            $statusText = [
                                                'pending' => 'Chờ xử lý',
                                                'in_progress' => 'Đang thực hiện',
                                                'completed' => 'Hoàn thành'
                                            ];
                                            echo $statusText[$task['status']] ?? $task['status'];
                                        ?>
                                    </span>
                                </div>
                                
                                <?php if ($task['description']): ?>
                                    <p class="card-text text-muted small mb-3">
                                        <i class="bi bi-file-text me-1"></i>
                                        <?php echo htmlspecialchars($task['description']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($task['due_date']): ?>
                                    <p class="card-text mb-3">
                                        <i class="bi bi-calendar-event me-1 text-primary"></i>
                                        <small class="text-muted">Hạn: <?php echo date('d/m/Y', strtotime($task['due_date'])); ?></small>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="d-flex gap-2 mt-auto">
                                    <button type="button" class="btn btn-sm btn-primary flex-fill" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editModal<?php echo $task['id']; ?>">
                                        <i class="bi bi-pencil me-1"></i>Sửa
                                    </button>
                                    <form method="POST" class="flex-fill" onsubmit="return confirm('Bạn có chắc muốn xóa công việc này?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger w-100">
                                            <i class="bi bi-trash me-1"></i>Xóa
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?php echo $task['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title">
                                        <i class="bi bi-pencil-square me-2"></i>Sửa công việc
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Tiêu đề</label>
                                            <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($task['title']); ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Mô tả</label>
                                            <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($task['description'] ?? ''); ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Ngày hết hạn</label>
                                            <input type="date" class="form-control" name="due_date" value="<?php echo $task['due_date'] ? date('Y-m-d', strtotime($task['due_date'])) : ''; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Trạng thái</label>
                                            <select class="form-select" name="status">
                                                <option value="pending" <?php echo $task['status'] === 'pending' ? 'selected' : ''; ?>>Chờ xử lý</option>
                                                <option value="in_progress" <?php echo $task['status'] === 'in_progress' ? 'selected' : ''; ?>>Đang thực hiện</option>
                                                <option value="completed" <?php echo $task['status'] === 'completed' ? 'selected' : ''; ?>>Hoàn thành</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-lg me-1"></i>Cập nhật
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Add Task Modal -->
    <div class="modal fade" id="addTaskModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle me-2"></i>Thêm công việc mới
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tiêu đề <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" placeholder="Nhập tiêu đề công việc" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mô tả</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Nhập mô tả chi tiết (tùy chọn)"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ngày hết hạn</label>
                            <input type="date" class="form-control" name="due_date">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg me-1"></i>Thêm công việc
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
