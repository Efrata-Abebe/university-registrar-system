-- 1. Create Database
CREATE DATABASE IF NOT EXISTS university_registrar;
USE university_registrar;

-- 2. Users Table (Role-Based Access Control)
-- Supports FR-G-01 (Authentication) and FR-G-02 (Role Separation)
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    university_id VARCHAR(50) UNIQUE NOT NULL, -- e.g., ATR/1234/12
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL, -- Hashed passwords only
    role ENUM('student', 'registrar', 'admin', 'instructor') NOT NULL,
    department VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Academic Terms Table
-- Supports FR-A-11 (Managing academic terms/semesters)
CREATE TABLE academic_terms (
    term_id INT PRIMARY KEY AUTO_INCREMENT,
    term_name VARCHAR(50) NOT NULL, -- e.g., Semester I 2026
    is_current BOOLEAN DEFAULT FALSE,
    registration_open BOOLEAN DEFAULT TRUE,
    start_date DATE,
    end_date DATE
) ENGINE=InnoDB;

-- 4. Courses Table (Master Catalog)
CREATE TABLE courses (
    course_id INT PRIMARY KEY AUTO_INCREMENT,
    course_code VARCHAR(20) UNIQUE NOT NULL, -- e.g., CSEng-3121
    course_title VARCHAR(150) NOT NULL,
    credit_hours INT NOT NULL,
    department VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 5. Classes Table (Specific instances of courses in a term)
-- Supports FR-A-04 (Open new classes) and FR-A-07 (Set class capacity)
CREATE TABLE classes (
    class_id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT,
    term_id INT,
    instructor_id INT,
    section VARCHAR(10),
    room_number VARCHAR(50),
    schedule_day VARCHAR(50), -- e.g., Monday, Wednesday
    schedule_time TIME,
    max_capacity INT NOT NULL,
    current_enrollment INT DEFAULT 0,
    FOREIGN KEY (course_id) REFERENCES courses(course_id),
    FOREIGN KEY (term_id) REFERENCES academic_terms(term_id),
    FOREIGN KEY (instructor_id) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 6. Prerequisites Table
-- Supports FR-S-07 (Check course eligibility)
CREATE TABLE prerequisites (
    course_id INT,
    prerequisite_id INT,
    PRIMARY KEY (course_id, prerequisite_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id),
    FOREIGN KEY (prerequisite_id) REFERENCES courses(course_id)
);

-- 7. Registration Requests Table
-- Supports FR-S-03 (Add), FR-S-04 (Drop), and FR-R-01 (Approve/Reject)
CREATE TABLE registration_requests (
    request_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    class_id INT,
    request_type ENUM('add', 'drop') NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    registrar_id INT, -- Registrar who handled the request
    registrar_comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(user_id),
    FOREIGN KEY (class_id) REFERENCES classes(class_id),
    FOREIGN KEY (registrar_id) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 8. Waitlist Table
-- Supports FR-G-05 (Automatic Waitlist Enrollment)
CREATE TABLE waitlist (
    waitlist_id INT PRIMARY KEY AUTO_INCREMENT,
    class_id INT,
    student_id INT,
    priority_rank INT, -- 1 is next in line
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(class_id),
    FOREIGN KEY (student_id) REFERENCES users(user_id)
) ENGINE=InnoDB;
-- 9. Enrollments Table (Finalized Student Schedules)
-- Supports FR-S-02 (View current schedule)
CREATE TABLE enrollments (
    enrollment_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    class_id INT,
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(user_id),
    FOREIGN KEY (class_id) REFERENCES classes(class_id)
) ENGINE=InnoDB;
-- 10. Audit Logs Table
-- Supports FR-G-03 (Activity logging for security)
CREATE TABLE audit_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(255) NOT NULL, -- e.g., "Approved Add Request #45"
    table_affected VARCHAR(50),
    ip_address VARCHAR(45),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
) ENGINE=InnoDB;