<?php
/**
 * Site configuration & content data.
 * Edit this file to change site name, contact details, courses, testimonials etc.
 */

define('SITE_NAME', 'CodeYoung Learning');
define('SITE_TAGLINE', '1:1 Live Learning for Kids');
define('SITE_EMAIL', 'hello@example.com');   // <-- yahan apna email daalein (form leads isi pe aayengi)
define('SITE_PHONE', '+91 00000 00000');
define('SITE_CITY', 'New Delhi, India');

/* Base URL — hosting root (public_html) pe daal rahe hain to '' rehne dein.
   Subfolder me daal rahe hain (e.g. example.com/site) to '/site' likhein. */
define('BASE_URL', '');

/* Main navigation — label => [url, page-id for active state] */
$nav_links = [
    'Home'        => ['index.php',       'home'],
    'Courses'     => ['courses.php',     'courses'],
    'Summer Camp' => ['summer-camp.php', 'camp'],
    'About Us'    => ['about.php',       'about'],
    'Blogs'       => ['blog.php',        'blog'],
    'Contact'     => ['contact.php',     'contact'],
];

/* tint = color theme class (t1–t6) used for icons/cards */
$course_categories = [
    ['icon' => '🔬', 'name' => 'Science',            'blurb' => 'Experiments & concepts made fun',        'tint' => 't1'],
    ['icon' => '💻', 'name' => 'Coding',             'blurb' => 'From Scratch to Python & AI',            'tint' => 't2'],
    ['icon' => '➗', 'name' => 'Math',               'blurb' => 'Strong fundamentals, zero fear',         'tint' => 't3'],
    ['icon' => '📖', 'name' => 'English',            'blurb' => 'Speak, read & write with confidence',    'tint' => 't4'],
    ['icon' => '🤖', 'name' => 'Robotics',           'blurb' => 'Build, code & bring bots to life',       'tint' => 't5'],
    ['icon' => '💰', 'name' => 'Financial Literacy', 'blurb' => 'Money skills for smart kids',            'tint' => 't6'],
];

$stats = [
    ['icon' => '🧒', 'value' => '50,000+', 'label' => 'happy students'],
    ['icon' => '🎥', 'value' => '1:1',     'label' => 'live classes'],
    ['icon' => '🌍', 'value' => '20+',     'label' => 'countries'],
    ['icon' => '⭐', 'value' => '4.5/5',   'label' => 'average rating'],
];

$advantages = [
    ['icon' => '🎥', 'title' => 'Live 1:1 Online Classes',         'text' => 'Every class is live with a dedicated mentor — no recordings, no crowds.', 'tint' => 't2'],
    ['icon' => '📊', 'title' => 'Mastery-Based Progress Tracking', 'text' => 'Your child moves ahead only after truly mastering each concept.',         'tint' => 't1'],
    ['icon' => '⚡', 'title' => 'Real-Time Feedback & Guidance',   'text' => 'Doubts cleared instantly, with regular reports shared with parents.',     'tint' => 't5'],
];

$steps = [
    ['num' => '1', 'icon' => '🎯', 'title' => 'Select Course',           'text' => 'Pick the subject & age group that fits your child.'],
    ['num' => '2', 'icon' => '📅', 'title' => 'Book Free Trial Class',   'text' => 'Choose a slot that suits your family\'s schedule.'],
    ['num' => '3', 'icon' => '🚀', 'title' => 'Enroll & Start Learning', 'text' => 'Begin the personalized 1:1 learning journey.'],
];

$courses = [
    ['icon' => '💻', 'age' => 'Ages 6–9',   'price' => '₹X,XXX', 'title' => 'Coding for Kids',       'text' => 'Game-based coding that builds logic & creativity.',  'tint' => 't2', 'tag' => 'Bestseller'],
    ['icon' => '➗', 'age' => 'Ages 8–12',  'price' => '₹X,XXX', 'title' => 'Math for Kids',         'text' => 'Concept-first math that removes fear of numbers.',   'tint' => 't3', 'tag' => ''],
    ['icon' => '🔬', 'age' => 'Ages 7–11',  'price' => '₹X,XXX', 'title' => 'Science for Kids',      'text' => 'Hands-on experiments and curious questions.',        'tint' => 't1', 'tag' => ''],
    ['icon' => '📖', 'age' => 'Ages 9–13',  'price' => '₹X,XXX', 'title' => 'English for Kids',      'text' => 'Reading, writing & confident communication.',        'tint' => 't4', 'tag' => ''],
    ['icon' => '🤖', 'age' => 'Ages 10–14', 'price' => '₹X,XXX', 'title' => 'Robotics for Kids',     'text' => 'Build real robots while learning to code them.',     'tint' => 't5', 'tag' => 'New'],
    ['icon' => '🧠', 'age' => 'Ages 12+',   'price' => '₹X,XXX', 'title' => 'AI · Python · Web Dev', 'text' => 'Future-ready skills for young innovators.',          'tint' => 't6', 'tag' => 'Trending'],
];

