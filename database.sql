-- SiswaShare database. Import this file into an EMPTY database in phpMyAdmin.
-- Tables are created in order: a table must exist before another table links to it.

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE collection_points (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  campus ENUM('Pekan','Gambang') NOT NULL,
  address VARCHAR(255) NOT NULL,
  latitude DECIMAL(9,6) NOT NULL,
  longitude DECIMAL(9,6) NOT NULL,
  status ENUM('open','closed') NOT NULL DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_point (name, campus)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  category_id INT NOT NULL,
  collection_point_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  item_condition ENUM('new','good','fair') NOT NULL,
  expiry_date DATE NULL,
  status ENUM('pending','available','reserved','collected','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (category_id) REFERENCES categories(id),
  FOREIGN KEY (collection_point_id) REFERENCES collection_points(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE move_out_drives (
  id INT AUTO_INCREMENT PRIMARY KEY,
  created_by INT NOT NULL,
  collection_point_id INT NOT NULL,
  title VARCHAR(100) NOT NULL,
  drive_date DATE NOT NULL,
  description TEXT,
  FOREIGN KEY (created_by) REFERENCES users(id),
  FOREIGN KEY (collection_point_id) REFERENCES collection_points(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE item_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  item_id INT NOT NULL,
  message VARCHAR(255),
  status ENUM('pending','approved','rejected','collected') NOT NULL DEFAULT 'pending',
  request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY one_request_per_item (user_id, item_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (item_id) REFERENCES items(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data for testing. Both accounts use the password: Password123
INSERT INTO users (name, email, password_hash, role) VALUES
('Test Admin', 'admin@example.com', '$2y$10$73k.flaMDFHPvbQLvRywiuL5ZpfYV8NeLrlVMo25a24L3AhFPcngq', 'admin'),
('Test Student', 'student@example.com', '$2y$10$73k.flaMDFHPvbQLvRywiuL5ZpfYV8NeLrlVMo25a24L3AhFPcngq', 'student'),
('Second Student', 'student2@example.com', '$2y$10$73k.flaMDFHPvbQLvRywiuL5ZpfYV8NeLrlVMo25a24L3AhFPcngq', 'student');

INSERT INTO categories (name) VALUES ('Electrical'), ('Books'), ('Room items'), ('Dry food');

-- Places and coordinates are from OpenStreetMap. The group chose them as example collection points.
INSERT INTO collection_points (name, campus, address, latitude, longitude, status) VALUES
('Pusat Aktiviti Pelajar (PAP)', 'Pekan', 'Pusat Aktiviti Pelajar, UMPSA Kampus Pekan', 3.539253, 103.428223, 'open'),
('Perpustakaan UMPSA Pekan', 'Pekan', 'Perpustakaan, UMPSA Kampus Pekan', 3.543071, 103.431527, 'open'),
('Dewan Serbaguna Pekan', 'Pekan', 'Dewan Serbaguna, UMPSA Kampus Pekan', 3.541234, 103.430249, 'closed');

INSERT INTO items (user_id, category_id, collection_point_id, name, description, item_condition, status) VALUES
(2, 1, 1, 'Electric kettle', 'Works well', 'good', 'available'),
(2, 2, 2, 'Calculus textbook', 'Some highlighting', 'fair', 'available'),
(3, 3, 1, 'Clothes hangers', 'Set of 10', 'good', 'pending');

INSERT INTO move_out_drives (created_by, collection_point_id, title, drive_date, description) VALUES
(1, 1, 'Sample move-out drive', '2027-01-08', 'Bring items you no longer need');

INSERT INTO item_requests (user_id, item_id, message) VALUES (3, 1, 'May I collect this on Friday?');
