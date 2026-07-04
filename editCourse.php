<?php
include 'connection.php';
$id = $_GET['id'];
$query = "SELECT * FROM courses WHERE id = '$id'";
$data = mysqli_query($conn, $query);
$row = mysqli_fetch_array($data); 
?>
<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">

<?php include 'head.php'; ?>

<body id="page-top">

<div id="wrapper">

    <?php include 'sidebar.php'; ?>

    <div id="content-wrapper" class="d-flex flex-column">

        <div id="content">

<div class="container mt-5">
    <h2>Update User Details</h2>
   
    <form action="" method="post" enctype="multipart/form-data">

        <div class="input-box mb-3">
            <label class="form-label">Category</label>
            <input value="<?php echo $row['category'] ?>" type="text" name="category" class="form-control" placeholder="Enter Category" required>
        </div>

        <div class="input-box mb-3">
            <label class="form-label">Course Name</label>
            <input value="<?php echo $row['course'] ?>" type="text" name="name" class="form-control" placeholder="Enter Course Name" required>
        </div>

        <div class="input-box mb-3">
            <label class="form-label">Hours</label>
            <input value="<?php echo $row['hours'] ?>" type="number" name="hours" class="form-control" placeholder="Enter Hours" required>
        </div>

        <div class="input-box mb-3">
            <label class="form-label">weeks</label>
            <input value="<?php echo $row['weeks'] ?>" type="number" name="weeks" class="form-control" placeholder="Enter Weeks" required>
        </div>

        <div class="input-box mb-3">
            <label class="form-label">certificates</label>
            <input value="<?php echo $row['certificate'] ?>" type="number" name="certi" class="form-control" placeholder="Enter Certifiates" required>
        </div>

        <div class="input-box mb-3">
            <label class="form-label d-block">Current Image</label>
            <?php if(!empty($row['image'])): ?>
                <img src="uploads/<?php echo $row['image']; ?>" alt="Current Image" class="img-thumbnail mb-2" style="width: 100px; height: 100px; object-fit: cover;">
            <?php else: ?>
                <p class="text-muted small">No image uploaded previously.</p>
            <?php endif; ?>
            
            <label for="imageUpload" class="form-label d-block">Upload New Image</label>
            <input class="form-control" type="file" name="image" id="imageUpload" accept="image/*">
        </div>

        <button type="submit" name="save" class="btn btn-primary">
            Update
        </button>
        <div class="view-btn mt-3">
            <a href="viewCourses.php" class="btn btn-secondary">Back to Records</a>
        </div>
    </form> 
</div>

<?php
if(isset($_POST['save'])){ 
    $category = $_POST['category']; 
    $name = $_POST['name']; 
    $hours = $_POST['hours']; 
    $weeks = $_POST['weeks']; 
    $certi = $_POST['certi']; 
    
    $new_image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    
    if(!empty($new_image)){
        $upload_dir = "uploads/";
        $target_file = $upload_dir . basename($new_image);
        
        if(move_uploaded_file($image_tmp, $target_file)){
            if(!empty($row['image']) && file_exists($upload_dir . $row['image'])){
                unlink($upload_dir . $row['image']);
            }
            $image_filename = $new_image;
        } else {
            $image_filename = $row['image']; 
            echo "<div class='container mt-3'><div class='alert alert-danger'>Failed to upload new image file.</div></div>";
        }
    } else {
        $image_filename = $row['image'];
    }
    
    $update = "UPDATE courses SET category='$category', course='$name', hours='$hours',weeks='$weeks',certificate='$certificates', image='$image_filename' WHERE id = '$id'";
    $data = mysqli_query($conn, $update);

    if($data){
        echo "<script>alert('Record updated successfully!'); window.location.href='view.php';</script>";
    } else {
        echo "<div class='container mt-3'><div class='alert alert-danger'>Error updating data: " . mysqli_error($conn) . "</div></div>";
    }
}
?>
</div>
</div>
</body>
</html>
