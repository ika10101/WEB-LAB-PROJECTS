<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Lab Projects</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Poppins", "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #FFFAD3, #FFDBB0 50%, #FFCCB8);
            color: #4a2c2a;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .tag {
            display: inline-block;
            background-color: #FFB1B1;
            padding: 4px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }
        h1 {
            font-size: 44px;
            margin: 10px 0 5px;
        }
        .by {
            color: #7a5a56;
            margin-top: 0;
        }
        .projects {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 25px;
            margin: 40px 20px;
        }
        .projects a {
            background-color: white;
            width: 300px;
            padding: 30px 25px;
            border-radius: 22px;
            color: #4a2c2a;
            text-decoration: none;
            box-shadow: 0 12px 30px rgba(217, 99, 110, 0.18);
            border-bottom: 6px solid #FFB1B1;
            transition: 0.3s;
        }
        .projects a:hover {
            transform: translateY(-8px);
        }
        .number {
            font-size: 42px;
            font-weight: 700;
            color: #FFB1B1;
        }
        .projects h2 {
            margin: 5px 0;
        }
        .projects p {
            color: #7a5a56;
        }
        .open {
            display: inline-block;
            margin-top: 10px;
            color: #d9636e;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div>
        <span class="tag">Web Lab</span>
        <h1>My Web Lab Projects</h1>
        <p class="by">by Rishika Debnath</p>

        <div class="projects">
            <a href="resume-website/">
                <div class="number">01</div>
                <h2>Resume Website</h2>
                <p>My personal resume with education, skills, projects and a contact form.</p>
                <span class="open">Open &rarr;</span>
            </a>
            <a href="job-application-form/">
                <div class="number">02</div>
                <h2>Job Application Form</h2>
                <p>Application form with PHP validation, resume upload and an admin panel.</p>
                <span class="open">Open &rarr;</span>
            </a>
        </div>
    </div>
</body>
</html>
