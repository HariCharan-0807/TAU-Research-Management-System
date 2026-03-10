# TAU Research Management System (RMS)

A centralized web-based platform designed to manage, track, and evaluate research achievements of students and faculty at **The Apollo University**.

---

## 🚀 Features

### 👤 Role-Based Access Control
The system provides tailored dashboards and specific functionalities for three distinct user roles:
- **Admin**: Has full access. Admin can manage users, approve/reject achievement submissions, and view comprehensive reports and statistics.
- **Faculty**: Can manage their profile, submit their academic/research achievements, and view the status and history of their submissions.
- **Student**: Similar to Faculty, students can update their profiles, submit achievements, and track the approval status.

### 🏆 Achievement Tracking
Users can submit various types of academic achievements for review, including:
- 📄 Paper Publications
- 🎤 Conference Presentations
- 📚 Books Published
- 📖 Book Chapters
- 💡 Patents
- 🏅 Awards
- ✏️ Custom Achievements

### 📊 Comprehensive Dashboards
- **Statistics**: Visual summaries displaying the total number of users, total submissions, and pending approvals.
- **Activity Queue**: A streamlined interface for admins to review recent submissions across all categories.
- **Approval Workflow**: Submissions have statuses like `Pending`, `Approved`, or `Rejected` for clear tracking.

### 🔒 Secure Authentication
- Secure login and registration flows built with PHP sessions.
- Role verification ensures restricted access to unauthorized pages.

---

## 🛠️ Tech Stack

- **Frontend**: HTML5, CSS3 (Vanilla + Google Fonts: Poppins), JavaScript
- **Backend**: Core PHP
- **Database**: MySQL (`rmstau`)
- **Icons**: FontAwesome

---

## 📋 Prerequisites

Before running this project, ensure you have the following installed:
- A local server environment like **XAMPP**, **WAMP**, or **MAMP**.
- PHP 7.4 or later.
- MySQL server.

---

## 🚀 Installation & Setup

1. **Clone the repository** (or download and extract it to your local server's root directory, typically `htdocs` for XAMPP or `www` for WAMP):
   ```bash
   git clone <repository_url>
   cd tau-rms
   ```

2. **Database Configuration**:
   - Open phpMyAdmin (usually `http://localhost/phpmyadmin`).
   - Create a new database named `rmstau`.
   - Import the database schema (SQL file) into this database. *(Note: Locate the `.sql` file if available in the repository).*
   - The database connection settings are located in `config/db.php`. Ensure the credentials match your local setup:
     ```php
     $DB_HOST = "localhost";
     $DB_USER = "root";
     $DB_PASS = "";       // Your MySQL password, if any
     $DB_NAME = "rmstau";
     ```

3. **Run the Application**:
   - Open your web browser and navigate to the project directory, e.g., `http://localhost/tau-rms`.

---

## 📂 Project Structure

```text
tau-rms/
├── admin/          # Admin dashboard and user/submission management scripts
├── assets/         # Images, CSS, and other static assets
├── auth/           # Login, registration, and logout functionalities
├── config/         # Database connection configuration (`db.php`)
├── faculty/        # Faculty dashboard and achievement submission scripts
├── student/        # Student dashboard and profile management
├── includes/       # Reusable components (e.g., Header, Footer, Sidebar)
├── index.php       # Landing Page
└── README.md       # Project Documentation
```

---

## 🏫 About The Apollo University
The Apollo University is committed to excellence in education, research, and innovation. This RMS application is designed to streamline academic research contributions and ensure transparency in tracking achievements.
