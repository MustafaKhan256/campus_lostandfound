CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(150) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role VARCHAR(20) NOT NULL DEFAULT 'student',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)ENGINE=InnoDB;
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY,category_name VARCHAR(100) NOT NULL)ENGINE=InnoDB;
CREATE TABLE items(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,category_id INT NOT NULL,title VARCHAR(150) NOT NULL,description TEXT NOT NULL,type VARCHAR(20) NOT NULL,location VARCHAR(150) NOT NULL,item_date DATE NOT NULL,image VARCHAR(255),status VARCHAR(30) NOT NULL DEFAULT 'Active',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(category_id) REFERENCES categories(id))ENGINE=InnoDB;
INSERT INTO categories(category_name) VALUES('Electronics'),('Documents'),('Books'),('Bags'),('Personal Belongings'),('Accessories'),('Other');
INSERT INTO users(name,email,password,role) VALUES('Admin','admin@campus.test','$2y$12$G9cjXbXJifpvgZMNf33lDOgPppWuRRhMysc.Ph7FrgYn3OkWlbmAu','admin');