/* Age-wise learning paths (homepage section) */
$learning_paths = [
    ['icon' => '🐣', 'age' => 'Ages 6–9',  'name' => 'Junior Explorer',  'tint' => 't1',
     'points' => ['Visual block coding (Scratch)', 'Fun math & logic games', 'Reading & phonics confidence']],
    ['icon' => '🦊', 'age' => 'Ages 10–13', 'name' => 'Young Builder',   'tint' => 't2',
     'points' => ['Python & app building', 'Advanced math concepts', 'Science experiments & robotics']],
    ['icon' => '🦅', 'age' => 'Ages 14+',  'name' => 'Future Innovator', 'tint' => 't6',
     'points' => ['AI & machine learning basics', 'Web development projects', 'Portfolio & competition prep']],
];

/* Us vs typical group classes (homepage comparison) */
$comparison = [
    ['point' => 'Class size',          'us' => '1 child : 1 mentor',        'them' => '30–40 students per teacher'],
    ['point' => 'Learning pace',       'us' => 'Adapts to your child',      'them' => 'Same speed for everyone'],
    ['point' => 'Doubt solving',       'us' => 'Instant, in the same class','them' => 'Maybe after class, maybe never'],
    ['point' => 'Progress reports',    'us' => 'Detailed, every few classes','them' => 'Once a term, if at all'],
    ['point' => 'Curriculum',          'us' => 'Personalized & mastery-based','them' => 'Fixed one-size-fits-all'],
];

$why_us = [
    ['icon' => '🏅', 'title' => 'STEM-accredited program',    'text' => 'Curriculum certified by global STEM standards.',         'tint' => 't1'],
    ['icon' => '🎯', 'title' => 'Age-wise curriculum',        'text' => 'Content designed exactly for your child\'s age group.',  'tint' => 't2'],
    ['icon' => '👩‍🏫', 'title' => 'Top 1% mentors',           'text' => 'Less than 1% of applicants make it as mentors.',         'tint' => 't3'],
    ['icon' => '📋', 'title' => 'Progress reports',           'text' => 'Regular, detailed reports shared with parents.',         'tint' => 't4'],
    ['icon' => '🛠️', 'title' => 'Hands-on practice',          'text' => 'Projects and exercises after every concept.',            'tint' => 't5'],
    ['icon' => '🤖', 'title' => 'Adaptive AI-based learning', 'text' => 'Lessons adapt to your child\'s pace automatically.',     'tint' => 't6'],
];

$testimonials = [
    ['quote' => 'My daughter actually looks forward to her math classes now. The mentor knows exactly where she struggles and works on it patiently.', 'name' => 'Priya Sharma',  'meta' => 'Delhi · Grade 4 parent',     'emoji' => '👩'],
    ['quote' => 'The 1:1 attention made all the difference. In three months my son built his first game and his confidence is on another level.',     'name' => 'Rahul Verma',   'meta' => 'Mumbai · Grade 6 parent',    'emoji' => '👨'],
    ['quote' => 'Regular progress reports keep us in the loop. We always know what our child learned and what comes next.',                            'name' => 'Anita Joseph',  'meta' => 'Bengaluru · Grade 3 parent', 'emoji' => '👩‍🦱'],
];

$mentor_points = [
    ['icon' => '🏆', 'title' => 'Less than 1% mentor selection rate'],
    ['icon' => '🎓', 'title' => 'Personal guidance in every class'],
    ['icon' => '🔄', 'title' => 'Regular feedback after each session'],
    ['icon' => '📊', 'title' => 'Student progress reports for parents'],
];

