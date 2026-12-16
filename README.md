# ACHIEVO — Find Your Next Achievement

**ACHIEVO** is a competition discovery platform designed to help students and university learners discover competitions and opportunities across Indonesia.

The platform provides an organized competition catalog covering various fields, including Programming, Cyber Security, UI/UX Design, Data Science, Artificial Intelligence, and other technology-related competitions.

ACHIEVO provides a public website for visitors and an administration panel for managing competition information.

---

## ✨ Features

### 🌐 Public Website
- Modern and responsive homepage.
- Competition catalog organized by categories.
- Horizontal competition carousel.
- Competition search functionality.
- Category-based filtering.
- Competition detail pages.
- Competition poster display.
- Organizer and competition information.
- Registration deadlines and prize information.
- Original source and registration links.

### 🔐 Admin Panel
- Admin login interface.
- Competition management dashboard.
- Add new competitions.
- View all registered competitions.
- Edit competition information.
- Delete competitions.
- Upload competition posters.
- Total competition counter.

### 📋 Competition Information
Each competition can include:
- Competition Name
- Competition Poster
- Category
- Organizer
- Description
- Education Level
- Competition Format
- Registration Fee
- Team Size
- Prize & Recognition
- Registration Start Date
- Registration Deadline
- Location
- Original Source URL
- Registration URL

---

## 🏷️ Competition Categories

ACHIEVO provides 10 main competition categories:

1. Programming & Hackathon
2. Cyber Security & CTF
3. UI/UX Design
4. Data Science
5. Artificial Intelligence
6. Robotics & IoT
7. Game Development
8. Business & Startup
9. Scientific Writing
10. Technology Innovation

---

## 🛠️ Tech Stack

| Technology | Usage |
|---|---|
| PHP Native | Backend |
| HTML5 | Website Structure |
| CSS3 | Styling and Layout |
| Vanilla JavaScript | Frontend Interactions |
| sessionStorage | Temporary Data Simulation |
| Laragon | Local Development Environment |
| Git & GitHub | Version Control |

**Planned Database:** MySQL

---

## 📁 Project Structure

```text
ACHIEVO/
│
├── admin/
│   ├── assets/
│   │   ├── css/
│   │   │   ├── admin.css
│   │   │   └── login.css
│   │   └── js/
│   │       └── admin.js
│   │
│   ├── competitions/
│   │   ├── _form_fields.php
│   │   ├── create.php
│   │   ├── delete.php
│   │   ├── edit.php
│   │   └── index.php
│   │
│   ├── includes/
│   │   ├── bootstrap.php
│   │   └── layout.php
│   │
│   ├── dashboard.php
│   ├── login.php
│   └── logout.php
│
├── assets/
│   ├── css/
│   │   ├── animations.css
│   │   ├── cards.css
│   │   ├── categories.css
│   │   ├── detail.css
│   │   ├── hero.css
│   │   ├── navbar.css
│   │   ├── responsive.css
│   │   ├── style.css
│   │   └── variables.css
│   │
│   ├── images/
│   │   └── logo/
│   │       └── achievo-mark.svg
│   │
│   └── js/
│       ├── animations.js
│       ├── carousel.js
│       ├── filters.js
│       ├── main.js
│       └── search.js
│
├── config/
│   └── app.php
│
├── includes/
│   ├── category-section.php
│   ├── competition-card.php
│   ├── navbar.php
│   └── search-bar.php
│
├── pages/
│   └── about.php
│
├── services/
│   └── CompetitionService.php
│
├── .gitignore
├── detail.php
├── index.php
├── README.md
└── search.php
```

---

## 🚀 Getting Started

### 1. Clone Repository

```bash
git clone https://github.com/rennero/ACHIEVO.git
```

### 2. Navigate to Project

```bash
cd ACHIEVO
```

### 3. Configure PHP

Make sure PHP 8.x or a compatible version is installed on your system.

Check your PHP installation:

```bash
php -v
```

### 4. Start Development Server

Run the following command from the project root directory:

```bash
php -S localhost:8000
```

### 5. Open Website

Open your browser:

**Public Website**

http://localhost:8000/

**Admin Panel**

http://localhost:8000/admin/login.php

---

## 🎨 Design Concept

ACHIEVO uses a monochrome visual identity with a modern, minimalist, and futuristic design approach.

### Color Palette

| Color | Hex Code |
|---|---|
| Primary Background | `#080808` |
| Secondary Background | `#111111` |
| Card Background | `#181818` |
| Border | `#303030` |
| Primary Text | `#FFFFFF` |
| Secondary Text | `#A1A1AA` |

### Typography
- **Space Grotesk** — Headings.
- **Inter** — Body text.
- **Press Start 2P** — Small decorative pixel elements.

---

## 📌 Development Status

| Component | Status |
|---|---|
| Public Homepage | Completed |
| Competition Catalog | Completed |
| Category Navigation | Completed |
| Competition Carousel | Completed |
| Search & Filter | Completed |
| Competition Detail Page | Completed |
| Admin Login Interface | Completed |
| Admin Dashboard | Completed |
| Add Competition Interface | Completed |
| Edit Competition Interface | Completed |
| Delete Competition Interface | Completed |
| Temporary Data Simulation | Demo / Testing |
| MySQL Integration | Planned |
| Permanent Data Storage | Planned |
| Automatic 60-Day Expiration | Planned |

---

## 🔮 Future Development

Planned improvements for ACHIEVO:

- MySQL database integration.
- Secure administrator authentication using PHP sessions.
- Complete competition CRUD functionality.
- Permanent competition data storage.
- Server-side poster upload management.
- Database-driven category management.
- Automatic competition expiration after 60 days from publication.
- Input validation and application security.
- Website deployment and public accessibility.

---

## 🎯 Project Goals

ACHIEVO aims to make competition information more accessible to students and university learners throughout Indonesia.

By providing an organized competition catalog and a simple management system, ACHIEVO seeks to help young people discover opportunities, develop their skills, and achieve their goals.

---

**ACHIEVO — Find Your Next Achievement.**
