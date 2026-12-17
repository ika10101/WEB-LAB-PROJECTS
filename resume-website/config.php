<?php
/*
 * ============================================================
 *  EDIT THIS FILE WITH YOUR OWN DETAILS.
 *  Everything shown on the resume website comes from here.
 *  Your photo: put it at images/profile.jpg (square works best).
 * ============================================================
 */

// Password for viewing contact-form messages at messages.php  (CHANGE THIS)
const MESSAGES_PASSWORD = 'change-me';

$profile = [
    'name'     => 'Rishika Debnath',
    'title'    => 'Computer Science Student · Web Developer',
    'location' => 'Your City, India',
    'email'    => 'you@example.com',
    'phone'    => '+91 00000 00000',
    'github'   => 'https://github.com/ika10101',
    'linkedin' => 'https://www.linkedin.com/in/your-profile',
    'photo'    => 'images/profile.jpg',   // falls back to your initials if the file is missing

    'about' => 'Write two or three sentences about yourself here: what you study, what you enjoy '
             . 'building, and what kind of role or internship you are looking for.',

    // Shown as big numbers under "About Me"
    'stats' => [
        'Projects built' => '0',
        'Internships'    => '0',
        'CGPA'           => '0.0',
        'Hackathons'     => '0',
    ],

    // Skill name => level in percent
    'skills' => [
        'HTML & CSS' => 90,
        'PHP'        => 80,
        'JavaScript' => 75,
        'Python'     => 70,
        'SQL'        => 70,
    ],
    'tools'       => ['Git & GitHub', 'MySQL', 'XAMPP', 'VS Code', 'Bootstrap', 'Figma'],
    'soft_skills' => ['Teamwork', 'Communication', 'Problem solving', 'Time management'],

    // Most recent first
    'experience' => [
        [
            'period' => 'Month Year – Month Year',
            'role'   => 'Your Role',
            'org'    => 'Company / Club / Organisation',
            'points' => [
                'What you did and the result.',
                'Another achievement, ideally with a number.',
            ],
        ],
    ],

    // 'tags' are used for the project filter buttons (lowercase single words)
    'projects' => [
        [
            'title' => 'Resume Website',
            'desc'  => 'This personal resume website, built with PHP and CSS.',
            'tech'  => ['PHP', 'HTML', 'CSS'],
            'tags'  => ['web', 'php'],
            'link'  => 'https://github.com/ika10101/WEB-LAB-PROJECTS',
        ],
        [
            'title' => 'Job Application Form',
            'desc'  => 'Job application form with server-side validation, file upload and an admin panel.',
            'tech'  => ['PHP', 'HTML', 'CSS'],
            'tags'  => ['web', 'php'],
            'link'  => 'https://github.com/ika10101/WEB-LAB-PROJECTS',
        ],
    ],

    'education' => [
        [
            'degree'  => 'B.Tech / B.E. / BCA – Your Branch',
            'school'  => 'Your College / University',
            'period'  => 'Year – Year',
            'details' => 'CGPA: 0.0 / 10',
        ],
        [
            'degree'  => 'Class XII',
            'school'  => 'Your School',
            'period'  => 'Year',
            'details' => 'Percentage: 0%',
        ],
    ],

    'certifications' => [
        'Certification name – Issuer',
    ],
];
