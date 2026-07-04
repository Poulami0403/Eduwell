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

        <h2>Course Form</h2>

        
        <form action="" method="post" enctype="multipart/form-data">

            <div class="input-box mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" placeholder="Enter Course Category" required>
            </div>

            <div class="input-box mb-3">
                <label class="form-label">Course Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter Course Name" required>
            </div>

            <div class="input-box mb-3">
                <label for="imageUpload" class="form-label">Upload Course Image</label>     
                <input class="form-control" type="file" name="image" id="imageUpload" accept="image/*" required>
            </div>

            <div class="input-box mb-3">
                <label class="form-label">Hours</label>
                <input type="number" name="hours" class="form-control" placeholder="Enter Hours" required>
            </div>

            <div class="input-box mb-3">
                <label class="form-label">Weeks</label>
                <input type="number" name="weeks" class="form-control" placeholder="Enter Weeks" required>
            </div>

            <div class="input-box mb-3">
                <label class="form-label">Certificates</label>
                <input type="number" name="certi" class="form-control" placeholder="Enter No Of Certificates" required>
            </div>

            <button type="submit" name="save" class="btn btn-primary">
                Submit
            </button>

        </form>

        <div class="view-btn mt-3">
            <a href="viewCourse.php" class="btn btn-secondary">View Courses</a>
        </div>

    </div>

    <?php
    if(isset($_POST['save'])){ 
        $category = $_POST['category']; 
        $name = $_POST['name']; 
        $hours = $_POST['hours']; 
        $weeks = $_POST['weeks']; 
        $certi = $_POST['certi'];  
        $image_name = $_FILES['image']['name'];
        $image_tmp  = $_FILES['image']['tmp_name'];

        $upload_dir = "uploads/";

        if(!is_dir($upload_dir)){
            mkdir($upload_dir, 0777, true);
        }
        
        $target_file = $upload_dir . basename($image_name);

        if(move_uploaded_file($image_tmp, $target_file)) {
            
            $query = "INSERT INTO courses (category, course, hours, weeks, certificate, image) VALUES ('$category', '$name', '$hours', '$weeks', '$certi', '$image_name')"; 
            $data = mysqli_query($conn, $query);

            if($data) {
                echo "<div class='container mt-3 id='alert'><div class='alert alert-success'>Record and image saved successfully!</div></div>";
            } else {
                echo "<div class='container mt-3'><div class='alert alert-danger'>Database Error: " . mysqli_error($conn) . "</div></div>";
            }
        } else {
            echo "<div class='container mt-3'><div class='alert alert-danger'>Failed to upload image file.</div></div>";
        }
    }
    ?>


</div>
</body>
</html>
