
<form action="upload.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="uploadyourfile">
    <button type="submit" name="submit">Upload</button>
</form>

<?php
// Check karo ke form submit thayu chhe ke nahi
if (isset($_POST['submit']) && isset($_FILES['uploadyourfile'])) {
    
    $filename = $_FILES['uploadyourfile']['name'];
    $tempname = $_FILES['uploadyourfile']['tmp_name'];
    
    // File ne kaya folder ma upload karvi chhe te path
    $path = "yashvi/";
    $target_file = $path . basename($filename);
    
    // File ne temporary location mathi tamara "yashvi" folder ma move karva mate
    if (move_uploaded_file($tempname, $target_file)) {
        echo "File successfully upload thai gayi chhe!";
    } else {
        echo "File upload karva ma koi bhool thai chhe.";
    }

} else {
    echo "Kripya file select kari ne Upload button par click karo.";
}
?>

