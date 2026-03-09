<?php
global $error;
$dmaas_rq_cloud_platform = isset($_POST['button-dmaas']) ? $_POST['button-dmaas'] : (isset($_SESSION['button-dmaas']) ? $_SESSION['button-dmaas'] : '');
$_SESSION['button-dmaas'] = $dmaas_rq_cloud_platform;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <base href="<?php echo base_url(); ?>" />
    <title>Datalynx DMaaS - Data Management as a Service</title>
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
                    Datalynx Data Management Products and Solutions as a Service
                <p class="text">
                    Available via cost-effective subscription, on major cloud platforms and in your on-premises environment.<BR><BR> Use the tools the experts use.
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
                    <a href="<?php echo $_SESSION['previous_page']; ?>" class="back-home">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </a>
                    <h3 class="title" style="text-align: center;">Datalynx DMaaS</h3>
                    <h4 class="sub-title">Request a Quote</h4>
                    <div class="input-container">
                        <input type="text" name="fullname" class="input<?php echo !empty($error['name']) ? ' error' : ''; ?>" value="<?php echo set_value('fullname'); ?>" />
                        <label for="">Name</label>
                        <span>Name</span>
                        <p class="error"> <?php echo form_error('name'); ?></p>
                    </div>
                    <div class="input-container">
                        <input type="email" name="email" class="input<?php echo !empty($error['email']) ? ' error' : ''; ?>" value="<?php echo set_value('email'); ?>" />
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
                        <input type="text" name="company" class="input<?php echo !empty($error['company']) ? ' error' : ''; ?>" value="<?php echo set_value('company'); ?>" />
                        <label for="">Company</label>
                        <span>Company</span>
                        <p class="error"> <?php echo form_error('company'); ?></p>
                    </div>
                    <div class="input-container">
                        <input type="text" name="role" class="input" value="<?php echo set_value('role'); ?>" />
                        <label for="">Role</label>
                        <span>Role</span>
                    </div>
                    <div class="input-select">
                        <label class="title-select">Solution to be quoted (choose one only):</label>
                        <div class="options">
                            <label>
                                <input type="radio" name="solution" value="data-xplorer"<?php echo (isset($_POST["solution"]) && !empty($_POST["solution"]) && $_POST["solution"] == "data-xplorer") ? " checked" : ""; ?>>
                                Data Xplorer
                            </label>
                            <label>
                                <input type="radio" name="solution" value="dms"<?php echo (isset($_POST["solution"]) && !empty($_POST["solution"]) && $_POST["solution"] == "dms") ? " checked" : ""; ?>>
                                DMS (Xplorer and Xchange)
                            </label>
                            <label>
                                <input type="radio" name="solution" value="unsure"<?php echo (isset($_POST["solution"]) && !empty($_POST["solution"]) && $_POST["solution"] == "unsure") ? " checked" : ""; ?>>
                                Unsure – please contact me
                            </label>
                        </div>
                        <p class="error"> <?php echo form_error('solution'); ?></p>
                    </div>
                    <div class="input-select">
                        <label class="title-select">Cloud Platform (choose one or more):</label>
                        <div class="options">
                            <label>
                                <input type="checkbox" name="cloud-platform[]" value="aws"<?php echo (!isset($_POST["cloud-platform"]) && !empty($_POST["button-dmaas"]) && $_POST["button-dmaas"] == "aws") ? "checked" : ((isset($_POST["cloud-platform"]) && in_array("aws", $_POST["cloud-platform"])) ? " checked" : ""); ?>>
                                AWS
                            </label>
                            <label>
                                <input type="checkbox" name="cloud-platform[]" value="azure"<?php echo (!isset($_POST["cloud-platform"]) && !empty($_POST["button-dmaas"]) && $_POST["button-dmaas"] == "azure") ? "checked" : ((isset($_POST["cloud-platform"]) && in_array("azure", $_POST["cloud-platform"])) ? " checked" : ""); ?>>
                                Azure
                            </label>
                            <label>
                                <input type="checkbox" name="cloud-platform[]" value="google"<?php echo (!isset($_POST["cloud-platform"]) && !empty($_POST["button-dmaas"]) && $_POST["button-dmaas"] == "google") ? "checked" : ((isset($_POST["cloud-platform"]) && in_array("google", $_POST["cloud-platform"])) ? " checked" : ""); ?>>

                                Google
                            </label>
                            <label>
                                <input type="checkbox" name="cloud-platform[]" value="oracle"<?php echo (!isset($_POST["cloud-platform"]) && !empty($_POST["button-dmaas"]) && $_POST["button-dmaas"] == "oracle") ? "checked" : ((isset($_POST["cloud-platform"]) && in_array("oracle", $_POST["cloud-platform"])) ? " checked" : ""); ?>>
                                Oracle
                            </label>
                            <label>
                                <input type="checkbox" name="cloud-platform[]" value="on-premises"<?php echo (isset($_POST["cloud-platform"]) && in_array("on-premises", $_POST["cloud-platform"])) ? " checked" : ""; ?>>
                                Our environment (on premises)
                            </label>
                        </div>
                        <p class="error"> <?php echo form_error('cloud-platform'); ?></p>
                    </div>
                    <div class="input-select">
                        <label class="title-select">Term (number of whole months only):</label>
                        <input type="number" id="term" name="term" min="1" value="<?php echo set_value('term'); ?>">
                        <p class="error"> <?php echo form_error('term'); ?></p>
                    </div>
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
                        <p class="error" style="color:red;"><?php echo form_error('captcha'); ?></p>
                    </div>
                    <input type="hidden" name="button-dmaas" value="<?php echo $dmaas_rq_cloud_platform; ?>" />
                    <div class="list-btn">
                        <input type="submit" name="send-request" value="Send" class="btn" />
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