<?php 
	session_start(); 
	include "common/function/function.php";
	include "function_file/function_getsys.php";
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$ff=explode(",",$companyids);

	$query="SELECT * FROM `hr_atts`.`tbtcompanya` where `companyid`='$ff[0]'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$companyid=$r["companyid"];
	$companyname=strtoupper($r["companyname"]);	
	
	if (strtolower($keico_username)<>"admin" && strtolower($keico_username)<>"guest"){
		if (strtolower($keico_username)=="everyone"){
			$query="select * from `hr_emp`.`tbempinfa` where `empid`='".getMyCookies("keico_empid")."'";
			$mys=sql_query($query);
			$r=sql_fetch_array($mys);
			$empid=$r['empid'];
		}else{			
			$query="select * from `hr_sec`.`tbsecusernamea` where `username`='$keico_username'";
			$mys=sql_query($query);
			$r=sql_fetch_array($mys);
			$empid=$r['empid'];
		}
	}

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<script type="text/javascript" src="stlib.js"></script>
<link rel="stylesheet" href="assets/css/bootstrap.css"/>
<link rel="stylesheet" href="style/styles_side_menu.css">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<style>
	body {
		background-color:#116B8D;
	}
	

</style>
<body>
<?php echo $grabber;?>
<!--initiate accordion-->
<script type="text/javascript">
	$(function() {	
	    var menu_ul = $('.menu > li > ul'),
	           menu_a  = $('.menu > li > a');
	    
	    menu_ul.hide();
	
	    menu_a.click(function(e) {
	        e.preventDefault();
	        if(!$(this).hasClass('active')) {
	            menu_a.removeClass('active');
	            menu_ul.filter(':visible').slideUp('normal');
	            $(this).addClass('active').next().stop(true,true).slideDown('normal');
	        } else {
	            $(this).removeClass('active');
	            $(this).next().stop(true,true).slideUp('normal');
	        }
	    });
	
	});
</script>
<!--
<span class="courier">&nbsp;&nbsp;&nbsp;&nbsp;
	<?php if (strtolower($keico_username)<>"admin" && strtolower($keico_username)<>"guest"){ ?>
    	<img src="function_file/function_setimage.php?action=employee&id=<?php echo $empid;?>" alt="Images Employee"  title="Images Employees" width="100" height="125" style="border:#CCC 1px solid" longdesc="image/default.jpg" />	
    <?php }elseif (strtolower($keico_username)=="admin"){?>
		<img src="function_file/function_setimage.php?action=company&amp;id=<?php echo $companyid;?>" width="110" height="125" title="COMPANY LOGO" /><?php }?>
</span>-->
<script type="text/javascript" language="javascript">
parent.frames["top"].document.getElementById("contentFrame").cols="0, *";
</script>

</body>
</html>

