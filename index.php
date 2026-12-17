<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Lab Projects</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: #F1E3C4;
            color: #3b2a3c;
            text-align: center;
        }
        h1 {
            background-color: #774D78;
            color: #F1E3C4;
            margin: 0;
            padding: 30px;
        }
        .projects {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 25px;
            margin: 40px 20px;
        }
        .projects a {
            background-color: #B7D0CC;
            border-bottom: 6px solid #AF8EB1;
            width: 280px;
            padding: 25px;
            border-radius: 8px;
            color: #3b2a3c;
            text-decoration: none;
        }
        .projects a:hover {
            background-color: #AF8EB1;
            color: white;
        }
    </style>
</head>
<body>
    <h1>Web Lab Projects</h1>
    <p>Rishika Debnath</p>

    <div class="projects">
        <a href="resume-website/">
            <h2>1. Resume Website</h2>
            <p>My resume with a contact form</p>
        </a>
        <a href="job-application-form/">
            <h2>2. Job Application Form</h2>
            <p>Form with validation, resume upload and admin page</p>
        </a>
    </div>
</body>
</html>
