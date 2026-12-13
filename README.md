# AI-Based Student Career Guidance & Skill Recommendation System
### PHP + MySQL + Python (Flask AI microservice)

This is your original three-tier architecture:
- **Frontend/Backend:** PHP (server-rendered pages, sessions, PDO/MySQL)
- **Database:** MySQL
- **AI service:** a separate Python Flask API serving a trained
  `RandomForestClassifier` (`python_ai/app.py`), called by PHP over HTTP

## What was added / fixed in this pass

**New — Feedback feature** (previously missing):
- `php/feedback.php` — public/student-facing page with a star rating +
  message form, and a list of recent feedback
- `php/admin/feedback.php` — admin view of every submission plus the
  average rating
- New `feedback` table added to `database/career_guidance.sql`
- Feedback link added to the navbar for both students and admins
- "Rate this recommendation" link added to the result page, and a
  feedback footer link added to the student dashboard
- Feedback count added as a 4th stat card on the admin dashboard

**Bug fix:**
- `php/partials_navbar.php` had incorrect admin links (`admin/dashboard.php`,
  `admin/students.php`, `admin/careers.php`). Those are only ever rendered
  from *inside* `php/admin/`, so the `admin/` prefix made them resolve one
  directory too deep (e.g. `php/admin/admin/dashboard.php`, a 404). Fixed to
  `dashboard.php`, `students.php`, `careers.php` (relative to the current
  folder), which is correct in both contexts.

**Styling:**
- Added `.star-rating`, `.feedback-card`, `.alert-success`, and
  `.footer-note` styles to `css/style.css`, matching the existing design
  system (same color variables, fonts, spacing).

I don't have PHP or MySQL available in the sandbox I built this in (and no
internet access to install them), so I wasn't able to execute this code
end-to-end myself. I did check every new/edited file for balanced
`<?php ?>` tags and braces, and matched the exact patterns your existing
working pages already use (same PDO prepared-statement style, same
`clean()` escaping, same session/auth helper calls). Please test it in your
local PHP+MySQL environment and let me know if anything needs adjusting.


## 🎨 Design refresh & new features (latest update)

**New look (all pages)**
- Animated "aurora" background: soft drifting color blobs + dot-grid pattern
- Frosted-glass cards, sticky glass navbar, gradient buttons with ripple effect
- Mouse-follow spotlight on cards, scroll-reveal animations, scroll progress bar
- 🌙 Dark mode toggle (remembered per browser)
- Back-to-top button, toast messages, mobile-responsive layouts

**New features**
- **Landing page:** interactive particle network, typing headline
  (skills → strengths → passions…), animated skill compass, career marquee
- **Live skill radar** on the assessment page, updating as sliders move,
  plus a level badge per slider (🌱 New → 🏆 Expert) and a "skill personality"
  tag (e.g. 🧠 The Data Thinker)
- **Result page:** animated match ring, your personal skill radar, top
  strengths vs. focus areas (bar charts), numbered learning path, confetti 🎉,
  Save-as-PDF and Copy & Share buttons
- **Student dashboard:** time-based greeting, stats cards, daily career tip,
  latest skill radar
- **🔭 Explore Careers (new page `php/careers.php`):** search + skill filter
  chips, 3D flip cards showing each learning path, "⭐ Your match" badge
- **Login/Register:** show/hide password, live password-strength meter
- **Feedback:** avatar initials, character counter, theme toggle for guests
- **Admin dashboard:** stat icons and a bar chart of most-recommended careers

No database changes are needed; the existing SQL file works as-is.
Error alerts now stay visible (only success alerts auto-hide).

## Note
The chatbot and animations have been removed from this version. Older notes above may still mention them.

## Setup

### 1. Database (MySQL)
Create the database and import the schema (includes the new `feedback`
table and all seed data):
```bash
mysql -u root -p < database/career_guidance.sql
```
This creates the `career_guidance` database, all tables, 8 seed careers,
and the default admin account.

### 2. PHP backend
Edit `php/config.php` if your MySQL credentials differ from the defaults
(`root` / no password / `localhost`). If you use XAMPP, open
`http://localhost/career_guidance_php/php/index.php` instead of the PHP built-in server:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'career_guidance');
define('DB_USER', 'root');
define('DB_PASS', '');
```

Run it with PHP's built-in server (or place the whole folder in your
XAMPP/WAMP `htdocs`):
```bash
php -S localhost:8000 -t php
```
Visit **http://localhost:8000/index.php**

### 3. Python AI service (must be running for recommendations to work)
```bash
cd python_ai
python app.py
```
`app.py` now uses **only the Python standard library** and `model.json`
(the RandomForest exported to JSON). No `pip install` is needed, so it works
on PCs where Windows Application Control / Smart App Control blocks
scikit-learn, numpy, pandas or pip.exe. It serves the same API as before at
`http://127.0.0.1:5000/predict`, which `php/result.php` calls via `curl`.

The original sklearn/Flask server is kept as `app_sklearn.py` for machines
where those packages run fine.

To retrain (needs scikit-learn - use Google Colab/WSL if your PC blocks it):
```bash
python generate_dataset.py   # refresh dataset.csv
python train_model.py        # writes model.pkl AND model.json
```
Copy the new `model.json` back to `python_ai/`.

### Run order
Start the Python Flask AI service **first**, then the PHP server — the
assessment result page calls the Flask API synchronously, so if it isn't
running yet you'll see the "Could not reach the AI prediction service"
error on `result.php` (this error handling was already built into your
original code).

## Demo accounts
| Role    | Email                        | Password   |
|---------|-------------------------------|------------|
| Admin   | admin@careerguidance.com     | Admin@123  |
| Student | *(register your own via "Create account")* |

## Project structure
```
career_guidance_php/
├── database/
│   └── career_guidance.sql       # schema + seed data (now includes feedback table)
├── php/
│   ├── config.php                 # DB connection + auth helpers
│   ├── index.php                  # landing page
│   ├── login.php / register.php / logout.php
│   ├── dashboard.php              # student dashboard
│   ├── assessment.php             # skills assessment form
│   ├── result.php                 # calls the Flask AI API, shows recommendation
│   ├── feedback.php               # feedback form + list
│   ├── careers.php                # NEW — career explorer (students)
│   ├── partials_navbar.php        # shared navbar (bug fixed, feedback link added)
│   └── admin/
│       ├── dashboard.php          # stats overview (feedback count added)
│       ├── students.php           # manage students
│       ├── careers.php            # manage careers
│       └── feedback.php           # NEW — view all feedback
├── css/style.css                  # design system (feedback styles added)
├── js/script.js
└── python_ai/
    ├── app.py                     # Flask prediction API
    ├── train_model.py / generate_dataset.py
    ├── dataset.csv
    ├── model.pkl                  # trained model (already included)
    └── requirements.txt
```
