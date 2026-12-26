# Smart Dashboard for Moodle (Free Edition)

**A clean, theme-independent analytics dashboard for Moodle 4.5+ & 5.0.**  
Built for **Students**, **Teachers**, and **Administrators** with a Bootstrap 5 interface, Auto/Light/Dark mode switcher, full RTL support, and 15 built-in language packs.

---

## Features

### Student Learning Hub
- **Personalized Welcome Header**: Profile avatar, earned Moodle badges, and toggleable summary KPI cards (**Grade Average**, **Active Courses**, **Study Streak**).
- **Course Overview & Expiry Tracking**: Course cards with progress bars, **Active / Expiring Soon / Expired** tabs, near-expiry alerts, and quick-access **Student Shortcut Icons** (up to 10 configurable links).
- **Zero-Course Site Catalog**: Interactive searchable course catalog when a learner has no active enrollments.
- **Color-Coded Deadline Timeline**: Upcoming assignments and quizzes categorized by urgency (**Critical**, **Due Soon**, **Upcoming**).
- **My Grades Summary & Detailed Gradebook**: Cross-course grade snapshot plus a lazy-loaded detailed gradebook with **HTML** and **CSV** export.
- **7-Day Study Activity Heatmap**: Timezone-safe streak counter and daily interaction density heatmap.

### Teacher & Administrator Workflow
- **Centralized Grading Queue**: Single-view pending assignment grading queue across all taught courses with course filter.
- **Cross-Course Student Progress**: Filterable by course, category/sub-categories, completion status, and search — with pagination, bulk student messaging, detailed per-student activity drill-down, **Grades Overview**, and **CSV export**.
- **Category Browser & System Enrollment Analytics**: Recursive subcategory enrollment counts, active vs. total enrollments, student-to-teacher ratios, and activity-type breakdowns.
- **Centralized Announcements Modal**: Consolidates site and course news forum announcements with AJAX dismissal.
- **Dashboard Replacement Redirect**: Optional server-side redirect from `/my/` to Smart Dashboard by role or for admins.
- **Moodle Mobile App Support**: Lean Ionic dashboard for students (course progress, grades, 48h deadlines) and teachers/admins (pending grading queue).

---

## Requirements

- **Moodle**: 4.5 LTS or 5.0+
- **PHP**: 8.1+
- **Database Tables**: Zero custom tables (uses Moodle core tables and MUC caches only)

---

## Installation

1. Upload the `smartdashboard` folder into `/path/to/moodle/local/smartdashboard` (or install via **Site administration → Plugins → Install plugins**).
2. Visit **Site administration → Notifications** to complete installation.
3. Open `/local/smartdashboard/` or configure settings under **Site administration → Plugins → Local plugins → Smart Dashboard**.

---

## Role Access Breakdown

| Role | What you see |
| :--- | :--- |
| **Student** | Welcome header, shortcut icons, course progress & expiry tabs, deadline timeline, grades summary, detailed gradebook (HTML/CSV export), and study activity heatmap. |
| **Teacher** | Taught courses overview, cross-course student progress & detailed activity drill-down, cross-course grades overview, centralized grading queue, and course analytics. |
| **Admin / Manager** | Category browser with recursive enrollment stats, system-wide enrollment & activity analytics, and dashboard appearance/redirect settings. |

---

## License

Licensed under the [GNU General Public License v3.0](https://www.gnu.org/licenses/gpl-3.0.html).  
Developed by [SmartLearn Education](https://smartlearn.education).
