<?php
get_header("admin");
$page_title = "Admin Xchangekey";
?>

<head>
    <title><?php echo $page_title; ?></title>
</head>

    <main>
        <div class="head-title">
            <div class="left">
                <h1>XchangeKey</h1>
            </div>
        </div>

        <div class="upload-excel">
            <header>Upload file XchangeKey</header>
            <form action="#">
                <input class="file-input" type="file" name="file" hidden>
                <i class='bx bxs-cloud-upload'></i>
                <p>Browse File to Upload</p>
            </form>
            <section class="progress-area"></section>
            <section class="uploaded-area"></section>
            <section class="error-area"></section>
        </div>
    </main>
</section>
<script src="public/js/upload_excel_xchange.js"></script>
<?php
get_footer("admin");
?>