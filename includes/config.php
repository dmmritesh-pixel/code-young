<?php
/**
 * Site configuration & content data.
 * Edit this file to change site name, contact details, courses, testimonials etc.
 */

define('SITE_NAME', 'CodeYoung Learning');
define('SITE_TAGLINE', '1:1 Live Learning for Kids');
define('SITE_EMAIL', 'hello@example.com');   // <-- yahan apna email daalein (trial form leads isi pe aayenge)
define('SITE_PHONE', '+91 00000 00000');
define('SITE_CITY', 'New Delhi, India');

/* Base URL — Plesk root pe daal rahe hain to '' rehne dein.
   Subfolder me daal rahe hain (e.g. example.com/site) to '/site' likhein. */
define('BASE_URL', '');

$nav_links = [
    'Home'        => 'index.php',
    'Summer Camp' => 'index.php#courses',
    'About Us'    => 'index.php#why-us',
    'Blogs'       => 'index.php#blog',
];

$course_categories = [
    ['icon' => '🔬', 'name' => 'Science',            'blurb' => 'Experiments & concepts made fun'],
    ['icon' => '💻', 'name' => 'Coding',             'blurb' => 'From Scratch to Python & AI'],
    ['icon' => '➗', 'name' => 'Math',               'blurb' => 'Strong fundamentals, zero fear'],
    ['icon' => '📖', 'name' => 'English',            'blurb' => 'Speak, read & write with confidence'],
    ['icon' => '🤖', 'name' => 'Robotics',           'blurb' => 'Build, code & bring bots to life'],
    ['icon' => '💰', 'name' => 'Financial Literacy', 'blurb' => 'Money skills for smart kids'],
];

$stats = [
    ['value' => '50,000+', 'label' => 'students'],
    ['value' => '1:1',     'label' => 'live classes'],
    ['value' => 'Global',  'label' => 'learners in 20+ countries'],
    ['value' => '4.5★',    'label' => 'average rating'],
];

$advantages = [
    ['icon' => '🎥', 'title' => 'Live 1:1 Online Classes',           'text' => 'Every class is live with a dedicated mentor — no recordings, no crowds.'],
    ['icon' => '📊', 'title' => 'Mastery-Based Progress Tracking',   'text' => 'Your child moves ahead only after truly mastering each concept.'],
    ['icon' => '⚡', 'title' => 'Real-Time Feedback & Guidance',     'text' => 'Doubts cleared instantly, with regular reports shared with parents.'],
];

$steps = [
    ['num' => '1', 'title' => 'Select Course',            'text' => 'Pick the subject & age group that fits your child.'],
    ['num' => '2', 'title' => 'Book Free Trial Class',    'text' => 'Choose a slot that suits your family\'s schedule.'],
    ['num' => '3', 'title' => 'Enroll & Start Learning',  'text' => 'Begin the personalized 1:1 learning journey.'],
];

$courses = [
    ['icon' => '💻', 'age' => 'Ages 6–9',   'price' => '₹X,XXX', 'title' => 'Coding for Kids',       'text' => 'Game-based coding that builds logic & creativity.'],
    ['icon' => '➗', 'age' => 'Ages 8–12',  'price' => '₹X,XXX', 'title' => 'Math for Kids',         'text' => 'Concept-first math that removes fear of numbers.'],
    ['icon' => '🔬', 'age' => 'Ages 7–11',  'price' => '₹X,XXX', 'title' => 'Science for Kids',      'text' => 'Hands-on experiments and curious questions.'],
    ['icon' => '📖', 'age' => 'Ages 9–13',  'price' => '₹X,XXX', 'title' => 'English for Kids',      'text' => 'Reading, writing & confident communication.'],
    ['icon' => '🤖', 'age' => 'Ages 10–14', 'price' => '₹X,XXX', 'title' => 'Robotics for Kids',     'text' => 'Build real robots while learning to code them.'],
    ['icon' => '🧠', 'age' => 'Ages 12+',   'price' => '₹X,XXX', 'title' => 'AI · Python · Web Dev', 'text' => 'Future-ready skills for young innovators.'],
];

