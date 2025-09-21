<?php
    $conn = new mysqli("localhost","root","","image_crud");

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $id = $_POST['id'];
        $address = $_POST['address'];
        if(file_exists($address)){
            unlink($address);
        }
        $sql = "DELETE FROM gallery WHERE id = '$id'";

        if($conn->query($sql)){
           echo "image delete";
        }else{
            echo "not delete" . $conn->error;
        }
        header("Location:index.php");
    }


?>