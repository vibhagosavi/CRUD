<?php
include("db.php");

$id = $_GET['id'];

// Fetch data
$result = mysqli_query($conn,"SELECT * FROM users WHERE id=$id");
$row = mysqli_fetch_assoc($result);

// update logic
if(isset($_POST['update'])){
    $category = $_POST['category'];
    $name = $_POST['name'];

    // Image handling
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if($image != ""){
        // New image upload
        move_uploaded_file($tmp, "uploads/".$image);
    } else {
        // Keep old image
        $image = $row['image'];
    }

    $query = "UPDATE users 
              SET category='$category', 
                  name='$name',
                  image='$image',
                  updated_at = NOW()
              WHERE id=$id";

    mysqli_query($conn,$query);

    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Record</title>
    
    <style>
        body {
            font-family: Arial;
            background-color: #f9f9f9;
        }

        .form-container {
            width: 50%;
            margin: 50px auto;
            padding: 25px;
            border: 1px solid #ccc;
            background-color: #fffffc;
            border-radius: 10px;
        }

        h2 {
            color: #9b319b;
            margin-top: 0;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
        }

        label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #9b319b;
        }

        select, input {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid black;
        }

        img {
            width: 100px;
            margin-top: 10px;
            border-radius: 8px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 9px;
            border: 2px solid black;
            background-color: #9b319b;
            color: white;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #7a267a;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Edit User</h2>

    <!-- FORM -->
    <form method="POST" enctype="multipart/form-data">

        <!-- Category -->
        <div class="form-group">
            <label>Category</label>
            <select name="category">
                <option value="Doctor" <?php if($row['category']=="Doctor") echo "selected"; ?>>Doctor</option>
                <option value="Patient" <?php if($row['category']=="Patient") echo "selected"; ?>>Patient</option>
            </select>
        </div>

        <!-- Name -->
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo $row['name']; ?>">
        </div>

        <!-- Current Image -->
        <div class="form-group">
            <label>Current Image</label>
            <img src="uploads/<?php echo $row['image']; ?>">
        </div>

        <!-- Change Image -->
        <div class="form-group">
            <label>Change Image</label>
            <input type="file" name="image">
        </div>

        <!-- Button -->
        <button name="update" class="btn">Update</button>

    </form>

</div>

</body>
</html>