# School Dream — Engineering Roadmap

This document tracks the planned technical milestones and architectural improvements for **School Dream**.

---

## Milestone 1 — Developer Experience, Dockerization & CI/CD
- [ ] **Local Multi-Service `docker-compose.yml`**: One-command local environment (`app`, `mysql`, `redis`, `mailpit`, and `queue-worker`) with hot-reload volume mounts for Linux/WSL2.
- [ ] **GitHub Actions CI Pipeline**: Automated workflow running `php artisan test`, Laravel Pint (`./vendor/bin/pint --test`), PHPStan static analysis, ESLint, and Vite production builds on every Pull Request.
- [ ] **Automated Test Suite Expansion**:
  - Increase PHPUnit feature test coverage across attendance PDF generation, exam/quiz grading, parent-child access isolation (IDOR guards), and E-Lab subject authorization.
  - Add Playwright E2E smoke tests covering authentication, role dashboards, rolling-code enrollment, and Coding Academy quest submissions.

## Milestone 2 — Real-Time Classroom Experience (WebSockets)
- [ ] **Laravel Reverb + Echo Integration**:
  - Live projector leaderboard updates during the 5-minute Logic Riddle warm-up (zero polling).
  - Real-time notification delivery to the teacher's validation queue when students submit quests.
  - Instant XP & badge toast notifications on the student's screen upon teacher approval.
- [ ] **Live Classroom Presence Indicator**: Show teachers which students in the active cohort are currently connected to the Code Studio or Academy session.

## Milestone 3 — Code Sandbox & Execution Security
- [ ] **Self-Hosted Isolated Execution Runner**: Replace public Piston calls with an optional self-hosted container sandbox (e.g., Judge0 / Piston Docker container with strict cgroups CPU, memory, and network-disabled isolation).
- [ ] **Automated Unit-Test Grading for Python & JS Quests**: Allow teachers to attach hidden input/output test cases to `academy_session_tasks` for instant auto-grading alongside manual review.
- [ ] **Student Static Project Hosting Export**: Allow students to export or deploy their HTML/CSS mini-projects to a sandboxed static preview environment.

## Milestone 4 — REST API v2 & Architecture Modernization
- [ ] **API Versioning (`/api/v2`) & OpenAPI 3.1 Specification**: Generate interactive Swagger/Scramble API documentation with standardized Laravel API Resources (`JsonResource`) and consistent RFC 7807 Problem Details error payloads.
- [ ] **Queue & Cache Hardening**: Move Smart Scan AI Vision requests, bulk email/Web Push fan-outs, and PDF generation onto Redis-backed Horizon queues with retry backoff and dead-letter monitoring.
- [ ] **TypeScript Migration for Frontend Core**: Incrementally migrate `frontend/src/services/api/` and `frontend/src/context/` to strict TypeScript with typed API response contracts.

## Milestone 5 — Accessibility, Internationalization & STEM Expansion
- [ ] **Full i18n Support (EN / FR / AR with RTL)**: Extract hardcoded UI strings into structured translation dictionaries with language switcher and RTL layout support.
- [ ] **Expanded E-Lab Simulators**: Add new interactive modules for Humanities, Languages, Logic Gates (Digital Electronics), and Interactive SQL Query Playground.
- [ ] **WCAG 2.1 AA Accessibility Audit**: Full keyboard navigation, ARIA live announcements for timers/toasts, and high-contrast projector theme compliance.
