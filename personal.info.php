

<?php
echo $NAME="Gargi";
echo "<br>";
echo $Add="Kalawad road";
echo "<br>";
echo $city="city";
echo "<br>";
echo $dept="CSIT";
echo "<br>";
echo $class="DS1";
echo "<br>";
echo $div="E2";
echo "<br>";
echo $uniname="atmiya";


?>
<table border="1" cellpadding="10" cellspacing="0" style="border-collapse: collapse;">
    <td>
        <tr>
            <th>Field</th>
            <th>Value</th>
        </tr>
    </td>
    <td>
        <tr>
            <td><strong>Name</strong></td>
            <td><?php echo $NAME; ?></td>
        </tr>
        <tr>
            <td><strong>Address</strong></td>
            <td><?php echo $Add; ?></td>
        </tr>
        <tr>
            <td><strong>City</strong></td>
            <td><?php echo $city; ?></td>
        </tr>
        <tr>
            <td><strong>Department</strong></td>
            <td><?php echo $dept; ?></td>
        </tr>
        <tr>
            <td><strong>Class</strong></td>
            <td><?php echo $class; ?></td>
        </tr>
        <tr>
            <td><strong>Division</strong></td>
            <td><?php echo $div; ?></td>
        </tr>
        <tr>
            <td><strong>University</strong></td>
            <td><?php echo $uniname; ?></td>
        </tr>
    </td>
</table>