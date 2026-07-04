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
                <h2>Contact Message</h2>

                <div class="mt-3">
                    <!-- <a href="services.php" class="btn btn-primary">Add New Record</a> -->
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
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Message</th>
                                    <th>Actions</th> 
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM contact";
                                $data = mysqli_query($conn, $query);

                                while($row = mysqli_fetch_array($data)){
                                ?>
                                <tr>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td><?php echo $row['message']; ?></td>
                                    <td>
                                        <a href="respond.php?id=<?php echo $row['id'];?>" class="btn btn-sm btn-primary">Reply</a>
                                        <a href="delete.php?id=<?php echo $row['id'];?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this message?');">Delete</a>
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
    </div>
</div>
</body>
</html>
