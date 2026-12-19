# School Management System (SMS) — Database Schema

This schema implements the architecture as a **Laravel 12 modular monolith** with `users` separated from `students` and `teachers`, strict unique constraints for attendance/enrollments/mappings, and audit logging.

---

## Core Entity Relationship Overview

```mermaid
erDiagram
    users ||--o| students : "has profile"
    users ||--o| teachers : "has profile"
    levels ||--o{ courses : "categorizes"
    levels ||--o{ students : "assigned to"
    batches ||--o{ course_offerings : "runs in"
    courses ||--o{ course_offerings : "offered as"
    course_offerings ||--o{ class_sections : "divided into"
    teachers ||--o{ teaching_assignments : "assigned"
    class_sections ||--o{ teaching_assignments : "taught by"
    students ||--o{ enrollments : "enrolls in"
    class_sections ||--o{ enrollments : "has"
    class_sections ||--o{ timetable_entries : "scheduled via"
    class_sections ||--o{ class_sessions : "runs"
    class_sessions ||--o{ attendance_records : "tracks"
    students ||--o{ attendance_records : "marked in"
    class_sections ||--o{ video_lessons : "has"
    video_lessons ||--o{ video_lesson_progress : "tracked in"
    class_sections ||--o{ examinations : "assessed by"
    examinations ||--o{ exam_results : "records"
```

---

## 1. Authentication & User Profiles

### `users` (Modify existing Breeze table)
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `school_id` | `string(32)` | **UNIQUE**, immutable (`ADM001`, `TCH2026001`, `STU2026001`) |
| `name` | `string` | |
| `email` | `string` | **NULLABLE, UNIQUE** (optional for school-ID-only login) |
| `password` | `string` | Hashed |
| `role` | `string(20)` | Enum: `admin`, `teacher`, `student` |
| `status` | `string(20)` | Enum: `active`, `inactive` (default `active`) |
| `must_change_password` | `boolean` | Default `true` for admin-created accounts |
| `last_login_at` | `timestamp` | Nullable |
| `email_verified_at` | `timestamp` | Nullable |
| `remember_token` | `string(100)` | Nullable |
| `timestamps` | `created_at`, `updated_at` | |

### `students`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `user_id` | `foreignId` | **UNIQUE**, FK → `users.id` (`cascadeOnDelete`) |
| `student_code` | `string(32)` | **UNIQUE** (mirrors/links school ID) |
| `level_id` | `foreignId` | Nullable, FK → `levels.id` (`nullOnDelete`) (current Grade/Level) |
| `batch_id` | `foreignId` | Nullable, FK → `batches.id` (`nullOnDelete`) (intake Batch) |
| `google_email` | `string` | **NULLABLE, UNIQUE** (for Classroom/Drive sync) |
| `phone` | `string(30)` | Nullable |
| `date_of_birth` | `date` | Nullable |
| `gender` | `string(20)` | Nullable |
| `address` | `text` | Nullable |
| `guardian_name` | `string` | Nullable |
| `guardian_phone` | `string(30)` | Nullable |
| `admission_date` | `date` | |
| `academic_status` | `string(20)` | Enum: `active`, `graduated`, `suspended`, `withdrawn` |
| `timestamps` | `created_at`, `updated_at` | |

### `teachers`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `user_id` | `foreignId` | **UNIQUE**, FK → `users.id` (`cascadeOnDelete`) |
| `teacher_code` | `string(32)` | **UNIQUE** |
| `google_email` | `string` | **NULLABLE, UNIQUE** (for Classroom/Drive sync) |
| `phone` | `string(30)` | Nullable |
| `qualifications` | `text` | Nullable |
| `specialization` | `string` | Nullable |
| `bio` | `text` | Nullable (shown on public Teachers page) |
| `photo_path` | `string` | Nullable |
| `hire_date` | `date` | |
| `employment_status` | `string(20)` | Enum: `active`, `on_leave`, `resigned`, `terminated` |
| `is_public` | `boolean` | Default `true` (visibility on public website) |
| `timestamps` | `created_at`, `updated_at` | |

