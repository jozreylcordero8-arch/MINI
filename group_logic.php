<?php
include 'db.php';

// Handle performance updates from form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['performance'] as $id => $value) {
        $value = intval($value);
        $conn->query("UPDATE students SET performance = $value WHERE id = $id");
    }
}

// Fetch all students after update
$result = $conn->query("SELECT * FROM students ORDER BY performance DESC");
$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

$total_students = count($students);

// Get number of groups from form (default 6)
$num_groups = isset($_POST['num_groups']) ? intval($_POST['num_groups']) : 6;

// Prepare empty group arrays
$groups = array_fill(0, $num_groups, []);

// Fair distribution using snake pattern
$direction = 1;
$group_index = 0;

foreach ($students as $student) {
    $groups[$group_index][] = $student;
    $group_index += $direction;

    if ($group_index == $num_groups) {
        $direction = -1;
        $group_index = $num_groups - 1;
    } elseif ($group_index < 0) {
        $direction = 1;
        $group_index = 0;
    }
}
?>
