<?php
global $error;
$trialType = isset($_POST['trial_type']) ? $_POST['trial_type'] : (isset($_SESSION['trial_type']) ? $_SESSION['trial_type'] : 'xplorer');
$trialTitle = $trialType === 'xchange' ? 'Register - Data Xchange Trial' : 'Register - Data Xplorer Trial';
$_SESSION['trial_type'] = $trialType;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <base href="<?php echo base_url(); ?>" />
    <title>Datalynx Free Trial Registration</title>
    <link rel="stylesheet" href="public/css/contact.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
    <style>
        .swal2-title.custom-title {
            font-size: 18px;
        }
        .swal2-title small {
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="container">
        <span class="big-circle"></span>
        <img src="public/images/output-shape.png" class="square" alt="" />
        <div class="form" style="max-width: 900px;">
            <div class="contact-info">
                <a href="home">
                    <img src="public/images/logo.png" alt="" class="logo">
                </a>
                <p class="intro">
                    Welcome to your Datalynx DMS free trial
                </p>
                <p class="text">
                    Experience unparalleled performance and productivity from the technology the experts use.
                </p>
                <div class="info">
                    <div class="information">
                        <img src="public/images/output-location.png" class="icon" alt="" />
                        <p>Level 30, 100 Miller Street, North Sydney, NSW, 2060</p>
                    </div>
                    <div class="information">
                        <img src="public/images/output-email.png" class="icon" alt="" />
                        <p>sales@datalynx.com.au</p>
                    </div>
                    <div class="information">
                        <img src="public/images/output-email.png" class="icon" alt="" />
                        <p>support@datalynx.com.au</p>
                    </div>
                </div>

                <div class="social-media">
                    <p>Connect with us :</p>
                    <div class="social-icons">
                        <a href="https://www.facebook.com/profile.php?id=61558087606463" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://x.com/DatalynxAus" target="_blank">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.youtube.com/@DatalynxAustralia" target="_blank">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                        <a href="https://www.linkedin.com/company/datalynx/" target="_blank">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <span class="circle one"></span>
                <span class="circle two"></span>

                <form method="POST" autocomplete="off" novalidate>
                    <a href="trial" class="back-home">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </a>
                    <h3 class="title"><?php echo $trialTitle; ?></h3>
                    <div class="input-container">
                        <input type="text" name="fullname" class="input<?php echo !empty($error['name']) ? ' error' : ''; ?>" value="<?php echo set_value('fullname'); ?>" />
                        <label for="">Name</label>
                        <span>Name</span>
                        <p class="error"> <?php echo form_error('name'); ?></p>
                    </div>
                    <div class="input-container">
                        <input type="email" name="email" class="input<?php echo !empty($error['email']) ? ' error' : '' ?>" value="<?php echo set_value('email'); ?>" />
                        <label for="">Email</label>
                        <span>Email</span>
                        <p class="error"> <?php echo form_error('email'); ?></p>
                    </div>
                    <div class="input-container">
                        <input type="tel" name="phone" class="input" value="<?php echo set_value('phone'); ?>" />
                        <label for="">Phone</label>
                        <span>Phone</span>
                    </div>
                    <div class="input-container">
                        <input type="text" name="company" class="input" value="<?php echo set_value('company'); ?>" />
                        <label for="">Company</label>
                        <span>Company</span>
                    </div>
                    <div class="input-container">
                        <input type="text" name="role" class="input" value="<?php echo set_value('role'); ?>" />
                        <label for="">Role</label>
                        <span>Role</span>
                    </div>
                    <div class="captcha-container">
                        <div class="captcha-box<?php echo !empty($error['captcha']) ? ' error' : ''; ?>">
                            <div>
                                <input type="checkbox" name="captcha" id="not-robot">
                                <label for="not-robot" class="label-captcha">I'm not a robot</label>
                            </div>
                            <div class="captcha-image">
                                <img src="public/images/captcha.png" class="img-captcha" alt="captcha image">
                                <div class="refresh-captcha" onclick="refreshCaptcha()">reCAPTCHA</div>
                                <div class="footer-captcha">Privacy - Terms</div>
                            </div>
                        </div>
                    </div>
                    <p class="error" style="color:red;padding:5px 0 5px 10px;"> <?php echo form_error('captcha'); ?></p>
                    <input type="hidden" name="trialreg" value="<?php echo $trialType; ?>" />
                    <input type="hidden" name="trial_type" value="<?php echo $trialType; ?>" />

                    <div class="list-btn">
                        <input type="submit" name="btn-reg" value="Submit" class="btn" />
                        <a href="home" class="btn btn-back">Back home</a>
                    </div>
                </form>
                <?php
                if (empty($error['email']) && empty($error['name']) && isset($error["key_date"]) && !empty($error["key_date"])) {
                ?>
                    <div class="alert">
                        <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                        <?php echo $error["key_date"];  ?>
                    </div>
                <?php
                }
                ?>

            </div>
        </div>
    </div>

    <script src="public/js/app.js"></script>
    <script>
        <?php
        if (isset($_SESSION['status']) && $_SESSION['status'] != '') {
            $status_note = " (check the spam folder if necessary)";
        ?>
            Swal.fire({
                title: "<?php echo $_SESSION['status']; ?><small><?php echo $status_note; ?></small>",
                icon: "success",
                customClass: {
                    title: 'custom-title'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "trial";
                }
            });
        <?php
            unset($_SESSION['status']);
        }
        ?>
    </script>
</body>

</html>