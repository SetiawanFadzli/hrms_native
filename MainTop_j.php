<?php 
	//session_start();
	// include_once 'common.php';
	ob_start();	
	
	
	set_time_limit(3600);
	
	include 'common/function/function.php';
	include "function_file/function_crypt.php";
	include 'function_file/function_cookies.php';
	include "function_file/function_sec.php";
	require "function_file/function_CekAccess.php";
	
	//$username=str_replace(" ", "", trim(getMyCookies('keico_username')));
    $username=getMyCookies('keico_username');

	$modulename=array(1 => "organization", "employee", "attendance", "payroll", "benefit", "reimburse", 
					  	   "training", "recruitment", "appraisal","equipment", "notification", "admin", 
						   "maintenance","settings");
    $modulelnk=array(1 => "MainLeftOrg.php", "MainLeftEmp.php", "MainLeftTas.php", "MainLeftPays.php", "MainLeftBenefit.php", 
						   "MainLeftReimburse.php", "MainLeftTraining.php", "MainLeftRecruit.php", "MainLeftAppraisal.php", 			
						   "MainLeftEquip.php", "MainLeftNotifi.php", "MainLeftAdmin.php", "MainLeftMainten.php", 
						   "MainLeftSettings.php");	
	
	//baca company yang dipilih			
	if ($_GET["action"] == "change"){
		clearMyCookies("companyselect_".getMyCookies('keico_username'));
		setMyCookies("companyselect_".getMyCookies('keico_username'), $_GET['id']);	
		
		$pageactive=getMyCookies("pageactive_".getMyCookies('keico_username'));
		echo "<script language='javascript'>parent.top.location ='Main.php'; </script>";	
		//echo "<script language='javascript'>main.frame.location.href ='$pageactive'; 
	}		 
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	list($idcompany, $namecompany)=explode(",", $companyids);
	
	$query="SELECT `imagedir`, `imgWidth`, `imgHeight`, `imgBorder`, `imgTop2`, `imgLeft2` FROM 
			`tbtcompanya` WHERE `companyid` = '{$idcompany}'"; 
	$result=sql_query($query);
	$r=sql_fetch_array($result);
	
	$compimg=$r["imagedir"];	
	$imgWidth=$r["imgWidth"];
	$imgHeight=$r["imgHeight"];
	$imgBorder=$r["imgBorder"];
	$imgLeft2=$r["imgLeft2"];
	$imgTop2=$r["imgTop2"];
	
	if(str_replace("px", "", $imgHeight) > 100) $imgHeight="100px";	
	
	if(trim($imgWidth) == "") $imgWidth="100px";
	if(trim($imgHeight) == "") $imgHeight="100px";
	if(trim($imgLeft2) == "") $imgLeft2="60px";
	if(trim($imgTop2) == "") $imgTop2="35px";
	
	if(str_replace("px", "", $imgWidth) == 100) $imgLeft="65px"; 
	if(str_replace("px", "", $imgWidth) == 150) $imgLeft="40px"; 
	
	$imgHeight=str_replace("px", "", $imgHeight) - 10 . "px";	
	$imgWidth=str_replace("px", "", $imgWidth) - 10 . "px";	
	
	$sql="SELECT `viewsalary`, `grpmenuaccessa` FROM `tbsecusernamea` WHERE `username`='$username'";
	$result=sql_query($sql);
	$r=sql_fetch_array($result);
	$vwsly=$r['viewsalary'];
	
	if($r['grpmenuaccessa']!=""){
		$n=0;
		$thisuser=$r['grpmenuaccessa'];
		$query="select `delete`, `update`, `read`, `write`, `approval`, `publish`, `valuemenu` from `tbsecmenuaccessa` 
				where `grpmenuaccessa`='$thisuser' and `statusmenu`='3sub' and `via`='web' order by `valuemenu` ASC";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$n++;
			
			$URI=$r['valuemenu'];			
			$find=stristr($URI , "?");
			
			if(!empty($find)){
				$params=substr($find, 1, strlen($URI) - 1);
				$param=explode("&", str_replace("&amp;", "&", $params));
				
				for($i=0; $i < count($param); $i++){
					$values=explode("=", $param[$i], 2);	
					$arrParam[strtolower($values[0])]=strtolower($values[1]);
				}
				
				$menu=$arrParam["menu"];
			}else{
				$menu=$URI;
			}
			
			$arrmenu[$n]=strtolower($menu);
			$arrmenudel[$n]=strtolower($r['delete']);
			$arrmenuupd[$n]=strtolower($r['update']);
			$arrmenuread[$n]=strtolower($r['read']);
			$arrmenuwrt[$n]=strtolower($r['write']);
			$arrmenuapp[$n]=strtolower($r['approval']);
			$arrmenupub[$n]=strtolower($r['publish']);
		}
		sql_free_result($mysql);
		
		$n=0;		
		$query="select `read`, `imagesmenu`, `valuemenu`, `modulename` from `tbsecmenuaccessa` where 
				`grpmenuaccessa`='$thisuser' and `statusmenu`='1module' and `via`='web' order by `modulename` ASC";
		$mysql=sql_query($query);	
		
		while($r=sql_fetch_array($mysql)){
			$fnd=@array_search(strtolower($r['modulename']), $modulename);
			
			if($fnd > 0){
				$allowmenu[$fnd]=strtolower($r['read']);
				$imgmenu[$fnd]=$r['imagesmenu'];
				$lnkmenu[$fnd]=$r['valuemenu'];
			}
		}
		sql_free_result($mysql);	
	
		$_SESSION['arrmenu_'.$username]=$arrmenu;
		$_SESSION['arrmenudel_'.$username]=$arrmenudel;
		$_SESSION['arrmenuupd_'.$username]=$arrmenuupd;
		$_SESSION['arrmenuread_'.$username]=$arrmenuread;
		$_SESSION['arrmenuwrt_'.$username]=$arrmenuwrt;
		$_SESSION['arrmenuapp_'.$username]=$arrmenuapp;
		$_SESSION['arrmenupub_'.$username]=$arrmenupub;
	}	
	//echo $thisuser;
	if (strtolower($username)=="everyone" || strtolower($username)=="guest"){
		$n=0;
		$query="select `delete`, `update`, `read`, `write`, `approval`, `publish`, `valuemenu` from `tbsecmenuaccessa` 
				where `grpmenuaccessa`='".$username."' and `statusmenu`='3sub' and `via`='web' order by `valuemenu`
				ASC";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$n++;
			
			$URI=$r['valuemenu'];			
			$find=stristr($URI , "?");
			
			if(!empty($find)){
				$params=substr($find, 1, strlen($URI) - 1);
				$param=explode("&", str_replace("&amp;", "&", $params));
				
				for($i=0; $i < count($param); $i++){
					$values=explode("=", $param[$i], 2);	
					$arrParam[strtolower($values[0])]=strtolower($values[1]);
				}
				
				$menu=$arrParam["menu"];
			}else{
				$menu=$URI;
			}
			
			$arrmenu[$n]=strtolower($menu);
			$arrmenudel[$n]=strtolower($r['delete']);
			$arrmenuupd[$n]=strtolower($r['update']);
			$arrmenuread[$n]=strtolower($r['read']);
			$arrmenuwrt[$n]=strtolower($r['write']);
			$arrmenuapp[$n]=strtolower($r['approval']);
			$arrmenupub[$n]=strtolower($r['publish']);
		}
		sql_free_result($mysql);
		
		$query="select `modulename`, `read`, `imagesmenu`, `valuemenu` from `tbsecmenuaccessa` where 
				`grpmenuaccessa`='".getMyCookies('keico_username')."' and `statusmenu`='1module' and
				`via`='web' order by `modulename` ASC";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$fnd=intval(@array_search(strtolower($r['modulename']), $modulename));
			if($fnd > 0){
				$allowmenu[$fnd]=strtolower($r['read']);
				$imgmenu[$fnd]=$r['imagesmenu'];
				$lnkmenu[$fnd]=$r['valuemenu'];
			}
		}
		sql_free_result($mysql);
		
		$_SESSION['arrmenu_'.$username]=$arrmenu;
		$_SESSION['arrmenudel_'.$username]=$arrmenudel;
		$_SESSION['arrmenuupd_'.$username]=$arrmenuupd;
		$_SESSION['arrmenuread_'.$username]=$arrmenuread;
		$_SESSION['arrmenuwrt_'.$username]=$arrmenuwrt;
		$_SESSION['arrmenuapp_'.$username]=$arrmenuapp;
		$_SESSION['arrmenupub_'.$username]=$arrmenupub;
	}	
	$n=0;
	$query="select `holidaydate`, `calculation`, `descr` from `tbtholidaya`";
	$mysql=sql_query($query);
	
	while($row=sql_fetch_array($mysql)){
		if($row['holidaydate']!="0000-00-00" && $row['holidaydate'] != null){
			for($i=0;$i<intval($row['calculation']);$i++){
				$n++;
				$y=substr($row['holidaydate'], 0, 4);
				$m=substr($row['holidaydate'], 5, 2);
				$d=substr($row['holidaydate'], 8, 2);
				$dtnew=date("Y-m-d", mktime(0, 0, 0, $m, $d + $i, $y));
				$arrdate[$n]=$dtnew;
				$arrholiday[$n]=$row['descr'];
			}
		}
	}
	sql_free_result($mysql);	
	
	$_SESSION['arrdate_'.$username]=$arrdate;
	$_SESSION['arrholiday_'.$username]=$arrholiday;
	
	$n=0;	
	$query="select `shiftday`, `shiftworkname`, `shiftgroup` from `tbtshifta` where `tbtshifta`.`shiftworktype` 
			= 'off' order by `shiftday` asc";
	$mysql=sql_query($query);
	while($row=sql_fetch_array($mysql)){
		$n++;
		$arrcurrent[$n]=strtolower($row['shiftday']).strtolower($row['shiftworkname']).strtolower($row['shiftgroup']);
	}
	sql_free_result($mysql);
		
	$_SESSION['currentholiday_'.$username]=$arrcurrent;	
	$_SESSION['viewsalary_'.$username]=$vwsly;;
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>HRIS SYSTEM -&gt; HEADER</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" media="screen" href="common/style/superfish.css" />
<link rel="stylesheet" type="text/css" media="screen" href="common/style/colorbox.css" />
<link rel="stylesheet" type="text/css" media="screen" href="common/style/bootstrap.css"/>

