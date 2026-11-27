CAREERCONNECT — SABINA'S STUDY PROJECT TEAM
============================================

IMPORTANT: This package uses your first supplied frontend archive as the source for the original 10 pages, CSS, JavaScript and images. Those original HTML/CSS/image files were copied into frontend. The only addition to those HTML pages is a small integration script tag; no visual redesign or CSS replacement was made. Five role/feature pages from the previously prepared project are included to complete the 15-page set.

DATABASE NAME (exact): SDP Project 4 Members

INSTALLATION (XAMPP)
1. Extract this folder into C:\xampp\htdocs\
   Folder name: CareerConnect_SDP_5th_Project_FINAL
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin
4. Choose Import and select database/sdp_5th_project.sql
   The SQL creates the database and tables automatically.
5. Open http://localhost/CareerConnect_SDP_5th_Project_FINAL/

STUDENT REGISTRATION — DO THIS YOURSELF
Register page remains the original supplied form. Select Student, Job Seeker, or Employer from the new Account Role dropdown. Admin is intentionally not available for public registration; use the seeded Admin account below. Register users with unique email addresses. Password must be at least 8 characters. Department and phone are saved. The original page layout and CSS are preserved; only the role dropdown was added.

SAMPLE STUDENT DETAILS
Sabina Akter | sabina@gmail.com | Sabina@123 | CSE | 01817098905
Nabisa | nabisa@gmail.com | Nabisa@123 | CSE | use her real phone
Maftahul | maftahul@gmail.com | Maftahul@123 | CSE | use her real phone
Himel | himel@gmail.com | Himel@123 | CSE | use his real phone
Trishma | trishma@gmail.com | Trishma@123 | CSE | use her real phone

Do not use these sample passwords for real accounts. Replace them if needed.

READY ACCOUNTS
Admin: admin@sabinasstudyproject.com / Admin@12345
Employer: employer@sabinasstudyproject.com / Employer@123

SEEDED JOBS (5)
- Junior Web Developer — Tech Solutions Ltd. — Chattogram
- Frontend Developer Intern — Creative IT — Dhaka
- PHP Developer Intern — WebTech BD — Dhaka
- UI/UX Design Intern — Design Studio — Chattogram
- Software Engineering Intern — NextGen Technology — Dhaka

DATABASE TABLES
users, jobs, applications, saved_jobs, categories, skills, user_cvs, notifications.
Student accounts, applications, saved jobs, CV records and notifications are created by using the application; they are not falsely pre-filled before students register. After registration, use the corresponding student pages and API-backed actions. CV upload accepts PDF/DOC/DOCX up to 5 MB.

15 HTML PAGES
index, login, register, Browse, job, student, jobseeker, application, saved, profile, setting, cv, notifications, employer, admin.

FUNCTIONAL CONNECTIONS IN THIS BUILD
- Registration and login use PHP APIs and MySQL sessions.
- Browse Jobs and Job Details load jobs from MySQL.
- Save Jobs, Remove Saved Job, Apply Job, My Applications, and application status display use the logged-in student's account.
- Profile edit saves personal, education, skills, and interest fields.
- CV upload/download and Notifications use the logged-in student's account.
- Employer Dashboard supports posting jobs, viewing applicants, and changing application status.
- Admin Dashboard supports viewing users/jobs, changing user role/status, closing jobs, categories/skills, and reports.
- app.js is loaded on all 15 HTML pages; careerconnect-integration.js is retained as an empty compatibility shim to avoid duplicate event handlers.

TESTING STATUS
- All PHP files passed `php -l` syntax checks.
- Main JavaScript files passed Node syntax checks.
- Seeded admin/employer password hashes were verified against the credentials above.
- This environment does not have your XAMPP/MySQL setup, so a live database/browser end-to-end test could not be performed here. Therefore do not treat this as proof that your local Apache/MySQL configuration is already working. Follow TESTING_CHECKLIST.txt after importing the SQL.


DATABASE SYNCHRONIZATION / CRUD ADDITIONS
- Database name: SDP Project 4 Members (exact; keep the spaces when importing).
- Frontend actions use JavaScript fetch() to call PHP APIs; PHP validates ownership/role and writes to MySQL.
- CV: upload/replace/delete updates user_cvs and the uploads/cv file.
- Applications: students can delete their own application from Track Applications; the applications row is deleted.
- Jobs: employers can edit/delete their own jobs; admins can permanently delete jobs. Deleting a job cascades to applications and saved_jobs according to the existing foreign keys. The existing Close Job action remains a separate soft-close operation.
- Users: admins can delete other users; a user can delete their own account from Settings. Existing FK rules cascade applications, saved_jobs, CV metadata, and notifications; employer job ownership becomes NULL as defined in the schema.
- Notifications: users can mark read and delete their own notifications.
- Categories and Skills: admins can add and delete entries.
- No new database tables were added; the existing eight tables are retained.
- Before testing destructive actions, export a database backup from phpMyAdmin.
