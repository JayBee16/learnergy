<?php include('allhead.php'); ?>
<style>
    body, html {
        height: 100%;
        margin: 0;
        display: flex;
        flex-direction: column;
    }
    .login-container {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #f5f7fa; /* background matches student login */
        position: relative;
    }
    
    .login-box {
        background: #fff;
        padding: 30px 25px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        min-width: 320px;
        max-width: 400px;
    }
    .login-box h3 {
        text-align: center;
        margin-bottom: 25px;
        font-weight: 600;
    }
    .btn-login, .btn-reset {
        width: 48%;
        border-radius: 0;
    }
</style>

<div class="login-container">
    <div class="login-box">
        <fieldset>
            <!-- Faculty login page -->
            <legend>
                <h3><span class="glyphicon glyphicon-lock"></span>&nbsp; Faculty Login</h3>
            </legend>
            <form name="facultylogin" action="loginlinkfaculty" method="POST">
                <div class="form-group">
                    <label>Faculty ID:</label>
                    <input type="text" class="form-control" name="fid" required data-validation-required-message="Please enter your Faculty Id.">
                </div>
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" class="form-control" name="pass" required data-validation-required-message="Please enter your password.">
                </div>
                <div class="text-center">
                    <button type="submit" name="login" class="btn btn-success btn-login">Login</button>
                    <button type="reset" class="btn btn-danger btn-reset">Reset</button>
                </div>
            </form>
        </fieldset>
    </div>
</div>

<?php include('allfoot.php'); ?>