$awards = [
    ['icon' => '🏆', 'title' => 'EdTech Startup Award',  'tint' => 't1'],
    ['icon' => '🏅', 'title' => 'Top 25 Finalist',       'tint' => 't3'],
    ['icon' => '⭐', 'title' => 'Forbes Recognition',    'tint' => 't6'],
];

$press_logos = ['YourStory', 'Inc42', 'Forbes', 'Times of India', 'NDTV'];

$blog_posts = [
    ['icon' => '🧩', 'category' => 'Parenting', 'title' => '5 Signs Your Child Is Ready to Learn Coding',      'text' => 'How to spot curiosity and channel it the right way.',            'date' => '10 Jun 2026', 'tint' => 't2'],
    ['icon' => '📚', 'category' => 'Learning',  'title' => 'Why 1:1 Classes Beat Group Classes Every Time',    'text' => 'The research behind personalized attention and outcomes.',       'date' => '6 Jun 2026',  'tint' => 't1'],
    ['icon' => '🚀', 'category' => 'STEM',      'title' => 'Top STEM Skills Every Kid Should Learn in 2026',   'text' => 'Future-proof skills that schools don\'t teach yet.',             'date' => '1 Jun 2026',  'tint' => 't6'],
    ['icon' => '🧮', 'category' => 'Math',      'title' => 'How to Remove Math Fear in 30 Days',               'text' => 'A mentor-tested routine that makes numbers feel friendly.',      'date' => '26 May 2026', 'tint' => 't3'],
    ['icon' => '🗣️', 'category' => 'English',   'title' => 'Building Speaking Confidence in Shy Kids',         'text' => 'Small daily wins that turn into big stage confidence.',          'date' => '20 May 2026', 'tint' => 't4'],
    ['icon' => '🤖', 'category' => 'Robotics',  'title' => 'Your Child\'s First Robot: Where to Start',        'text' => 'Kits, concepts and the right age to begin robotics.',            'date' => '14 May 2026', 'tint' => 't5'],
];

$faqs = [
    ['q' => 'What is the duration of classes?',     'a' => 'Each class is 50–60 minutes long, conducted live 2–3 times a week depending on the course you choose.'],
    ['q' => 'What programs are available?',         'a' => 'We offer Coding, Math, Science, English, Robotics and Financial Literacy for kids aged 6 to 16, with age-wise curriculum levels.'],
    ['q' => 'Do you provide assessments?',          'a' => 'Yes — every module ends with an assessment, and parents receive detailed progress reports after every few classes.'],
    ['q' => 'What makes 1:1 classes better?',       'a' => 'In a 1:1 class the mentor\'s full attention is on your child — lessons move at their pace, doubts are cleared instantly, and progress is faster.'],
    ['q' => 'How does the free trial work?',        'a' => 'Simply book a slot, attend a full live 1:1 class with a mentor, and decide afterwards. No payment or commitment required.'],
];

/* Summer camp page data */
$camp_highlights = [
    ['icon' => '🎥', 'title' => '8 live sessions',       'text' => 'Daily 1-hour live classes with a personal mentor.', 'tint' => 't2'],
    ['icon' => '🧑‍🏫', 'title' => '1:1 mentor',          'text' => 'Full attention, zero distraction, faster learning.', 'tint' => 't1'],
    ['icon' => '🛠️', 'title' => 'Real projects',         'text' => 'Your child builds a game, app or robot of their own.', 'tint' => 't5'],
    ['icon' => '📜', 'title' => 'Camp certificate',      'text' => 'A shareable certificate at the end of camp.', 'tint' => 't6'],
];

$camp_tracks = [
    ['icon' => '💻', 'name' => 'Game Coding Camp',   'age' => 'Ages 7–11',  'desc' => 'Build 3 playable games with Scratch & logic.',        'tint' => 't2'],
    ['icon' => '🤖', 'name' => 'Robotics Camp',      'age' => 'Ages 10–14', 'desc' => 'Design, build and program a working robot.',          'tint' => 't5'],
    ['icon' => '🧠', 'name' => 'AI Explorer Camp',   'age' => 'Ages 12+',   'desc' => 'Train your first AI model & build a smart app.',      'tint' => 't6'],
];

$footer_courses = ['Coding', 'Math', 'Science', 'English', 'Robotics'];
