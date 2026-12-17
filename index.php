<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Web Lab Projects</title>
  <style>
    body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; margin: 0; min-height: 100vh;
           display: grid; place-items: center; background: linear-gradient(135deg, #eff6ff, #f0fdfa); color: #0f172a; }
    main { width: min(760px, 92%); padding: 2rem 0; }
    h1 { font-size: 2.2rem; margin-bottom: 0.3rem; }
    p.sub { color: #64748b; margin-top: 0; }
    .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.25rem; margin-top: 2rem; }
    a.card { display: block; background: #fff; border-radius: 16px; padding: 1.6rem; text-decoration: none; color: inherit;
             box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08); border-top: 5px solid #2563eb; transition: transform .15s; }
    a.card:hover { transform: translateY(-4px); }
    a.card.teal { border-top-color: #0d9488; }
    a.card h2 { margin: 0 0 0.4rem; }
    a.card p { color: #64748b; margin: 0; }
    footer { margin-top: 2rem; color: #94a3b8; font-size: 0.85rem; }
  </style>
</head>
<body>
<main>
  <h1>Web Lab Projects</h1>
  <p class="sub">Built with PHP, HTML and CSS.</p>
  <div class="grid">
    <a class="card" href="resume-website/">
      <h2>1. Resume Website</h2>
      <p>Personal resume with skills, experience, projects, education and a working contact form.</p>
    </a>
    <a class="card teal" href="job-application-form/">
      <h2>2. Job Application Form</h2>
      <p>Validated application form with resume upload and an admin panel.</p>
    </a>
  </div>
  <footer>PHP <?= PHP_VERSION ?></footer>
</main>
</body>
</html>
