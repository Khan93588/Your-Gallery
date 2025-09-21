<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- bootstrap link -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <!-- bootstrap link -->
  <title>YOUR GALLERY</title>
  <style>
    .form{
      margin-top:3vh;
      margin-left: 25%;
     display: flex;
     justify-content: center;
      border: 2px solid brown;
      height: auto;
      width: 100vh;
      border-radius: 50px;
      padding: 20px;
      background-color: aliceblue;
    }
    .form:hover{
      border: 4px solid gray;
      box-shadow: 4px 5px 7px 6px silver;
    }
    .h{
      font-size: 25px;
      font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
      color: red;
    }
    .h:after{
    content: "";
    background: black;
    display: block;
    height: 3px;
    width: 350px;
    }
    .label{
      margin-top: 10px;
      font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    }
    .input{
      border-radius: 20px;
      border: 2px solid silver;
      box-shadow: 6px 4px 3px 3px silver;
      padding-left: 10px;
    }
    button{
      border-radius: 20px;
      padding: 10px;
      margin-left: 40%;
      font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    }
    button:hover{
      color: red;
      border:4px solid brown;
      
    }
    body{
      background-color: black;
    }
    img{
      height: 200px;
      width: 200px;
      padding: 5px;
      border-radius: 20px;
    }
    img:hover{
      transform: scale(1.3);
    }
    .h2{
      font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
      color: whitesmoke;
      font-size: 35px;
      text-align: center;
      margin-top: 20px;
    }
    .h2:after{
    content: "";
    background: white;
    display: block;
    height: 1px;
    width: 150px;
    margin-left: 43.5%;
    }
  </style>

</head>

<body>
  <div class="form">
  <form  action="upload.php" method="POST" enctype="multipart/form-data">
    <h1 class="h"> Upload Your Favourite Image:</h1>
    <label  class="label" for="">Image Name:</label>
    <input  class="input" type="text" name="image_name" required> <br> <br>
    <label class="label" for="">Select Image:</label>
    <input   class="input" type="file" name="image" required> <br> <br>

    <button type="submit">Upload</button>
  </form>
  </div>
  <h1 class="h2">Gallery</h1>
  <?php
$conn = new mysqli("localhost", "root", "", "image_crud");

$sql = "SELECT * FROM gallery";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<div style='display: flex; flex-wrap: wrap; gap: 10px; justify-content: center;'>";

    $count = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        
        if ($count % 3 == 0) {
            echo "<div style='width: 100%; display: flex; justify-content: center; gap: 20px;'>";
        }

        echo "<div style='width: 30%; text-align: center; padding: 10px; border: 1px solid #ddd; border-radius: 10px;'>";
        echo "<img src='" . $row['address'] . "' width='100%' height='150px' style='border-radius: 10px; object-fit: cover;'><br>";
       
        echo "<p style='font-weight: bold; margin-top: 5px; color:white; text-decoration:underline;text-transform:uppercase;'>" . ($row['image_name'] ?? "No Name") . "</p>";

       
        echo "<form action='delete.php' method='POST' style='margin-top: 10px;'>";
        echo "<input type='hidden' name='id' value='" . $row['id'] . "'>";
        echo "<input type='hidden' name='address' value='" . $row['address'] . "'>";
        echo "<button type='submit' style='background: none; color: red; border: 1px solid silver; padding: 8px 15px;margin-left:20px; border-radius: 5px; cursor: pointer;'>Delete</button>";
        echo "</form>";

        echo "</div>";

       
        if ($count % 3 == 2) {
            echo "</div>";
        }

        $count++;
    }

    if ($count % 3 != 0) {
        echo "</div>"; 
    }

    echo "</div>"; 
} else {
    echo "No Image Found!";
}
?>



</body>

</html>