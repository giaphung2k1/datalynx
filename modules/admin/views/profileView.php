<?php
get_header("admin");
global $error;
$page_title = "Admin Profile";
?>

<head>
    <title><?php echo $page_title; ?></title>
</head>

    <main>
        <div class="head-title">
            <div class="left">
                <h1>Profile</h1>
            </div>
        </div>
        <div class="account">
            <div class="account-info">
                <?php
                if (isset($_SESSION["success"]) && !empty($_SESSION["success"])) {
                ?>
                    <div class="alert" id="success-alert">
                        <strong>Success!</strong> <?php echo $_SESSION["success"]; ?>
                    </div>
                    <script>
                        setTimeout(function() {
                            var alertElement = document.getElementById('success-alert');
                            if (alertElement) {
                                alertElement.style.display = 'none';
                            }
                        }, 5000);
                    </script>
                <?php
                    unset($_SESSION["success"]);
                }
                ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" value="Admin" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" name="new_password" id="new_password" class="form-control">
                        <p class="error"> <?php echo form_error('new_password'); ?></p>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control">
                        <p class="error"> <?php echo form_error('confirm_password'); ?></p>
                    </div>
                    <div class="button-container">
                        <button type="submit" class="change_pass" name="change_pass">Change Password</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</section>
<?php
get_footer("admin");
?>