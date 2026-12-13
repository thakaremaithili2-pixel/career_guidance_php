
CREATE DATABASE IF NOT EXISTS career_guidance;
USE career_guidance;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE assessments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    python_skill INT DEFAULT 0,
    java_skill INT DEFAULT 0,
    sql_skill INT DEFAULT 0,
    web_dev_skill INT DEFAULT 0,
    mathematics_skill INT DEFAULT 0,
    communication_skill INT DEFAULT 0,
    problem_solving_skill INT DEFAULT 0,
    interest VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


CREATE TABLE careers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    career_name VARCHAR(100) NOT NULL UNIQUE,
    required_skills TEXT,
    description TEXT,
    recommended_courses TEXT
);


CREATE TABLE recommendations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    assessment_id INT,
    career_name VARCHAR(100),
    confidence DECIMAL(5,2),
    recommended_skills TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE SET NULL
);


CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    rating TINYINT NOT NULL DEFAULT 5,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);


INSERT INTO careers (career_name, required_skills, description, recommended_courses) VALUES
('Data Analyst', 'Python, SQL, Statistics, Excel, Power BI',
 'Collects, cleans and analyzes data to help organizations make decisions.',
 'Python for Data Analysis, SQL, Data Visualization, Statistics'),
('Data Scientist', 'Python, Machine Learning, Statistics, Mathematics',
 'Builds predictive models and extracts insights from large datasets.',
 'Machine Learning, Deep Learning, Statistics, Python'),
('Web Developer', 'HTML, CSS, JavaScript, PHP, Web Development',
 'Designs and builds websites and web applications.',
 'Full Stack Web Development, JavaScript Frameworks, PHP/MySQL'),
('Software Developer', 'Java, Problem Solving, Data Structures, Algorithms',
 'Designs, builds and maintains software applications.',
 'Data Structures & Algorithms, OOP in Java, System Design'),
('Database Administrator', 'SQL, Database Design, Problem Solving',
 'Manages and maintains organizational databases.',
 'Advanced SQL, Database Administration, Cloud Databases'),
('UI/UX Designer', 'Web Development, Communication, Problem Solving',
 'Designs user-friendly interfaces and experiences for digital products.',
 'UI/UX Fundamentals, Figma, Human-Computer Interaction'),
('Business Analyst', 'Communication, SQL, Mathematics, Problem Solving',
 'Bridges business needs and technical solutions using data.',
 'Business Analytics, SQL, Communication Skills, Excel'),
('AI/ML Engineer', 'Python, Mathematics, Machine Learning, Problem Solving',
 'Builds and deploys machine learning models into production systems.',
 'Machine Learning, Deep Learning, MLOps, Python');

-- ---------------------------------------------------
-- Seed data: default admin account
-- Email: admin@careerguidance.com | Password: Admin@123
-- ---------------------------------------------------
INSERT INTO users (name, email, password, role) VALUES
('Administrator', 'admin@careerguidance.com', '$2y$10$Z6iNZiW66iFCmoy5XK/HOO.PnwOIK9Nj9b1D2ani7KtwK2AUxxxKe', 'admin');

