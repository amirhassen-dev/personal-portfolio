Full-Stack Personal Portfolio
Personal Portfolio – Software Engineering Project
A modern, high-performance, and secure personal portfolio built using Laravel 11 (Backend API), Vue.js 3 + Vite (Frontend SPA), Tailwind CSS (Dark Mode / Glassmorphism), and MySQL 8 (Database).
🚀 Key Features
1. Zero Hardcoding (All Content Dynamically Retrieved from the Database)
All portfolio content must be dynamically retrieved from the database rather than hardcoded into the frontend.
- Projects & Case Studies: Dynamically display portfolio projects.
- Tech Stack Grid: Display technical skills and technologies.
- Career & Education Journey: Display professional experience and educational background.
- Statistics: Interactive counters displaying:
  - 50+ Projects
  - 99.9% Uptime
  - 5+ Years of Experience
- Social Media & Contact Information: Email, GitHub, LinkedIn, Telegram, and X.
2. User-Centered UI/UX (Based on Screenshots)
- Hero Section: A modern landing page featuring a Cyberpunk-inspired IDE code editor design and developer avatar.
- Tech Stack Grid: Display technologies organized into categories such as Backend, Frontend, Database, and Tools.
- Featured Projects & Reactive Filtering: Filter projects instantly without reloading the page using reactive filtering.
- Case Study Modal: Display detailed project information, including:
  - Problem Solved
  - System Architecture
  - Database Relationships
  - Live Demo Links
  - GitHub Repository Links
- About Me & Journey Timeline: Display a profile photo surrounded by a neon frame, professional experience, and educational history using a timeline layout.
- Hire Me & Contact: Display a 2×2 grid of contact cards and a quick messaging form that saves submitted messages directly to the MySQL database.
- Download CV: Allow visitors to download the developer's professional CV in PDF format with a single click.
3. Robust Authentication & Security
- Laravel Sanctum Bearer Token: Implement secure token-based authentication for all administrator API endpoints.
- Brute-Force Rate Limiting: Restrict login attempts to a maximum of 5 attempts per minute on the /api/v1/auth/login endpoint.
- Session Auto-Validation: Automatically validate the authentication token whenever the Admin modal is opened.
- 401 Unauthorized Interceptor: Automatically clear the expired or invalid token and redirect the administrator to the login screen.
- Change Password: Provide a complete interface that allows the administrator to securely replace the default password with a new, strong password.
4. Comprehensive Two-Tier Validation System
Implement validation on both the backend and frontend to ensure data accuracy, security, and a better user experience.

Dedicated Laravel Form Requests:
- LoginRequest: Validate email and password fields with bilingual validation messages (Amharic and English).
- ProjectRequest: Validate project title, category, summary, description, and valid URLs.
- SkillRequest: Validate skill names (prevent duplicates) and proficiency levels (1–100%).
- ExperienceRequest: Validate timeline dates, job titles, organizations, and experience types (career/education).
- ProfileUpdateRequest: Validate email addresses, social media links, and profile names.
- ChangePasswordRequest: Validate the current password and enforce strong password requirements for the new password.
- ContactRequest: Validate email addresses and message length (minimum 10 characters).
Client-Side Instant Validation & Inline Error Displays:
- Implement instant validation while users are entering information.
- Highlight invalid input fields with red borders.
- Display clear error messages directly below the corresponding input fields.
- Prevent invalid data from being submitted.
- Ensure that frontend validation works consistently with backend validation rules.
5. Full Admin Management Portal
Provide a complete administrator dashboard that allows the portfolio owner to manage all website content without directly editing database records.

Messages Management
- View incoming messages.
- Mark messages as read.
- Delete messages.
Projects Management
- Create new projects.
- Edit existing projects.
- Delete projects.
Skills Management
- Add new technical skills.
- Update skill proficiency levels.
- Delete existing skills.
Journey & Experience Management
- Manage professional experience.
- Manage educational history.
- Add, edit, and delete timeline entries.
Profile Settings
- Update the developer's displayed name.
- Update hero section and background text.
- Manage social media links.
- Update portfolio information directly through the database.
Security Management

- Change the administrator password securely.
🛠️ Technology Stack
Component	Technology
Backend	Laravel 11.x
Programming Language	PHP 8.x
Authentication	Laravel Sanctum
Frontend	Vue.js 3 (Composition API)
Build Tool	Vite
CSS Framework	Tailwind CSS
HTTP Client	Axios
Database	MySQL 8.0 / MariaDB
Database Name	portfolio_db
Testing	PHPUnit / Pest
Testing Coverage	Automated Feature & Validation Tests
