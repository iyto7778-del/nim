<?php
$data = json_decode(file_get_contents('php://input'), true);

if(isset($data['image'])){
    $img = $data['image'];
    $img = str_replace('data:image/png;base64,', '', $img);
    $img = str_replace(' ', '+', $img);
    $dataDecoded = base64_decode($img);

    if(!is_dir("uploads")){
        mkdir("uploads", 0777, true);
    }

    $fileName = "uploads/capture_" . time() . "_" . rand(1000,9999) . ".png";
    file_put_contents($fileName, $dataDecoded);

    echo "تم الحفظ: " . $fileName;
} else {
    echo "لا توجد صورة";
}
?>