*(Keep Laravel's default `password_reset_tokens`, `sessions`, `cache`, and `jobs` tables.)*

---

## 2. Academic Structure & Class Management

### `levels` (Grades / Levels)
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `code` | `string(32)` | **UNIQUE** (e.g. `G10`, `LVL-1`) |
| `name` | `string(100)` | e.g. `Grade 10`, `Level 1 - Beginner` |
| `sort_order` | `unsignedSmallInteger` | Default `0` (for ordering grades/levels) |
| `is_active` | `boolean` | Default `true` |
| `timestamps` | `created_at`, `updated_at` | |

### `batches`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `code` | `string(32)` | **UNIQUE** (e.g. `B2027`) |
| `name` | `string(100)` | e.g. `Batch 2027`, `January 2027 Intake` |
| `start_date` | `date` | |
| `end_date` | `date` | Nullable |
| `is_active` | `boolean` | Default `true` |
| `timestamps` | `created_at`, `updated_at` | |

### `courses`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `level_id` | `foreignId` | Nullable, FK → `levels.id` (`nullOnDelete`) |
| `code` | `string(32)` | **UNIQUE** (e.g. `WD-101`) |
| `title` | `string` | |
| `slug` | `string` | **UNIQUE** |
| `short_description` | `text` | |
| `syllabus` | `longText` | Nullable |
| `learning_outcomes` | `text` | Nullable |
| `duration_value` | `unsignedSmallInteger` | Nullable; approximate catalog duration value (e.g. `12`, `6`, `2`) |
| `duration_unit` | `string(10)` | Nullable; enum: `day`, `week`, `month`, `year` |
| `duration_days` | `unsignedInteger` | Nullable; derived from `duration_value` × unit days (cached for comparisons) |
| `thumbnail_path` | `string` | Nullable |
| `is_published` | `boolean` | Default `false` (visible on public website) |
| `timestamps` | `created_at`, `updated_at` | |

### `course_prerequisites`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `course_id` | `foreignId` | FK → `courses.id` (`cascadeOnDelete`) |
| `prerequisite_course_id` | `foreignId` | FK → `courses.id` (`cascadeOnDelete`) |
| `timestamps` | `created_at`, `updated_at` | **UNIQUE** `(course_id, prerequisite_course_id)` |

### `course_offerings`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `course_id` | `foreignId` | FK → `courses.id` (`restrictOnDelete`) |
| `batch_id` | `foreignId` | FK → `batches.id` (`restrictOnDelete`) |
| `level_id` | `foreignId` | Nullable, FK → `levels.id` (`nullOnDelete`) (if offering targets a specific grade/level) |
| `title` | `string(120)` | e.g. `Web Development – Batch 2027` |
| `approval_mode` | `string(20)` | Enum: `auto`, `admin` (default `auto`) |
| `enrollment_opens_at` | `timestamp` | Nullable |
| `enrollment_closes_at` | `timestamp` | Nullable |
| `starts_at` | `timestamp` | Nullable; actual offering start date |
| `ends_at` | `timestamp` | Nullable; actual offering end date |
| `is_published` | `boolean` | Default `false` |
| `timestamps` | `created_at`, `updated_at` | |

### `class_sections`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `course_offering_id` | `foreignId` | FK → `course_offerings.id` (`cascadeOnDelete`) |
| `name` | `string(50)` | e.g. `WD-2027-A` (**UNIQUE** with `course_offering_id`) |
| `delivery_mode` | `string(20)` | Enum: `in_campus`, `online`, `video` |
| `capacity` | `unsignedInteger` | |
| `room_id` | `foreignId` | Nullable FK → `rooms.id` (`restrictOnDelete`) |
| `meeting_url` | `string` | Nullable |
| `is_active` | `boolean` | Default `true` |
| `timestamps` | `created_at`, `updated_at` | |

### `teaching_assignments`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `teacher_id` | `foreignId` | FK → `teachers.id` (`restrictOnDelete`) |
| `class_section_id` | `foreignId` | FK → `class_sections.id` (`cascadeOnDelete`) |
| `is_primary` | `boolean` | Default `true` |
| `assigned_at` | `timestamp` | |
| `timestamps` | `created_at`, `updated_at` | **UNIQUE** `(teacher_id, class_section_id)` |

---

## 3. Enrollment

### `enrollments`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `student_id` | `foreignId` | FK → `students.id` (`restrictOnDelete`) |
| `class_section_id` | `foreignId` | FK → `class_sections.id` (`restrictOnDelete`) |
| `status` | `string(20)` | Enum: `pending`, `confirmed`, `waitlisted`, `rejected`, `cancelled`, `withdrawn`, `completed` |
| `enrolled_at` | `timestamp` | Nullable |
| `approved_by` | `foreignId` | Nullable, FK → `users.id` (`nullOnDelete`) |
| `approved_at` | `timestamp` | Nullable |
| `rejection_reason` | `string` | Nullable |
| `timestamps` | `created_at`, `updated_at` | **UNIQUE** `(student_id, class_section_id)`, **INDEX** `(class_section_id, status)` |

---

## 4. Scheduling & Timetable

### `rooms`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `code` | `string(50)` | Unique room identifier |
| `name` | `string(100)` | Display name |
| `location` | `string(120)` | Nullable building/location |
| `capacity` | `unsignedInteger` | Nullable |
| `description` | `text` | Nullable |
| `is_active` | `boolean` | Default `true`; deactivate used rooms rather than deleting them |

### `site_settings`
Singleton public-site configuration: `site_name`, nullable `logo_path`, `tagline`, `contact_email`, `contact_phone`, and `contact_address`. CMS pages remain the source for mission, vision, history, and contact-page copy; achievements remain in `achievements`.

### `school_holidays`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `batch_id` | `foreignId` | Nullable, FK → `batches.id` (`cascadeOnDelete`) — `null` = school-wide |
| `date` | `date` | **UNIQUE** `(batch_id, date)` |
| `title` | `string` | |
| `description` | `text` | Nullable |
| `timestamps` | `created_at`, `updated_at` | |

### `timetable_entries`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `class_section_id` | `foreignId` | FK → `class_sections.id` (`cascadeOnDelete`) |
| `teacher_id` | `foreignId` | FK → `teachers.id` (`restrictOnDelete`) |
| `day_of_week` | `unsignedTinyInteger` | `0` (Sun) – `6` (Sat) |
| `start_time` | `time` | |
| `end_time` | `time` | |
| `room_id` | `foreignId` | Nullable FK → `rooms.id` (`restrictOnDelete`); used for room conflict detection |
| `meeting_url` | `string` | Nullable |
| `effective_from` | `date` | |
| `effective_until` | `date` | |
| `is_published` | `boolean` | Default `false` |
| `timestamps` | `created_at`, `updated_at` | |

### `class_sessions`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `timetable_entry_id` | `foreignId` | Nullable, FK → `timetable_entries.id` (`nullOnDelete`) |
| `class_section_id` | `foreignId` | FK → `class_sections.id` (`cascadeOnDelete`) |
| `teacher_id` | `foreignId` | FK → `teachers.id` (`restrictOnDelete`) |
| `session_date` | `date` | **INDEX** `(class_section_id, session_date)`, `(teacher_id, session_date)` |
| `start_time` | `time` | |
| `end_time` | `time` | |
| `delivery_mode` | `string(20)` | Enum: `in_campus`, `online`, `video` |
| `room_id` | `foreignId` | Nullable FK → `rooms.id` (`restrictOnDelete`) |
| `room_name` | `string(100)` | Nullable immutable room-label snapshot for historical display |
| `meeting_url` | `string` | Nullable |
| `status` | `string(20)` | Enum: `scheduled`, `completed`, `cancelled`, `rescheduled` |
| `cancellation_reason` | `string` | Nullable |
| `timestamps` | `created_at`, `updated_at` | |

---

## 5. Attendance & Learning Resources

### `attendance_policies`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `batch_id` | `foreignId` | Nullable, **UNIQUE**, FK → `batches.id` (`cascadeOnDelete`) — `null` = global default |
| `late_weight` | `decimal(3,2)` | Default `0.50` |
| `excused_counts_as` | `string(20)` | Enum: `exclude`, `present`, `absent` (default `exclude`) |
| `teacher_edit_window_hours` | `unsignedSmallInteger` | Default `48` |
| `min_attendance_percentage` | `decimal(5,2)` | Default `75.00` |
| `timestamps` | `created_at`, `updated_at` | |

### `attendance_records`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `class_session_id` | `foreignId` | FK → `class_sessions.id` (`cascadeOnDelete`) |
| `student_id` | `foreignId` | FK → `students.id` (`restrictOnDelete`) |
| `status` | `string(20)` | Enum: `present`, `absent`, `late`, `excused`, `unmarked` |
| `marked_by` | `foreignId` | Nullable, FK → `users.id` (`nullOnDelete`) |
| `marked_at` | `timestamp` | Nullable |
| `notes` | `string` | Nullable |
| `timestamps` | `created_at`, `updated_at` | **UNIQUE** `(student_id, class_session_id)` |

### `class_materials`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `class_section_id` | `foreignId` | FK → `class_sections.id` (`cascadeOnDelete`) |
| `title` | `string` | |
| `description` | `text` | Nullable |
| `material_type` | `string(30)` | Enum: `pdf`, `document`, `link`, `classroom_post` |
| `external_url` | `string` | Nullable |
| `file_path` | `string` | Nullable |
| `published_at` | `timestamp` | Nullable |
| `timestamps` | `created_at`, `updated_at` | |

### `video_lessons`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `class_section_id` | `foreignId` | FK → `class_sections.id` (`cascadeOnDelete`) |
| `title` | `string` | |
| `description` | `text` | Nullable |
| `drive_file_id` | `string` | Google Drive File ID |
| `duration_minutes` | `unsignedSmallInteger` | Nullable |
| `available_from` | `timestamp` | |
| `available_until` | `timestamp` | Used for Drive `expirationTime` |
| `is_required` | `boolean` | Default `true` |
| `sort_order` | `unsignedSmallInteger` | Default `0` |
| `timestamps` | `created_at`, `updated_at` | |

### `video_lesson_progress`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `video_lesson_id` | `foreignId` | FK → `video_lessons.id` (`cascadeOnDelete`) |
| `student_id` | `foreignId` | FK → `students.id` (`restrictOnDelete`) |
| `status` | `string(20)` | Enum: `not_started`, `in_progress`, `completed`, `overdue` |
| `first_accessed_at` | `timestamp` | Nullable |
| `completed_at` | `timestamp` | Nullable |
| `checkpoint_score` | `decimal(5,2)` | Nullable |
| `verified_by` | `foreignId` | Nullable, FK → `users.id` (`nullOnDelete`) |
| `timestamps` | `created_at`, `updated_at` | **UNIQUE** `(video_lesson_id, student_id)` |

---

## 6. Examinations & Results

### `grade_scales`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `name` | `string(50)` | e.g. `Standard` |
| `min_percentage` | `decimal(5,2)` | |
| `max_percentage` | `decimal(5,2)` | |
| `grade_letter` | `string(5)` | e.g. `A`, `B+` |
| `gpa_point` | `decimal(3,2)` | Nullable |
| `is_passing` | `boolean` | Default `true` |
| `timestamps` | `created_at`, `updated_at` | |

### `examinations`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `class_section_id` | `foreignId` | FK → `class_sections.id` (`cascadeOnDelete`) |
| `batch_id` | `foreignId` | FK → `batches.id` (`restrictOnDelete`) |
| `title` | `string` | e.g. `Final Examination` |
| `exam_type` | `string(30)` | Enum: `quiz`, `midterm`, `final`, `assignment`, `practical` |
| `exam_date` | `date` | |
| `max_marks` | `decimal(6,2)` | |
| `passing_marks` | `decimal(6,2)` | Nullable |
| `status` | `string(20)` | Enum: `draft`, `submitted`, `verified`, `published` |
| `verified_by` | `foreignId` | Nullable, FK → `users.id` (`nullOnDelete`) |
| `published_by` | `foreignId` | Nullable, FK → `users.id` (`nullOnDelete`) |
| `published_at` | `timestamp` | Nullable |
| `timestamps` | `created_at`, `updated_at` | |

### `exam_results`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `examination_id` | `foreignId` | FK → `examinations.id` (`cascadeOnDelete`) |
| `student_id` | `foreignId` | FK → `students.id` (`restrictOnDelete`) |
| `obtained_marks` | `decimal(6,2)` | Nullable |
| `grade` | `string(5)` | Nullable |
| `result_status` | `string(20)` | Enum: `pass`, `fail`, `absent` |
| `remarks` | `string` | Nullable |
| `entered_by` | `foreignId` | Nullable, FK → `users.id` (`nullOnDelete`) |
| `verified_by` | `foreignId` | Nullable, FK → `users.id` (`nullOnDelete`) |
| `timestamps` | `created_at`, `updated_at` | **UNIQUE** `(examination_id, student_id)` |

---

## 7. CMS, Announcements & Activities

### `cms_pages`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `slug` | `string` | **UNIQUE** (`about-us`, `history`, `contact`) |
| `title` | `string` | |
| `content` | `longText` | |
| `meta_description` | `string` | Nullable |
| `is_published` | `boolean` | Default `false` |
| `published_at` | `timestamp` | Nullable |
| `updated_by` | `foreignId` | Nullable, FK → `users.id` (`nullOnDelete`) |
| `timestamps` | `created_at`, `updated_at` | |

### `achievements`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `activity_id` | `foreignId` | Nullable, FK → `activities.id` (`nullOnDelete`) |
| `title` | `string` | |
| `slug` | `string` | **UNIQUE** |
| `category` | `string(50)` | Nullable |
| `description` | `text` | |
| `achieved_on` | `date` | Nullable |
| `image_path` | `string` | Nullable |
| `visibility` | `string(20)` | Enum: `public`, `private` (default `public`, toggled by Admin) |
| `is_published` | `boolean` | Default `false` |
| `published_at` | `timestamp` | Nullable |
| `timestamps` | `created_at`, `updated_at` | |

### `posts` (Unified News & Announcements)
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `type` | `string(20)` | Enum: `announcement`, `news` |
| `title` | `string` | |
| `slug` | `string` | **UNIQUE** |
| `summary` | `text` | Nullable |
| `body` | `longText` | |
| `cover_image` | `string` | Nullable |
| `visibility` | `string(20)` | Enum: `public`, `private` (default `private` for announcements, `public` for news; toggled by Admin) |
| `audience_type` | `string(30)` | Enum: `all`, `students`, `teachers`, `batch`, `course_offering`, `class_section` (used when `private`) |
| `audience_id` | `unsignedBigInteger` | Nullable (**INDEX** `(audience_type, audience_id)`) |
| `priority` | `string(20)` | Enum: `normal`, `high`, `urgent` |
| `is_pinned` | `boolean` | Default `false` |
| `is_published` | `boolean` | Default `false` |
| `publish_at` | `timestamp` | Nullable (**INDEX** `(publish_at, expires_at)`) |
| `expires_at` | `timestamp` | Nullable |
| `created_by` | `foreignId` | FK → `users.id` (`restrictOnDelete`) |
| `timestamps` | `created_at`, `updated_at` | |

### `activities`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `title` | `string` | |
| `slug` | `string` | **UNIQUE** |
| `description` | `text` | |
| `category` | `string(50)` | Nullable |
| `stage` | `string(20)` | Enum: `pre`, `post` (default `pre`: pre-activity invites private students; post-activity publishes results/outcomes) |
| `visibility` | `string(20)` | Enum: `private`, `public` (default `private` for `pre`, toggled to `public` by Admin) |
| `start_at` | `timestamp` | |
| `end_at` | `timestamp` | Nullable |
| `venue` | `string` | Nullable |
| `cover_image` | `string` | Nullable |
| `registration_deadline` | `timestamp` | Nullable (registration is for authenticated students only) |
| `max_participants` | `unsignedInteger` | Nullable |
| `target_audience` | `string(20)` | Enum: `all`, `students`, `teachers` |
| `outcome_summary` | `longText` | Nullable (post-activity results/highlights) |
| `gallery_images` | `json` | Nullable (post-activity photos) |
| `is_published` | `boolean` | Default `false` |
| `timestamps` | `created_at`, `updated_at` | |

### `activity_registrations`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `activity_id` | `foreignId` | FK → `activities.id` (`cascadeOnDelete`) |
| `student_id` | `foreignId` | FK → `students.id` (`restrictOnDelete`) |
| `registered_at` | `timestamp` | |
| `attended` | `boolean` | Nullable |
| `timestamps` | `created_at`, `updated_at` | **UNIQUE** `(activity_id, student_id)` |

---

## 8. Google Integrations & System Audit

### `external_integrations`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `provider` | `string(40)` | **UNIQUE** (`google_classroom`, `google_drive`) |
| `config_json` | `json` | Encrypted/serialized settings |
| `is_active` | `boolean` | Default `false` |
| `timestamps` | `created_at`, `updated_at` | |

### `external_resource_mappings`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `local_type` | `string` | e.g. `App\Models\ClassSection` |
| `local_id` | `unsignedBigInteger` | |
| `provider` | `string(40)` | `google_classroom`, `google_drive` |
| `external_id` | `string` | Google Classroom Course ID / Drive File ID |
| `metadata_json` | `json` | Nullable |
| `timestamps` | `created_at`, `updated_at` | **UNIQUE** `(local_type, local_id, provider)` |

### `sync_logs`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `provider` | `string(40)` | |
| `action` | `string(60)` | e.g. `sync_roster`, `grant_drive_access` |
| `local_type` | `string` | Nullable |
| `local_id` | `unsignedBigInteger` | Nullable |
| `status` | `string(20)` | Enum: `pending`, `success`, `failed` |
| `payload` | `json` | Nullable |
| `error_message` | `text` | Nullable |
| `attempts` | `unsignedTinyInteger` | Default `0` |
| `synced_at` | `timestamp` | Nullable |
| `timestamps` | `created_at`, `updated_at` | |

### `audit_logs`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | PK |
| `user_id` | `foreignId` | Nullable, FK → `users.id` (`nullOnDelete`) |
| `action` | `string(50)` | e.g. `attendance_override`, `exam_published`, `enrollment_approved` |
| `auditable_type` | `string` | **INDEX** `(auditable_type, auditable_id)` |
| `auditable_id` | `unsignedBigInteger` | |
| `old_values` | `json` | Nullable |
| `new_values` | `json` | Nullable |
| `reason` | `text` | Nullable |
| `ip_address` | `string(45)` | Nullable |
| `created_at` | `timestamp` | |

*(Plus Laravel's standard `notifications` table via `php artisan notifications:table`.)*
