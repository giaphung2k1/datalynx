<?php

function construct()
{
    load('lib', 'validation');
    load('lib', 'excelReader/excel_reader2');
    load('lib', 'excelReader/SpreadsheetReader');
    load_model('index');
}

function loginAction()
{
    global $error, $username;
    if (isset($_POST['btn-log'])) {
        if (empty($_POST["username"])) {
            $error['username'] = "Username is required";
        } else {
            $username = check_input($_POST["username"]);
            if (strlen($username) < 3) {
                $error['username'] = "Username must be at least 3 characters";
            } elseif (!is_username($username)) {
                $error['username'] = "Invalid username format";
            } else {
                $username = $username;
                if (!checkAccount($username)) {
                    $error['username'] = "Username not found";
                }
            }
        }

        if (empty($_POST['password'])) {
            $error['password'] = "Password is required";
        } else {
            $password = check_input($_POST['password']);
            if (strlen($password) < 5) {
                $error['password'] = "Your password must contain at least 5 characters!";
            } elseif (strlen($password) > 20) {
                $error['password'] = "Your password can contain up to 20 characters!";
            } elseif (!preg_match("#[a-z]+#", $password)) {
                $error['password'] = "Your password must contain at least 1 lowercase letter!";
            } else {
                $password = $password;
            }
        }

        if (empty($error)) {
            $hash = getPassword($username)['password'];
            if (password_verify($password, $hash)) {
                $_SESSION['is_login'] = true;
                $_SESSION['username'] = $username;
                $_SESSION['success'] = "Logged in successfully!";
            } else {
                $error['account'] = "Account does not exist!";
            }
        }
    }
    load_view('login');
}

function contactAction()
{
    $result = getDataContact();
    if (isset($_POST['btnFilterDate'])) {
        $start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
        $end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';
        $result = getDataContact($start_date, $end_date);
    }
    if (isset($_POST['btnDefault'])) {
        $_POST['start_date'] = NULL;
        $_POST['end_date'] = NULL;
    }

    $data['data'] = $result;
    load_view("contact", $data);
}

function xplorerkeyAction()
{
    load_view("xplorerkey");
}

function xchangekeyAction()
{
    load_view("xchangekey");
}

function trialregAction()
{
    $result = getDataTrialReg();
    if (isset($_POST['btnFilterDate'])) {
        $start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
        $end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';
        $result = getDataTrialReg($start_date, $end_date);
    }
    if (isset($_POST['btnDefault'])) {
        $_POST['start_date'] = NULL;
        $_POST['end_date'] = NULL;
    }
    $data['data'] = $result;
    load_view("trialreg", $data);
}

function logoutAction()
{
    session_destroy();
    redirect('login');
}

