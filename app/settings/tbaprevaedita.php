<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprevaedita.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="KPI Editor";
	
	// if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprevaa.php"); exit;}
	
	if($action == "back"):
		$idkpi=getMyCookies("idappraisal");
		$datefr=getMyCookies("dt1appraisal");
		$datetl=getMyCookies("dt2appraisal");
	else:
		$idkpi=getMyCookies("idkpiatts");
		$datefr=getMyCookies("datefratts");
		$datetl=getMyCookies("datetlatts");
	endif;
	
	$query="SELECT * FROM `tbempinfa` where `empid`='$idkpi'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$Fullname=$r['firstname']." ".$r['midname']." ".$r['lastname'];
	
	$empid=$r['empid'];
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$row=sql_fetch_array($mysql);
	
	if($row){
		$name=$row['firstname'];
		$name.=(!empty($row['midname']))?" ".$row['midname']:"";
		$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";			
	}
	
	$companyid=$r['companyid'];
	$divisionid=$r['divisionid'];
	$deptid=$r['deptid'];
	$titleid=$r['titleid'];
	$positionid=$r['positionid'];
	$assessment=$r['assessment'];
	$dt1=$r['datefr'];
	$dt2=$r['datetl'];
	$startdate_month=substr($dt1, 5, 2);
	$startdate_years=substr($dt1, 0, 4);
	$enddate_month=substr($dt2, 5, 2);
	$enddate_years=substr($dt2, 0, 4);
	
	emptyCookies();
	
	if($_POST["btnnext"]){
		$maxData=$_POST['maxData'];
		$eva_id=$_POST['idkpi'];
		$evaplid=date("YmdHis");
		
		sql_query("DELETE FROM `tbaprevaplanninga` WHERE `eva_id`='$eva_id'");
		
		for($a=1;$a<=$maxData;$a++){
			if($_POST['chk'.$a]=="on"){
				$apr_id=$_POST['tid'.$a];
				$evaplid2=$evaplid.$a;
				$S="INSERT INTO `tbaprevaplanninga` (`evaplid`, `eva_id`, `apr_id`) VALUES ('$evaplid2', '$eva_id', '$apr_id')";
				
				sql_query($S);
			}
		}
	}else if($_POST["btncancel"]){
		emptyCookies();
		
		echo "
			<script language='javascript'>
			window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprevaa.php';
			</script>
			";
		exit;
	}
	
	function emptyCookies(){
		clearMyCookies("idappraisal");
		clearMyCookies("empappraisal");
		clearMyCookies("nameappraisal");
		clearMyCookies("companyappraisal");
		clearMyCookies("divisionappraisal");
		clearMyCookies("positionappraisal");
		clearMyCookies("deptappraisal");
		clearMyCookies("titleappraisal");
		clearMyCookies("assessmentappraisal");
		clearMyCookies("dt1appraisal");
		clearMyCookies("dt2appraisal");		
	}
	
	if ($empid=="*" || empty($empid)){$empid="*"; $name="*";}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Competency Editor -> Step 1</title>
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">( Edit KPI ( Step 1 / 3 )</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprevaedita.php&idkpi=<?php echo $idkpi;?>" name="frmAprsl">
  <table width="900" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td><table width="900" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="25" colspan="2" valign="top" class="title_in_box1">KPI Request :</td>
        </tr>
        <tr>
          <td width="124" height="25"><strong>Employee ID</strong></td>
          <td width="762"><strong>
            <input type="text" name="idkpi" id="idkpi" value="<?php echo $idkpi;?>" readonly style="background:#FFF"/>
          </strong></td>
        </tr>
    <tr>
      <td><strong>Name</strong></td>
      <td><strong>
        <input type="text" name="name" value="<?php echo $Fullname; ?>" readonly size="32"/ style="background:#FFF">
      </strong></td>
    </tr>
   
    <tr>
          <td height="40">&nbsp;</td>
          <td bgcolor="#FFFFFF"><input type="submit" name="btnnext" id="btnnext" class="button_add" value="Save">
            <input type="submit" name="btncancel" id="btncancel" class="button_delete" value="Cancel"></td>
        </tr>
      </table></td>
    </tr>
  </table>
  <div style="overflow:auto; max-height:430px; width:650px">
          <table width="800" border="1" cellspacing="2" cellpadding="2">
            <tr bgcolor="#F2F9FF">
              <td width="35" height="27" align="center">&nbsp;</td>
              <td width="82" align="center"><strong>User ID</strong></td>
              <td width="146" align="center"><strong>Name</strong></td>
              <td width="155" align="center"><strong>Department</strong></td>
              <td width="155" align="center"><strong>Title</strong></td>
              <td width="68" align="center"><strong>Card ID</strong></td>
            </tr>
            <?php
				$n=0;
				$s_empid="SELECT * FROM `tbempinfa` WHERE `empstsid` <> '3,Not Active' order by `firstname` ASC ";
				$q_empid=sql_query($s_empid);
				
				while($r=sql_fetch_array($q_empid)){
					$F_id=$r['empid'];
					$S_eval="SELECT * FROM `tbaprevaplanninga` WHERE `eva_id`='$idkpi' AND `apr_id`='$F_id'";
					$Q_eval=sql_query($S_eval);
					$D_eval=sql_fetch_array($Q_eval);
					
					$dnow=date("Y-m-d");
					$S_apr="SELECT  * FROM `tbapredita` WHERE `datefr`<='$dnow' AND `datetl`>='$dnow'";
					$Q_apr=sql_query($S_apr);
					$C_apr=sql_num_rows($Q_apr);
					
					
					
					if($D_eval && $C_apr >= 1){
						$Slctd="checked='checked'";
					}else{
						$Slctd="";
					}
					$n++;
	  		?>
            <tr bgcolor="<?php echo $bgcolor;?>" onMouseOver="this.style.cursor='pointer'">
              <td  height="27" align="center"><input <?php echo $Slctd;?> name="chk<?php echo $n;?>" id="chk<?php echo $n;?>" type="checkbox"><input name="userid<?php echo $n;?>" type="hidden" value="<?php echo $r['userid'];?>"></td>
              <td style="padding-left:10px;"><?php echo $r['empid'];?><br /><input type="hidden" value="<?php echo $r['empid'];?>" name="tid<?php echo $n;?>"/></td>
              <td  style="padding-left:10px;"><?php echo $r['firstname'].' '.$r['midname'].' '.$r['lastname'];?><br /></td>
              <td  style="padding-left:10px;"><?php echo $r['deptid'];?><br /></td>
              <td  style="padding-left:10px;"><?php echo $r['titleid'];?><br /></td>
              <td  style="padding-left:10px;"><?php echo $r['cardid'];?><br /></td>
            </tr>
            <?php
		}
	  ?>
			<input type="hidden" name="maxData" value="<?php echo $n;?>"/>
          </table>
        </div>
</form>
</body>
</html>