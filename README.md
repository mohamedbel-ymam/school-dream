# School Dream — Open-Source STEM & Coding LMS

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![React 19](https://img.shields.io/badge/React-19.x-61DAFB?logo=react&logoColor=black)](https://react.dev)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4-38B2AC?logo=tailwind-css&logoColor=white)](https://tailwindcss.com)

**School Dream** is a full-stack, open-source **Learning Management System (LMS)** designed for secondary schools, STEM programs, and hands-on coding classrooms. It combines traditional academic administration (users, classes, groups, timetables, attendance, grades, parent portal) with interactive **virtual STEM laboratories (E-Lab)**, a **gamified coding academy**, an **in-browser code studio**, and **AI-assisted paper document scanning**.

> Repository: [https://github.com/mohamedbel-ymam/school-dream](https://github.com/mohamedbel-ymam/school-dream)

---

## Key Features

### Academic Core & Role-Based Portals
- **Multi-Role RBAC (`Spatie Permission` + `Sanctum SPA`):** Dedicated workspaces for `Admin`, `Teacher`, `Student`, `Parent`, and `Boursier` (Scholarship) roles.
- **Confidential Group Organization & Timetables:** Organize students by degree and subgroup (e.g., max-12 coding lab cohorts), build timetables per degree or group, and export `.ics` calendars.
- **Attendance, Grades, Homework & Parent Follow-Up:** Weekly PDF attendance sheets, subject grade management, homework submissions, and real-time parent visibility.
- **Self-Service Account Security:** Every user can manage and rotate their own password from the **Paramètres** screen.

### Gamified Practical Coding Academy & Code Studio
- **Dynamic Code Studio (`Espace Informatique`):** CodeMirror-powered editor with teacher-managed dynamic languages (HTML, CSS, Python, JavaScript, C, Java, etc.), live browser preview, optional Piston API execution proxy, and automatic `localStorage` persistence.
- **Structured 90-Minute Classroom Sessions:**
  - **5-Minute Logic Riddle Warm-Up:** Projector mode with live countdown, anti-spam rate limiting (5 attempts → 1-minute cooldown), and Top-3 podium.
  - **15-Minute Private Teacher Guide:** Timed checklist, live-demo snippets, and common pitfalls (strictly hidden from student API responses).
  - **70-Minute Tiered Practice Quests (`Essentiel` → `Avancé` → `Boss`):** XP rewards, revision cooldowns, fraud penalty (`-2× XP`), and teacher-controlled **XP Debug & Documentation Center** (anti-F12 server-side content gating).
- **Leaderboards:** Group, degree, and school-wide XP rankings for teachers and administrators.

### Virtual STEM Laboratories (E-Lab)
- **Interactive Browser Simulators:** Physics & Chemistry (Ohm's Law, Acid-Base Titration, Mechanics), Biology & Geology (SVT), and Mathematics (Function Calculus).
- **Subject-Scoped Teacher Access & Admin Kill-Switch:** Each teacher accesses experiments matching their subject (CS & Admin access all); administrators can enable or restrict student E-Lab access in one click.

### Secure Whitelist Registration & Multi-Channel Notifications
- **Rolling 60-Second Access Code + Private Whitelist:** Prevents unauthorized or duplicate sign-ups via time-limited server codes, classroom QR code projection, normalized name matching, and automatic max-12 group placement upon admin approval.
- **Multi-Channel Session Reminders:** Dispatch reminders simultaneously across **In-App**, **Native Web Push PWA** (RFC 8291/8292 pure PHP OpenSSL VAPID with automatic `404`/`410` subscription cleanup), **Email** (students + optional parents), and a pluggable **SMS** driver (`log` / `webhook`).

### Smart Document Scan (AI Vision)
- Modular multimodal Vision pipeline (`mock` driver for offline local testing, or Google Gemini Vision via `.env`) to extract handwritten attendance sheets, grade tables, and teacher evaluations into an interactive side-by-side review table before transactional database commit.

---

## Architecture Overview

```text
school-dream/
├── app/
│   ├── Console/Commands/       # VAPID keygen, scheduled notification dispatchers
│   ├── Contracts/              # Pluggable interfaces (SmsServiceInterface, etc.)
│   ├── Http/
│   │   ├── Controllers/        # Modular REST controllers (Admin, Academy, Info, Elab, SmartScan)
│   │   ├── Middleware/         # Strict RBAC, E-Lab gate, EnsureInformatiqueAccess
│   │   └── Requests/           # FormRequest validation & normalization
│   ├── Models/                 # Eloquent models & relationships
│   └── Services/               # Domain services (Academy, InfoSession, Push, SMS, SmartScan)
├── config/                     # Sanctum SPA, CORS, Services, Filesystems
├── database/
│   ├── data/                   # JSON curriculum tracks (HTML/CSS & Python)
│   ├── migrations/             # Full relational schema (MySQL 8 & SQLite compatible)
│   └── seeders/                # 100% Faker demo seeders + STEM/Academy content
├── frontend/                   # React 19 + Vite 6 + Tailwind CSS v4 + shadcn/ui SPA
│   ├── public/                 # PWA manifest, Service Worker (sw.js), generic school images
│   └── src/                    # Role dashboards, E-Lab simulators, Code Studio, Academy UI
├── routes/api.php              # Sanctum stateful API endpoints
├── tests/Feature/              # Automated PHPUnit feature test suite
└── Dockerfile                  # Multi-stage Node 20 + PHP 8.2 Apache production image
```

---

## Local Development Setup (Linux / WSL2 / macOS / Windows)

### Prerequisites
- **PHP 8.2+** with `pdo_sqlite` or `pdo_mysql`, `openssl`, `mbstring`, `gd`, `zip`, `bcmath`, `xml`, `curl`
- **Composer 2.x**
- **Node.js 20+** & **npm 10+**
- **SQLite** (zero-config default) or **MySQL 8**

### 1. Clone & Configure Environment

```bash
git clone https://github.com/mohamedbel-ymam/school-dream.git
cd school-dream

cp .env.example .env
cp frontend/.env.example frontend/.env
```

### 2. Install Backend Dependencies & Generate Keys

```bash
composer install
php artisan key:generate
```

### 3. Configure Database (SQLite Zero-Config or MySQL)

**Option A — SQLite (Fastest for local dev / WSL2):**
```bash
touch database/database.sqlite
php artisan migrate --seed
```

**Option B — Local MySQL 8 (or Aiven MySQL):**
Update `DB_CONNECTION=mysql` and your `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` in `.env`, then run:
```bash
php artisan migrate --seed
```

### 4. (Optional) Generate Web Push VAPID Keys

```bash
php artisan webpush:vapid --write
```

### 5. Install Frontend Dependencies & Start Dev Servers

Terminal 1 (Laravel API on `http://localhost:8000`):
```bash
php artisan storage:link
php artisan serve
```

Terminal 2 (React + Vite on `http://localhost:5173`):
```bash
cd frontend
npm install
npm run dev -- --port 5173
```

Open [http://localhost:5173](http://localhost:5173) in your browser.

---

## Synthetic Demo Accounts

After running `php artisan migrate --seed`, the following **100% synthetic demo accounts** are available (password for all accounts: `Password123!`):

| Role | Email | Notes |
|---|---|---|
| **Admin** | `admin@school-dream.test` | Full administration, user management, info sessions, smart scan |
| **Teacher (CS)** | `teacher.cs@school-dream.test` | Full Coding Academy cockpit, dynamic code languages & all E-Lab sims |
| **Teacher (Math)** | `teacher.math@school-dream.test` | Math E-Lab, attendance, grades & timetable |
| **Teacher (Physics/Chem)** | `teacher.pc@school-dream.test` | Physics & Chemistry E-Lab, attendance & grades |
| **Student** | `student@school-dream.test` | Enrolled in Tronc Commun Group 1 with Coding Academy & E-Lab access |
| **Parent** | `parent@school-dream.test` | Linked to `student@school-dream.test` and demo students |

> 20 additional synthetic Faker students (`student01@school-dream.test` … `student20@school-dream.test`) and 24 synthetic whitelist entries are also seeded automatically.

---

## Running Tests & Production Build

### Backend Feature Tests (PHPUnit on in-memory SQLite)
```bash
php artisan test
```

### Frontend Production Build (Vite)
```bash
cd frontend
npm run build
```

---

## Docker Deployment (Render + Aiven MySQL Ready)

The included multi-stage [`Dockerfile`](Dockerfile) builds the React 19 SPA with Node 20, copies the compiled assets directly into Laravel's `public/` directory, configures Apache URL rewriting for `/api` and SPA client routes, and runs migrations & idempotent content seeders on startup.

```bash
docker build -t school-dream .
docker run -p 8080:80 \
  -e APP_KEY="base64:YOUR_GENERATED_KEY" \
  -e APP_URL="https://your-app.onrender.com" \
  -e DB_CONNECTION=mysql \
  -e DB_HOST="your-aiven-host.aivencloud.com" \
  -e DB_PORT=25060 \
  -e DB_DATABASE="defaultdb" \
  -e DB_USERNAME="avnadmin" \
  -e DB_PASSWORD="YOUR_DB_PASSWORD" \
  school-dream
```

---

## Roadmap & Contributing

See [ROADMAP.md](ROADMAP.md) for upcoming engineering milestones (Docker Compose stack, Laravel Reverb WebSockets, REST API v2, containerized code sandbox, and CI test coverage).

Contributions, bug reports, and pull requests are welcome!

---

## License

This project is open-source software licensed under the [MIT License](LICENSE).
