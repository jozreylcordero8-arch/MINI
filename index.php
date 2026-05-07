<?php
include 'db.php';

// 🟢 ADD STUDENT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $name = trim($_POST['name']);
    $performance = intval($_POST['performance']);
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO students (name, performance) VALUES (?, ?)");
        $stmt->bind_param("si", $name, $performance);
        $stmt->execute();
        $stmt->close();
    }
}

// 🔴 DELETE STUDENT
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM students WHERE id = $id");
}

// ✏️ UPDATE STUDENTS (rename + performance)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['students'] as $id => $data) {
        $name = trim($data['name']);
        $performance = intval($data['performance']);
        if (!empty($name)) {
            $stmt = $conn->prepare("UPDATE students SET name = ?, performance = ? WHERE id = ?");
            $stmt->bind_param("sii", $name, $performance, $id);
            $stmt->execute();
            $stmt->close();
        }
    }
}

// 📋 FETCH STUDENTS
$result = $conn->query("SELECT * FROM students ORDER BY performance DESC");
$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

// ⚙️ GROUP SETTINGS
$num_groups = isset($_POST['num_groups']) ? intval($_POST['num_groups']) : 6;

// 🧩 GROUP DISTRIBUTION (snake pattern)
$groups = array_fill(0, $num_groups, []);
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Performance-Based Group Finder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Performance-Based Group Finder</h1>

    <!-- 🟢 ADD STUDENT FORM -->
    <form method="POST" class="add-form">
        <h2>Add Student</h2>
        <input type="text" name="name" placeholder="Student Name" required>
        <input type="number" name="performance" placeholder="Performance (0–100)" min="0" max="100" required>
        <button type="submit" name="add_student" class="btn">Add Student</button>
    </form>

    <hr>

    <!-- ⚙️ MAIN CONTROLS -->
    <form method="POST" action="">
        <div class="controls">
            <label for="num_groups">Number of Groups:</label>
            <select name="num_groups" id="num_groups">
                <?php for ($i = 2; $i <= 10; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo ($i == $num_groups) ? 'selected' : ''; ?>>
                        <?php echo $i; ?>
                    </option>
                <?php endfor; ?>
            </select>
            <button type="submit" name="update" class="btn">Save Changes & Generate Groups</button>
        </div>

        <!-- 🧍 STUDENT TABLE -->
        <h2>Student List (Rename / Update / Delete)</h2>
        <table>
            <tr>
                <th>Name</th>
                <th>Performance</th>
                <th>Action</th>
            </tr>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td>
                        <input type="text" name="students[<?php echo $student['id']; ?>][name]" 
                               value="<?php echo htmlspecialchars($student['name']); ?>" required>
                    </td>
                    <td>
                        <input type="number" name="students[<?php echo $student['id']; ?>][performance]" 
                               value="<?php echo $student['performance']; ?>" min="0" max="100" required>
                    </td>
                    <td>
                        <a href="?delete=<?php echo $student['id']; ?>" class="delete-btn" 
                           onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </form>

    <hr>

    <!-- ⚖️ GROUP DISPLAY -->
    <h2>Generated Groups (<?php echo $num_groups; ?>)</h2>
    <div class="groups">
        <?php foreach ($groups as $i => $group): ?>
            <div class="group">
                <h3>Group <?php echo $i + 1; ?></h3>
                <table>
                    <tr><th>Name</th><th>Performance</th></tr>
                    <?php foreach ($group as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td><?php echo $student['performance']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
