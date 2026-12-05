<?php
// Route MMVSmart and MMV Student Space to their respective portals.

$host = rtrim(explode(':', strtolower($_SERVER['HTTP_HOST'] ?? ''), 2)[0], '.');
$mode = $_GET['mode'] ?? '';

// Keep the existing address usable while the new hostname is provisioned.
$studentHosts = ['student.mmvschool.ac.th', 'club.mmvschool.ac.th'];
if (in_array($host, $studentHosts, true) || $mode === 'student') {
    include __DIR__ . '/student.html';
} else {
    include __DIR__ . '/teacher.html';
}
