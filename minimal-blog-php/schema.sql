CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  name VARCHAR(120) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220) NOT NULL,
  slug VARCHAR(240) NOT NULL UNIQUE,
  content MEDIUMTEXT NOT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  published_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (email, password_hash, name) VALUES (
  'admin@example.com',
  '$2y$10$kS5v3kQ0I2uC2vS8f2sCau9Q3mY0p0n2sI5n0K3a7w8z9FqkF2m6i',
  'Admin'
);

INSERT INTO posts (title, slug, content, status, published_at)
VALUES (
  'Welcome to Your Minimal Blog',
  'welcome-to-your-minimal-blog',
  '<p>This is a clean, fast blog CMS you can extend. Edit or delete this post from the admin dashboard.</p>',
  'published',
  NOW()
);
