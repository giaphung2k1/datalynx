<?php
get_header('sub');
$_SESSION['previous_page'] = 'crmplnd';
$page_title = "Accelerate migration to Oracle SaaS";
?>

<head>
	<title><?php echo $page_title; ?></title>
</head>

<div class="container-fluid" id="page-header-container-fluid"
    style="background-image: url('public/images/crmpimg.png'); background-repeat: no-repeat; background-size: cover; background-position: left; min-height: 780px; margin-top:-2px">
    <BR><BR>
    <div class="row">
        <div class="col-xl-6" style="padding-left:35px">
            <p style="text-align:left	">
                <H1Wtx>Data Migration to <BR>Oracle Cloud SaaS Redefined</H1Wtx>
            </p>
        </div>
        <div class="col-xl-6">

        </div>

    </div>

    <BR>
    <div class="row">
        <div class="col-xl-4" style="padding-left:35px">
            <H2wt>Datalynx DMS CloudRamp revolutionises data migration to your suite of Oracle Cloud applications.
            </H2wt><BR><BR>
            <BtxtMdWt>You no longer need to risk the high failure rates and disruption that are a feature of
                traditional approaches.<BR><BR> Incorporating extensive intelligent automation and harnessing the
                power of AI CloudRamp slashes project timeframes & costs. </BtxtMdWt>
        </div>
        <div class="col-xl-8">
        </div>
    </div>
    <BR>

    <div class="row">
        <div class="col-xl-5" style="padding-left: 35px">
            <BR>
            <H2Y>CloudRamp is an Oracle award-winning solution used by Datalynx's global network of Oracle SaaS
                partners.</H2Y><BR><BR>
            <BtxtMdWt>See our brief to learn more</BtxtMdWt>
        </div>
        <div class="col-xl-6">
            <a href="public/images/CloudRamp v2.pdf"><img src="public/images/crmplnk.png" style="border-radius: 10px"></a>
        </div>
    </div>

    <BR><BR>
    <div class="row">
        <div class="col-xl-4">
        </div>

        <div class="col-xl-4">
            <div style="position: relative; display: inline-block;">
                <img src="public/images/prpbut.png" alt="Background image">
                <form action="contact" method="post">
                    <button type="submit" name="button" value="Enquiry about CloudRamp" class="fnt-small"
                        style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 20px; border: none; background: none;">
                        Contact Datalynx
                    </button>
                </form>
            </div>
        </div>
        <div class="col-xl-4">

        </div>
    </div>
</div>

<?php
get_footer('sub');
?>