<?php
// settings and functions used by index.php and admin.php

$admin_password = "change-me";   // change this!

$positions  = ["Web Developer", "Software Developer", "UI/UX Designer", "Data Analyst", "Marketing Intern"];
$job_types  = ["Full-time", "Part-time", "Internship"];
$all_skills = ["HTML", "CSS", "JavaScript", "PHP", "Python", "Java", "SQL", "Figma"];
$statuses   = ["New", "Shortlisted", "Interview", "Rejected", "Selected"];

// columns saved for every application (same order as in the file)
$columns = ["id", "date", "name", "email", "phone", "dob", "gender", "city", "position",
            "job_type", "experience", "qualification", "college", "skills", "cover_letter",
            "resume_name", "resume_file", "status"];


// where to save the data
// normally the data folder, but on vercel we can't write files so use the temp folder
function data_folder()
{
    $folder = __DIR__ . "/data";
    if (!is_writable($folder)) {
        $folder = sys_get_temp_dir() . "/job-application-data";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }
    }
    return $folder;
}

function upload_folder()
{
    $folder = __DIR__ . "/uploads";
    if (!is_writable($folder)) {
        $folder = data_folder() . "/uploads";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }
    }
    return $folder;
}

function data_is_temporary()
{
    return !is_writable(__DIR__ . "/data");
}

// read all applications from the file
function get_applications()
{
    global $columns;
    $file = data_folder() . "/applications.php";
    $list = [];
    if (!file_exists($file)) {
        return $list;
    }
    $f = fopen($file, "r");
    fgets($f); // skip the first line (the exit line)
    while (($row = fgetcsv($f, null, ",", "\"", "")) !== false) {
        if (count($row) == count($columns)) {
            $list[] = array_combine($columns, $row);
        }
    }
    fclose($f);
    return $list;
}

// write all applications back to the file
function save_applications($list)
{
    global $columns;
    $file = data_folder() . "/applications.php";
    $f = fopen($file, "w");
    // this line stops people from opening the file in the browser
    fwrite($f, "<?php exit; ?>\n");
    foreach ($list as $app) {
        $row = [];
        foreach ($columns as $c) {
            $row[] = $app[$c];
        }
        fputcsv($f, $row, ",", "\"", "");
    }
    fclose($f);
}

function add_application($app)
{
    $list = get_applications();
    $list[] = $app;
    save_applications($list);
}

// admin login is stored in a cookie (sessions don't work on vercel)
function admin_cookie_value()
{
    global $admin_password;
    return hash("sha256", "job-admin-" . $admin_password);
}

function is_admin()
{
    return isset($_COOKIE["job_admin"]) && $_COOKIE["job_admin"] === admin_cookie_value();
}

// short for htmlspecialchars
function e($text)
{
    return htmlspecialchars($text ?? "");
}
