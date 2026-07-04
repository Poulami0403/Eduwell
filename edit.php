<?php
include 'connection.php';
$id = $_GET['id'];
$query = "SELECT * FROM services WHERE id = '$id'";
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
            <label class="form-label">Name</label>
            <input value="<?php echo $row['name'] ?>" type="text" name="name" class="form-control" placeholder="Enter Name" required>
        </div>

        <div class="input-box mb-3">
            <label class="form-label">Title</label>
            <input value="<?php echo $row['title'] ?>" type="text" name="title" class="form-control" placeholder="Enter Title" required>
        </div>

        <div class="input-box mb-3">
            <label class="form-label">Description</label>
            <input value="<?php echo $row['description'] ?>" type="text" name="desc" class="form-control" placeholder="Enter Title" required>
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
            <a href="view.php" class="btn btn-secondary">Back to Records</a>
        </div>
    </form> 
</div>

<?php
if(isset($_POST['save'])){ 
    $name = $_POST['name']; 
    $title = $_POST['title']; 
    $desc = $_POST['desc']; 
    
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
    
    $update = "UPDATE services SET name='$name', title='$title', description='$desc', image='$image_filename' WHERE id = '$id'";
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
