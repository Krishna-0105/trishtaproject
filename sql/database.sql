CREATE DATABASE IF NOT EXISTS teach_for_country;

USE teach_for_country;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('volunteer', 'school') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    age INT,
    dob DATE,
    education VARCHAR(100),
    profession VARCHAR(100),
    reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE vacancies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_name VARCHAR(200) NOT NULL,
    school_address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    grade_level VARCHAR(50) NOT NULL,
    num_teachers INT NOT NULL,
    contact_person VARCHAR(100) NOT NULL,
    contact_email VARCHAR(100) NOT NULL,
    contact_phone VARCHAR(20) NOT NULL,
    additional_info TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (fullname, email, password, user_type) VALUES 
('Admin User', 'admin@teachforcountry.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'volunteer');

INSERT INTO vacancies (school_name, school_address, city, state, pincode, subject, grade_level, num_teachers, contact_person, contact_email, contact_phone, additional_info) VALUES
('Government Primary School Delhi', 'Sector 12, Dwarka', 'New Delhi', 'Delhi', '110075', 'Mathematics', '6-8', 2, 'Rajesh Kumar', 'rajesh.kumar@school.gov.in', '9876543210', 'Preference for candidates with experience in interactive teaching methods'),
('Government High School Mumbai', 'Andheri West', 'Mumbai', 'Maharashtra', '400058', 'English', '9-10', 1, 'Priya Sharma', 'priya.sharma@school.gov.in', '9823456789', 'Weekend classes available'),
('Government Secondary School Bangalore', 'Whitefield Road', 'Bangalore', 'Karnataka', '560066', 'Science', '8-10', 3, 'Suresh Reddy', 'suresh.reddy@school.gov.in', '9900112233', 'Looking for enthusiastic teachers with practical science knowledge');