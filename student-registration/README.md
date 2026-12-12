# Student Registration Portal

## Project Introduction

**Student Registration Portal** is a complete web application developed for the **Web Programming Lab Assignment**.  
It allows students to register online by filling a structured form. After successful validation, all submitted details are displayed in a clean, printable confirmation page.

No database is used — the assignment only requires form processing and display of submitted information.

---

## Project Objectives

- Build a modern, professional and responsive student registration system.
- Demonstrate client-side validation with **JavaScript + jQuery**.
- Demonstrate server-side validation and safe output with **PHP**.
- Provide a clear registration summary that can be printed.
- Create a project that is easy to run locally with XAMPP and deployable on free PHP hosting.

---

## Technologies Used

| Technology | Role |
|------------|------|
| **HTML5** | Semantic structure of all pages and the registration form |
| **CSS3** | Blue / white / light-grey theme, responsive layout, hover effects, print styles |
| **JavaScript** | Interactive behaviour and `window.print()` |
| **jQuery** | Client-side validation, real-time error messages, form interactions (CDN) |
| **PHP** | Form processing via POST, server-side validation, sanitization with `htmlspecialchars()` |

---

## Features

- Clean Home page with introduction and call-to-action
- Multi-section registration form (Personal, Academic, Address, Additional)
- Declaration checkbox
- Client-side validation (required fields, email, mobile, PIN, checkbox, etc.)
- Real-time validation feedback and field highlighting
- Confirmation dialog before submit and before reset
- Server-side validation and XSS protection
- Attractive success page with structured tables
- Print Registration Details button (print-friendly CSS)
- Error page when validation fails
- About page describing purpose and technologies
- Fully responsive (desktop + mobile)
- Mobile navigation menu

---

## Folder Structure

```
student-registration/
│
├── index.php          → Home page
├── register.php       → Registration form
├── process.php        → PHP processing + success/error page
├── about.php          → About the portal
│
├── css/
│   └── style.css      → All styles
│
├── js/
│   └── script.js      → jQuery validation & interactions
│
└── README.md          → This file
```

---

## How to Run Locally (VS Code + XAMPP)

### 1. Install XAMPP
- Download from: https://www.apachefriends.org/
- Install and open the **XAMPP Control Panel**.

### 2. Start Apache
- Click **Start** next to the Apache module.
- The status should turn green.

### 3. Place the Project
Copy the entire `student-registration` folder into the XAMPP `htdocs` directory:

| OS | Path |
|----|------|
| Windows | `C:\xampp\htdocs\student-registration` |
| macOS | `/Applications/XAMPP/htdocs/student-registration` |
| Linux | `/opt/lampp/htdocs/student-registration` |

### 4. Open in Browser
Go to:

```
http://localhost/student-registration/
```

or

```
http://localhost/student-registration/index.php
```

### 5. Open in VS Code (Optional)
- File → Open Folder → select the `student-registration` folder.
- Edit any file and refresh the browser to see changes.

---

## Testing Checklist

Use this checklist to verify every functionality:

| # | Test Case | Expected Result |
|---|-----------|-----------------|
| 1 | Open Home page | Title, introduction, Register Now button and navigation appear |
| 2 | Click Register Now / Register menu | Registration form loads |
| 3 | Submit empty form | Client-side errors appear for all required fields |
| 4 | Enter invalid email | Email error message is shown |
| 5 | Enter mobile with letters or wrong length | Mobile validation error |
| 6 | Enter 5-digit PIN | PIN Code error |
| 7 | Leave declaration unchecked | Declaration error |
| 8 | Fill all fields correctly and submit | Confirmation dialog appears |
| 9 | Confirm submission | Success page shows all entered data in tables |
| 10 | Click Print Registration Details | Print dialog opens; navbar & buttons are hidden |
| 11 | Click Back to Home | Returns to Home page |
| 12 | Click Reset Form | Confirmation appears; form clears after OK |
| 13 | Open About page | Purpose, technologies and features are displayed |
| 14 | Resize browser / open on mobile | Layout remains usable (responsive) |
| 15 | Disable JavaScript and submit invalid data | PHP server-side validation still catches errors |

---

## Cloud Hosting (Free PHP Hosting)

You can deploy this project on any free PHP-compatible host such as:

- **InfinityFree** → https://www.infinityfree.com/
- **000webhost**
- **AwardSpace**

### Example: Deploy on InfinityFree

1. Create a free account at InfinityFree.
2. Create a new hosting account and note your subdomain (e.g. `yoursite.infinityfreeapp.com`).
3. Open **File Manager** (or use FTP).
4. Go into the `htdocs` folder.
5. Upload **all** project files and folders while keeping the same structure:
   - `index.php`, `register.php`, `process.php`, `about.php`
   - `css/style.css`
   - `js/script.js`
6. Visit `https://yoursite.infinityfreeapp.com/` in the browser.

**Notes on free hosting:**
- No database is required for this project.
- Free plans may show ads or have bandwidth limits.
- PHP version is usually sufficient for this assignment.

---

## Important Notes for Students

- Always access the site through `http://localhost/...` — do not open PHP files by double-clicking them.
- jQuery is loaded from a CDN, so an internet connection is needed for client-side validation.
- Keep a backup of your project folder.
- The code is beginner-friendly and fully commented.

---

**Web Programming Lab Assignment – Student Registration Portal**  
Happy coding!
