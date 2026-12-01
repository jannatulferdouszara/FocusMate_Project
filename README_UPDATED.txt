FOCUSMATE - UPDATED CLASS PROJECT
=================================

Technology: PHP 8+, HTML, CSS, Bootstrap 5, JavaScript, JSON file storage. No MySQL required.

IMPORTANT FIRST RUN
1. Copy the FocusMate_Project folder into XAMPP/htdocs.
2. Start Apache from XAMPP.
3. Open http://localhost/FocusMate_Project/setup_admin.php
4. Create your own Admin account (email and password are chosen by you).
5. DELETE setup_admin.php after creating the Admin.
6. Open http://localhost/FocusMate_Project/ and register/login.
7. Teacher registrations remain pending until Admin approves them.

EXISTING FEATURES PRESERVED
- Landing page, register/login/logout and PHP sessions
- Existing pastel dashboard design and responsive Bootstrap layout
- Task add/edit/delete/complete, AJAX task updates
- Existing Pomodoro timer, Settings profile/password page
- Existing JSON data structure and no-MySQL approach

ADDED FEATURES
- Roles: Admin, Teacher, Student; server-side role checks
- Admin user management: search, role filter, activate/deactivate, approve teachers,
  assign students to teachers, print user list, export CSV
- Teacher dashboard, assignment creation, MCQ quiz creation, materials upload,
  student submission review
- Student notes organizer (search/edit/delete/pin), flashcards with answer reveal and
  Know it / Need revision tracking, weekly study planner, exam countdown/syllabus notes,
  daily study goals/streak, assignments, quizzes and study materials
- Task checklist, progress percentage, study-time start/stop, task activity history
- Dashboard weekly completed-task bars based on completion timestamps

DATA FILES
JSON data is stored in /data. Uploaded teacher documents are stored in /uploads.
The project creates missing JSON files automatically. Keep backups of /data and /uploads.

NOT INCLUDED (DEFERRED)
- SMTP / email verification / password reset / email reminders
- AI integrations
- Advanced quiz analytics and assignment grading workflow

NOTES / LIMITATIONS
- This is a classroom/demo project using JSON files, not a production multi-user service.
- Study timer should be stopped manually to save elapsed time; do not leave it running
  when closing the browser.
- Teacher can access only students assigned by Admin. Assign students from Admin > Users.
- Uploaded material types are PDF, DOC, DOCX, PPT, PPTX and TXT, maximum 8 MB.
- Use a current PHP version (8.0+) and ensure /data and /uploads are writable by PHP.
- Before replacing an existing project, back up your original /data folder.
