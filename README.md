# Plumbing Job Intake System

A voice-first field operations platform where plumbers report jobs via WhatsApp and a Laravel backend handles all validation, state, and business logic — feeding a real-time Filament dashboard for office dispatchers.

---

## The Problem

Plumbers in the field spend time on phone calls reporting job details to office staff who manually log them into a system. The process is error-prone, slow, and dependent on office hours. Key information gets missed, follow-up calls happen constantly, and there's no reliable audit trail of what was reported and when.

---

## The Solution

A WhatsApp-first intake system where plumbers send a voice note or text message describing a job. An AI layer (OpenClaw) transcribes and extracts structured fields from the message, then sends them to Laravel for validation. Laravel determines what's complete, what's missing, and tells OpenClaw exactly what follow-up question to ask — in plain language. The loop continues until all required fields are collected, at which point the job is created and the dispatcher is notified in real time.

The dispatcher never leaves the Filament dashboard. The plumber never leaves WhatsApp.

---

## Architecture

### Golden Rule

> **OpenClaw is a dumb relay. Laravel is the brain.**

OpenClaw transcribes voice, extracts fields, and forwards them to Laravel. It does not decide what's valid, what's missing, or what to ask next. Laravel makes every one of those decisions and tells OpenClaw what to do via a structured JSON response. This keeps all business logic version-controlled, testable, and auditable.

### Flow

```
Plumber (WhatsApp)
    ↓ voice note / text
OpenClaw (AI transcription + field extraction)
    ↓ POST /api/intake
Laravel (validates, resolves, persists)
    ↓ JSON response
OpenClaw reads response
    ↓ if incomplete → asks follow-up question
Plumber replies
    ↓ loop until complete
Laravel creates job → notifies dispatcher
    ↓ real-time broadcast
Filament Dashboard (dispatcher sees new job instantly)
```

### Synchronous by Design

The pipeline runs inline — OpenClaw waits for Laravel's response before deciding what to say next. This keeps the conversation state entirely in Laravel, not in OpenClaw's context window.

---

## Tech Stack

| Layer | Package | Version |
|---|---|---|
| Framework | Laravel | 12 |
| PHP | PHP | 8.5 |
| Admin Panel | Filament | v5 |
| Reactive UI | Livewire | v4 |
| Styling | Tailwind CSS | v4 |
| WebSockets | Laravel Reverb | v1 |
| Queue Dashboard | Laravel Horizon | v5 |
| API Auth | Laravel Sanctum | latest |
| DTOs | Spatie Laravel Data | v4 |
| Roles & Permissions | Spatie Laravel Permission | v7 |
| Testing | Pest | v4 |
| Local Dev | Laravel Herd (Free) | latest |
| AI Planning | Filament Blueprint | v5 |

---

## Database Schema

### Core Tables

**`clients`** — Stores client records created by technicians on first encounter.
- `name`, `phone` (unique), `address`, `created_by` (user)

**`technicians`** — Links a system user to a WhatsApp number for field identification.
- `user_id`, `whatsapp_number` (unique), `is_active`

**`plumbing_jobs`** — The central job record.
- `client_id`, `technician_id`, `type` (enum), `status` (enum), `start_date`, `duration_days`, `budget` (cents), `notes`
- Note: named `plumbing_jobs` to avoid conflict with Laravel's built-in `jobs` queue table

**`job_measurements`** — EAV table for flexible field measurements per job.
- `job_id`, `key`, `value`, `unit`
- Examples: `pipe_length / 42 / ft`, `water_pressure / 65 / psi`

**`job_observations`** — Site condition notes categorised by type.
- `job_id`, `category` (access / condition / hazard / material), `note`

### Intake Audit Tables

**`intake_sessions`** — Live conversation state. Tracks what's been collected and what's outstanding across multiple WhatsApp turns.
- `session_id` (UUID), `whatsapp_number`, `technician_id`, `partial_data` (JSON), `missing_fields` (JSON), `attempt_count`, `resolved_at`
- This is the safety net — even if OpenClaw drops context, Laravel knows exactly where the conversation stands.

**`job_intakes`** — Immutable audit log. Every payload OpenClaw ever sent is stored here verbatim.
- `session_id`, `job_id`, `raw_payload` (JSON), `response_status`, `attempt_number`

### Enums

**`JobStatus`**: `Draft` → `IntakePending` → `Confirmed` → `InProgress` → `Completed`