<script type="text/javascript" src="common/script/jquery-1.9.1.min.js"></script>
<script type="text/javascript" src="common/script/jquery-migrate-1.1.1.min.js"></script>
<script type="text/javascript" src="common/script/time_refresh_text.js"></script>
<script type="text/javascript" src="common/script/superclick.js"></script>
<script type="text/javascript" src="common/script/bootstrap-tooltip.js"></script>
<script type="text/javascript" src="common/script/bootstrap-popover.js"></script>
<script type="text/javascript" src="common/script/application.js"></script>
<script type="text/javascript" src="common/script/jquery.colorbox-min.js"></script>
<script type="text/javascript">
    //mendeklarasikan variabel
    var pijaronline;
    var rfunc;
    var module;
    cek=1;
    ss=0;
    ns=0;

    function setCookie(c_name,value){
        var exdate = new Date();
        exdate.setDate(exdate.getDate() + 3600);
        var c_value = escape(value);
        document.cookie = c_name + "=" + c_value;
	}

    //window.setTimeout("delayTitle()",2500)
    function waktu() {
        pijaronline = setTimeout( "waktu()", 1000);
        waktuku = new Date();

        var dayarray = new Array("Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday");
        var montharray = new Array("January","February","March","April","May","Juni","July","August","September","October","November","December");

       // Mengambil Nilai Waktu
        hari=waktuku.getDay();
        tgl=waktuku.getDate();
        bln=waktuku.getMonth();
        thn=waktuku.getFullYear()

        jam   = waktuku.getHours();
        menit = waktuku.getMinutes();
        detik = waktuku.getSeconds();

        // Mengatur format waktu
        if (jam < 10)   jam   = "0" + jam;
        if (menit < 10) menit = "0" + menit;
        if (detik < 10) detik = "0" + detik;

        // Mengatur variabel isi/content
        $("#container .footer .curtime").html("<b>" + " <?php echo "Welcome : " . ucwords(getMyCookies('keico_name'))."&nbsp;&nbsp;&nbsp;&nbsp;| "; ?>" + dayarray[hari]+ " | "+montharray[bln] + " " + tgl + ", " + thn + " | " + jam + ":" + menit + ":" + detik + "</b>");
    }
   
    function fi(){
  	    $("div").filter("#welcome").fadeIn("slow");
    }

    function fo(){
		$("div").filter("#welcome").fadeOut("slow");
	}
   
    function delayTitle(){
	   	ss=ss+1;
		if (ss==2 && cek==0){
			cek=1;
			rfunc=fi();
			ss=0;		
			ns=ns+1;
			if (ns==1){
				document.getElementById("welcome").innerHTML="WELCOME";
			}else if(ns==2){			
				document.getElementById("welcome").innerHTML="<?php echo strtoupper(getMyCookies('keico_name'));?>";
			}else if(ns==3){			
				document.getElementById("welcome").innerHTML="Welcome : <?php echo ucwords(getMyCookies('keico_name'));?>";
				ns=0;
			}
		}else if (ss==5 && cek==1){
			cek=0;
			rfunc=fo();
			ss=0;
		}
	
		setTimeout("delayTitle()", 500);
    }
  
    var stile = "top=150, left=250, width=400, height=800";
	
    function Popup(apri) {
		window.open(apri, "", stile);
    }
	
	$(document).ready(function(){	
		$(".iframe").colorbox({
			iframe:true, 
			fastIframe:false, 
			width:"95%", 
			height:"90%", 
			transition:"flat", 
			scrolling : true
		});
	});
	
	window.setTimeout('delayrefsystem()', 3000);
