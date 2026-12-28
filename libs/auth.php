<?php session_start();
	if(!isset($_SESSION['id'])) {
    echo'<script>location.replace("index.php")</script>';
	}
?>