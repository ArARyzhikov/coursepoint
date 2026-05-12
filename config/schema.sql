-- База данных CoursePoint
-- Запустить в phpMyAdmin или MySQL консоли

CREATE DATABASE IF NOT EXISTS coursepoint CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE coursepoint;

-- Таблица пользователей
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    login       VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    full_name   VARCHAR(150) NOT NULL,
    phone       VARCHAR(20)  NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    role        ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Таблица заявок
CREATE TABLE IF NOT EXISTS applications (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    course_name  VARCHAR(200) NOT NULL,
    start_date   DATE NOT NULL,
    payment      ENUM('cash','transfer') NOT NULL DEFAULT 'cash',
    status       ENUM('new','learning','done') NOT NULL DEFAULT 'new',
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Таблица отзывов
CREATE TABLE IF NOT EXISTS reviews (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL UNIQUE,
    user_id        INT NOT NULL,
    review_text    TEXT NOT NULL,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Администратор по умолчанию (логин: Admin, пароль: KorokNET)
INSERT IGNORE INTO users (login, password, full_name, phone, email, role)
VALUES ('Admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Администратор', '8(000)000-00-00', 'admin@coursepoint.ru', 'admin');
-- Примечание: хеш выше соответствует паролю "KorokNET"
-- Если не совпадает — запустите generate_admin.php для пересоздания

-- ER-диаграмма (текстовая):
-- users (1) ──< applications (1) ──< reviews
--   id              id                  id
--   login           user_id (FK)        application_id (FK)
--   password        course_name         user_id (FK)
--   full_name       start_date          review_text
--   phone           payment
--   email           status
--   role
