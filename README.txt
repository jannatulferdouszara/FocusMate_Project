FOCUSMATE — Student Focus & Study Planner
========================================

TECHNOLOGY
- PHP 8.0+ recommended
- HTML, CSS, Bootstrap 5.3, JavaScript
- JSON file storage (NO MySQL required)
- Run locally with XAMPP / Apache + PHP

INSTALLATION
1. Extract the FocusMate_Project folder into C:\xampp\htdocs\
2. Start Apache from XAMPP Control Panel.
3. Open http://localhost/FocusMate_Project/setup_admin.php ONCE.
4. The page creates the first administrator. Default login:
   Email: admin@focusmate.local
   Password: Admin@12345
5. IMPORTANT: Immediately delete setup_admin.php after creating the Admin account.
6. Open http://localhost/FocusMate_Project/login.php and sign in.
7. Admin can approve Teacher accounts and assign students to teachers.

ROLES
- Admin: user list, search/filter, approve teachers, activate/deactivate accounts,
  assign students to teachers, print user list and export CSV.
- Teacher: separate teacher dashboard, view assigned students, create assignments.
- Student: tasks, task progress/checklist, study timer, notes, flashcards, planner,
  assignments and task activity history.

TASK PROGRESS
- Existing task records remain readable. Older Pending tasks are treated as Not Started
  in the task progress screen.
- Open Tasks > Progress to add checklist steps, update status and track study time.
- Timer time is saved when Stop & Save is pressed. A running timer uses a start timestamp.

DATA
All application records are stored in the data/*.json files. Back up the data folder
before making major changes. The included data/.htaccess blocks direct HTTP access to
JSON files on Apache. Ensure the data folder is writable by the local PHP process.

IMPORTANT LIMITATIONS / NEXT DEVELOPMENT ITEMS
- This classroom version uses JSON files; it is intended for a small local demo, not
  concurrent production use or large numbers of users.
- SMTP/email verification, password reset emails and email reminders are NOT included.
- AI-powered note summaries/generation are NOT included.
- Teacher quiz builder, automated quiz scoring, syllabus/exam countdown and advanced
  reporting are future extensions; the current teacher assignment flow is included.
- Teacher accounts require Admin approval. Admin assigns each student to a teacher.

SECURITY NOTES
- Change the default Admin password after first login.
- Delete setup_admin.php immediately after first-time setup.
- Do not upload real passwords or private data to a public repository.
- Use a production database and HTTPS before any public deployment.
