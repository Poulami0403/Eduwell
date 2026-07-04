<?php
include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'head.php';?>
<body>
    <div id="wrapper">
        <?php include 'sidebar.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
    <div class="container mt-5">

        <h2>User Form</h2>

        
        <form action="" method="post" enctype="multipart/form-data">

            <div class="input-box mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter Name" required>
            </div>

            
            <div class="input-box mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter Title" required>
            </div>

            <div class="input-box mb-3">
                <label for="imageUpload" class="form-label">Upload Image</label>
                
                <input class="form-control" type="file" name="image" id="imageUpload" accept="image/*" required>
            </div>

            <div class="input-box mb-3">
                <label class="form-label">Description</label>
                <input type="text" name="desc" class="form-control" placeholder="Write Description" required>
            </div>

            <button type="submit" name="save" class="btn btn-primary">
                Submit
            </button>

        </form>

        <div class="view-btn mt-3">
            <a href="view.php" class="btn btn-secondary">View Records</a>
        </div>

    </div>

    <?php
    if(isset($_POST['save'])){ 
        $name = $_POST['name']; 
        $title = $_POST['title']; 
        $desc = $_POST['desc']; 
        $image_name = $_FILES['image']['name'];
        $image_tmp  = $_FILES['image']['tmp_name'];

        $upload_dir = "uploads/";

        if(!is_dir($upload_dir)){
            mkdir($upload_dir, 0777, true);
        }
        
        $target_file = $upload_dir . basename($image_name);

        if(move_uploaded_file($image_tmp, $target_file)) {
            
            $query = "INSERT INTO services (name, title, description, image) VALUES ('$name', '$title', '$desc', '$image_name')"; 
            $data = mysqli_query($conn, $query);

            if($data) {
                echo "<div class='container mt-3 id='alert'><div class='alert alert-success'>Record and image saved successfully!</div></div>";
            } else {
                echo "<div class='container mt-3'><div class='alert alert-danger'>Database Error: " . mysqli_error($conn) . "</div></div>";
            }
        } else {
            echo "<div class='container mt-3'><div class='alert alert-danger'>Failed to upload physical image file.</div></div>";
        }
    }
    ?>
    </div>

</div>
</body>
</html>
