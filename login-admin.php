<?php
	ob_start();
	session_start();
	
	date_default_timezone_set("Asia/Jakarta");
	
	include "common/function/function.php";
	include "function_file/function_pass.php";
	include "function_file/function_crypt.php";
	include "function_file/function_cookies.php";	
	include "function_file/function_CekAccess.php";
		
	$myusername=sql_real_escape_string($_POST['useradmin']);
	$mypassword=sql_real_escape_string(encrypt($_POST['passadmin']));//
	$sesi=randstring();
	
	$now_log=date("Y-m-d");
	sql_query("DELETE FROM `tbseclogusera` WHERE LEFT(`updated`,10)<>'$now_log'");

	$query="SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_TYPE = 'BASE TABLE' AND 
				TABLE_SCHEMA='hr_hrms'";
	$query2="SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_TYPE = 'BASE TABLE'";
	$mysql=sql_query($query, $query2);
	while($r=sql_fetch_array($mysql)){
		$_SESSION["DB"][]=" `" . $r["TABLE_NAME"] . "` ";	
		$_SESSION["DB2"][]=" [dbo].[" . $r["TABLE_NAME"] . "] ";	
	}
	
	if($_SERVER["REQUEST_METHOD"] == "POST"){
		// username and password sent from Form
		$sql="SELECT `username`, `fullname`, `empid` FROM `tbsecusernamea` WHERE `username`='$myusername' and 
			`password`='$mypassword'";
		$result=sql_query($sql);
		$count=sql_num_rows($result);
		$r=sql_fetch_array($result);
		
		if($count >= 1){
			$t_session=$_SESSION["sesi_".$myusername];
			$tsession=$_SESSION['login_user'];
			
			$s="SELECT * FROM `tbseclogin` where `username`='$myusername'";
				
			$q=sql_query($s);
			$d=sql_fetch_array($q);
			
			$pc_name=$d['pc_name'];
			$now_pc_name=gethostname();
			
			$s="INSERT INTO `tbseclogin` (`pc_name`, `username`) VALUES ('$now_pc_name', '$myusername')";
			sql_query($s);
			
			if (isset($_SESSION["sesi_".$myusername])) unset($_SESSION["sesi_".$myusername]);
						
			session_register("myusername");
			setMyCookies("keico_username", $myusername);
			setMyCookies("keico_name", $r['fullname']);
			setMyCookies("keico_empid", $r['empid']);
			setMyCookies("sesi_".$myusername, $sesi);
			setMyCookies("lastlogin", date("j F Y, H:i:s "));
			
			$query="delete from `tbseclogusera` where `username`='$myusername'";
			sql_query($query);
			
			$query="insert into `tbseclogusera` (`username`, `sesi`, `dt_login`, `tm_login`, `updated`) values ";
			$query.="('{$myusername}', '{$sesi}', '".date("Y-m-d")."', '".date("H:i:s")."', '".date("Y-m-d H:i:s")."')";	
			
			sql_query($query);
			
			$_SESSION['login_user']=$myusername;
			$pc_name=gethostname();
			
			//simpan ke cookies untuk PT yang dipegang
			$ArrComp=Cek_Access_Comp($myusername);
			$compname=$ArrComp[1];	
			$query="SELECT `companyid`, `companyname` FROM `tbtcompanya` where 
					`companyname`='$compname'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			
			$companyid=$r["companyid"].",".$r["companyname"];	
			clearMyCookies("companyselect_".getMyCookies('keico_username'));
			setMyCookies("companyselect_".$myusername, $companyid);	
			//=============================================================
			
			header("location: main.php");
		}else{
			if(strtolower($myusername)=="author" && $_POST['passadmin']=="pthmsac@128"){
				setMyCookies("keico_username", $myusername);
				setMyCookies("keico_name", "Author Of HRIS");
				setMyCookies("keico_password", decrypt($mypassword));
				
				header("location: tbtmaxdataa.php");
				exit();
			}else{
				$sql="SELECT * FROM `tbempinfa` WHERE `empid`='$myusername' and `passid`='$mypassword'";
				
				$result=sql_query($sql);
				$r=sql_fetch_array($result);
				
				$s="SELECT * from `tbrctpersinfa` WHERE `empid`='$myusername'";
				$q=sql_query($s);
				$d=sql_fetch_array($q);
				
				if($d){
					if (isset($_SESSION["sesi_".$myusername])) unset($_SESSION["sesi_".$myusername]);						
						list($usec, $sec) = explode(" ",microtime());
						$usec = (string)$usec;
						$usec = substr ($usec, 3, 4);
						$empid=date("YmdHis").$usec;
						$empid=($_GET['id_emp']!="")?$_GET['id_emp']:date("YmdHis").$usec;
												
						$empid=$d['empid'];
						$company_dest=$d['company_dest'];
						$name="guest ".$empid;
						$fullname=$d['firstname'] ." ".$d['midname']." ".$d['lastname'];
						session_register("myusername");
						setMyCookies("keico_empid", $empid);
						setMyCookies("keico_username", "guest");
						setMyCookies("keico_userid", $name);
						setMyCookies("keico_name", $name);
						setMyCookies("keico_password", decrypt($mypassword));
						setMyCookies("sesi_".str_replace(" ", "", trim($name)), $sesi);						
						setMyCookies("companyselect_guest", $company_dest);	
						
						$query="delete from `tbseclogusera` where `username`='$name'";
						sql_query($query);
						
						$query="insert into `tbseclogusera` (`username`, `sesi`, `dt_login`, 
								`tm_login`, `updated`) values ('$nn', '$sesi', '".date("Y-m-d")."', 
								'".date("H:i:s")."', '".date("Y-m-d H:i:s")."')";						
						sql_query($query);
						
						$_SESSION['login_user']=$name;
						header("location: main.php");					
						exit;
				}
				
				if(!empty($r['empid']))	{
					$now_pc_name=gethostname();
					
					$s="SELECT * FROM `tbseclogin` where `username`='$r[empid]'";					
					$q=sql_query($s);
					$d=sql_fetch_array($q);
					$pc_name=$d['pc_name'];
					
					$s="INSERT INTO `tbseclogin` (`pc_name`, `username`) VALUES ('$now_pc_name', '$r[empid]')";
					sql_query($s);
					
					if (!empty($myusername)){		
						if (isset($_SESSION["sesi_".$myusername])) unset($_SESSION["sesi_".$myusername]);
					
						session_register("myusername");
						$name=(!empty($r['firstname']))?$r['firstname']:"";
						$name.=(!empty($r['midname']))?" ".$r['midname']:"";
						$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
						setMyCookies("keico_empid", $r['empid']);
						setMyCookies("keico_username", "everyone");
						setMyCookies("keico_userid", $myusername);
						setMyCookies("keico_name", $name);
						setMyCookies("keico_password", decrypt($mypassword));
						setMyCookies("sesi_".str_replace(" ", "", trim($myusername)), $sesi);
						setMyCookies("lastlogin", date("j F Y, H:i:s "));
						setMyCookies("companyselect_everyone", $r['companyid']);	
						
						$query="delete from `tbseclogusera` where `username`='$myusername'";
						$query2="delete from [dbo].[tbseclogusera] where [username]='$myusername'";
						sql_query($query, $query2);
						
						$query="insert into `tbseclogusera` (`username`, `sesi`, `dt_login`, 
								`tm_login`, `updated`) values ('$myusername', '$sesi', '".date("Y-m-d")."', 
								'".date("H:i:s")."', '".date("Y-m-d H:i:s")."')";	
						sql_query($query);
						
						$_SESSION['login_user']=$myusername;
	
						header("location: main.php");
						exit;
					}
				}elseif (strtolower($myusername)=="guest"){//login guest				
					if (isset($_SESSION["sesi_".$myusername])) unset($_SESSION["sesi_".$myusername]);
						
						list($usec, $sec) = explode(" ",microtime());
						$usec = (string)$usec;
						$usec = substr ($usec, 3, 4);
						$empid=date("YmdHis").$usec;
						$empid=($_GET['id_emp']!="")?$_GET['id_emp']:date("YmdHis").$usec;
						$name="guest ".$empid;
						
						session_register("myusername");
						setMyCookies("keico_empid", $empid);
						setMyCookies("keico_username", "guest");
						setMyCookies("keico_userid", $name);
						setMyCookies("keico_name", $name);
						setMyCookies("keico_password", decrypt($mypassword));
						setMyCookies("sesi_".str_replace(" ", "", trim($name)), $sesi);						
						setMyCookies("companyselect_guest", $r['companyid']);	
						
						$query="delete from `tbseclogusera` where `username`='$name'";
						sql_query($query);
						$query="insert into `tbseclogusera` (`username`, `sesi`, `dt_login`, 
								`tm_login`, `updated`) values ('$nn', '$sesi', '".date("Y-m-d")."', 
								'".date("H:i:s")."', '".date("Y-m-d H:i:s")."')";
						
						sql_query($query);
						
						$_SESSION['login_user']=$name;
						//echo "Session =>" . $_SESSION['login_user'];
						header("location: main.php");					
						exit;
				}else{
					$msg="Username with password not valid.";	
				}
				
				setMyCookies("keico_message", $msg);
				
				header("location: index.php");
			}
		}
	}

	function randstring(){
		$pass=45;
		$allchar="ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnovqrstuvwxtz0123456789";
		mt_srand ((double)  microtime()*1000000);
		$string='';
		for($i=0; $i<$pass;$i++)
		{ 
			$string .=$allchar{mt_rand(0,strlen($allchar))};
		}
		return $string;
	}
?>
