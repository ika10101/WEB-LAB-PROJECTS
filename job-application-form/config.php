<?php
/*
 * Settings for the job application form. Edit as needed.
 */

// Company name shown on the page
const COMPANY_NAME = 'Careers';

// Password for the admin page (admin.php)  (CHANGE THIS)
const ADMIN_PASSWORD = 'change-me';

// Largest resume file allowed, in bytes (2 MB)
const MAX_RESUME_BYTES = 2 * 1024 * 1024;

// Allowed resume file types: extension => accepted MIME types
const RESUME_TYPES = [
    'pdf'  => ['application/pdf'],
    'doc'  => ['application/msword', 'application/octet-stream'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
];

const POSITIONS = [
    'Front-end Developer',
    'Back-end Developer',
    'Full-stack Developer',
    'UI/UX Designer',
    'Data Analyst',
    'Digital Marketing Executive',
];
const EMPLOYMENT_TYPES = ['Full-time', 'Part-time', 'Internship', 'Contract'];
const WORK_MODES       = ['On-site', 'Remote', 'Hybrid'];
const GENDERS          = ['Female', 'Male', 'Other', 'Prefer not to say'];
const QUALIFICATIONS   = ['Class XII', 'Diploma', "Bachelor's degree (pursuing)", "Bachelor's degree", "Master's degree", 'PhD'];
const SKILLS           = ['HTML/CSS', 'JavaScript', 'PHP', 'React', 'Node.js', 'Python', 'Java', 'SQL', 'Figma', 'Excel', 'SEO'];
const SOURCES          = ['LinkedIn', 'Company website', 'College placement cell', 'Friend / referral', 'Other'];
