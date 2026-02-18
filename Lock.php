<?php
session_start();
include "function_file/function_pass.php";
include "function_file/function_cookies.php";

//$user_check=$_SESSION['login_user'];

$query="select `username` from `tbsecusernamea` where `username`='$user_check'";
$mysql=sql_query($query);
$row=sql_fetch_array($mysql);

$login_session=$row['username'];


if(!isset($login_session))
{
	if(getMyCookies("keico_username")!="everyone" ){
		if (getMyCookies("keico_username")!="guest"){
			//header("Location: index.php");
		}
	}
}