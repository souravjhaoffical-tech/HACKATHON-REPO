
CREATE DATABASE joinflow_db;
USE joinflow_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('manager', 'employee') NOT NULL
);

INSERT INTO users (name, email, password, role)
VALUES ('Admin', 'admin@gmail.com', '12345', 'manager');


CREATE TABLE job_roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(100) NOT NULL
);

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    job_role_id INT NOT NULL,
    department VARCHAR(100),
    joining_date DATE,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (job_role_id) REFERENCES job_roles(id)
);

CREATE TABLE checklist_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    template_name VARCHAR(100) NOT NULL,
    job_role_id INT NOT NULL,
    FOREIGN KEY (job_role_id) REFERENCES job_roles(id)
);

CREATE TABLE template_tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    template_id INT NOT NULL,
    task_name VARCHAR(150) NOT NULL,
    description TEXT,
    days_after_joining INT DEFAULT 1,
    FOREIGN KEY (template_id) REFERENCES checklist_templates(id)
);

CREATE TABLE employee_tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    task_name VARCHAR(150) NOT NULL,
    description TEXT,
    due_date DATE,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    FOREIGN KEY (employee_id) REFERENCES employees(id)
);
