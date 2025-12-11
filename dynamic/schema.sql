CREATE DATABASE resume_db;
USE resume_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE about (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section VARCHAR(50),
    content TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50),
    skill_name VARCHAR(100),
    proficiency INT DEFAULT 1,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    description TEXT,
    technologies TEXT,
    image_url VARCHAR(255),
    project_date DATE,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institution VARCHAR(100),
    degree VARCHAR(100),
    description TEXT,
    start_year YEAR,
    end_year YEAR,
    is_current BOOLEAN DEFAULT FALSE,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default user (password: password)
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$EixZaYVK1fsbw1ZfbX3OXePaWxn96pCTWGDtvTWLjuPpDv2FpKbLy')

-- Insert initial about content
INSERT INTO about (section, content) VALUES
('intro', 'Proactive Bachelor of Science in Computer Science student and active student leader seeking opportunities to apply technical knowledge and leadership skills in a real-world IT environment.'),
('interests', 'Software development, web technologies, collaborative project work, leadership, community engagement'),
('inspiration', 'Technology''s ability to solve real-world problems and improve people''s lives'),
('motto', 'Code with purpose, lead with empathy'),
('strengths', 'Adaptability, problem-solving, teamwork, attention to detail'),
('weaknesses', 'Perfectionism, sometimes taking on too many responsibilities');

-- Insert initial skills
INSERT INTO skills (category, skill_name, proficiency) VALUES
('Languages', 'Java', 4),
('Languages', 'C++', 4),
('Languages', 'Python', 3),
('Languages', 'PHP', 4),
('Web Technologies', 'HTML', 5),
('Web Technologies', 'CSS', 5),
('Web Technologies', 'JavaScript', 4),
('Web Technologies', 'Bootstrap', 4),
('Web Technologies', 'Tailwind', 3),
('Databases', 'MySQL', 4),
('Databases', 'SQLite', 3),
('Tools', 'Git & GitHub', 4),
('Tools', 'VS Code', 5),
('Tools', 'XAMPP', 4),
('Tools', 'Cursor', 3);

-- Insert initial education
INSERT INTO education (institution, degree, description, start_year, end_year, is_current) VALUES
('Emilio Aguinaldo College Cavite', 'Bachelor of Science in Computer Science', 'Expected Graduation: June 2026 | GPA: 1.20 | Relevant Coursework: Data Structures & Algorithms, Web Development, Database Systems, Object-Oriented Programming, Software Engineering', 2022, 2026, TRUE),
('University of Perpetual Help System JONELTA GMA Campus', 'Senior High School / STEM', 'With Honors', 2017, 2019, FALSE),
('Ungos National High School', 'Junior High School', 'With Honors', 2013, 2017, FALSE);