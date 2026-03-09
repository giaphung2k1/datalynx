<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
  	<base href="<?php echo base_url(); ?>" />
	<link href="public/css/bootstrap-4.4.1.css" rel="stylesheet" type="text/css">
	<style>
		body {
			position: relative;
			min-height: 100vh;
			margin: 0;
		}
	</style>
	<link href="public/css/styles.css?3" rel="stylesheet" type="text/css">
	<link rel="stylesheet" href="https://use.typekit.net/saz3pze.css">
</head>

<body>

	<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
		<img src="public/images/Datalynx Logo Transparent small.png">
		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
			aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarNav">
			<ul class="navbar-nav ml-auto">
				<li class="nav-item active">
					<a class="nav-link" href="home">Home <span class="sr-only">(current)</span></a>
				</li>
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
						data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Solutions</a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdown">
						<a class="dropdown-item" href="optimise">Phoenix - Data Migration for Analytics & AI</a>
						<a class="dropdown-item" href="legmod">Phoenix - Legacy Data Platform Modernisation</a>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item" href="cramp">CloudRamp - ERP Migration to Cloud Applications</a>
					</div>
				</li>
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
						data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Products</a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdown">
						<a class="dropdown-item" href="dms">Datalynx DMS platform</a>
						<a class="dropdown-item" href="xplore">Data Xplorer</a>
						<a class="dropdown-item" href="xchange">Data Xchange</a>
					</div>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="dataserv">Services</a>
				</li>
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
						data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Partners</a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdown">
						<a class="dropdown-item" href="partner">Partnering with Datalynx</a>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item" href="partserv">Services Partners</a>
						<a class="dropdown-item" href="parttech">Technology Partners</a>
						<a class="dropdown-item" href="partres">Reseller Partners</a>
					</div>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="about">About</a>
				</li>
			</ul>
		</div>
	</nav>