<?php
 $conn = new mysqli("localhost","root","","image_crud");
 $upload_dir = "uploads/";

 if(isset($_FILES['image'])){
    $image_name = $_POST['image_name']; 
    $image = $_FILES['image'];

    if(!is_dir($upload_dir)){
        mkdir($upload_dir,0777,true);
    }
    $target_file = $upload_dir . basename($image['name']);

    if(move_uploaded_file($image['tmp_name'],$target_file)){
        $sql ="INSERT INTO  gallery(image_name,address
        ) VALUES ('$image_name','$target_file')";

        if($conn->query($sql)){
            header("location: index.php");
        }else{
            echo "not runing query" . $conn->error;
        }
    }else{
        echo "server pr upload nhi ho rhi h";
        }
 }else{
    echo "not uploaded";
 }

?>



