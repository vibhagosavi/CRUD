<?php
include("db.php");

$id = $_GET['id'];



// Fetch single record by id
$result = mysqli_query($conn,"SELECT * FROM users WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Record</title>
    <style>
        body {
            font-family: Arial;
        }
        .container {
            width: 25%;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #fffffc;
        }
        h2 {
            color: purple;
        }
        img {
            width: 120px;
            border-radius: 10px;
            margin-top: 10px;
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 15px;
            border-radius: 9px;
            background-color: #9b319b;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>User Details</h2>

    <p><strong>ID:</strong> <?php echo $row['id']; ?></p>

    <p><strong>Category:</strong> <?php echo $row['category']; ?></p>

    <p><strong>Name:</strong> <?php echo $row['name']; ?></p>

    <p><strong>Image:</strong><br>
        <img src="uploads/<?php echo $row['image']; ?>">
    </p>

    <p><strong>Date:</strong>
        <?php 
        if(!empty($row['updated_at'])){
            echo $row['updated_at'];
        } else {
            echo $row['created_at'];
        }
        ?>
    </p>

    <!-- Back button -->
    <a href="index.php" class="back-btn">Back</a>
</div>

</body>
</html>