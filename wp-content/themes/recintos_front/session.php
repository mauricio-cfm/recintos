<?php
	session_start();
	
	
	if(isset($_GET['num']) && $_GET['num'] !== ""){
		$_SESSION['contador'] = $_GET['num'];
	} else {
		$_SESSION['contador'] = $_SESSION['contador']+1;
	}	
	
	echo $_SESSION['contador'];
?>