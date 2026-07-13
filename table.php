<table>
    <table border="1">
    <tr><th>Roll No</th><th>Name</th><th>Subject</th><th>Marks</th><th>Result</th></tr>
    <?php
    $students = [
        ["1", "hiya", "Maths", "85", "Pass"],
        ["2", "Pooja", "Science", "42", "Pass"],
        ["3", "jiya", "English", "28", "Fail"],
        ["4", "Neha", "Gujarati", "90", "Pass"],
        ["5", "tina", "Computer", "76", "Pass"]
    ];
    foreach ($students as $s): ?>
    <tr>
        <td><?= $s[0] ?></td>
        <td><?= $s[1] ?></td>
        <td><?= $s[2] ?></td>
        <td><?= $s[3] ?></td>
        <td><?= $s[4] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
