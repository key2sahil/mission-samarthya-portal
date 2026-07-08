# Mission Samarthya Monitoring & Management Portal

## Project Overview

Mission Samarthya is an initiative of the District Administration, Baran (Rajasthan), aimed at improving educational opportunities, competitive examination preparation, skill development, and career guidance through dedicated Samarthya Centers established across the district.

The objective of this software is to digitize the complete administration, academic operations, monitoring, and reporting of Mission Samarthya.

This application is intended for production deployment and shall follow enterprise software engineering principles.

---

# Project Type

Government Monitoring & Management Portal

---

# Technology Stack

Backend

- Laravel 11
- PHP 8.3

Frontend

- Laravel Blade
- Bootstrap 5
- Bootstrap Icons
- Vanilla JavaScript

Database

- MySQL

Server

- Apache
- Linux

---

# Technology Restrictions

The following technologies SHALL NOT be used.

- Vue
- React
- Angular
- Livewire
- Inertia
- Tailwind CSS
- AlpineJS
- NodeJS
- NPM
- Vite

This application must work completely using Laravel Blade templates.

---

# User Roles

There are only two roles.

## District Admin

Responsibilities

- Manage Centers
- Manage Courses
- Manage Users
- Approve Requests
- Dashboard
- Reports
- Audit Trail

Multiple users may belong to this role.

---

## Center Coordinator

Responsibilities

- Complete Profile
- Create Batches
- Prepare Timetable
- Register Students
- Enroll Students
- Submit Attendance
- Complete Batch

Each Center has only one active Center Coordinator.

---

# Business Workflow

District Admin

↓

Create Center

↓

Create Center Coordinator

↓

Coordinator Completes Profile

↓

Create Batch

↓

Prepare Monthly Timetable

↓

Submit Timetable

↓

District Admin Approval

↓

Student Registration

↓

Student Enrollment

↓

Daily Attendance

↓

Batch Completion

---

# Development Philosophy

This project shall be developed module-by-module.

The AI must NEVER generate the entire application at once.

Each module shall be completed, reviewed, and tested before proceeding to the next module.

---

# Available Documentation

Read the following documents before writing any code.

1. Phase 1
2. Phase 2
3. Phase 3
4. Functional Requirement Specification (FRS)
5. Software Architecture & Technical Design Document (SATD)

The documentation in these files is authoritative.

Do not make assumptions.

If any ambiguity exists, ask before generating code.

---

# Coding Standards

- Laravel Best Practices
- PSR Standards
- MVC Architecture
- Service Layer
- Form Requests
- Policies
- Resource Controllers
- Route Model Binding

---

# Database Standards

Every table shall include:

- created_by
- created_at
- updated_by
- updated_at
- deleted_by
- deleted_at
- is_deleted

No record shall ever be permanently deleted.

Business status shall always be stored separately from deletion status.

---

# Security Standards

- CSRF Protection
- XSS Protection
- SQL Injection Prevention
- Password Hashing
- Role Based Access Control
- Audit Trail

---

# Camera Rules

Student Registration

- Live Camera only

Attendance

- Live Group Photo only

Gallery upload shall never be permitted.

---

# Notifications

Internal notifications only.

No Email.

No WhatsApp.

---

# AI Instructions

Before generating any code:

1. Read all documentation inside the docs folder.

2. Summarize your understanding.

3. List any ambiguities.

4. Wait for confirmation.

Do not generate code until confirmation is received.
