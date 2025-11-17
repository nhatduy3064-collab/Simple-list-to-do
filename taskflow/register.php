<?php
require_once 'config/SessionManager.php';
require_once 'models/UserModel.php';

SessionManager::startSession();

if (SessionManager::isUserLoggedIn()) {
    header('Location: index.php');
    exit();
}

$errorMessage = '';
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userName = trim($_POST['username'] ?? '');
    $emailAddress = trim($_POST['email'] ?? '');
    $plainPassword = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($userName) || empty($plainPassword)) {
        $errorMessage = 'Username and password are required.';
    } elseif ($plainPassword !== $confirmPassword) {
        $errorMessage = 'Passwords do not match.';
    } elseif (strlen($plainPassword) < 6) {
        $errorMessage = 'Password must be at least 6 characters.';
    } else {
        $userModel = new UserModel();
        
        if ($userModel->checkUsernameExists($userName)) {
            $errorMessage = 'Username already exists.';
        } elseif (!empty($emailAddress) && $userModel->checkEmailExists($emailAddress)) {
            $errorMessage = 'Email already exists.';
        } else {
            try {
                $userModel->createNewUser($userName, $emailAddress ?: null, $plainPassword);
                $successMessage = 'Registration successful! You can now login.';
            } catch (Exception $e) {
                $errorMessage = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Todo App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h2 class="card-title text-center mb-4">Create Account</h2>
                        
                        <?php if ($errorMessage): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
                        <?php endif; ?>
                        
                        <?php if ($successMessage): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($successMessage); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email (Optional)</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 mb-3">Register</button>
                        </form>
                        
                        <div class="text-center">
                            <a href="login.php">Already have an account? Login here</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

