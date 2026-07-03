CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE projects (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE resources (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE records (
  id INT AUTO_INCREMENT,
  project_id INT NOT NULL,
  resource_id INT NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (project_id),
  KEY (resource_id),
  CONSTRAINT fk_project FOREIGN KEY (project_id) REFERENCES projects (id),
  CONSTRAINT fk_resource FOREIGN KEY (resource_id) REFERENCES resources (id)
);

CREATE TABLE user_projects (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  project_id INT NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'user',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (project_id),
  CONSTRAINT fk_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_project FOREIGN KEY (project_id) REFERENCES projects (id)
);

INSERT INTO users (username, email, password, role) VALUES
  ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO projects (name, description) VALUES
  ('Project 1', 'This is project 1'),
  ('Project 2', 'This is project 2');

INSERT INTO resources (name, description) VALUES
  ('Resource 1', 'This is resource 1'),
  ('Resource 2', 'This is resource 2');

INSERT INTO records (project_id, resource_id, description) VALUES
  (1, 1, 'This is record 1'),
  (1, 2, 'This is record 2'),
  (2, 1, 'This is record 3'),
  (2, 2, 'This is record 4');

INSERT INTO user_projects (user_id, project_id, role) VALUES
  (1, 1, 'admin'),
  (1, 2, 'admin');