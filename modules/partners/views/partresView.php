<?php
get_header();
$_SESSION['previous_page'] = 'partres';
$page_title = "Datalynx for Reseller Partners";
?>

<head>
    <title><?php echo $page_title; ?></title>
</head>

<div class="container-fluid" id="page-header-container-fluid"
    style="background-image: url('public/images/partnresnr.webp'); background-repeat: no-repeat; background-size: cover; background-position: left; height: 255px; text-align: center; margin-top:-2px">
    <div class="container" id="page-header-container">
        <BR><BR><BR>
        <H1Wtx>Datalynx for Reseller Partners</H1Wtx>
    </div>
</div>

<div class="container-fluid" id="page-first-container-fluid"><BR><BR>
    <div class="row">
        <div class="col-md-5 col-sm-12"><img src="public/images/partresside.webp" class="img-fluid" alt="Placeholder image"
                style="margin-left:-15px"></div>

        <div class="col-md-5 col-sm-12" style="padding-right:60px">
            <H15BlDk>Take Advantage of Datalynx's <BR>Extensive Reseller Program </H15BlDk>

            <BR><BR>
            <BtxtLgB>Qualified resellers of Datalynx software, solutions and services are a key element of
                Datalynx's Go-to-Market model.</BtxtLgB>
            <BR><BR>
            <BtxtMdB>Reseller Partners have the opportunity to resell the following:
                <ul style="line-height: 180%">
                    <li>data solution services </li>
                    <li>Datalynx software licence sales</li>
                    <li>project services on CloudRamp migrations to SaaS</li>
                    <li>project services on Phoenix legacy modernisation and data optimisation for Analytics and AI
                    </li>
                    <li>managed services associated with Phoenix deployments </li>
                    <li>subscriptions to the Cloud Reporting Service</li>
                    <li>subscriptions to Datalynx DmaaS on any cloud</li>
                    <li>a broad range of innovative joint solutions developed in conjunction with our Technology
                        Partners and cloud platform vendors.</li>
                </ul><BR>
                <BR>
            </BtxtMdB>
        </div>
        <div class="col-md-1 col-sm-12"></div>
    </div>
</div>

<div class="container-fluid" id="page-top-container-fluid"
    style="background-image: url('public/images/abscomp.webp'); background-repeat: no-repeat; background-size:cover; background-position: center; min-height:380px; border-top:1px solid white">
    <div class="container" id="page-top-container" style="text-align: center">
        <BR><BR>
        <p style="margin-top:15px">
            <H15Wt>Datalynx works closely with our Reseller Partners to support their success. <BR><BR>
                We offer self-paced learning, pre-sales and sales support, as well as joint GTM.
                <BR> <BR>Contact Datalynx to register your interest in our Reseller Partner Program:</H2Wt><BR><BR>
                <form action="contact" method="post" class="d-flex justify-content-center">
                    <button type="submit" name="button" value="Enquiry re Reseller Partner Program" class="btn btn-md-bl" style="margin-left:15px; margin-bottom:10px">Contact</button>
                </form><BR><BR>
    </div>
</div>

<div class="container-fluid" style="min-height:300px">
    <div class="container">
        <BR><BR>
        <H15OrDk>Datalynx Reseller Partner Solutions </H15OrDk><BR><BR>
        <BtxtlgB>Datalynx Data Services Partners offer their clients a broad range of data solutions that align with
            their areas of interest and epxertise. </BtxtlgB>
        <BR><BR>
        <img src="public/images/respartopt.png" class="img-fluid" alt="Placeholder image"><BR><BR>

        <div">
            Contact Datalynx to find out about Reseller Partner options:
            <form action="contact" method="post" class="d-inline">
                <button type="submit" name="button" value="Enquiry re Reseller Partner Solutions" class="btn btn-md-bl" style="margin-left:15px; margin-bottom:10px">Contact</button>
            </form>
        </div><BR><BR>
    </div>
</div>


<div class="container-fluid" id="page-second-container-fluid"
    style="background-color: rgba(245,126,32,1.00); min-height: 620px; border-top:1px solid white">
    <div class="container" id="page-second-container">
        <H1Wt><BR>
            Datalynx Solutions are Available via SaaS and DMaaS<BR> Cloud Subscription</H1Wt>
        <BR><BR>
        <BTxtLgB>Datalynx has established strategic partnerships with all the major cloud platform vendors,
            delivering joint business solutions via SaaS, as well as Datalynx innovation such as Data Management as
            a Service (DMaaS).</BTxtLgB>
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
<?php
get_footer();
?>