<?php
include '../../../connection/index.php';
$viewkey = $_GET['viewkey'];
$delete = $conn->prepare("DELETE FROM articles WHERE id=?");
$delete->bindvalue(1, $viewkey);
$delete->execute();
header('location: ../../../articles');