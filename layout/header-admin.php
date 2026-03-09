<?php
$current_page = basename($_SERVER['REQUEST_URI'], ".php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<base href="<?php echo base_url(); ?>" />
	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<link rel="stylesheet" href="public/css/adminhub.css">
</head>

<body>
	<section id="sidebar">
		<a href="admin/contact" class="brand">
			<i class='bx bxs-smile'></i>
			<span class="text">Admin</span>
		</a>
		<ul class="side-menu top">
			<li class="<?php echo ($current_page == 'contact') ? 'active' : ''; ?>">
				<a href="admin/contact">
					<i class='bx bxs-message-dots'></i>
					<span class="text">Contact</span>
				</a>
			</li>
			<li class="<?php echo ($current_page == 'xplorerkey') ? 'active' : ''; ?>">
				<a href="admin/xplorerkey">
					<i class='bx bxs-cloud-upload'></i>
					<span class="text">XplorerKey</span>
				</a>
			</li>
			<li class="<?php echo ($current_page == 'xchangekey') ? 'active' : ''; ?>">
				<a href="admin/xchangekey">
					<i class='bx bxs-cloud-upload'></i>
					<span class="text">XchangeKey</span>
				</a>
			</li>
			<li class="<?php echo ($current_page == 'trialreg') ? 'active' : ''; ?>">
				<a href="admin/trialreg">
					<i class='bx bx-list-ul'></i>
					<span class="text">TrialReg</span>
				</a>
			</li>
			<li class="<?php echo ($current_page == 'dmaas') ? 'active' : ''; ?>">
				<a href="admin/dmaas">
					<i class='bx bx-list-ul'></i>
					<span class="text">DMaaS</span>
				</a>
			</li>
		</ul>

		<ul class="side-menu">
			<li>
				<a href="logout" class="logout">
					<i class='bx bxs-log-out-circle'></i>
					<span class="text">Logout</span>
				</a>
			</li>
		</ul>
	</section>
	<section id="content">
		<nav>
			<i class='bx bx-menu'></i>
			<ul class="main-menu">
				<li class="profile">
					<img src="public/images/admin.jpg">
					<ul class="dropdown">
						<li>
							<a href="admin/profile">
								<i class='bx bx-user'></i>
								<span class="text">Profile</span>
							</a>
						</li>
						<li>
							<a href="logout" class="logout">
								<i class='bx bxs-log-out-circle'></i>
								<span class="text">Logout</span>
							</a>
						</li>
					</ul>
				</li>
			</ul>
		</nav>