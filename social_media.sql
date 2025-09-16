-- Database: social_media
CREATE DATABASE IF NOT EXISTS social_media CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE social_media;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  created_at DATETIME
);

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  content TEXT,
  image_path VARCHAR(500),
  created_at DATETIME,
  likes INT DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  post_id INT,
  user_id INT,
  comment TEXT,
  created_at DATETIME,
  FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- sample user (username: alice, password: password123)
INSERT INTO users (username,password,created_at) VALUES
('alice', '$2y$10$usesomesillystringforsalt$abcdefghijklmnoqrstuv', NOW());

-- sample post (user id 1)
INSERT INTO posts (user_id,content,created_at,likes) VALUES
(1,'Welcome to Mini Social! This is a sample post.', NOW(), 0);
