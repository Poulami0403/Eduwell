<?php
include 'connection.php';
session_start();
// if(!isset($_SESSION['user'])){ 
//     header('location:login.php'); 
// }
?>

<!DOCTYPE html>
<html lang="en">

<?php include 'head.php'; ?>

<body id="page-top">

<div id="wrapper">

    <?php include 'sidebar.php'; ?>

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <div id="content">


        <?php include 'topbar.php'?>

        <div class="container mt-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Registered Courses</h2>

                <div class="mt-3">
                    <a href="courses.php" class="btn btn-primary">Add New Courses</a>
                    <!-- <a href="logout.php" class="btn btn-danger">LOG OUT</a> -->
                </div>

                
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <div class="row align-items-center mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="mb-0 d-flex align-items-center">
                                    Show

                                    <select name="dataTable_length"
                                        aria-controls="dataTable"
                                        class="custom-select custom-select-sm form-control form-control-sm mx-2"
                                        style="width:80px;">

                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>

                                    </select>
                                    entries
                                </label>
                            </div>
                            <div class="col-md-6 d-flex justify-content-md-end mt-3 mt-md-0">
                                <label class="mb-0 d-flex align-items-center">
                                    Search:

                                    <input type="search"
                                        class="form-control form-control-sm ml-2"
                                        placeholder=""
                                        aria-controls="dataTable">
                                </label>
                            </div>

                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Course Image</th> 
                                        <th>Course Category</th>
                                        <th>Course Name</th>
                                        <th>Hours</th>
                                        <th>Weeks</th>
                                        <th>Certificates</th>
                                        <th>Actions</th> 
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM courses";
                                    $data = mysqli_query($conn, $query);

                                    while($row = mysqli_fetch_array($data)){
                                    ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td>
                                            <?php if(!empty($row['image'])): ?>
                                                <img src="uploads/<?php echo $row['image']; ?>" alt="User Image" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                            <?php else: ?>
                                                <span class="text-muted">No Image</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $row['category']; ?></td>
                                        <td><?php echo $row['course']; ?></td>
                                        <td><?php echo $row['hours']; ?></td>
                                        <td><?php echo $row['weeks']; ?></td>
                                        <td><?php echo $row['certificate']; ?></td>
                                        <td>
                                            <a href="editCourse.php?id=<?php echo $row['id'];?>" class="btn btn-sm btn-warning me-1">Edit</a>
                                            <a href="delete.php?id=<?php echo $row['id'];?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                                        </td>
                                    </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                </table>
                </div>
            </div>
            
        </div>
    </div>
</div>
</body>
</html>
