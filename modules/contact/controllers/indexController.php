<?php

function construct()
{
    load('lib', 'validation');
    load('lib', 'email');
    load_model('index');
}

function indexAction()
{
    global $error, $fullname, $email, $phone, $company, $role, $subject, $message, $data;

    if (isset($_POST['send-mail'])) {
        if (isset($_POST['fullname'])) {
            if (empty($_POST['fullname'])) {
                $error['name'] = "Name is required";
            } else {
                $fullname = check_input($_POST['fullname']);
                if (!is_name($fullname)) {
                    $error['name'] = "Please ensure your name starts with an uppercase letter and contains only uppercase, lowercase letters and spaces";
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
        $subject = check_input($_POST["subject"]);
        $message = check_input($_POST["message"]);
        if (empty($error)) {
            $data = [
                'name' => $fullname,
                'email' => $email,
                'phone' => $phone,
                'company' => $company,
                'role' => $role,
                'subject' => $subject,
                'message' => $message
            ];
            db_insert('info_contact', $data);

            #Send mail to sales@datalynx.com.au
            $content_sale = '
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8" />
                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                <title>Email Contact</title>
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
                <h1 class="title">Customer contact</h1>
                <h2>Contact Info</h2>
                <p>Customer Name: <span>' . $fullname . '</span></p>
                <p>Email: <span>' . $email . '</span></p>
                <p>Phone: <span>' . $phone . '</span></p>
                <p>Company: <span>' . $company . '</span></p>
                <p>Role: <span>' . $role . '</span></p>
                <p>Subject: <span>' . $subject . '</span></p>
                <h2>Message</h2>
                <div class="message">
                    <p class="content-message">
                    ' . $message . '
                    </p>
                </div>
                <p>Good day!</p>
                <p class="signature">Datalynx</p>
                </div>
            </body>
            </html>
            ';
            send_mail_contact('sales@datalynx.com.au', '', "Customer contact", $content_sale);
            // sales@datalynx.com.au
            #Send mail to customer
            $content = '
                <!DOCTYPE html>
                <html lang="en">

                <head>
                <meta charset="UTF-8" />
                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                <title>Email Content</title>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
                    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
                    crossorigin="anonymous" referrerpolicy="no-referrer" />
                </head>

                <body>
                <table cellpadding="0" cellspacing="0" border="0" align="center" width="100%">
                    <tbody>
                    <tr>
                        <td>
                        <table width="700" cellpadding="0" cellspacing="0" border="0" align="center" style="font-size: 16px">
                            <tbody>
                            <tr>
                                <td align="center">
                                <h1>Thank you for contacting Datalynx</h1>
                                </td>
                            </tr>
                            <tr style="padding: 10px 0; display: block">
                                <td>
                                <p style="font-size: 20px;margin: 0;">Hi ' . $fullname . ',</p>
                                </td>
                            </tr>
                            <tr style="padding: 10px 0; display: block">
                            </tr>
                            <tr style="padding: 10px 0; display: block">
                                <td>
                                <p style="font-size: 20px;margin: 0;">This email acknowledges that we have received your request.</p>
                                </td>
                            </tr>
                            <tr style="padding: 10px 0; display: block">
                                <td>
                                <p style="font-size: 20px;margin: 0;">A member of our team will action your request / respond to you asap (as appropriate).</p>
                                </td>
                            </tr>
                            <tr style="padding: 10px 0; display: block">
                                <td>
                                <p style="font-size: 20px;margin: 0;">We look forward to assisting you with any requirements you may have.</p>
                                </td>
                            </tr>
                            <tr style="padding: 10px 0; display: block">
                            </tr>
                            <tr style="padding: 10px 0; display: block">
                            </tr>
                            <tr style="padding: 10px 0; display: block">
                                <td>
                                <p style="font-size: 20px;margin: 0;">Best regards</p>
                                </td>
                            </tr>
                            <tr style="padding: 10px 0; display: block">
                                <td>
                                <p style="font-size: 22px;margin: 0;padding: 10px 0;font-weight: bold;font-family: '."Brush Script MT".', cursive;">Datalynx Team</p>
                                </td>
                            </tr>
                            <tr style="padding: 10px 0; display: block">
                                <td>
                                <p style="font-size: 20px;margin: 0;"><a style="color: #1a73e8;text-decoration: underline;" target="_blank" href="mailto:sales@datalynx.com.au">sales@datalynx.com.au</a></p>
                                </td>
                            </tr>
                            <tr style="padding: 10px 0; display: block">
                                <td>
                                <p style="font-size: 20px;margin: 0;"><a style="color: #1a73e8;text-decoration: underline;" target="_blank" href="https://www.datalynx.com.au">www.datalynx.com.au</a></p>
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
            send_mail_contact($email, '', "Datalynx Receipt of Request", $content);

            $fullname = '';
            $email = '';
            $phone = '';
            $company = '';
            $role = '';
            $subject = '';
            $message = '';

            $_SESSION['status'] = "Contact Request Sent Successfully!";
        }
    }
    load_view('index', $data);
}

function check_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
