# UOB-Skill
UOB ( University of Baltistan ) Skill is a web-based learning platform which provides provides secure **user registration, authentication, course enrollment, dashboards, and admin management  all powered by a real database backend.

------------------------------------------------------------
FEATURES
------------------------------------------------------------
- User Registration – Save student data to MySQL
- User Authentication – Secure login with password hashing
- Protected Pages – Session-based access control
- Student Dashboard – View enrolled courses and progress
- Course Enrollment – Students can enroll in courses
- Admin Panel – Manage students, courses, and enrollments
- Automatic Redirects – Redirect to dashboard after login
- Logout Functionality – Secure session destruction

------------------------------------------------------------
PREREQUISITES
------------------------------------------------------------
- XAMPP (or WAMP/LAMP/MAMP)
- Web Browser (Chrome, Firefox, Edge)
- Text Editor (VS Code, Sublime, etc.)

------------------------------------------------------------
INSTALLATION GUIDE
------------------------------------------------------------
Step 1: Install XAMPP
1. Download and install XAMPP
2. Start Apache and MySQL from the XAMPP Control Panel

Step 2: Create Database
1. Go to http://localhost/phpmyadmin
2. Create a new database named uobskill

Step 3: Import Schema
1. Select the uobskill database
2. Import database.sql OR paste its content into the SQL tab

Step 4: Setup Project Files
1. Copy all project files into:
   - Windows: C:\xampp\htdocs\uobskill\
   - Mac: /Applications/XAMPP/htdocs/uobskill/
   - Linux: /opt/lampp/htdocs/uobskill/
2. Files include:
   index.html, config.php, signup.php, login.php, logout.php,
   dashboard.php, courses.php, enroll.php, admin.php, database.sql

Step 5: Configure Database
Edit config.php and verify:
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Leave blank if no password
define('DB_NAME', 'uobskill');

Step 6: Run the System
Open your browser and go to:
http://localhost/uobskill/index.html

------------------------------------------------------------
DEFAULT ADMIN LOGIN
------------------------------------------------------------
Email: admin@uob.edu.pk
Password: admin123

------------------------------------------------------------
TESTING THE SYSTEM
------------------------------------------------------------
- Student Registration – Sign up with name, email, student ID, department, password
- Student Login – Login with registered credentials
- Course Enrollment – Browse and enroll in courses
- Admin Login – Manage students, courses, and enrollments

------------------------------------------------------------
SECURITY FEATURES
------------------------------------------------------------
- Password hashing (password_hash())
- SQL injection prevention with prepared statements
- Session-based authentication
- Role-based access (student/admin)
- Input validation and sanitization

------------------------------------------------------------
FILE STRUCTURE
------------------------------------------------------------
uobskill/
│── index.html        # Homepage
│── config.php        # Database configuration
│── signup.php        # Student registration
│── login.php         # User authentication
│── logout.php        # Logout & session destroy
│── dashboard.php     # Student dashboard
│── courses.php       # Browse courses
│── enroll.php        # Course enrollment
│── admin.php         # Admin panel
│── database.sql      # Database schema & sample data

------------------------------------------------------------
FUTURE ENHANCEMENTS
------------------------------------------------------------
- Email verification & password reset
- Course content management & video lecture uploads
- Discussion forums & notification system
- Advanced analytics & certificate generation (PDF)
- Payment integration for paid courses
- Mobile app integration

------------------------------------------------------------
LICENSE
------------------------------------------------------------
This project is created purely for **educational purposes**.  
It is **open source** and free to use for students, learners, and educators.  
Feel free to study, modify, and improve it as part of your learning journey.

------------------------------------------------------------
AUTHOR
------------------------------------------------------------
Mesum Mukhtar
