<?php
get_header("admin");
$page_title = "Admin Contact";
?>

<head>
    <title><?php echo $page_title; ?></title>
</head>

	<main>
		<div class="head-title">
			<div class="left">
				<h1>Contact</h1>
			</div>
			<div class="right">
				<form method="POST">
					<input type="date" name="start_date" value="<?php
																if (!empty($_POST['start_date'])) {
																	echo $_POST['start_date'];
																}
																?>">
					<input type="date" name="end_date" value="<?php
																if (!empty($_POST['end_date'])) {
																	echo $_POST['end_date'];
																}
																?>">
					<button type="submit" name="btnFilterDate">Search</button>
					<!-- <button type="submit">Default</button> -->
					<button type="submit" id="btnDefault" style="display:none;" name="btnDefault">Default</button>
				</form>

			</div>
		</div>

		<div class="table">
			<section class="table__header">
				<h1>Contact</h1>
			</section>
			<section class="table__body">
				<table>
					<thead>
						<tr>
							<th>No</th>
							<th>Name</th>
							<th>Email</th>
							<th>Phone</th>
							<th>Role</th>
							<th>Enquiry</th>
							<th>Message</th>
							<th>Contact date</th>
						</tr>
					</thead>
					<tbody>
						<?php
						if (empty($data)) {
							echo "<tr><td colspan='8'>No data available</td></tr>";
						} else {
							foreach ($data as $key => $item) {
								$date = date('Y-m-d', strtotime($item['created_at']));
						?>
								<tr>
									<td><?php echo ($key + 1); ?></td>
									<td><?php echo $item['name']; ?></td>
									<td width="200"><?php echo $item['email']; ?></td>
									<td><?php echo $item['phone']; ?></td>
									<td><?php echo $item['role']; ?></td>
									<td><?php echo $item['subject']; ?></td>
									<td width="200"><?php echo $item['message']; ?></td>
									<td><?php echo $date ?></td>
								</tr>
						<?php
							}
						}
						?>
					</tbody>
				</table>
			</section>
		</div>
	</main>
</section>
<?php
get_footer("admin");
?>