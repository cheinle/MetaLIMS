<?php
   if(!isset($_SESSION)) { session_start(); }
   if(!isset($_SESSION['admin_user']) || $_SESSION['admin_user'] != 'Y'){
   		if(isset($_SESSION['link_root'])){
   			$url = $_SERVER["HTTP_HOST"].$_SESSION['link_root']."404.php"; 
			header("Location:http://".$url);
   		}
   		else{
   			header('HTTP/1.1 403 Forbidden');
   		}
   		exit();
   }
?>