# Web Lab Projects

Two websites built with **PHP, HTML and CSS**. They use no JavaScript and need no database.

| Folder | What it is |
|---|---|
| `resume-website/` | Personal resume website with a working contact form |
| `job-application-form/` | Job application form with resume upload, server-side validation and an admin panel |

They run on **localhost** (XAMPP, WAMP, MAMP or PHP's built-in server) and on **any PHP web host** (InfinityFree, 000webhost, Hostinger, cPanel, and so on). The only requirement is PHP 8.0 or newer.

---

## Run on localhost

### Option A: XAMPP (Windows / Mac / Linux)
1. Install XAMPP from https://www.apachefriends.org and start **Apache**.
2. Copy this whole folder into `C:\xampp\htdocs\` (Mac: `/Applications/XAMPP/htdocs/`) and name it `WEB-LAB-PROJECTS`.
3. Open in the browser:
   - http://localhost/WEB-LAB-PROJECTS/ (landing page)
   - http://localhost/WEB-LAB-PROJECTS/resume-website/
   - http://localhost/WEB-LAB-PROJECTS/job-application-form/

### Option B: PHP built-in server (if PHP is installed)
```bash
cd WEB-LAB-PROJECTS
php -S localhost:8000
```
Then open http://localhost:8000.

## Deploy on Vercel

Vercel does not run PHP by default (it just downloads the `.php` file). This repo includes the setup that fixes that:

- `vercel.json` turns on the community PHP runtime (`vercel-php`) and sends every request to `api/index.php`
- `api/index.php` is a small router: it runs the right PHP page and serves CSS and images, and it blocks private files (`config.php`, `lib.php`, `data/`, and so on)

Steps:
1. On https://vercel.com/new, import the `WEB-LAB-PROJECTS` repository.
2. Leave **Root Directory** empty (the repository root, where `vercel.json` is). Framework preset: **Other**. Leave the build and output settings empty.
3. Deploy. Your links will be `https://<project>.vercel.app/`, `/resume-website/` and `/job-application-form/`.
4. (Recommended) In Project → Settings → Environment Variables, add `APP_SECRET` with any long random text, then redeploy.

**Important:** Vercel servers cannot save files permanently. On Vercel, the forms still work, but contact messages, applications and uploaded resumes are kept only temporarily and may disappear. The admin pages show a warning when this happens. To keep the data, run it on XAMPP or a normal PHP host.

To test the Vercel router on your computer: `php -S localhost:8000 api/index.php`.

## Put it online (any PHP host)
Upload the folder contents to the host's `public_html` / `htdocs` with its File Manager or FTP. Nothing else is needed. Make sure the `data` folders are writable (permission 755 or 775).

---

## 1. Resume website

**Edit your details in `resume-website/config.php`.** Your name, title, contact links, about text, stats, skills, experience, projects, education and certifications all live in that one file.

**Your photo:** save it as `resume-website/images/profile.jpg`. A square photo of at least 400×400 works best. Until you add one, the page shows your initials.

Features:
- Responsive layout with a mobile menu (pure CSS)
- Light / dark mode, remembered with a PHP cookie
- Project filter buttons (PHP query string)
- Print-friendly: press Ctrl + P and choose "Save as PDF" to download the resume
- **Contact form handled by PHP**: validates the input, protects against CSRF and spam bots, and saves the message. It also emails you if the server has mail set up.
- **`messages.php`**: a password-protected page to read the messages. Set `MESSAGES_PASSWORD` in `config.php`.

## 2. Job application form

Settings (company name, admin password, positions, skills, max upload size) are in `job-application-form/config.php`.

Features:
- Five sections: personal details, position, education and skills, resume and cover letter, declaration
- All input types: text, email, tel, date, number, URL, select, radio, checkbox, textarea and **file upload**
- **Server-side validation in PHP**, with error messages beside each field and the values you typed kept after an error. Checks include: age 18+, start date not in the past, phone, email and URL formats, minimum lengths, at least one skill, and a declaration that must be ticked.
- Resume upload: PDF, DOC or DOCX, up to 2 MB. The file type is checked and the file is stored under a random private name.
- CSRF protection and a spam-bot honeypot. Logins and form tokens use signed cookies instead of PHP sessions, so they work on any server, Vercel included.
- A success page with a reference number and a summary
- **Admin panel (`admin.php`)**, protected by a password:
  - totals per status
  - search, and filters by position and status
  - a full view of each application, including the cover letter
  - resume download
  - status changes (New, Shortlisted, Interview, Rejected, Hired)
  - delete
  - **Export to CSV** (opens in Excel)

**Change both passwords** (`ADMIN_PASSWORD` and `MESSAGES_PASSWORD`) from `change-me` before putting the sites online.

### Where the data is saved
- Contact messages: `resume-website/data/messages.php`
- Applications: `job-application-form/data/applications.php`
- Resumes: `job-application-form/data/uploads/`

The data files are CSV with a `.php` extension and a first line that blocks browser access, and the `data` folders also include `.htaccess` deny rules. So the data stays private on Apache, on PHP's built-in server and on most hosts. These files are listed in `.gitignore`, so applicants' personal data is never committed.
