<?php
include '../../../connection/index.php';
$viewkey = $_GET['viewkey'];
$delete = $conn->prepare("DELETE FROM projects WHERE id=?");
$delete->bindvalue(1, $viewkey);
$delete->execute();
header('location: ../../../projects');