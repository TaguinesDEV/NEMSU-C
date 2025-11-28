-- ===========================================
-- 1. FACULTY TABLE
-- ===========================================
CREATE TABLE faculty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    department ENUM('CS','IT','CPE') NOT NULL,
    role ENUM('admin', 'faculty') NOT NULL DEFAULT 'faculty'
) ENGINE=InnoDB;

-- ===========================================
-- 2. SUBJECTS TABLE (must come BEFORE faculty_subjects)
-- ===========================================
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(50) NOT NULL,
    subject_name VARCHAR(150) NOT NULL, 
    lec_hours INT,
    lab_hours INT,
    units INT,
    semester VARCHAR(20),
    year_level INT,
    prerequisites VARCHAR(150),
    department ENUM('CS','IT','CPE') NOT NULL,
    UNIQUE(course_code, department)
) ENGINE=InnoDB;

-- ===========================================
-- 3. FACULTY-SUBJECTS (many-to-many)
-- ===========================================
CREATE TABLE faculty_subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT NOT NULL,
    subject_id INT NOT NULL,
    CONSTRAINT uq_faculty_subject UNIQUE(faculty_id, subject_id),
    FOREIGN KEY (faculty_id) REFERENCES faculty(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===========================================
-- 4. STUDENTS TABLE
-- ===========================================
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    middle_name VARCHAR(100),
    last_name VARCHAR(100) NOT NULL,
    suffix VARCHAR(10),
    department ENUM('CS','IT','CPE') NOT NULL,
    year_level VARCHAR(20),
    course VARCHAR(100),
    email VARCHAR(150),
    status ENUM('New Student','Regular','Irregular','Transferee','Old Student') DEFAULT 'New Student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ===========================================
-- 5. GRADES TABLE
-- ===========================================
CREATE TABLE grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    subject_code VARCHAR(50) NOT NULL,
    subject_name VARCHAR(150) NOT NULL,
    grade VARCHAR(10),
    semester VARCHAR(20),
    school_year VARCHAR(20),
    added_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===========================================
-- 6. ANNOUNCEMENTS
-- ===========================================
CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================
-- Insert CPE Prospectus
-- First Year, First Semester
-- =====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('MATH1', 'Advanced Algebra and Trigonometry', 3, 0, 3, '1st Sem', 1, '', 'CPE'),
('MATH2', 'Calculus 1', 3, 0, 3, '1st Sem', 1, '', 'CPE'),
('CHEM1', 'Chemistry for Engineers', 3, 3, 4, '1st Sem', 1, '', 'CPE'),
('CPE1', 'Computer Hardware Fundamentals', 0, 3, 1, '1st Sem', 1, '', 'CPE'),
('CPE2', 'Programming Logic and Design', 0, 6, 2, '1st Sem', 1, '', 'CPE'),
('GE-MMW', 'Mathematics in the Modern World', 3, 0, 3, '1st Sem', 1, '', 'CPE'),
('GE-STS', 'Science, Technology, and Society', 3, 0, 3, '1st Sem', 1, '', 'CPE'),
('GE-US', 'Understanding the Self', 3, 0, 3, '1st Sem', 1, '', 'CPE'),
('PATH-FIT1', 'Movement Competency Training', 2, 0, 2, '1st Sem', 1, '', 'CPE'),
('NSTP1', 'National Service Training Program 1', 3, 0, 3, '1st Sem', 1, '', 'CPE');

-- FIRST YEAR - Second Semester
-- =====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('MATH3', 'Calculus 2', 3, 0, 3, '2nd Sem', 1, 'Calculus 1', 'CPE'),
('PHYS1', 'Physics for Engineers', 3, 3, 4, '2nd Sem', 1, 'Calculus 1', 'CPE'),
('CPE3', 'Computer Engineering as a Discipline', 1, 0, 1, '2nd Sem', 1, 'CPE1', 'CPE'),
('CPE4', 'Object Oriented Programming', 0, 6, 2, '2nd Sem', 1, 'CPE2', 'CPE'),
('MATH4', 'Engineering Data Analysis', 3, 0, 3, '2nd Sem', 1, 'Calculus 1', 'CPE'),
('CPE5', 'Discrete Mathematics', 3, 0, 3, '2nd Sem', 1, 'Calculus 1', 'CPE'),
('GE-RPH', 'Readings in Philippine History', 3, 0, 3, '2nd Sem', 1, '', 'CPE'),
('PATH-FIT2', 'Exercise-based Fitness Activities', 2, 0, 2, '2nd Sem', 1, 'PATH-FIT1', 'CPE'),
('NSTP2', 'National Service Training Program 2', 3, 0, 3, '2nd Sem', 1, 'NSTP1', 'CPE');

-- SECOND YEAR - First Semester
-- =====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('MATH5', 'Differential Equations', 3, 0, 3, '1st Sem', 2, 'Calculus 2', 'CPE'),
('GE-AA', 'Art Appreciation', 3, 0, 3, '1st Sem', 2, '', 'CPE'),
('CPE6', 'Data Structures and Algorithms', 0, 6, 2, '1st Sem', 2, 'Object-Oriented Programming', 'CPE'),
('ES1', 'Engineering Economics', 3, 0, 3, '1st Sem', 2, '2nd year Standing', 'CPE'),
('EE1', 'Fundamentals of Electrical Circuits', 3, 3, 4, '1st Sem', 2, 'Physics for Engineering', 'CPE'),
('GEC-EL1', 'Living in the IT Era', 3, 0, 3, '1st Sem', 2, '', 'CPE'),
('ES2', 'Computer-Aided Drafting', 0, 3, 1, '1st Sem', 2, '2nd year Standing', 'CPE'),
('PATH-FIT3', 'Menu of Dance, Sports, Martial Arts, Group Exercise, Outdoor and Adventure Activities', 2, 0, 2, '1st Sem', 2, 'PATH-FIT2', 'CPE');

-- SECOND YEAR - Second Semester
-- =====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CPE7', 'Numerical Methods', 3, 0, 3, '2nd Sem', 2, 'Differential Equation; Object Oriented Programming', 'CPE'),
('CPE8', 'Software Design', 3, 3, 4, '2nd Sem', 2, 'Data Structures and Algorithms', 'CPE'),
('GE-PC', 'Purposive Communication', 3, 0, 3, '2nd Sem', 2, '', 'CPE'),
('ECE1', 'Fundamentals of Electronic Circuits', 3, 3, 4, '2nd Sem', 2, 'Fundamentals of Electrical Circuits', 'CPE'),
('RIZAL', 'Life and Works of Rizal', 3, 0, 3, '2nd Sem', 2, '', 'CPE'),
('GE-CW', 'Contemporary World', 3, 0, 3, '2nd Sem', 2, '', 'CPE'),
('GEC-EL2', 'People and the Earth`s Ecosystem', 3, 0, 3, '2nd Sem', 2, 'GEC-EL1', 'CPE'),
('PATH-FIT4', 'Menu of Dance, Sports, Martial Arts, Group Exercise, Outdoor and Adventure Activities', 2, 0, 2, '2nd Sem', 2, '', 'CPE');

-- THIRD YEAR - First Semester
-- =====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CPE9', 'Logic Circuits and Design', 3, 3, 4, '1st Sem', 3, 'Fundamentals of Electronic Circuits', 'CPE'),
('CPE10', 'Operating Systems', 3, 0, 3, '1st Sem', 3, 'Data Structures and Algorithms', 'CPE'),
('CPE11', 'Data and Digital Communications', 3, 0, 3, '1st Sem', 3, 'Fundamentals of Electronic Circuits', 'CPE'),
('CPE12', 'Introduction to HDL', 0, 3, 1, '1st Sem', 3, 'Programming Logic and Design; Fundamentals of Electronic Circuits', 'CPE'),
('CPE13', 'Feedback and Control Systems', 3, 0, 3, '1st Sem', 3, 'Numerical Methods; Fundamentals of Electronic Circuits', 'CPE'),
('CPE14', 'Fundamentals of Mixed Signals and Sensors', 3, 0, 3, '1st Sem', 3, 'Fundamentals of Electronic Circuits', 'CPE'),
('CPE15', 'Computer Engineering Drafting and Design', 0, 3, 1, '1st Sem', 3, 'Fundamentals of Electronic Circuits', 'CPE'),
('CPE-ELEC1', 'CpE Elective 1', 2, 3, 3, '1st Sem', 3, '3rd Year Standing', 'CPE');

-- THIRD YEAR - Second Semester
-- =====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CPE16', 'Basic Occupational Health and Safety', 3, 0, 3, '2nd Sem', 3, '3rd Year Standing', 'CPE'),
('CPE17', 'Computer Networks and Security', 3, 3, 4, '2nd Sem', 3, 'Data and Digital Communication', 'CPE'),
('CPE18', 'Microprocessors', 3, 3, 4, '2nd Sem', 3, 'Logic Circuits and Design', 'CPE'),
('CPE19', 'Methods of Research', 3, 0, 3, '2nd Sem', 3, 'Engineering Data Analysis; Purposive Communication; Logic Circuits and Design', 'CPE'),
('ES3', 'Technopreneurship', 3, 0, 3, '2nd Sem', 3, '3rd Year Standing', 'CPE'),
('GE-E', 'Ethics', 3, 0, 3, '2nd Sem', 3, '3rd Year Standing', 'CPE'),
('CPE20', 'CpE Laws and Professional Practice', 3, 0, 3, '2nd Sem', 3, '3rd Year Standing', 'CPE'),
('CPE-ELEC2', 'CpE Elective 2', 2, 3, 3, '2nd Sem', 3, 'CPE Elective 1', 'CPE');

-- THIRD YEAR - Special Semester (OJT)
-- =====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CPE21', 'On the Job Training', 3, 240, 3, 'Summer', 3, 'Only Regular Graduating Students can enroll in this course', 'CPE');

-- FOURTH YEAR - First Semester
-- =====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CPE22', 'Embedded Systems', 3, 3, 4, '1st Sem', 4, 'Microprocessors', 'CPE'),
('CPE23', 'Computer Architecture and Organization', 3, 3, 4, '1st Sem', 4, 'Microprocessors', 'CPE'),
('CPE24', 'Emerging Technologies in CpE', 3, 0, 3, '1st Sem', 4, '4th Year Standing', 'CPE'),
('CPE25', 'CpE Practice and Design 1', 0, 3, 1, '1st Sem', 4, 'Microprocessors; Methods of Research', 'CPE'),
('CPE26', 'Digital Signal Processing', 3, 3, 4, '1st Sem', 4, 'Feedback and Control Systems', 'CPE'),
('CPE-ELEC3', 'CpE Elective 3', 2, 3, 3, '1st Sem', 4, 'CPE Elective 2', 'CPE');

-- FOURTH YEAR - Second Semester
-- =====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CPE27', 'CpE Practice and Design 2', 0, 6, 2, '2nd Sem', 4, 'CpE Practice and Design 1', 'CPE'),
('CPE28', 'Seminars and Fieldtrips', 0, 3, 1, '2nd Sem', 4, '4th Year Standing', 'CPE'),
('GEC-EL3', 'Gender and Society', 3, 0, 0, '2nd Sem', 4, 'GEC Elective 2', 'CPE');

-- =====================
-- Insert CS Prospectus
-- First Year, First Semester
-- =====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CS 111','Introduction to Computing',2,3,3,'1st Sem',1,'','CS'),
('CS 112','Fundamentals of Programming',2,3,3,'1st Sem',1,'','CS'),
('GE-US','Understanding the Self',3,0,3,'1st Sem',1,'','CS'),
('GE-MMW','Mathematics in the Modern World',3,0,3,'1st Sem',1,'','CS'),
('GE-PC','Purposive Communication',3,0,3,'1st Sem',1,'','CS'),
('MATH 1','Advance College Algebra',3,0,3,'1st Sem',1,'','CS'),
('IT 1','Living in the IT Era',3,0,3,'1st Sem',1,'','CS'),
('PATH-FIT1','Movement Competency Training',2,0,2,'1st Sem',1,'','CS'),
('NSTP1','National Service Training Program 1',3,0,3,'1st Sem',1,'','CS');

-- First Year, Second Semester
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CS 121','Discrete Structure 1',3,3,3,'2nd Sem',1,'MATH 1','CS'),
('CS 122','Discrete Structure 1',2,3,4,'2nd Sem',1,'CS 112','CS'),
('CS 123','Multimedia Systems and Technology',2,0,3,'2nd Sem',1,'','CS'),
('GE-BC','Business Correspondence',3,0,3,'2nd Sem',1,'','CS'),
('GE-STS','Science Technology and Society',3,0,3,'2nd Sem',1,'','CS'),
('GE-E','Ethics',3,0,3,'2nd Sem',1,'','CS'),
('GE-CW','The Contemporary World',3,0,3,'2nd Sem',1,'','CS'),
('PATH-FIT2','Exercise-based Fitness Activities',2,0,2,'2nd Sem',1,'PATH-FIT1','CS'),
('NSTP2','National Service Training Program 2',3,0,3,'2nd Sem',1,'NSTP1','CS');

-- Second Year, 1st Semester
-- ====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CS 211','Discrete Structure 2',3,0,3,'1st Sem',2,'CS 121','CS'),
('CS 212','Object-Oriented Programming',2,3,3,'1st Sem',2,'CS 122','CS'),
('CS 213','Data Structures and Algorithms',2,3,3,'1st Sem',2,'CS 122','CS'),
('CS 214','Embedded Systems',2,3,3,'1st Sem',2,'CS 122','CS'),
('GE - Stat','Descriptive and Inferential Statistics',3,0,3,'1st Sem',2,'','CS'),
('Entrep 1','The Entrepreneurial Mind',3,0,3,'1st Sem',2,'','CS'),
('GE-AA','Art Appreciation',3,0,3,'1st Sem',2,'','CS'),
('PATH-Fit 3','Menu of Dance, Sports, Martial Arts, Group Exercise, Outdoor and Adventure Activities',2,0,2,'1st Sem',2,'PATH-Fit 1&2','CS');

-- Second Year, 2nd Semester
-- ====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CS 221','Algorith and Complexity',2,3,3,'2nd Sem',2,'CS 213','CS'),
('CS 222','Information Management',2,3,3,'2nd Sem',2,'CS 212','CS'),
('CS 223','Web System and Technologies 1',2,3,3,'2nd Sem',2,'CS 212','CS'),
('CS 224','Computational Science',3,0,3,'2nd Sem',2,'CS 211','CS'),
('Ecos 1','People and the Earth''s Ecosystem',3,0,3,'2nd Sem',2,'','CS'),
('GE-RPH','Readings in the Philippines History',3,0,3,'2nd Sem',2,'','CS'),
('PATH-Fit 4','Menu of Dance, Sports, Group Exercise, Outdoor and Adventure Activities',2,0,3,'2nd Sem',2,'PATH-Fit 1&2','CS');

-- Third Year, 1st Semester
-- ====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CS 311','Automata Theory and Formal Languages',3,0,3,'1st Sem',3,'CS 221','CS'),
('CS 312','Architecture and Organization',3,0,3,'1st Sem',3,'CS 213','CS'),
('CS 313','Information Assurance and Security',3,0,3,'1st Sem',3,'CS 222','CS'),
('CS 314','CS Elective 1',2,3,3,'1st Sem',3,'CS 222','CS'),
('CS 315','Appication Dev''t & Emerging Technologies',2,3,3,'1st Sem',3,'CS 222','CS'),
('CS 316','Web Systems and Technologies 2',2,3,3,'1st Sem',3,'CS 223','CS'),
('RIZAL','Life and Works of Rizal',3,0,3,'1st Sem',3,'','CS');

-- Third Year, 2nd Semester
-- ====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CS 321','Programming Languages',2,3,3,'2nd Sem',3,'CS 213','CS'),
('CS 322','Software Engineering 1',2,3,3,'2nd Sem',3,'CS 212 & CS 222','CS'),
('CS 323','Social Issues and Professional Practice',3,0,3,'2nd Sem',3,'CS 313','CS'),
('CS 324','CS Elective 2',2,3,3,'2nd Sem',3,'CS 316','CS'),
('CS 325','Mobile Computing',2,3,3,'2nd Sem',3,'CS 315','CS'),
('CS 326','Modeling and Simulation',2,3,3,'2nd Sem',3,'CS 314','CS'),
('CS 327','Data Mining Concepts and Techniques',2,3,3,'2nd Sem',3,'GE-STAT','CS'),
('CS 328','Machine Learning',2,3,3,'2nd Sem',3,'CS 122 & GE-STAT','CS');

-- Fourth Year, 1st Semester
-- ====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CS 411','Human Computer Interaction',2,3,3,'1st Sem',4,'CS 323','CS'),
('CS 412','Operating Systems',2,3,3,'1st Sem',4,'CS 321','CS'),
('CS 413','Software Engineering 2',2,3,3,'1st Sem',4,'CS 322','CS'),
('CS 414','CS Thesis Writing 1',2,3,3,'1st Sem',4,'Regular 4th yr.','CS'),
('CS 415','CS Elective 3',2,3,3,'1st Sem',4,'CS 328','CS'),
('CS 416','Mobile Computing 2',2,3,3,'1st Sem',4,'CS 325','CS');

-- Fourth Year, 2nd Semester
-- ====================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('CS 421','Networks and Communication',2,3,3,'2nd Sem',4,'CS 412','CS'),
('CS 422','CS Thesis Writing 2',2,3,3,'2nd Sem',4,'CS 414','CS');


-- =====================
-- Insert IT Prospectus
-- First Year, First Semester
-- =====================

INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('IT111', 'Introduction to Computing', 2, 3, 3, '1st Sem', 1, '', 'IT'),
('IT112', 'Fundamentals of Programming', 2, 3, 3, '1st Sem', 1, '', 'IT'),
('GE-US', 'Understanding the Self', 3, 0, 3, '1st Sem', 1, '', 'IT'),
('GE-MMW', 'Mathematics in the Modern World', 3, 0, 3, '1st Sem', 1, '', 'IT'),
('GE-PC', 'Purposive Communication', 3, 0, 3, '1st Sem', 1, '', 'IT'),
('IT1', 'Living in the IT Era', 3, 0, 3, '1st Sem', 1, '', 'IT'),
('MATH1', 'Numerical Analysis for ITE', 3, 0, 3, '1st Sem', 1, '', 'IT'),
('PATH-FIT1', 'Movement Competency Training', 2, 0, 2, '1st Sem', 1, '', 'IT'),
('NSTP1', 'National Service Training Program', 3, 0, 3, '1st Sem', 1, '', 'IT');

-- FIRST YEAR - Second Semester
-- ============================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('IT121', 'Intermediate Programming', 2, 3, 3, '2nd Sem', 1, 'IT112', 'IT'),
('IT122', 'Introduction to Human Computer Interaction', 2, 3, 3, '2nd Sem', 1, 'IT112', 'IT'),
('IT123', 'Discrete Mathematics', 3, 0, 3, '2nd Sem', 1, 'IT112', 'IT'),
('GE-STS', 'Science, Technology, and Society', 3, 0, 3, '2nd Sem', 1, '', 'IT'),
('GE-CW', 'The Contemporary World', 3, 0, 3, '2nd Sem', 1, '', 'IT'),
('GE-BC', 'Business Correspondence', 3, 0, 3, '2nd Sem', 1, '', 'IT'),
('MATH2', 'Applied Statistics for ITE', 3, 0, 3, '2nd Sem', 1, 'MATH1', 'IT'),
('PATH-FIT2', 'Exercise-based Fitness Activities', 2, 0, 2, '2nd Sem', 1, 'PATH-FIT1', 'IT'),
('NSTP2', 'National Program Training Program', 3, 0, 3, '2nd Sem', 1, 'NSTP1', 'IT');

-- SECOND YEAR - First Semester
-- ============================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('IT211', 'Data Structures and Algorithm', 2, 3, 3, '1st Sem', 2, 'IT121', 'IT'),
('IT212', 'Object Oriented Programming', 2, 3, 3, '1st Sem', 2, 'IT121', 'IT'),
('IT213', 'IT Elective 1', 2, 3, 3, '1st Sem', 2, '', 'IT'),
('IT214', 'Hardware, Software and Peripherals', 2, 3, 3, '1st Sem', 2, 'IT122', 'IT'),
('IT215', 'Internet of Things (IoT)', 2, 3, 3, '1st Sem', 2, 'IT121', 'IT'),
('ENTREP1', 'The Entrepreneurial Mind', 3, 0, 3, '1st Sem', 2, '', 'IT'),
('GE-AA', 'Art Appreciation', 3, 0, 3, '1st Sem', 2, '', 'IT'),
('PATH-FIT3', 'Menu of Dance, Sports, Martial Arts, Group Exercise, Outdoor and Adventure Activities', 2, 0, 2, '1st Sem', 2, 'PATH-FIT1&2', 'IT');

-- SECOND YEAR - Second Semester
-- =============================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('IT221', 'Qualitative Methods (Including Modeling & Simulation)', 3, 0, 3, '2nd Sem', 2, 'IT123', 'IT'),
('IT222', 'Networking 1', 2, 3, 3, '2nd Sem', 2, '', 'IT'),
('IT223', 'Integrative programming & Technologies 1', 2, 3, 3, '2nd Sem', 2, 'IT212', 'IT'),
('IT224', 'Information Management', 3, 3, 3, '2nd Sem', 2, 'IT212', 'IT'),
('IT225', 'IT Elective 2', 2, 3, 3, '2nd Sem', 2, 'IT112', 'IT'),
('GE-E', 'Ethics', 3, 0, 3, '2nd Sem', 2, '', 'IT'),
('ECOS1', 'People and Earths Ecosystem', 3, 0, 3, '2nd Sem', 2, '', 'IT'),
('PATH-FIT4', 'Menu of Dance, Sports, Group Exercise, Outdoor and Adventure Activities', 2, 0, 2, '2nd Sem', 2, 'PATH1&2', 'IT');

-- THIRD YEAR - First Semester
-- ===========================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('IT311', 'Advanced Database System', 2, 3, 3, '1st Sem', 3, 'IT224', 'IT'),
('IT312', 'Networking 2', 2, 3, 3, '1st Sem', 3, 'IT222', 'IT'),
('IT313', 'System Integration & Architecture 1', 2, 3, 3, '1st Sem', 3, 'IT223', 'IT'),
('IT314', 'IT Elective 3', 2, 3, 3, '1st Sem', 3, 'IT223', 'IT'),
('IT315', 'System Analysis & Design', 2, 3, 3, '1st Sem', 3, 'IT224', 'IT'),
('IT316', 'Integrative Programming and Technologies 2', 2, 3, 3, '1st Sem', 3, 'IT225', 'IT'),
('GE-RPH', 'Reading in the Philippine History', 3, 0, 3, '1st Sem', 3, '', 'IT');

-- THIRD YEAR - Second Semester
-- ============================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('IT321', 'Information Assurance and Security 1', 2, 3, 3, '2nd Sem', 3, 'IT312', 'IT'),
('IT322', 'Social Professional Issues', 3, 0, 3, '2nd Sem', 3, '3rd YR. Standing', 'IT'),
('IT323', 'Application Development and Emerging Technologies', 2, 3, 3, '2nd Sem', 3, 'IT313', 'IT'),
('IT324', 'Capstone Project and Research 1', 2, 3, 3, '2nd Sem', 3, 'IT315', 'IT'),
('IT325', 'Visual Graphics Design', 2, 3, 3, '2nd Sem', 3, 'IT314', 'IT'),
('IT326', 'Web Systems and Technologies 1', 2, 3, 3, '2nd Sem', 3, 'IT311', 'IT'),
('RIZAL', 'Life and Works of Rizal', 3, 0, 3, '2nd Sem', 3, '', 'IT');

-- FOURTH YEAR - First Semester
-- ============================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('IT411', 'Capstone Project and Research 2', 2, 3, 3, '1st Sem', 4, 'IT324', 'IT'),
('IT412', 'System Administration and Maintenance', 2, 3, 3, '1st Sem', 4, 'IT321', 'IT'),
('IT413', 'Information Assurance and Security 2', 2, 3, 3, '1st Sem', 4, 'IT321', 'IT'),
('IT414', 'Web Systems and Technologies 2', 2, 3, 3, '1st Sem', 4, 'IT326', 'IT'),
('IT415', 'IT Elective 4', 2, 3, 3, '1st Sem', 4, 'IT313', 'IT'),
('IT416', 'Animation 2D/3D', 2, 3, 3, '1st Sem', 4, 'IT316', 'IT');

-- FOURTH YEAR - Second Semester
-- =============================
INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES
('IT421', 'Practicum/On Job Training (486 hours)', 0, 27, 9, '2nd Sem', 4, 'Completed Academic Requirements', 'IT');