$app_features = [
    ['icon' => '📝', 'title' => 'Practice quizzes'],
    ['icon' => '✨', 'title' => 'AI evaluation'],
    ['icon' => '📅', 'title' => 'Live class booking'],
    ['icon' => '📈', 'title' => 'Progress dashboard'],
];

$why_us = [
    ['icon' => '🏅', 'title' => 'STEM-accredited program',    'text' => 'Curriculum certified by global STEM standards.'],
    ['icon' => '🎯', 'title' => 'Age-wise curriculum',        'text' => 'Content designed exactly for your child\'s age group.'],
    ['icon' => '👩‍🏫', 'title' => 'Top 1% mentors',           'text' => 'Less than 1% of applicants make it as mentors.'],
    ['icon' => '📋', 'title' => 'Progress reports',           'text' => 'Regular, detailed reports shared with parents.'],
    ['icon' => '🛠️', 'title' => 'Hands-on practice',          'text' => 'Projects and exercises after every concept.'],
    ['icon' => '🤖', 'title' => 'Adaptive AI-based learning', 'text' => 'Lessons adapt to your child\'s pace automatically.'],
];

$testimonials = [
    ['quote' => 'My daughter actually looks forward to her math classes now. The mentor knows exactly where she struggles and works on it patiently.', 'name' => 'Priya Sharma',  'meta' => 'Delhi · Grade 4 parent'],
    ['quote' => 'The 1:1 attention made all the difference. In three months my son built his first game and his confidence is on another level.',     'name' => 'Rahul Verma',   'meta' => 'Mumbai · Grade 6 parent'],
    ['quote' => 'Regular progress reports keep us in the loop. We always know what our child learned and what comes next.',                            'name' => 'Anita Joseph',  'meta' => 'Bengaluru · Grade 3 parent'],
];

$mentor_points = [
    ['icon' => '‹1%', 'title' => 'Less than 1% mentor selection rate'],
    ['icon' => '🎓',  'title' => 'Personal guidance in every class'],
    ['icon' => '🔄',  'title' => 'Regular feedback after each session'],
    ['icon' => '📊',  'title' => 'Student progress reports for parents'],
];

$awards = [
    ['icon' => '🏆', 'title' => 'EdTech Startup Award'],
    ['icon' => '🏅', 'title' => 'Top 25 Finalist'],
    ['icon' => '⭐', 'title' => 'Forbes Recognition'],
];

$press_logos = ['YourStory', 'Inc42', 'Forbes', 'Times of India', 'NDTV'];

$blog_posts = [
    ['icon' => '🧩', 'category' => 'Parenting', 'title' => '5 Signs Your Child Is Ready to Learn Coding',          'text' => 'How to spot curiosity and channel it the right way.'],
    ['icon' => '📚', 'category' => 'Learning',  'title' => 'Why 1:1 Classes Beat Group Classes Every Time',        'text' => 'The research behind personalized attention and outcomes.'],
    ['icon' => '🚀', 'category' => 'STEM',      'title' => 'Top STEM Skills Every Kid Should Learn in 2026',       'text' => 'Future-proof skills that schools don\'t teach yet.'],
];

$faqs = [
    ['q' => 'What is the duration of classes?',     'a' => 'Each class is 50–60 minutes long, conducted live 2–3 times a week depending on the course you choose.'],
    ['q' => 'What programs are available?',         'a' => 'We offer Coding, Math, Science, English, Robotics and Financial Literacy for kids aged 6 to 16, with age-wise curriculum levels.'],
    ['q' => 'Do you provide assessments?',          'a' => 'Yes — every module ends with an assessment, and parents receive detailed progress reports after every few classes.'],
    ['q' => 'What makes 1:1 classes better?',       'a' => 'In a 1:1 class the mentor\'s full attention is on your child — lessons move at their pace, doubts are cleared instantly, and progress is faster.'],
    ['q' => 'How does the free trial work?',        'a' => 'Simply book a slot, attend a full live 1:1 class with a mentor, and decide afterwards. No payment or commitment required.'],
];

$footer_courses = ['Coding', 'Math', 'Science', 'English', 'Robotics'];