</script>
<style type="text/css" media="screen">	
	#wrap{
		min-width: 1350px;
		height: 114px;
		overflow: hidden;
		background-color: #116B8D;
		color: #FFF;
	}
	
	#container{
		width: 1340px;
		height: 105px;	
		margin-left: 10px;
	}
	
	#container:after{
		clear: both;	
	}
	
	#container .logo{
		float: left;
		width: 220px;
		height: 97px;
		line-height: 90px;
		text-align: center;
		background-color: #FFF; 	
		position: relative;
		-moz-border-radius: 0 0 0 15px;
		-webkit-border-radius: 0 0 0 15px;
		-khtml-border-radius: 0 0 0 15px;
		border-radius: 0 0 0 15px;
		behavior: url('js/PIE.js');
	}
	
	#container .logo img{
		border: 1px solid #FFF;
	}
	
	#container .content{
		float: left;
		width: 1040px;
		height: 100px;	
	}
	
	#container .header .menu{
		width: 1040px;
		height: 60px;
		background-color: #FFF;		
		position: relative;
		-moz-border-radius: 0 0 15px 0;
		-webkit-border-radius: 0 0 15px 0;
		-khtml-border-radius: 0 0 15px 0;
		border-radius: 0 0 15px 0;
		behavior: url('js/PIE.js');
	}
	
	#container .header .menu:after{
		clear: both;
	}
	
	#container .header .menu .nav{
		width: 900px;
		padding-top: 2px;
		height: 38px;
		float: left;
	}
	
	#container .header .menu .nav ul{
		margin: 0;
		width: 900px;
		list-style: none;
	}
	
	#container .header .menu .nav li{
		line-height: 50px;
		height: 50px;
		width: 64px;
		text-align: center;
		float: left;
	}
	
	#container .header .menu .nav li:hover{
		background-color: #D0D0D0;
	}
	
	#container .header .menu .nav-logo{
		padding-top: 3px;
		height: 57px;
		float: right;
	}
	
	#container .header .menu .nav-logo img{
		width: 130px;
		height: 40px;
		float: right;
	}
	
	#container .footer{
		float: left;
		height: 40px;
        font-size: 12px;
        font-family: tahoma, arial, helvetica;
	}

    #container .logo ul{
        display: none;
        font-size: 11px;
        text-align: left;
        position: absolute;
        margin-top: 7px;
        margin-left: 165px;
        max-height: 75px;
        overflow-y: scroll;
        background: #FFF;
        z-index: 999;
        padding: 10px 0;
        min-width: 250px;
        border: 1px solid #DEDEDE;
    }

    #container .logo li{
        padding: 0 20px 0 20px;
    }

    #container .logo li a{
        font-size: 11px;
        font-weight: bold;
    }
	
	#container .footer:after{
		clear: both;
	}
	
	#container .footer .notif{
		float: left;
		width: 270px;
		height: 37px;
		background-color: #FFF;	
		color: #000;
		text-align: center;
		position: relative;
		-moz-border-radius: 0 0 15px 0;
		-webkit-border-radius: 0 0 15px 0;
		-khtml-border-radius: 0 0 15px 0;
		border-radius: 0 0 15px 0;
		behavior: url('js/PIE.js');
	}
	
	#container .footer .notif #refsystem{
		margin: auto auto;
		margin-top: 5px;
		width: 95%;
		font-size: 12px;
		font-family: tahoma;
	}
	
	#container .footer .space{
		float: left;
		width: 15px;
		height: 15px;
		background-color: #FFF;
	}
	
	#container .footer .space .blank{
		width: 15px;
		height: 15px;
		background-color: #116B8D;
		position: relative;
		-moz-border-radius: 15px 0 0 0;
		-webkit-border-radius: 15px 0 0 0;
		-khtml-border-radius: 15px 0 0 0;
		border-radius: 15px 0 0 0;
		behavior: url('js/PIE.js');
	}
	
	#container .footer .curtime{
		float: left;
		width: 570px;
		height: 37px;
		line-height: 40px;
		text-align: center;
		color: #FFF;
	}
	
	#container .footer .menu-right{
		float: left;
		width: 165px;
		height: 37px;
		line-height: 40px;
		padding: 0 10px 0 0;
		text-align: right;
	}
	
	#container .footer .menu-right a{
		text-decoration: none;
	}
	#request{
		height:30px;
	}
