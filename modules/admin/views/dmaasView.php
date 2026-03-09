<?php
get_header("admin");
$page_title = "Admin Dmaas";
?>

<head>
    <title><?php echo $page_title; ?></title>
</head>

    <main>
        <div class="head-title">
            <div class="left">
                <h1>DMaaS Quote Request</h1>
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
                            <th>Company</th>
                            <th>Solution</th>
                            <th>Cloud Platform</th>
                            <th>Term</th>
                            <th>Contact date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (empty($data)) {
                            echo "<tr><td colspan='8'>No data available</td></tr>";
                        } else {
                            $array_solution = [
                                "data-xplorer" => "Data Xplorer",
                                "dms" => "DMS",
                                "unsure" => "Contact the customer again"
                            ];
                            $array_cloud_platform = [
                                "aws" => "AWS",
                                "azure" => "Azure",
                                "google" => "Google",
                                "oracle" => "Oracle",
                                "on-premises" => "On premises"
                            ];
                            foreach ($data as $key => $item) {
                                $date = date('Y-m-d', strtotime($item['created_date']));
                                $data_cloud_platform = explode(",", $item['cloud_platform']);
                        ?>
                                <tr>
                                    <td><?php echo ($key + 1); ?></td>
                                    <td><?php echo $item['name']; ?></td>
                                    <td width="200"><?php echo $item['email']; ?></td>
                                    <td><?php echo $item['company']; ?></td>
                                    <td><?php echo $array_solution[$item['solution']]; ?></td>
                                    <td width="200">
                                        <?php
                                        foreach ($data_cloud_platform as $key2 => $item2) {
                                        ?>
                                            <?php echo $array_cloud_platform[$item2].(count($data_cloud_platform) !=  ($key2 + 1) ? ", " : ""); ?>
                                        <?php
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo $item['term']; ?></td>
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