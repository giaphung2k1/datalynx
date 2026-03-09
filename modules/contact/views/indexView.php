<?php
global $error;
function openContactForm($stringvar)
{
    echo '<div class="input-container">';
    echo '<input type="text" name="subject" class="input" value="' . htmlspecialchars($stringvar) . '" />';
    echo '<label for="subject">Subject:</label><br>';
    echo '<span>Subject</span>';
    echo '</div>';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <base href="<?php echo base_url(); ?>" />
    <title>Contact Form</title>
    <link rel="stylesheet" href="public/css/contact.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="container">
        <span class="big-circle"></span>
        <img src="public/images/output-shape.png" class="square" alt="" />
        <div class="form">
            <div class="contact-info">
                <a href="home">
                    <img src="public/images/logo.png" alt="" class="logo">
                </a>
                <p class="text">
                    Thank you for contacting Datalynx.
                </p>
                <p class="text">
                    We welcome any questions you may have and the opportunity to discuss how Datalynx solutions can benefit your business.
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
                    <a href="javascript:history.go(-1)" class="back-home">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </a>
                    <h3 class="title">Contact us</h3>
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
                    <?php
                    if (isset($_POST['button'])) {
                        $stringvar = $_POST['button'];
                        openContactForm($stringvar);
                    } else {
                    ?>
                        <div class="input-container">
                            <input type="text" name="subject" class="input" value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>" />
                            <label for="">Subject</label>
                            <span>Subject</span>
                        </div>
                    <?php
                    }
                    ?>

                    <div class="input-container textarea">
                        <textarea name="message" class="input"><?php echo set_value('message'); ?></textarea>
                        <label for="">Message</label>
                        <span>Message</span>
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
                    
                    <div class="list-btn">
                        <input type="submit" name="send-mail" value="Send" class="btn" />
                        <a href="home" class="btn btn-back">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="public/js/app.js"></script>
    <script>
        <?php
        if (isset($_SESSION['status']) && $_SESSION['status'] != '') {
        ?>
            Swal.fire({
                title: "<?php echo $_SESSION['status']; ?>",
                icon: "success",
            }).then((result) => {
                if (result.isConfirmed) {
                    // window.history.go(-2);
                    window.location.href = "<?php echo $_SESSION['previous_page']; ?>";
                }
            });
        <?php
            unset($_SESSION['status']);
            unset($_SESSION['previous_page']);
        }
        ?>
    </script>
</body>

</html>