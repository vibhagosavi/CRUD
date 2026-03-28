<?php 
include("db.php"); 
?>



<!DOCTYPE html>
<html>
<head>
    <title>CRUD Form</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- FORM SECTION -->
<div class="form-container">
    <h2>User Entry Form</h2>
    <form action="" method="POST" enctype="multipart/form-data">

        <!-- Horizontal Inputs -->
        <div class="row">

            <!-- Category -->
            <div class="form-group">
                <label>Form Category</label>
                <select name="category" required>
                    <option value="">Select Category</option>
                    <option value="Doctor">Doctor</option>
                    <option value="Patient">Patient</option>
                </select>
            </div>

            <!-- Name -->
            <div class="form-group">
                <label>Form Name</label>
                <input type="text" name="name" placeholder="Enter Name" class="nameinput" required>
            </div>

            <!-- Image -->
            <div class="form-group">
                <label class="form_image">Form Image</label>
                <input type="file" name="image" class="imageinput" required>
            </div>

        </div>

        <!-- Buttons -->
        <div class="btn-group">
            <button type="reset" class="newbutton">New</button>
            <button type="submit" name="submit" class="submitbutton">Submit</button>
            <!-- <button type="reset" class="editbutton">Edit</button>
            <button type="reset" class="deletebutton">Delete</button> -->
        </div>

    </form>
</div>




<?php
//  INSERT LOGIC
if(isset($_POST['submit'])){
    $category = $_POST['category'];
    $name = $_POST['name'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"uploads/".$image);

    $query = "INSERT INTO users(category,name,image) 
              VALUES('$category','$name','$image')";

    mysqli_query($conn,$query);

    //  REdirect to index page
    header("Location: index.php");
    exit();
}
?>


<?php
// PAGINATION logic
$limit = 3;

if(isset($_GET['page'])){
    $page = $_GET['page'];
} else {
    $page = 1;
}

$offset = ($page - 1) * $limit;
// PAGINATION END
?>



<!-- TABLE -->
<div class="table-container">
    <h2>All Records</h2>
    <table>
        <tr class="tableth">
            <th>ID</th>
            <th>Category</th>
            <th>Name</th>
            <th>Image</th>
            <th>Updated Date</th>
            <th>Action</th>
        </tr>

        <?php
        $result = mysqli_query($conn,"SELECT * FROM users LIMIT $limit OFFSET $offset");

        while($row = mysqli_fetch_assoc($result)){
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['name']; ?></td>

            <td>
                <img src="uploads/<?php echo $row['image']; ?>" width="50">
            </td>

            <!-- created_at / updated_at logic -->
            <td>
                <?php 
                if(!empty($row['updated_at'])){
                    echo $row['updated_at'];
                } else {
                    echo $row['created_at'];
                }
                ?>
            </td>

            <!-- Action -->
            <td>
                <a href="view.php?id=<?php echo $row['id']; ?>" class="action-btn">View</a>
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="action-btn">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" class="action-btn">Delete</a>
            </td>

        </tr>
        <?php } ?>
    </table>



     <!-- Pagination -->
    <?php 
        $total_result = mysqli_query($conn,"SELECT COUNT(*) as total FROM users");
        $total_row = mysqli_fetch_assoc($total_result);
        $total_records = $total_row['total'];

        $total_pages = ceil($total_records / $limit);
        ?>

    <div class="pagination" style="text-align:center; margin-top:20px;">
        <?php
        for($i = 1; $i <= $total_pages; $i++){
            echo "<a href='index.php?page=".$i."'>".$i."</a>";
        }
        ?>
    </div>
    
</div>


</body>
</html>