<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Check if admin is logged in
if(strlen($_SESSION['alogin'])==0)
{
    header('location:index.php');
    exit;
}

// Handle approve/decline actions
if(isset($_REQUEST['action']) && isset($_REQUEST['studentid']))
{
    $studentid = $_REQUEST['studentid'];
    $action = $_REQUEST['action'];
    $approvalStatus = ($action == 'approve') ? 'Approved' : 'Declined';
    
    // Update approval status
    $sql = "UPDATE tblstudents SET ApprovalStatus = :approvalStatus WHERE StudentId = :studentid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':approvalStatus',$approvalStatus,PDO::PARAM_STR);
    $query->bindParam(':studentid',$studentid,PDO::PARAM_STR);
    $query->execute();

    echo '<script>alert("Student '.ucfirst($action).'ed successfully.");</script>';
    echo '<script>window.location.href = "admin_pending_approvals.php"</script>';
    exit;
}

// Get all pending approvals
$sql = "SELECT * FROM tblstudents WHERE ApprovalStatus = 'Pending' ORDER BY id DESC";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Pending Student Approvals | Admin</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <style>
        .header-line {
            font-weight:900;
            padding-bottom:25px;
            border-bottom:1px solid #eeeeee;
            text-transform:uppercase;
            color: #1e0460ff;
        }
        .navbar-inverse {
            background-color: #3907ffff;
            border-color: transparent;
        }
        #menu-top a {
            color: #110551ff;
        }
    </style>
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>
    <?php include('includes/header.php');?>
    <div class="content-wrapper">
        <div class="container">
            <div class="row pad-botm">
                <div class="col-md-12">
                    <h4 class="header-line">Pending Student Approvals</h4>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            List of Students Awaiting Approval
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Student ID</th>
                                            <th>Full Name</th>
                                            <th>Email</th>
                                            <th>Mobile Number</th>
                                            <th>Registered Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if($query->rowCount() > 0) { 
                                            foreach($results as $result) { ?>
                                        <tr>
                                            <td><?php echo htmlentities($result->StudentId);?></td>
                                            <td><?php echo htmlentities($result->FullName);?></td>
                                            <td><?php echo htmlentities($result->EmailId);?></td>
                                            <td><?php echo htmlentities($result->MobileNumber);?></td>
                                            <td><?php echo htmlentities($result->RegDate);?></td>
                                            <td>
                                                <a href="admin_pending_approvals.php?action=approve&studentid=<?php echo urlencode($result->StudentId);?>" class="btn btn-success btn-sm" onclick="return confirm('Approve this student?');">Approve</a>
                                                <a href="admin_pending_approvals.php?action=decline&studentid=<?php echo urlencode($result->StudentId);?>" class="btn btn-danger btn-sm" onclick="return confirm('Decline this student?');">Decline</a>
                                            </td>
                                        </tr>
                                        <?php } 
                                        } else { ?>
                                        <tr>
                                            <td colspan="6" class="text-center"><strong>No pending approvals</strong></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include('includes/footer.php');?>
    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.js"></script>
</body>
</html>