**`JobType`**: `KitchenRepipe`, `LeakRepair`, `FixtureInstall`

---

## Domain Structure

```
app/
  Domain/
    Intake/
      Contracts/
        IntakeResponseContract.php   ← formats all API responses
      Data/
        ClientData.php               ← Spatie Data DTO
        JobData.php                  ← Spatie Data DTO
        JobIntakeData.php            ← top-level DTO wrapping both
      Exceptions/
        IntakeValidationException.php ← carries missing fields array
      Pipelines/
        IntakePipeline.php           ← orchestrates the pipe sequence
        IntakePipelinePayload.php    ← mutable object passed through pipes
      Pipes/
        ValidateRequiredFields.php   ← collects missing fields with authored hints
        ResolveOrCreateClient.php    ← firstOrCreate client by phone
        ResolveJobType.php           ← validates JobType enum
        PersistJob.php               ← creates Job record, marks session resolved
        NotifyDispatcher.php         ← dispatches queued event
  Jobs/
    JobIntakeCompletedJob.php        ← queued job for downstream notifications
  Models/
    Client.php
    Technician.php
    Job.php
    JobMeasurement.php
    JobObservation.php
    IntakeSession.php
    JobIntake.php
  Enums/
    JobStatus.php
    JobType.php
```

---

## API Response Contract

### Success

```json
{
  "status": "ok",
  "job_id": 1234,
  "client_id": 567,
  "canonical": {
    "client_name": "Anton Graham",
    "job_type": "kitchen_repipe",
    "start_date": "2026-03-01"
  }
}
```

### Incomplete (validation failed or missing fields)

```json
{
  "status": "incomplete",
  "session_id": "550e8400-e29b-41d4-a716-446655440000",
  "attempt": 2,
  "filled_fields": ["client.name", "job.type"],
  "missing_fields": [
    {
      "field": "client.phone",
      "message": "The client phone field is required.",
      "hint": "Ask the technician for the client's best contact number."
    }
  ]
}
```

The `hint` field is authored in Laravel — it tells OpenClaw exactly how to phrase the follow-up question. OpenClaw reads it verbatim or paraphrases it. Laravel decides the language, not the AI.

---

## Roles

Managed via Spatie Laravel Permission:

| Role | Access |
|---|---|
| `technician` | WhatsApp intake only — no dashboard access |
| `dispatcher` | View all jobs, manage stuck sessions, receive notifications |
| `supervisor` | Read-only reports and analytics |
| `admin` | Full access to everything |

---

## Filament Dashboard

Built with Filament v5 (Livewire v4, Tailwind v4). Key resources:

- **ClientResource** — manage clients, view job history per client
- **JobResource** — full job management with nested measurements, observations, and intake session history
- **TechnicianResource** — manage technician profiles and WhatsApp number assignments
- **IntakeSessionResource** — read-only monitor for stuck or in-progress sessions

Real-time updates via Laravel Reverb — when `JobIntakeCompletedJob` fires, the dispatcher's dashboard updates instantly without a page refresh.

Escalation: if `attempt_count >= 3` and the session is unresolved, Horizon queues a notification to the dispatcher so no intake falls through the cracks.

---

## Local Development Setup

### Prerequisites
- Laravel Herd (Free) — serves the app at `https://plumbing-ap.test`
- Redis via Homebrew (`brew install redis && brew services start redis`)
- Node.js + npm

### Install

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
```

### Run

```bash
php artisan horizon        # terminal 1 — queue worker
php artisan reverb:start   # terminal 2 — WebSockets
npm run dev                # terminal 3 — Vite assets
```

Visit `https://plumbing-ap.test/admin` and log in with `admin@plumbing.test` / `password`.

---

## Roadmap

The architecture is designed to support these additions without breaking changes:

- **Job updates mid-visit** — intent detection on incoming messages (new job vs. update existing)
- **Photo capture** — vision model extracts measurements from photos sent via WhatsApp
- **Time logging** — punch in/out via WhatsApp message
- **Parts requests** — natural language → purchase request workflow
- **Conversational querying** — "What jobs do I have tomorrow?"
- **Quoting** — measurements → cost estimate generation
- **Multi-trade support** — configurable schema per trade (electrical, HVAC, etc.)
- **SaaS** — tenant-scoped workspaces, different trades as separate accounts

---

## Still To Build

- [ ] API route + controller (single endpoint OpenClaw hits)
- [ ] Filament resources (Blueprint prompt → Claude Code implementation)