</style>
</head>

<body onload="waktu();">
<form method="post" action="MainTop.php?action=change" name="frmTop" id="frmTop" enctype="multipart/form-data">
<div id="wrap">
	<div id="container">
			
			
        <div class="logo">
        	<?php
        		$li="<ul>";
				$comp = explode(",", $companyids);
				$compan = $comp[1];
                if (!empty($company)) $sql.=" AND (".$company.")";

				//if($username == 'everyone'){
				if(strtolower($username) != 'everyone'){
                    if(strtolower($username) != "admin"){
                        $company=str_replace("`tbempinfa`.`companyid`", "CONCAT(`companyid`, ',', `companyname`)", Cek_Access_ListComp("`tbempinfa`.`companyid`", $username));
                        if($company != "") $company=" WHERE (".$company.")";
                    } else {
                        $company="";
                    }

                    $query="SELECT `companyid`, `companyname` FROM `tbtcompanya`{$company} ORDER BY `levels` ASC";
				}else{
					$query="SELECT `companyid`, `companyname` FROM `tbtcompanya` where `companyname` = '$compan' ORDER
							BY `levels` ASC";
				}

				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql)){
					$value=$r["companyid"].",".$r["companyname"];
					$valuename=$r["companyname"];
					$ya=($value == $companyids)?" selected": "";
					$li.="<li><a href='MainTop.php?action=change&id={$value}' >".$valuename."</a></li>";
				}
        		$li.="</ul>";

                echo $li;
			?>
			<?php echo $compimd;?>
        	<img src="<?php echo $compimg; ?>" alt="Company Logo" style="width: <?php echo $imgWidth; ?>; height: <?php echo $imgHeight; ?>; border-radius:  <?php echo $imgBorder; ?>;" />
        </div>
		
        <div class="content">
        	<div class="header">
            	<div class="menu">
                	<div class="nav">
                	<?php 
						$n=0;
                        if(empty($thisuser)) $thisuser=$username;
                        echo "<ul>";
                        foreach($modulename as $module):
                            $n++;
                            if($allowmenu[$n] == "c"):
                                $query="SELECT `valuemenu` FROM `tbsecmenuaccessa` WHERE `statusmenu`='1Module'
                                        AND `modulename`='$module' AND `grpmenuaccessa`='$thisuser' AND `read`='c'
                                        AND `via`='web'";
                                $mysql=sql_query($query);
                                $r=sql_fetch_array($mysql);

                                echo "<li>
                                <a href=\"#\" onClick=\"parent.leftFrame.location='{$modulelnk[$n]}';parent.mainFrame.location='{$r["valuemenu"]}'\"><img src=\"{$imgmenu[$n]}\" width=\"55\" height=\"55\" border=\"0\" /></a></li>";
                            endif;
                        endforeach;
                        echo "</ul>";
					?>
                    </div>
                    <div class="nav-logo">
                   		<img src="images/keico2.png"/> 
                    </div>    

					
	
                </div>
            </div>
			
            <div class="footer">
				
                <div class="notif">
					<div id="refsystem" style="height:30px"></div>
                </div>
                <div class="space"><div class="blank"></div></div>
				<div class="menu-right">
                	<a href="main.php" target="_top" style="color:#fff;">Home</a>
					&nbsp; 
                    <img src="images/home.gif" style="width:18px; height:18px" title="Home" align="absmiddle" /> 
                    &nbsp; || &nbsp;
					<a href="index.php?action=logout" target="_top" style="color:#fff">
						Logout
					</a>
					&nbsp;
                    <img src="images/closed.png" style="width:18px; height:18px" title="Log Out" align="absmiddle" />
                </div>
                <div class="curtime"></div>
            </div>
        </div>
    </div>
</div>
<div id="eventrefreshtimerows"></div>
</form>
<script>
    $("#container .logo").click(function(){
        if($("#container .logo ul").css("display") == "none")
            $("#container .logo ul").fadeIn("slow");
        else
            $("#container .logo ul").fadeOut("slow");
    });

    $("#container .content").click(function(){
        if($("#container .logo ul").css("display") == "block") $("#container .logo ul").fadeOut("slow");
    });
</script>

</body>
</html>
<?php 
	ob_end_flush();
?>
