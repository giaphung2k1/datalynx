<?php

function construct()
{
    load('lib', 'validation');
    load('lib', 'email');
    load_model('index');
}

function indexAction()
{
    global $error, $fullname, $email, $phone, $company, $role, $solution, $cloud_platform, $term, $message, $data;
    if (isset($_POST['send-request'])) {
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
        if (isset($_POST['company'])) {
            if (empty($_POST["company"])) {
                $error['company'] = "Company is required";
            } else {
                $company = check_input($_POST['company']);
            }
        }
        if (!isset($_POST['solution']) || empty($_POST['solution'])) {
            $error['solution'] = "Please select 1 quoted solution";
        } else {
            $solution = check_input($_POST['solution']);
        }
        if (!isset($_POST['cloud-platform']) || empty($_POST['cloud-platform'])) {
            $error['cloud-platform'] = "Please select at least 1 cloud platform";
        } else {
            $cloud_platform = array_map('check_input', $_POST['cloud-platform']);
        }
        if (isset($_POST['term'])) {
            if (empty($_POST["term"])) {
                $error['term'] = "Term is required";
            } else {
                $term = check_input($_POST['term']);
                if (!is_integer_term($term)) {
                    $error['term'] = "Term must be an integer and greater than 0";
                } else {
                    $term = $term;
                }
            }
        }
        if (!isset($_POST['captcha'])) {
            $error['captcha'] = "Please confirm you are not a robot";
        }
        $phone = $_POST["phone"];
        $role = $_POST["role"];
        $message = $_POST["message"];
        if (empty($error)) {
            $array_solution = [
                "data-xplorer" => "Data Xplorer",
                "dms" => "DMS (Xplorer and Xchange)",
                "unsure" => "Unsure - Contact the customer again"
            ];
            $array_cloud_platform = [
                "aws" => "AWS",
                "azure" => "Azure",
                "google" => "Google",
                "oracle" => "Oracle",
                "on-premises" => "Our environment (on premises)"
            ];
            $string_cloud_platform = implode(",", $cloud_platform);
            $data = [
                'name' => $fullname,
                'email' => $email,
                'phone' => $phone,
                'company' => $company,
                'role' => $role,
                'solution' => $solution,
                'cloud_platform' => $string_cloud_platform,
                'term' => $term,
                'message' => $message
            ];
            db_insert('dmaas_qt', $data);

            #Send mail to sales@datalynx.com.au
            $content_sale = '
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8" />
                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                <title>DMaaS Quote Request</title>
                <style>
                .container {
                    max-width: 800px;
                    margin: 0 auto;
                }
                .container .title {
                    text-align: center;
                    padding: 10px 5px;
                    color: red;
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
                <h1 class="title">We have received a request for a DmaaS Quote</h1>
                <h2>Customer Information</h2>
                <p>Name: <span>' . $fullname . '</span></p>
                <p>Email: <span>' . $email . '</span></p>
                <p>Phone: <span>' . $phone . '</span></p>
                <p>Company: <span>' . $company . '</span></p>
                <p>Role: <span>' . $role . '</span></p>
                <p>Solution to be quoted: <span>' . $array_solution[$solution] . '</span></p>
                <p>Cloud Platform: </p>
                    <ul>
                    ';
            foreach ($cloud_platform as $key => $value) {
                $content_sale .= '
                        <li class="cloud-platform">' . $array_cloud_platform[$value] . '</li>
                        ';
            }
            $content_sale .= '
                    </ul>
                
                <p>Term: <span>' . $term . '</span>' . ($term == 1 ? " month" : " months") . '</p>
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
            send_mail_contact('sales@datalynx.com.au', '', "DMaaS Quote Request", $content_sale);
            // sales@datalynx.com.au
            #Send mail to customer
            $content = '
                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8" />
                    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                    <title>DMaaS Quote Request</title>
                    <style>
                        .container{
                            max-width: 800px;
                            margin: 0 auto;
                        }
                        .container .title{
                            text-align: center;
                        }
                        p{
                            font-size: 20px;
                            margin: 0;
                            padding: 10px 0;
                        }
                        .signature{
                            font-size: 22px;
                            font-weight: bold;
                            font-family: "Brush Script MT", cursive;
                        }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <h1 class="title">Thank you for contacting Datalynx</h1>
                        <p>Hi, ' . $fullname . '</p>
                        <p>This email acknowledges that we have received your request.</p>
                        <p>A member of our team will action your request / respond to you asap (as appropriate).</p>
                        <p>We look forward to assisting you with any requirements you may have.</p>
                        <p></p>
                        <p>Best regards</p>
                        <p class="signature">Datalynx Team</p>
                        <p><a style="color: #1a73e8;text-decoration: underline;" target="_blank" href="mailto:sales@datalynx.com.au">sales@datalynx.com.au</a></p>
                        <p><a style="color: #1a73e8;text-decoration: underline;" target="_blank" href="https://www.datalynx.com.au">www.datalynx.com.au</a></p>
                    </div>
                </body>
                </html>
            ';
            send_mail_contact($email, '', "Datalynx Receipt of Request", $content);

            $fullname = '';
            $email = '';
            $phone = '';
            $company = '';
            $role = '';
            $message = '';
            $_SESSION['status'] = "Register Request Sent Successfully!";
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
