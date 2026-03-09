<?php
get_header('sub');
$_SESSION['previous_page'] = 'legmodlnd';
$page_title = "Datalynx for Services Partners";
?>

<head>
	<title><?php echo $page_title; ?></title>
</head>

<div class="container-fluid" id="page-header-container-fluid"
	style="background-image: url('public/images/grid.png'); background-repeat: no-repeat; background-size: cover; background-position: left; min-height: 780px; margin-top:-2px">
	<div class="container" id="page-header-container">
		<BR><BR>

		<p style="text-align:center">
			<H1Wtx>Are you looking to accelerate your <BR>digital transformation?</H1Wtx>
		</p>
		<BR>
		<div class="row">
			<div class="col-xl-6">
				<H2wt>Datalynx's proven approach to legacy data platform modernisation can help fund your innovation
					program.</H2wt>
			</div>

			<div class="col-xl-6">
				<H2Wt>As we modernize your legacy data, we quickly unlock operational cost savings to fuel strategic
					initiatives.</HWt>
			</div>
		</div>
		<BR>

		<BtxtMdWt>Let Datalynx help you with a highly innovative modernisation solution, proven to: <BR> <BR>
		</BtxtMdWt>
		<div class="row">
			<div class="col-xl-3">
				<BtxtMdWt>* Reduce operational costs</BtxtMdWt>
			</div>

			<div class="col-xl-3">
				<BtxtMdWt>* Reduce business risks</BtxtMdWt>
			</div>
			<div class="col-xl-2">
				<BtxtMdWt>* Enhance utility</BtxtMdWt>
			</div>

			<div class="col-xl-4">
				<BtxtMdWt>* Prepare data for analytics & AI</BtxtMdWt>
			</div>

		</div>
		<BR><BR>
		<div class="row">
			<div class="col-xl-9"> <BR>
				<H2Y>Datalynx offers approved clients an attractive multi-year payment option that enables you to
					fund your program via operational cost savings.</H2Y><BR><BR>
				<BtxtMdWt>See our brief and case study to learn more</BtxtMdWt>
			</div>
			<div class="col-xl-3">
				<a href="public/images/Retiring IT debt.pdf"><img src="public/images/legmodlnk.png"
						style="border-radius: 10px"></a>
			</div>
		</div>

		<BR><BR>
		<div class="row">
			<div class="col-xl-4">
				<div style="position: relative; display: inline-block;">
					<img src="public/images/prpbut.png" alt="Background image">
					<form action="contact" method="post">
						<button type="submit" name="button" value="Enquiry about Data Modernisation" class="fnt-small"
							style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 20px; border: none; background: none;">
							Contact Datalynx
						</button>
					</form>
				</div>
			</div>

			<div class="col-xl-4">
				<div style="position: relative; display: inline-block;">
					<img src="public/images/prpbut.png" alt="Background image">
					<form action="contact" method="post">
						<button type="submit" name="button" value="Enquiry about Modernisation PoC" class="fnt-small"
							style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 20px; border: none; background: none;">
							Request a PoC
						</button>
					</form>
				</div>
			</div>

			<div class="col-xl-4">
				<div style="position: relative; display: inline-block;">
					<img src="public/images/prpbut.png" alt="Background image">
					<form action="contact" method="post">
						<button type="submit" name="button" value="Cost-saving Assessment" class="fnt-small"
						style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 20px; border: none; background: none;">
						Assess Savings
					</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
get_footer('sub');
?>