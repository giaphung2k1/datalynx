<?php
get_header();
$_SESSION['previous_page'] = 'trial';
$page_title = "Datalynx DMS 


";
?>

<head>
    <title><?php echo $page_title; ?></title>
</head>

<div class="container-fluid" id="page-header-container-fluid"
    style="background-image: url('public/images/trialbnr.webp'); background-repeat: no-repeat; background-size: cover; background-position: left; min-height: 280px; text-align: center; margin-top:-2px">
    <div class="container" id="page-header-container">
        <BR><BR><BR>
        <H1Wtx>Trial the Datalynx DMS Platform</H1Wtx>
    </div>
</div>

<div class="container-fluid" style="min-height: 1050px; background-color: rgba(255,255,255,1.00)">
    <div class="container" style="background-color: rgba(255,255,255,1.00)">
        <BR><BR>
        <H1OrDk>DMS Solutions Available for Trial</H1OrDk><BR><BR>
        <BtxtLgB>Datalynx DMS comprises two highly integrated software systems, Data Xplorer and Data Xchange, with
            each delivering a complementary set of capabilities.</BtxtLgB><BR><BR>
        <BtxtMdB>Datalyxnx has made the following set of solutions available for a 1 month free trial to enable
            partners and customers to experience the benefits of the DMS:</BtxtMdB><BR><BR>
        <p style="text-align: center"><img src="public/images/trialsols.webp" class="img-fluid" alt="Placeholder image">
        </p>
        <BR><BR>

        <p style="text-align: center">
            <H2OrDk>Register for a Free Trial:<BR></H2OrDk>
            <form action="trialreg" method="post" class="d-flex justify-content-center">
                <input type="hidden" name="trial_type" id="trial_type" value="">
                <button type="submit" onclick="setTrialType('xplorer')" class="btn btn-md-bl" style="margin-left:15px; margin-bottom:10px">Data Xplorer</button>
                <button type="submit" onclick="setTrialType('xchange')" class="btn btn-md-bl" style="margin-left:15px; margin-bottom:10px">Data Xchange</button>
            </form>
        </p>
    </div>
</div>

<div class="container-fluid" id="page-intro-container-fluid"
    style="min-height: 475px; background-color: rgba(88,87,87,1.00); border-top:1px solid white">
    <div class="container" id="page-intro-container">
        <BR><BR>
        <H1Wt>Datalynx DMS</H1Wt><BR>
        <H15OrDk>The pinacle of Enterprise Data Management technology</H15OrDk>
        <BR><BR>
        <div class="row">
            <div class="col-xl-6">
                <BtxtMdWt>DMS is a comprehensive, user-friendly data solutions platform that operates within and
                    across conventional, public / private cloud and hybrid environments.</BtxtLgB>
            </div>
            <div class="col-xl-6">
                <BtxtMdWt>As a "no-code" platform, DMS supports the rapid configuration of sophisticated business
                    solutions and its in-memory processing model delivers blistering performance. </BtxtMdWt>
            </div>
        </div>
        <BR>
        <BtxtMdWt>A key feature of the DMS is the unique in-built IP incorporated in a range of it's world-first
            business solutions, helping to accelerate time to market, minimise business risk and reduce costs.
            <BR><BR>
            See what solutions are available on the DMS platform: <a href="dms"><button type="button"
                    class="btn btn-md-bl" style="margin-left:15px; margin-bottom:10px">Learn more</button></a><BR>
        </BtxtMdWt>
    </div>
</div>

<script>
    function setTrialType(trialType) {
        document.getElementById('trial_type').value = trialType;
    }
</script>

<?php
get_footer();
?>