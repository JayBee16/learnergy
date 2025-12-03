<?php
session_start();

if ($_SESSION["umail"] == "" || $_SESSION["umail"] == NULL) {
    header('Location:AdminLogin.php');
}

$userid = $_SESSION["umail"];
?>
<?php include('adminhead.php'); ?>

<div class="container">
    <div class="row">
        <div class="col-md-3"></div>

        <div class="col-md-6">
            <h3 class="page-header">Welcome <a href="welcomeadmin">Admin</a></h3>
            <?php
            include("database.php");
            $new2 = isset($_GET['fid']) ? intval($_GET['fid']) : 0;

            $sql = "SELECT * FROM facutlytable WHERE FID = $new2";
            $result = mysqli_query($connect, $sql);

            if ($row = mysqli_fetch_array($result)) {
            ?>
                <form action="" method="POST" name="update">
                    <div class="form-group">
                        Faculty ID: <?php echo htmlspecialchars($row['FID']); ?>
                    </div>
                    <div class="form-group">
                        Full Name:
                        <input type="text" name="fname" class="form-control" value="<?php echo htmlspecialchars($row['FName']); ?>">
                    </div>
                    <div class="form-group">
                        Email:
                        <input type="text" name="email" class="form-control" value="<?php echo htmlspecialchars($row['Email']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        Address:
                        <input type="text" name="addrs" class="form-control" value="<?php echo htmlspecialchars($row['Addrs']); ?>">
                    </div>
                    <div class="form-group">
                        Gender:
                        <select name="gender" class="form-control" required>
                            <option value="Male"   <?php if ($row['Gender'] == 'Male') echo 'selected'; ?>>Male</option>
                            <option value="Female" <?php if ($row['Gender'] == 'Female') echo 'selected'; ?>>Female</option>
                        </select>
                    </div>
                    <div class="form-group">
                        Phone Number:
                        <input type="tel" name="phno" class="form-control"
                               value="<?php echo htmlspecialchars($row['PhNo']); ?>"
                               inputmode="numeric" maxlength="11" minlength="11"
                               pattern="\d{11}" required
                               oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11);">
                        <small class="text-muted">11 digits (e.g., 09XXXXXXXXX)</small>
                    </div>
                    <div class="form-group">
                        Joining Date:
                        <input type="date" name="jdate" class="form-control" value="<?php echo htmlspecialchars($row['JDate']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        City:
                        <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($row['City']); ?>">
                    </div>
                    
                    <div class="form-group">
                        Emergency Contact Name:
                        <input type="text" name="faname" class="form-control" value="<?php echo htmlspecialchars($row['FaName']); ?>">
                    </div>
                    <div class="form-group">
                        Emergency Contact Number:
                        <input type="tel" name="emergency" class="form-control"
                               value="<?php echo htmlspecialchars($row['EmergencyContact']); ?>"
                               inputmode="numeric" maxlength="11" minlength="11"
                               pattern="\d{11}" required
                               oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11);">
                        <small class="text-muted">11 digits (e.g., 09XXXXXXXXX)</small>
                    </div>
                    <div class="form-group">
                        Password:
                        <input type="text" name="pass" class="form-control" value="<?php echo htmlspecialchars($row['Pass']); ?>" maxlength="10">
                    </div>
                    <br>
                    <div class="form-group">
                        <input type="submit" value="Make Changes" name="update" class="btn btn-success" style="border-radius:0%">
                    </div>
                </form>
            <?php
            } else {
                echo "<div class='alert alert-warning'>Faculty not found.</div>";
            }
            ?>

            <?php
            if (isset($_POST['update'])) {
                $tempfname     = $_POST['fname'];
                $tempfaname    = $_POST['faname'];
                $tempaddrs     = $_POST['addrs'];
                $tempgender    = $_POST['gender'];
                $tempphno      = $_POST['phno'];
                $tempcity      = $_POST['city'];
                $temppass      = $_POST['pass'];
                $tempemergency = $_POST['emergency'];

                // Server-side validation: both numbers must be exactly 11 digits
                $valid_ph   = preg_match('/^\d{11}$/', $tempphno);
                $valid_emgc = preg_match('/^\d{11}$/', $tempemergency);

                if (!$valid_ph || !$valid_emgc) {
                    echo "<br><div class='alert alert-danger fade in'>
                            <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                            <strong>Invalid contact numbers.</strong> Phone Number and Emergency Contact must be exactly 11 digits.
                          </div>";
                } else {
                    // Quote phone numbers to preserve leading zeros
                    $updateSql = "UPDATE facutlytable 
                                  SET FName = '$tempfname',
                                      FaName = '$tempfaname',
                                      Addrs = '$tempaddrs',
                                      Gender = '$tempgender',
                                      City = '$tempcity',
                                      Pass = '$temppass',
                                      PhNo = '$tempphno',
                                      EmergencyContact = '$tempemergency'
                                  WHERE FID = $new2";

                    if (mysqli_query($connect, $updateSql)) {
                        echo "<br><div class='alert alert-success fade in'>
                                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                                <strong>Success!</strong> Faculty details have been updated.
                              </div>";
                    } else {
                        echo "<br><div class='alert alert-danger'>
                                <strong>Error!</strong> Could not update faculty details. Error: " . mysqli_error($connect) . "
                              </div>";
                    }
                }

                mysqli_close($connect);
            }
            ?>
        </div>

        <div class="col-md-3"></div>
    </div>
</div>
<?php include('allfoot.php'); ?>
