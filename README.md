# Laravel SMS — School Management System

A Laravel 12 + Tailwind CSS + Vite centralized School Management System (SMS) with role-based portals (**Admin**, **Teacher**, **Student**), a **Public School Website**, and a queued **Google Classroom & Google Drive** integration layer.

## Features

- **Public School Website (`/`, `/courses`, `/teachers`, `/activities`, `/achievements`, `/news`, `/faqs`, `/contact`, `/pages/{slug}`)**
  - Accessible without login.
  - Displays published courses, public teacher profiles, post-activity outcomes, achievements, news/announcements, FAQs, and CMS pages (`about-us`, `history`, `contact`).
  - Rate-limited Contact Us form (`POST /contact`) stored in `contact_messages` for admin triage.

- **Authentication, School-ID Login & Two-Step OTP**
  - Admin-only account creation (public `/register` is disabled).
  - Login via **School ID** (or email) + password, with account status checks (`active` / `inactive`) and forced password change (`must_change_password`) on first login.
  - Optional **Two-Step OTP Verification** (`/two-factor-challenge`) issuing hashed 6-digit codes via email/database notifications.
  - Role-based `/dashboard` redirect to `/admin/dashboard`, `/teacher/dashboard`, or `/student/dashboard`.

- **Student Portal (`/student/*`)**
  - Browse published course offerings and enroll in `in_campus`, `online`, or `video` class sections with automated capacity, prerequisite, and timetable conflict checks, plus automatic waitlist promotion on withdrawal.
  - View weekly timetable, upcoming/cancelled sessions, class materials, and track video lesson completion via checkpoints.
  - View personal published exam results (`/student/results`) with CSV report card download (`/student/results/{id}/download`).
  - Register for private pre-stage school activities (`/student/activities`).

- **Teacher Portal (`/teacher/*`)**
  - View today's teaching schedule, weekly timetable, and assigned class sections with student attendance & video completion progress.
  - Take roll call (`/teacher/attendance/{session}`) for `in_campus` and `online` sessions (enforcing edit windows and blocking cancelled/future sessions).
  - Submit examination marks (`/teacher/examinations/{examination}`) and manage class materials (`/teacher/materials`).

- **Admin Panel (`/admin/*`)**
  - Full management CRUD for **Levels/Grades**, **Batches**, **Students**, **Teachers**, **Courses**, **Course Offerings**, **Rooms**, **Class Sections**, **Teaching Assignments**, **Enrollments** (approve/reject/withdraw), **Timetables** (with teacher, section, and room conflict validation & session generation), **School Holidays**, **Attendance Policies**, **Grade Scales**, **Examinations** (verify & publish), **Class Materials**, **Video Lessons**, **Posts** (News & Announcements with `public`/`private` visibility), **Activities** (`pre`/`post` stages + participant attendance), **Achievements**, **CMS Pages**, **FAQs**, and **Contact Messages**.
  - **Site Settings** manages database-backed public branding, logo, and contact details. Mission, vision, history, contact copy, and achievements continue to be managed through their existing CMS/Achievements modules.
  - Session cancel/reschedule notifications, attendance overrides with mandatory audit reasons, **Advisory Academic Progress Report** (`/admin/reports/progress`), **Audit & Sync Logs**, and **Google Classroom / Drive** integration settings (`/admin/integrations`).

## Tech Stack

- PHP 8.2+ / Laravel 12
- Blade + Tailwind CSS v3 + Alpine.js + Vite
- MySQL or SQLite (`database` queue, cache, and session drivers)
- Pest PHP v3 for automated testing

## Local Setup

1. **Install dependencies:**
   ```bash
   composer install
   npm install
   ```

2. **Environment & App Key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Configure `DB_CONNECTION` and database credentials in `.env` (for SQLite, ensure `database/database.sqlite` exists).

3. **Migrate & Seed:**
   ```bash
   php artisan migrate --seed
   ```
   *(For a clean reset with all 11 modular seeders: `php artisan migrate:fresh --seed`)*

4. **Build Assets & Run:**
   ```bash
   npm run build
   php artisan serve
   ```
   Or run the backend server, queue worker, logs, and Vite dev server together:
   ```bash
   composer run dev
   ```

## Default Seeded Accounts

All seeded accounts use the password `password` (and can log in with either **School ID** or **Email**):

- **Admin:** `ADM001` / `admin@school.local` — `password`
- **Teacher:** `TCH001` / `teacher@school.local` — `password`
- **Student:** `STU001` / `student@school.local` — `password`

## Frontend Development

View folders are pre-created under `resources/views/pages/admin/features/` and `resources/views/pages/client/features/`. See [FRONTEND_GUIDE.txt](FRONTEND_GUIDE.txt) for exact Blade file paths, route names, passed variables, and form payloads.

## Running Tests

```bash
php artisan test
```

## Deploying room management

Run `php artisan migrate` before deploying the updated application and `php artisan storage:link` if the public storage link is not already configured for uploaded site logos. The room migration creates a managed active room for every distinct non-empty legacy room label and maps sections, timetable entries, and sessions by row. It preserves `class_sessions.room_name` as a historical snapshot, then removes the legacy name columns only from sections and timetable entries. Exact labels are intentionally not normalized or case-folded during migration, so potentially ambiguous labels are not silently merged; administrators should review the generated `LEGACY-####` rooms and rename/deactivate them as appropriate. Rolling back restores current room display names to section/timetable legacy columns but drops the managed room catalog and site settings data. Back up these records before rollback; a rollback after room renames also cannot reproduce older labels exactly.
