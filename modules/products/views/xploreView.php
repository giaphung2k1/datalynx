<?php
get_header();
$_SESSION['previous_page'] = 'xplore';
$page_title = "Datalynx Data Xplorer System";
?>

<head>
    <title><?php echo $page_title; ?></title>
</head>

<div class="container-fluid" id="page-header-container-fluid"
    style="background-image: url('public/images/xplorebnr.webp'); background-repeat: no-repeat; background-size: cover; background-position: left; height: 255px; text-align: center; margin-top:-2px">
    <div class="container" id="page-header-container">
        <BR><BR><BR>
        <H1Wtx>Datalynx Data Xplorer</H1Wtx>
    </div>
</div>

<div class="container-fluid" id="page-first-container-fluid"><BR><BR>
    <div class="row">
        <div class="col-md-5 col-sm-12"><img src="public/images/xploreside1.webp" class="img-fluid" alt="Placeholder image"
                style="margin-left:-15px"></div>

        <div class="col-md-5 col-sm-12" style="padding-right:60px">
            <H15BlDk>Every Successful Initiative Starts With Knowing Your Data</H15BlDk>

            <BR><BR><BR>
            <BtxtLgB>Datalynx's Data Xplorer system is one of the most comprehensive and illuminating data analysis
                / data profiling tools in the market. </BtxtLgB> <BR><BR>
            <BtxtMdB>Data Xplorer supports a myriad of business use cases that help clients and Data Services
                vendors truly understand the data they are working with. <BR><BR>This understanding is key to the
                success of activities such as data usage analysis, data testing, data quality enhancement / data
                cleansing, data migration, analytics and AI.<BR><BR>In addition to providing deep insights, Data
                Xplorer is responsible for business assurance and transparency on projects where it produces a range
                of automated validation and verification reports at key milestones, to address the needs of business
                stakeholders, as well as internal and external auditors.<BR><BR></BtxtMdB>
        </div>
        <div class="col-md-1 col-sm-12"></div>
    </div>
</div>

<div class="container-fluid" id="page-top-container-fluid"
    style="background-image: url('public/images/abscomp.webp'); background-repeat: no-repeat; background-size:cover;  min-height:300px; border-top:1px solid white">
    <div class="container" id="page-top-container" style="text-align: center">
        <BR><BR>
        <p style="margin-top:15px">
            <H15Wt>Data Xplorer offers an extensive range of capabilities along with <BR>unparalleled ease of use
                that needs to be experienced to be truly appreciated. <BR><BR> Enjoy a free trial of Data Xplorer:
                </H2Wt>
                <form action="trialreg" method="post">
                    <input type="hidden" name="trial_type" id="trial_type" value="">
                    <button type="submit" onclick="setTrialType('xplorer')" class="btn btn-md-bl" style="margin-left:15px; margin-bottom:10px">Free Trial</button>
                </form>
                <BR><BR>
    </div>
</div>

<div class="container-fluid" style="min-height:300px">
    <div class="container">
        <BR><BR>
        <H15OrDk>Business Use Cases for Data Xplorer</H15OrDk><BR><BR>
        <BtxtlgB>While Data Xplorer addresses numerous use cases "out of the box", it can also be easily configured
            / extended to cater for new requirements. Some of the standard capabilities offered by Data Xplorer
            include: </BtxtlgB>
        <BR><BR>
        <div class="row">
            <div class="col-xl-1"><img src="public/images/iprofil.png"></div>
            <div class="col-xl-5">
                <BtxtMdB>
                    <p style="margin-top:15px">Data Analysis / Data Profiling</p>
                </BtxtMdB>
            </div>
            <div class="col-xl-1"><img src="public/images/icreveng.png"></div>
            <div class="col-xl-5">
                <BtxtMdB>
                    <p style="margin-top:15px">Database Reverse Engineering</p>
                    <BtxtMdB>
            </div>
        </div>
        <BR><BR>
        <div class="row">
            <div class="col-xl-1"><img src="public/images/icqual.png"></div>
            <div class="col-xl-5">
                <BtxtMdB>
                    <p style="margin-top:15px">Data Quality Analysis</p>
            </div>
            <div class="col-xl-1"><img src="public/images/icissues.png"></div>
            <div class="col-xl-5">
                <BtxtMdB>
                    <p style="margin-top:15px">Data Issue Tracking</p>
            </div>
        </div><BR><BR>
        <div class="row">
            <div class="col-xl-1"><img src="public/images/icvalid.png"></div>
            <div class="col-xl-5">
                <BtxtMdB>
                    <p style="margin-top:0px">Validation, Verification & <BR>Reconciliation Reporting </p>
            </div>
            <div class="col-xl-1"><img src="public/images/ictest2.png"></div>
            <div class="col-xl-5">
                <BtxtMdB>
                    <p style="margin-top:15px">Data Testing</p>
            </div>
        </div><BR><BR>
        <div class="row">
            <div class="col-xl-1"><img src="public/images/icquery.png"></div>
            <div class="col-xl-5">
                <BtxtMdB>
                    <p style="margin-top:15px">"Drag & Drop" Data Querying</p>
            </div>
            <div class="col-xl-1"><img src="public/images/icfraud.png"></div>
            <div class="col-xl-5">
                <BtxtMdB>
                    <p style="margin-top:15px">Data Auditing & Fraud Detection</p>
            </div>
        </div>
    </div>
</div>
<BR><BR>

</div>

<div class="container-fluid" id="page-second-container-fluid"
    style="background-color: rgba(245,126,32,1.00); min-height: 620px; border-top:1px solid white">
    <div class="container" id="page-second-container">
        <H1Wt><BR>
            Data Xplorer is Available via Datalynx's DMaaS<BR> Cloud Subscription</H1Wt>
        <BR><BR>
        <BTxtLgB>Datalynx has established strategic partnerships with the major cloud platform vendors, delivering
            joint business solutions, as well as Datalynx innovation such as Data Management as a Service (DMaaS).
        </BTxtLgB>
        <BR>
        <BR><BR>
        <div class="row">
            <div class="col-xl-3" style="margin-bottom: 10px;">
                <div class="card text-center col-md-12">
                    <div class="card-body">
                        <img src="public/images/awsL.webp" class="img-fluid" alt="Placeholder image"><BR><BR>
                        <BTxtLgB class="card-title">Amazon Web Services</BTxtLgB>
                    </div>
                </div>

            </div>
            <div class="col-xl-3" style="margin-bottom: 10px;">
                <div class="card text-center col-md-12">
                    <div class="card-body">
                        <img src="public/images/mazureL.webp" class="img-fluid" alt="Placeholder image"><BR><BR>
                        <BTxtLgB class="card-title">Microsoft Azure<BtxtW> Microsoft</BtxtW>
                        </BTxtLgB>
                    </div>
                </div>

            </div>
            <div class="col-xl-3" style="margin-bottom: 10px;">
                <div class="card text-center col-md-12">
                    <div class="card-body">
                        <img src="public/images/googL.webp" class="img-fluid" alt="Placeholder image"><BR><BR>
                        <BTxtLgB class="card-title">Google Cloud Platform</BTxtLgB>
                    </div>
                </div>

            </div>
            <div class="col-xl-3" style="margin-bottom: 10px;">
                <div class="card text-center col-md-12">
                    <div class="card-body">
                        <img src="public/images/oraL.webp" class="img-fluid" alt="Placeholder image"><BR><BR>
                        <BTxtLgB class="card-title">Oracle Cloud Infrastructure</BTxtLgB>
                    </div>
                </div>

            </div>
        </div>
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