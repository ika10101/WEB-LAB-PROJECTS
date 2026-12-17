# Web Lab Projects

Two web projects made for my Web Technology lab, written in **PHP, HTML and CSS only** (no JavaScript anywhere).

| # | Project | What it is |
|---|---------|------------|
| 01 | [Resume Website](resume-website/) | My personal portfolio / resume with a working contact form |
| 02 | [Job Application Form](job-application-form/) | A full job application form with server-side validation and an admin panel to manage applications |

Everything runs on plain PHP, so the same code works on **XAMPP/WAMP (localhost)**, the **PHP built-in server**, any **normal PHP web hosting**, and **Vercel**.

![Home page](screenshots/home.jpg)

---

## 1. Resume Website

A one-page resume that shows who I am, what I study and what I have built.

![Resume website](screenshots/resume.jpg)

**Sections**

1. **Hero:** name, role, short tagline, photo, and links to GitHub, LinkedIn and email
2. **About:** a short introduction and quick info (college, city, email)
3. **Education & Leadership:** B.Tech CSE at CMRIT and club positions (IEEE WIE, ACE Club)
4. **Skills:** grouped skill tags (languages, frameworks, data/ML, databases, cloud & tools, concepts, soft skills)
5. **Projects:** cards for my main projects with tech used and GitHub links
6. **Achievements & Hackathons**
7. **Contact:** a form where visitors can leave a message

![Projects section](screenshots/resume-projects.jpg)

**How it works**

- All the content (name, skills, projects and so on) is stored in **PHP arrays at the top of `resume-website/index.php`**. The page loops over these arrays to build each section, so to update the resume you only edit those arrays and don't touch the HTML.
- The contact form posts back to the same page. PHP checks it (name required, valid email, message at least 10 characters), shows the errors next to the fields and keeps what the visitor typed.
- Valid messages are saved to `resume-website/data/messages.php`.
- **`messages.php`** is a small password-protected page where I can read the messages.

---

## 2. Job Application Form

An online job application form for a company, plus an admin panel for HR.

![Job application form](screenshots/job-form.jpg)

**Form fields**

- **Personal details:** full name, email, phone, date of birth, city, gender
- **Job details:** position, job type (full-time / part-time / internship), experience in years
- **Education & skills:** highest qualification, college, skill checkboxes
- **Resume upload and cover letter**
- **Declaration checkbox**

**Validation (all done in PHP)**

| Field | Rule |
|-------|------|
| Name | 3 to 50 characters, letters, spaces and dots only |
| Email | Must be a valid email address |
| Phone | Exactly 10 digits |
| Date of birth | Required, applicant must be at least 18 |
| Gender, position, job type, qualification | Must pick one of the given options |
| City, college | Required |
| Experience | Number of years, 0 if fresher |
| Skills | At least one selected |
| Resume | Required, PDF / DOC / DOCX only, max 2 MB |
| Cover letter | At least 30 characters |
| Declaration | Must be ticked |

If something is wrong, the form is shown again with an error under every wrong field, and everything the user typed is kept. When it's valid, the application is saved and a thank-you page shows an **application ID** like `APP2612170001`.

**Admin panel (`admin.php`)**

![Admin panel](screenshots/admin.jpg)

- Password login
- Count of applications for each status (New, Shortlisted, Interview, Rejected, Selected)
- Search by name, email or city, and filter by position
- See the full details of an application
- Change the status of an application
- Download the uploaded resume
- Delete an application (with a confirm checkbox)
- Export all applications as a **CSV** file (opens in Excel)

---

## Tech Stack

