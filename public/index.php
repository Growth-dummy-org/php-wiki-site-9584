<?php
// build variant 3

require __DIR__ . '/../src/WikiRepository.php';

// reflected XSS: unescaped user input echoed back (intentional smell)
$q = $_GET['q'] ?? '';

echo "<h1>Wiki</h1>";
echo "<p>You searched for: " . $q . "</p>";
