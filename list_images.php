<?php
$files = glob("uploads/*.png"); // جلب كل الصور
echo json_encode($files);
?>