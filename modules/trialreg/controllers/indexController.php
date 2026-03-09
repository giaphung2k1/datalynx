<?php

function construct()
{
    load('lib', 'validation');
    load('lib', 'email');
    load_model('index');
}

function indexAction()
{
    global $error, $fullname, $email, $phone, $company, $role, $trialreg, $data;

    if (isset($_POST['btn-reg'])) {
        if (isset($_POST['fullname'])) {
            if (empty($_POST['fullname'])) {
                $error['name'] = "Name is required";
            } else {
                $fullname = check_input($_POST['fullname']);
                if (!is_name($fullname)) {
                    $error['name'] = "Your name must start with an uppercase letter and contain only uppercase, lowercase letters, and spaces!";
                } else {
                    $fullname = $fullname;
                }
            }
        }
        if (isset($_POST['email'])) {
            if (empty($_POST["email"])) {
                $error['email'] = "Email is required";
            } else {
                $email = check_input($_POST['email']);
                if (!is_email($email)) {
                    $error['email'] = "Invalid email format";
                } else {
                    $email = $email;
                }
            }
        }
        if (!isset($_POST['captcha'])) {
            $error['captcha'] = "Please confirm you are not a robot";
        }
        $phone = check_input($_POST['phone']);
        $company = check_input($_POST["company"]);
        $role = check_input($_POST["role"]);

        $trialreg = check_input($_POST["trialreg"]);
        $current_date = date('Y/m/d');
        $table = ($trialreg === 'xplorer') ? 'xplorerkey' : 'xchangekey';
        $reg_type = ($trialreg === 'xplorer') ? 'Data Xplorer' : 'Data Xchange';
        $name_install = ($trialreg === 'xplorer') ? 'Xplorer' : 'Xchange';
        $link_install = ($trialreg === 'xplorer') ? 'https://www.youtube.com/watch?v=7kuNFGtDUO8' : 'https://www.youtube.com/watch?v=9vmptbFNCA4';
        $link_download = ($trialreg === 'xplorer') ? base_url().'DMS-Data-Xplorer/DataXplorer_Install.zip' 
        : base_url().'DMS-Data-Xchange/DataXchange_Install.zip';
        $query = "SELECT * FROM $table WHERE date = '$current_date'";
        $key_data = db_fetch_row($query);
        if (empty($key_data)) {
            $error["key_date"] = "<strong>Sorry!</strong> We don't have a registration code for today. Please contact <a style='color: #1a73e8;text-decoration: underline;' target='_blank' href='mailto:support@datalynx.com.au'>support@datalynx.com.au</a>";
        }
        else{
            $key = $key_data["key_reg"];
        }
        if (empty($error)) {
            $data = [
                'name' => $fullname,
                'email' => $email,
                'phone' => $phone,
                'company' => $company,
                'role' => $role,
                'product' => $trialreg
            ];
            db_insert('trialreg', $data);

            #Send mail to support@datalynx.com.au
            $content_sale = '
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8" />
                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                <title>Email Register</title>
                <style>
                .container {
                    max-width: 800px;
                    margin: 0 auto;
                }
                .container .title {
                    text-align: center;
                    padding: 10px 5px;
                    border-radius: 5px;
                    background-color: rgb(255, 0, 0);
                    color: white;
                }
                p {
                    font-size: 20px;
                    margin: 0;
                    padding: 10px 0;
                    font-weight: bold;
                    color: rgb(83, 82, 82);
                }
                p > span {
                    font-size: 18px;
                    color: rgb(218, 7, 7);
                }
                .message {
                    padding: 10px 20px;
                    border: 1px solid #333;
                    border-radius: 10px;
                    min-height: 100px;
                }
                p.content-message {
                    font-size: 18px;
                    color: #000;
                }
                .signature {
                    font-size: 24px;
                    font-weight: bold;
                    color: #000;
                    font-family: "Brush Script MT", cursive;
                }
                </style>
            </head>
            <body>
                <div class="container">
                <h1 class="title">Customer information registered for ' . $reg_type . '</h1>
                <h2>Customer Info</h2>
                <p>Customer Name: <span>' . $fullname . '</span></p>
                <p>Email: <span>' . $email . '</span></p>
                <p>Phone: <span>' . $phone . '</span></p>
                <p>Company: <span>' . $company . '</span></p>
                <p>Role: <span>' . $role . '</span></p>
                <p>Good day!</p>
                <p class="signature">Datalynx</p>
                </div>
            </body>
            </html>
            ';
            send_mail_trialreg('support@datalynx.com.au', '', "Customer register", $content_sale);
            // support@datalynx.com.au
            #Send mail to customer
            $content = '
                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Email Content</title>
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
                </head>
                <body>
                    <table cellpadding="0" cellspacing="0" border="0" align="center" width="100%">
                        <tbody>
                            <tr>
                                <td>
                                    <table width="700" cellpadding="0" cellspacing="0" border="0" align="center" style="font-size: 16px;">
                                        <tbody>
                                            <tr>
                                                <td align="center">
                                                    <img src="https://www.datalynx.com.au/public/images/logo.png" alt="Logo Datalynx" width="140" height="auto" style="width: 45%; height: auto;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <table cellpadding="0" cellspacing="0" border="0" align="center">
                                                        <tbody style="border-bottom:1px solid #757980;text-align:left">
                                                            <tr>
                                                                <td>
                                                                    <h1 style="font-size: 24px;color: #333; text-align: center;">Thank you for signing up for the '.$reg_type.' trial</h1>
                                                                    <p style="font-size: 16px;color: #555;">Hi '.$fullname.',</p>
                                                                    <p style="font-size: 16px;color: #555;">We have received your registration request. Here is the information you will need to install and use the software:</p>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td width="100%" height="1" bgcolor="#b3bbc6" style="font-size:1px;line-height:1px">&nbsp;</td>
                                                            </tr>
                                                        </tbody>
                                                        <tbody style="border-bottom:1px solid #e8eaed;text-align:left">
                                                            <tr>
                                                                <td width="100%" height="10" style="font-size:1px;line-height:1px">&nbsp;</td>
                                                            </tr>
                                                            <tr style="padding: 10px 0; display: block;">
                                                                <td>
                                                                    <table style="display: inline-block;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td width="22" style="width: 22px; padding-right: 10px;">
                                                                                    <img src="https://www.datalynx.com.au/public/images/yt.png" width="22" height="auto" style="width: 22px; height: auto; display: block;" alt="">
                                                                                </td>
                                                                                <td>
                                                                                    <a style="color: #1a73e8;text-decoration: underline;" target="_blank" href="https://www.youtube.com/watch?v=JYoUSzsCsdI">Introduction video</a>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            <tr style="padding: 10px 0; display: block;">
                                                                <td>
                                                                    <table style="display: inline-block;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td width="22" style="width: 22px; padding-right: 10px;">
                                                                                    <img src="https://www.datalynx.com.au/public/images/yt.png" width="22" height="auto" style="width: 22px; height: auto; display: block;" alt="">
                                                                                </td>
                                                                                <td>
                                                                                    <span>How to Install: &nbsp;</span>
                                                                                </td>
                                                                                <td>
                                                                                    <a style="color: #1a73e8;text-decoration: underline;" target="_blank" href="'.$link_install.'">'.$reg_type.'</a>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            <tr style="padding: 10px 0; display: block;">
                                                                <td>
                                                                    <table style="display: inline-block;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td width="22" style="width: 22px; padding-right: 10px;">
                                                                                    <img src="https://www.datalynx.com.au/public/images/yt.png" width="22" height="auto" style="width: 22px; height: auto; display: block;" alt="">
                                                                                </td>
                                                                                <td>
                                                                                    <span>' . $reg_type . ' download: &nbsp;</span>
                                                                                </td>
                                                                                <td>
                                                                                    <a style="color: #1a73e8;text-decoration: underline;" href="'.$link_download.'" download>Download here</a>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            <tr style="padding: 10px 0; display: block;">
                                                                <td>
                                                                    <table style="display: inline-block;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td width="22" style="width: 22px; padding-right: 10px;">
                                                                                    <img src="https://www.datalynx.com.au/public/images/yt.png" width="22" height="auto" style="width: 22px; height: auto; display: block;" alt="">
                                                                                </td>
                                                                                <td width="145">
                                                                                    <span>Your product key:</span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <table style="display: inline-block;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>
                                                                                    <span class="key" style="font-weight: bold";>'.$key.'</span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            <tr style="padding: 10px 0; display: block;">
                                                                <td>
                                                                    <table style="display: inline-block;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td width="22" style="width: 22px; padding-right: 10px;">
                                                                                   <img src="https://www.datalynx.com.au/public/images/yt.png" width="22" height="auto" style="width: 22px; height: auto; display: block;" alt="">
                                                                                </td>
                                                                                <td>
                                                                                    <a style="color: #1a73e8;text-decoration: underline;" target="_blank" href="https://www.youtube.com/@DatalynxAustralia">Instructional videos</a>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            <tr style="padding: 10px 0; display: block;">
                                                                <td>
                                                                    <table style="display: inline-block;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td width="22" style="width: 22px; padding-right: 10px;">
                                                                                    <img src="https://www.datalynx.com.au/public/images/yt.png" width="22" height="auto" style="width: 22px; height: auto; display: block;" alt="">
                                                                                </td>
                                                                                <td>
                                                                                    <span style="padding-top: 5px;">Datalynx on &nbsp;</span>
                                                                                </td>
                                                                                <td>
                                                                                    <a style="color: #1a73e8;text-decoration: underline;padding-top: 5px;" target="_blank" href="https://www.linkedin.com/company/Datalynx">LinkedIn</a>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td width="100%" height="10" style="font-size:1px;line-height:1px">&nbsp;</td>
                                                            </tr>
                                                            <tr>
                                                                <td width="100%" height="1" bgcolor="#b3bbc6" style="font-size:1px;line-height:1px">&nbsp;</td>
                                                            </tr>
                                                        </tbody>
                                                        <tbody style="border-bottom:1px solid #e8eaed;text-align:left">
                                                            <tr>
                                                                <td width="100%" height="10" style="font-size:1px;line-height:1px">&nbsp;</td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    If you have followed the instructions and are experiencing any issues with the installation, contact us at: <a style="color: #1a73e8;text-decoration: underline;" target="_blank" href="mailto:support@datalynx.com.au">support@datalynx.com.au</a>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    For sales enquiries, please contact: <a style="color: #1a73e8;text-decoration: underline;" target="_blank" href="mailto:sales@datalynx.com.au">sales@datalynx.com.au</a>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td width="100%" height="10" style="font-size:1px;line-height:1px">&nbsp;</td>
                                                            </tr>
                                                            <tr>
                                                                <td width="100%" height="1" bgcolor="#b3bbc6" style="font-size:1px;line-height:1px">&nbsp;</td>
                                                            </tr>
                                                        </tbody>
                                                        <tbody style="border-bottom:1px solid #e8eaed;text-align:left">
                                                            <tr>
                                                                <td width="100%" height="10" style="font-size:1px;line-height:1px">&nbsp;</td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Best Regards
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <p style="font-size: 22px;margin: 0;padding: 10px 0;font-weight: bold;font-family: '."Brush Script MT".', cursive;">Datalynx Team</p>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <a style="color: #1a73e8;text-decoration: underline;" target="_blank" href="https://www.datalynx.com.au">www.datalynx.com.au</a>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </body>
                </html>
            ';
            send_mail_trialreg($email, '', "Welcome to your Datalynx ".$reg_type." Trial", $content);

            $fullname = '';
            $email = '';
            $phone = '';
            $company = '';
            $role = '';

            $_SESSION['status'] = "You will receive an email with instructions shortly";
        }
    }
    load_view('index');
}

function check_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