function handleUploadXplorerAction()
{
    $response = ['error' => '', 'successCount' => 0, 'skipped' => [], 'whitespaceErrors' => []];

    if (isset($_FILES['file'])) {
        $file = $_FILES['file']['name'];
        $fileExtension = pathinfo($file, PATHINFO_EXTENSION);
        $fileName = pathinfo($file, PATHINFO_FILENAME);
        $newFileName = $fileName . "-" . date("Y.m.d") . "-" . date("h.i.sa") . "." . $fileExtension;
        $targetDirectory = "public/uploads_excel/" . $newFileName;
        move_uploaded_file($_FILES["file"]["tmp_name"], $targetDirectory);

        $reader = new SpreadsheetReader($targetDirectory);
        $skippedRows = [];
        $whitespaceErrors = [];
        $successCount = 0;

        foreach ($reader as $key => $row) {
            
            if (empty(trim($row[0])) || empty(trim($row[1]))) {
                $whitespaceErrors[] = $key + 1;
                continue;
            }
            
            $dateAU = date_create_from_format("d/m/Y", $row[0]);
            $dateAM = date_format($dateAU, "Y/m/d");

            $existingDate = db_fetch_array("SELECT * FROM xplorerkey WHERE date = '$dateAM'");
            if (!empty($existingDate)) {
                $skippedRows[] = $key + 1;
                continue;
            }

            $data = [
                'date' => $dateAM,
                'key_reg' => $row[1],
            ];

            db_insert('xplorerkey', $data);
            $successCount++;
        }

        $response['successCount'] = $successCount;
        if (!empty($skippedRows)) {
            $response['skipped'] = $skippedRows;
        }
        if (!empty($whitespaceErrors)) {
            $response['whitespaceErrors'] = $whitespaceErrors;
        }
    } else {
        $response['error'] = 'No files have been uploaded.';
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}

function handleUploadXchangeAction()
{
    $response = ['error' => '', 'successCount' => 0, 'skipped' => [], 'whitespaceErrors' => []];

    if (isset($_FILES['file'])) {
        $file = $_FILES['file']['name'];
        $fileExtension = pathinfo($file, PATHINFO_EXTENSION);
        $fileName = pathinfo($file, PATHINFO_FILENAME);
        $newFileName = $fileName . "-" . date("Y.m.d") . "-" . date("h.i.sa") . "." . $fileExtension;
        $targetDirectory = "public/uploads_excel/" . $newFileName;
        move_uploaded_file($_FILES["file"]["tmp_name"], $targetDirectory);

        $reader = new SpreadsheetReader($targetDirectory);
        $skippedRows = [];
        $whitespaceErrors = [];
        $successCount = 0;

        foreach ($reader as $key => $row) {
            
            if (empty(trim($row[0])) || empty(trim($row[1]))) {
                $whitespaceErrors[] = $key + 1;
                continue;
            }
            
            $dateAU = date_create_from_format("d/m/Y", $row[0]);
            $dateAM = date_format($dateAU, "Y/m/d");

            $existingDate = db_fetch_array("SELECT * FROM xchangekey WHERE date = '$dateAM'");
            if (!empty($existingDate)) {
                $skippedRows[] = $key + 1;
                continue;
            }

            $data = [
                'date' => $dateAM,
                'key_reg' => $row[1],
            ];

            db_insert('xchangekey', $data);
            $successCount++;
        }

        $response['successCount'] = $successCount;
        if (!empty($skippedRows)) {
            $response['skipped'] = $skippedRows;
        }
        if (!empty($whitespaceErrors)) {
            $response['whitespaceErrors'] = $whitespaceErrors;
        }
    } else {
        $response['error'] = 'No files have been uploaded.';
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}

function profileAction()
{
    global $error, $new_password;
    if (isset($_POST["change_pass"])) {
        if (empty($_POST["new_password"])) {
            $error['new_password'] = "Please enter new password";
        } else {
            $new_password = check_input($_POST['new_password']);
            if (strlen($new_password) < 5) {
                $error['new_password'] = "Your password must contain at least 5 characters!";
            } elseif (strlen($new_password) > 20) {
                $error['new_password'] = "Your password can contain up to 20 characters!";
            } elseif (!preg_match("#[a-z]+#", $new_password)) {
                $error['new_password'] = "Your password must contain at least 1 lowercase letter!";
            } else {
                $new_password = $new_password;
            }
        }

        if (empty($_POST["confirm_password"])) {
            $error["confirm_password"] = "Please confirm new password";
        } else {
            $confirm_password = check_input($_POST['confirm_password']);
            if ($confirm_password != $new_password) {
                $error['confirm_password'] = "Password does not match!";
            }
        }
        if (empty($error)) {
            $username = $_SESSION['username'];
            $password = password_hash($new_password, PASSWORD_DEFAULT);
            $result = updatePassword($username, $password);
            if ($result) {
                $_SESSION["success"] = "Password changed successfully!";
            }
        }
    }
    load_view("profile");
}

function dmaasAction()
{
    $result = getDataDmaas();
    if (isset($_POST['btnFilterDate'])) {
        $start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
        $end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';
        $result = getDataDmaas($start_date, $end_date);
    }
    if (isset($_POST['btnDefault'])) {
        $_POST['start_date'] = NULL;
        $_POST['end_date'] = NULL;
    }

    $data['data'] = $result;
    load_view("dmaas",$data);
}

function check_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
