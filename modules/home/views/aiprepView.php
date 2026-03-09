
<?php
get_header('sub');
$_SESSION['previous_page'] = 'aiprep';
$page_title = "Get your Enterprise Ready for AI";

?>
<head>
    <title><?php echo $page_title; ?></title>
</head>


<div class="container-fluid" id="page-header-container-fluid"
	style="background-image: url('public/images/aiimg2.png'); background-repeat: no-repeat; background-size: cover; background-position: left; min-height: 780px; margin-top:-2px">
	<div class="container" id="page-header-container">
		<BR><BR>

		<p style="text-align:center">
			<H1Wtx>If your enterprise is preparing to embrace AI<BR>you are in the right place</H1Wtx>
		</p>
		<BR>
		<div class="row">
			<div class="col-xl-6">
				<H2wt>In the rush to realise the benefits promised by AI, many organisations bypass critical
					preparation activities. Industry publications are riddled with case studies of costly failed AI
					initiatives.</H2wt>
			</div>

			<div class="col-xl-6">
				<H2Wt>As data experts, we know the practical steps that are required. Effective data preparation is
					central to the success of your AI program. </HWt>
			</div>
		</div>
		<BR>

		<BtxtMdWt>Let Datalynx help you navigate the hype. <BR>Our highly innovative Phoenix data preparation
			solution fast tracks your business AI-readiness.<BR> <BR></BtxtMdWt>
		<BR>
		<div class="row">
			<div class="col-xl-9">
				<H2Y>Partnering with Datalynx is a proven strategy for ensuring your program is a success story.
				</H2Y><BR><BR>
				<BtxtMdWt>See our brief to learn more</BtxtMdWt>
			</div>
			<div class="col-xl-3">
				<a href="public/images/Readiness for AI.pdf"><img src="public/images/datapreplnk.png"
						style="border-radius: 10px"></a>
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
						<button type="submit" name="button" value="Enquiry about AI data prep" class="fnt-small"
							style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 20px;border: none; background: none;">
							Contact Datalynx
						</button>
					</form>
				</div>
			</div>
			<div class="col-xl-4">

			</div>
		</div>
	</div>
</div>

<?php
get_footer('sub');
?>