<?php
get_header();
$_SESSION['previous_page'] = 'about';
$page_title = "About Datalynx";
?>

<head>
    <title><?php echo $page_title; ?></title>
</head>

<div class="container-fluid" id="page-header-container-fluid"
    style="background-image: url('public/images/compbnr.webp'); background-repeat: no-repeat; background-size: cover; background-position: left; height: 320px; text-align: center; margin-top:-2px">
    <div class="container" id="page-header-container">
        <BR><BR><BR><BR><BR>
        <H1Wtx>About Us</H1Wtx>
    </div>
</div>
<BR>
<div class="container-fluid" id="page-first-container-fluid"><BR><BR>
    <div class="row">
        <div class="col-sm-5"><img src="public/images/compside.webp" class="img-fluid" alt="Placeholder image"
                style="margin-left:-15px"></div>

        <div class="col-sm-5" style="padding-right:60px">
            <H15BlDk>We are Data</H15BlDk>
            <H15OrDk>lynx</H15OrDk><BR><BR>
            <H2BlDk>Delivering outstanding business outcomes via innovative data management technology and
                solutions.</H2BlDk>
            <BR><BR>
            <BtxtMdB>Datalynx is an Australian vendor of world-class enterprise data management software.<BR><BR>
                Our track record spans two decades of successfully delivering solutions that meet the needs of
                government and private sector clients undertaking complex, large-scale data projects. <BR><BR>With a
                growing global network of partners, Datalynx technology and solutions are now being deployed across
                most geographies, supported by Datalynx’s Australian and offshore teams of specialists providing
                support services in various time zones.<BR><BR>Datalynx’s significant and ongoing R&D program
                continues to produce world-first solutions that operate across cloud, hybrid and conventional
                environments.</BtxtMdB>
        </div>
        <div class="col-sm-1"></div>
    </div>
</div>
<BR>

<div class="container-fluid">
    <BR><BR>
    <div class="row">
        <div class="col-xl-2"></div>

        <div class="col-xl-5" style="text-align:left">
            <H15OrDk><BR>Innovation is at our core</H15OrDk>

            <BR><BR>
            <BtxtLgB>Datalynx has focused on delivering innovation for solving data management challenges right from
                it’s inception.</BtxtLgB> <BR><BR>
            <BtxtMdB>Our foundational technology, Datalynx DMS, is an “all-in-one” data solutions platform that
                encompasses the capabilities that other vendors typically offer via numerous independent
                products.<BR><BR>DMS offers outstanding productivity features such as code-free configuration,
                platform-specific accelerators, inbuilt IP for a range of sophisticated solutions and a seamless
                environment for operating our prebuilt solutions, or creating new solutions that cater to very
                specific requirements. <BR><BR>In parallel, Datalynx has developed a unique set of proven risk
                management and project guidance methodologies. </BtxtMdB>
            <BR><BR>
            <BtxtB>Contact us to learn about what is in the works:</BtxtMdB>
            <form action="contact" method="post" class="d-inline">
                <button type="submit" name="button" value="Enquiry about Datalynx Roadmap" class="btn btn-md-bl" style="margin-left:15px;">Contact</button>
            </form><BR><BR></BtxtB>
        </div>
        <div class="col-xl-5" style="text-align: right;"> <img src="public/images/comprhside.webp" class="img-fluid"
                alt="Placeholder image"></div>
    </div>
</div>
<BR><BR>

<div class="container-fluid" <BR><BR>
    <div class="row">
        <div class="col-sm-5"><img src="public/images/complhside2.webp" class="img-fluid" alt="Placeholder image"
                style="margin-left:-15px"></div>

        <div class="col-sm-5" style="padding-left:60px; padding-right: 10px;">
            <H15OrDk><BR>The future is exciting!</H15OrDk><BR><BR>
            <H2BlDk>Datalynx stands out amongst the shrinking number of independent Enterprise Data Solutions
                Platform Vendors globally.</H2BlDk>

            <BR><BR>
            <BtxtMdB>We have witnessed the consolidation of the Data Management software market over the past two
                decades as vendors are subsumed into larger enterprises and their technology is repurposed to
                support the products of the parent company.<BR><BR>In parallel, Datalynx has continued to evolve as
                a superior alternative. Our technology provides Partners and clients the freedom to deploy standard
                and custom solutions that operate on any platform with specialised capabilities that extend far
                beyond those available in generic toolsets.<BR><BR> </BtxtMdB>
            <BtxtB>
                <div>
                    <span>We welcome you on this exciting journey with us:</span>
                    <form action="contact" method="post" class="d-inline" style="margin-left: 5px;">
                        <button type="submit" value="General Enquiry" name="button" class="btn btn-md-bl">Contact</button>
                    </form>
                </div>
                <BR>
            </BtxtB>

        </div>
        <div class="col-sm-1"></div>
    </div>
</div>

<?php
get_footer();
?>