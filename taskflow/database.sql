-- Database: taskflow_db
-- Create database
CREATE DATABASE IF NOT EXISTS taskflow_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE taskflow_db;

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: tasks
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    due_date DATE,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data
INSERT INTO users (username, password, email) VALUES
('nguyen_van_a', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'nguyenvana@gmail.com'),
('tran_thi_b', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'tranthib@gmail.com'),
('le_quan_tri', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'lequantri@gmail.com');

-- Note: Password for all sample users is 'password'

INSERT INTO tasks (user_id, title, description, due_date, status) VALUES
(1, 'Hoàn thành dự án PHP', 'Hoàn thiện ứng dụng quản lý công việc', '2024-12-31', 'in_progress'),
(1, 'Học thiết kế cơ sở dữ liệu', 'Nghiên cứu MySQL và các mối quan hệ database', '2024-12-15', 'pending'),
(1, 'Rà soát mã nguồn', 'Kiểm tra và tối ưu hóa code', '2024-12-20', 'pending'),
(2, 'Thiết kế giao diện người dùng', 'Tạo mockup và wireframe cho giao diện', '2024-12-25', 'completed'),
(2, 'Viết tài liệu hướng dẫn', 'Tài liệu hóa các tính năng của ứng dụng', '2024-12-30', 'in_progress'),
(3, 'Cấu hình máy chủ', 'Thiết lập và cấu hình server sản xuất', '2024-12-18', 'pending');

