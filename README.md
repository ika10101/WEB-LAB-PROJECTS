# Web Lab Projects

Made by Rishika Debnath

1. **Resume Website** (`resume-website/`): my resume with education, skills, projects and a contact form.
2. **Job Application Form** (`job-application-form/`): a job application form with validation, resume upload and an admin page.

Made with HTML, CSS and PHP. Colour palette from [Color Hunt](https://colorhunt.co/palette/fffad3ffdbb0ffccb8ffb1b1).

## How to run on localhost (XAMPP)

1. Install XAMPP and start Apache.
2. Copy this folder into `C:\xampp\htdocs\`.
3. Open http://localhost/WEB-LAB-PROJECTS/ in the browser.

Or, if PHP is installed, run `php -S localhost:8000` inside the folder and open http://localhost:8000.

## Resume website

- My details are at the top of `resume-website/index.php`.
- My photo goes in `resume-website/images/profile.jpg`.
- Messages from the contact form can be read at `resume-website/messages.php` (password is set at the top of that file).

## Job application form

- The form checks every field in PHP (name, email, 10 digit phone, age 18+, skills, resume type and size, and so on).
- Data is saved in `job-application-form/data/` and resumes in `job-application-form/uploads/`.
- `admin.php` shows all applications. You can search, filter by position, view details, download resumes, change status, delete, and download everything as a CSV file.
- The admin password is at the top of `job-application-form/functions.php`.

## Vercel

Vercel doesn't run PHP by itself, so `vercel.json` uses the `vercel-php` runtime and `api/index.php` opens the right page.
While importing, keep the Root Directory as the main folder.

Note: Vercel can't save files permanently, so messages and applications sent on the Vercel site can disappear after a while. On XAMPP or a normal PHP hosting they are saved properly.