- **PHP 8:** form handling, validation, file storage, login
- **HTML5:** page structure and forms
- **CSS3:** layout with Flexbox and Grid, responsive design, and the `:has()` selector for the radio/checkbox pills
- **Google Fonts:** Poppins
- Colour palette: [`#FFFAD3` `#FFDBB0` `#FFCCB8` `#FFB1B1`](https://colorhunt.co/palette/fffad3ffdbb0ffccb8ffb1b1)

There is **no database**: data is stored in CSV files, which makes it easy to run anywhere without setting up MySQL.

---

## Folder Structure

```
WEB-LAB-PROJECTS/
├── index.php                  Home page that links to both projects
├── vercel.json                Settings for deploying on Vercel
├── api/
│   └── index.php              Router used only on Vercel
├── resume-website/
│   ├── index.php              Resume page (all content is in the arrays at the top)
│   ├── messages.php           Password-protected page to read contact messages
│   ├── style.css
│   ├── images/profile.jpg     My photo
│   └── data/                  Contact messages get saved here
├── job-application-form/
│   ├── index.php              Application form and thank-you page
│   ├── admin.php              Admin panel
│   ├── functions.php          Settings (password, positions, skills) and shared functions
│   ├── style.css
│   ├── data/                  Applications get saved here
│   └── uploads/               Uploaded resumes get saved here
└── screenshots/               Images used in this README
```

---

## How Some Things Work

**Storing data without a database.** Each message or application is one row in a CSV file, written with `fputcsv()` and read back with `fgetcsv()`. The data files end in `.php` and their first line is `<?php exit; ?>`. If someone opens the file in a browser, PHP stops at that line and they see nothing. The `data/` and `uploads/` folders also have a `.htaccess` (`Deny from all`) and an empty `index.php` so the folders can't be listed.

**Admin login without sessions.** When the password is correct, a cookie is set that holds a SHA-256 hash of the password. Each admin page checks this cookie. I used a cookie and not `$_SESSION` because sessions don't last between requests on Vercel.

**Security basics**
- All user input is shown through `htmlspecialchars()` so HTML/script can't be injected
- Uploaded files are checked by extension and size and saved under a new random name
- Resumes can only be downloaded through `admin.php` after logging in

**Works with or without a trailing slash.** The CSS is included straight into each page (`<style><?php include "style.css"; ?></style>`), and each page sets a `<base href>`. This way styles, images and links work for both `/resume-website` and `/resume-website/`.

---

## Running It Locally

### Option 1: XAMPP / WAMP

1. Install [XAMPP](https://www.apachefriends.org/)
2. Copy this folder into `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (Mac)
3. Start **Apache** from the XAMPP control panel
4. Open **http://localhost/WEB-LAB-PROJECTS/**

### Option 2: PHP built-in server

```bash
git clone https://github.com/ika10101/WEB-LAB-PROJECTS.git
cd WEB-LAB-PROJECTS
php -S localhost:8000
```

Then open **http://localhost:8000**.

| Page | URL |
|------|-----|
| Home | `/` |
| Resume | `/resume-website/` |
| Contact messages | `/resume-website/messages.php` |
| Job application form | `/job-application-form/` |
| Admin panel | `/job-application-form/admin.php` |

### Option 3: Any PHP hosting

Upload all the files (for example to InfinityFree or 000webhost) through FTP or the file manager. The `data/` and `uploads/` folders must be writable.

---

## Deploying on Vercel

Vercel doesn't run PHP by default, so `vercel.json` uses the community **`vercel-php`** runtime and sends every request to `api/index.php`. That file works like a small router:

- runs the right `.php` page
- serves CSS and images
- blocks private paths (`data/`, `uploads/`, `functions.php`, hidden files)

Steps:

1. Push the repo to GitHub
2. On [vercel.com](https://vercel.com), click **Add New → Project** and import the repo
3. Keep the Root Directory as the main folder and click **Deploy**

> **Note:** Vercel's file system is read-only and temporary. On Vercel, messages and applications are saved to the temp folder, so they can disappear after some time. For data that needs to stay, run the site locally or on normal PHP hosting.

---

## Changing Settings

| What | Where |
|------|-------|
| Resume content (name, skills, projects…) | Arrays at the top of `resume-website/index.php` |
| Photo | Replace `resume-website/images/profile.jpg` |
| Contact messages password | `$password` in `resume-website/messages.php` |
| Admin panel password | `$admin_password` in `job-application-form/functions.php` |
| Job positions, skills, statuses | Arrays in `job-application-form/functions.php` |

The default password for both is **`change-me`**. Change it before you put the site online.

---

## Author

**Rishika Debnath**
B.Tech Computer Science, CMR Institute of Technology, Bengaluru

- GitHub: [ika10101](https://github.com/ika10101)
- LinkedIn: [Rishika Debnath](https://www.linkedin.com/in/rishika-debnath-09766731b)
- Email: rishika.cse24@cmrit.ac.in
