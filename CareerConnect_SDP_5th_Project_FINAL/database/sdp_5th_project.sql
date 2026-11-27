CREATE DATABASE IF NOT EXISTS `SDP Project 4 Members` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `SDP Project 4 Members`;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 department VARCHAR(120) DEFAULT NULL,
 phone VARCHAR(30) DEFAULT NULL,
 address VARCHAR(255) DEFAULT NULL,
 university VARCHAR(180) DEFAULT NULL,
 education_level VARCHAR(180) DEFAULT NULL,
 skills TEXT DEFAULT NULL,
 area_of_interest VARCHAR(180) DEFAULT NULL,
 role ENUM('student','job_seeker','employer','admin') NOT NULL DEFAULT 'student',
 status ENUM('active','blocked') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL UNIQUE,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS skills (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL UNIQUE,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS jobs (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, employer_id INT UNSIGNED DEFAULT NULL,
 title VARCHAR(180) NOT NULL, company VARCHAR(180) NOT NULL, location VARCHAR(180) DEFAULT NULL,
 job_type ENUM('Full-time','Part-time','Internship','Remote','Contract') NOT NULL DEFAULT 'Internship',
 category VARCHAR(100) DEFAULT 'IT & Software', description TEXT NOT NULL, requirements TEXT DEFAULT NULL,
 salary VARCHAR(100) DEFAULT NULL, vacancies INT UNSIGNED DEFAULT 1, application_deadline DATE DEFAULT NULL,
 status ENUM('active','closed') NOT NULL DEFAULT 'active', created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_job_title_company(title,company), INDEX idx_jobs_status_created(status,created_at),
 CONSTRAINT fk_jobs_employer FOREIGN KEY(employer_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS applications (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id INT UNSIGNED NOT NULL,job_id INT UNSIGNED NOT NULL,
 cover_letter TEXT DEFAULT NULL,status ENUM('submitted','reviewing','shortlisted','rejected','accepted') NOT NULL DEFAULT 'submitted',
 applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,UNIQUE KEY uq_user_job_application(user_id,job_id),
 CONSTRAINT fk_app_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 CONSTRAINT fk_app_job FOREIGN KEY(job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS saved_jobs (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id INT UNSIGNED NOT NULL,job_id INT UNSIGNED NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,UNIQUE KEY uq_user_saved_job(user_id,job_id),
 CONSTRAINT fk_saved_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 CONSTRAINT fk_saved_job FOREIGN KEY(job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS user_cvs (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id INT UNSIGNED NOT NULL UNIQUE,original_name VARCHAR(255) NOT NULL,
 stored_name VARCHAR(255) NOT NULL,uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_cv_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS notifications (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id INT UNSIGNED NOT NULL,title VARCHAR(180) NOT NULL,
 message VARCHAR(500) NOT NULL,is_read TINYINT(1) NOT NULL DEFAULT 0,created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_notification_user_read(user_id,is_read,created_at),
 CONSTRAINT fk_notification_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO categories(name) VALUES('IT & Software'),('Design'),('Marketing'),('Finance'),('Engineering');
INSERT IGNORE INTO skills(name) VALUES('HTML'),('CSS'),('JavaScript'),('PHP'),('MySQL'),('Figma'),('Communication'),('Documentation');

-- Ready-to-use staff accounts. Student accounts are intentionally NOT pre-created:
-- create the five student accounts through the unchanged Register form.
INSERT INTO users(full_name,email,password_hash,department,phone,role,status) VALUES
('CareerConnect Admin','admin@sabinasstudyproject.com','$2y$12$AXdwrH5NI.VvPsebF7sAteCQhjNIQAi6aoIJmlK105cl4STlPv7XW','Administration','','admin','active'),
('Tech Solutions Employer','employer@sabinasstudyproject.com','$2y$12$YVegAC9cxyoebumg67rVIOPDMFqbVkwOrf54xPlxGKQvJA26SQDDy','Human Resources','','employer','active')
ON DUPLICATE KEY UPDATE full_name=VALUES(full_name);

SET @employer_id=(SELECT id FROM users WHERE email='employer@sabinasstudyproject.com' LIMIT 1);
INSERT INTO jobs(employer_id,title,company,location,job_type,category,description,requirements,salary,vacancies,application_deadline,status) VALUES
(@employer_id,'Junior Web Developer','Tech Solutions Ltd.','Chattogram','Internship','IT & Software','We are looking for enthusiastic candidates with basic web development knowledge.','HTML, CSS, JavaScript, PHP, MySQL','BDT 8,000–12,000',5,DATE_ADD(CURDATE(),INTERVAL 45 DAY),'active'),
(@employer_id,'Frontend Developer Intern','Creative IT','Dhaka','Internship','IT & Software','Assist in building responsive and user-friendly web interfaces.','HTML, CSS, JavaScript, Responsive Design','Negotiable',3,DATE_ADD(CURDATE(),INTERVAL 45 DAY),'active'),
(@employer_id,'PHP Developer Intern','WebTech BD','Dhaka','Internship','IT & Software','Support PHP and MySQL web application development.','PHP, MySQL, HTML, CSS','BDT 8,000–12,000',2,DATE_ADD(CURDATE(),INTERVAL 45 DAY),'active'),
(@employer_id,'UI/UX Design Intern','Design Studio','Chattogram','Internship','Design','Assist with wireframes, prototypes and usability improvements.','Figma, Wireframing, UI/UX Principles','Negotiable',2,DATE_ADD(CURDATE(),INTERVAL 45 DAY),'active'),
(@employer_id,'Software Engineering Intern','NextGen Technology','Dhaka','Internship','IT & Software','Work with the engineering team on software development tasks.','Programming Fundamentals, JavaScript, Database Basics','Negotiable',4,DATE_ADD(CURDATE(),INTERVAL 45 DAY),'active')
ON DUPLICATE KEY UPDATE description=VALUES(description),requirements=VALUES(requirements),status='active';
