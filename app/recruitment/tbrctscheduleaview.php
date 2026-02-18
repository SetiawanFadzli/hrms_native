<?php
	include "function_file/function_getsys.php";
	getSystem();	
	
  	$valuemenu="tbrctschedulea.php";
  	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
  	$hal="Recruitment Schedule";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbrctschedulea.php");exit;}
	
	$query="select * from `tbrctinterviewa` where `id_interview` = '".$_GET['idinterview']."'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$empid=$r['empid'];
	$datefr=$r['date_interview'];
	$timefr=$r['timefr'];
	$timetl=$r['timetl'];
	$location=$r['location'];
	$list=$r['recruitid'];
	$lists=@explode(",", $list);
	
	$minute1=substr($timefr, 0, 2);
	$second1=substr($timefr, 3, 2);
	$minute2=substr($timetl, 0, 2);
	$second2=substr($timetl, 3, 2);
	
	$query="select * from `tbempinfa` where `empid` = '$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
						
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recruitment - Interview Schedule</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<script language="javascript" src="js/event_keypress.js"></script>
</head>

<body>
<p><span class="organization" style="font-size:11px">Recruitment -&gt; Interview Schedule View</p>
<form method="POST" name="frmTable" action="tbrctschedulea.php">
<table width="934" border="0">
  <tr>
    <th valign="top" class="asADS" style="padding:0" scope="row"><table width="457" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <th width="130" class="asADS" scope="row">Interviewer</th>
        <td width="327">&nbsp;</td>
      </tr>
      <tr>
        <th height="28" class="asADS" scope="row">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Emp ID</th>
        <td><input type="text" name="empid" id="empid" readonly value="<?php echo $empid; ?>" style="background:#FFFFFF"/></td>
      </tr>
      <tr>
        <td height="28"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Name</strong></td>
        <td><input name="name" type="text" id="name" size="25" maxlength="30" readonly value="<?php echo $name;?>" style="background:#FFFFFF"/></td>
      </tr>
      <tr>
        <th class="asADS" scope="row">&nbsp;</th>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <th height="28" class="asADS" scope="row">Date</th>
        <td height="22">
        <input name="datefr" type="text" id="datefr" style="background:#FFFFFF" size="17" readonly value="<?php echo $datefr;?>"></td>
      <tr>
        <th height="28" class="asADS" scope="row">Time</th>
        <td height="22">
          <input name="minute1" type="text" id="minute1" style="text-align:center;background:#FFFFFF" value="<?php echo $minute1;?>" size="3" maxlength="2" readonly>
          :
          <input name="second1" type="text" id="second1" style="text-align:center;background:#FFFFFF" value="<?php echo $second1;?>" size="3" maxlength="2" readonly>
          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <strong>To</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          <input name="minute2" type="text" id="minute2" style="text-align:center;background:#FFFFFF" value="<?php echo $minute2;?>" size="3" maxlength="2" readonly>
          :
          <input name="second2" type="text" id="second2" style="text-align:center;background:#FFFFFF" value="<?php echo $second2;?>" size="3" maxlength="2" readonly></td>
      </tr>
      <tr>
        <th valign="top" class="asADS" scope="row" style="padding-top:5px">Location</th>
        <td style="padding-top:5px"><textarea name="location" cols="30" rows="3" readonly id="location" style="background:#FFFFFF"><?php echo $location;?></textarea></td>
      </tr>
      <tr>
        <th height="35" valign="top" class="asADS" style="padding-top:5px" scope="row">&nbsp;</th>
        <td style="padding-top:5px"><input type="submit" name="back" id="back" value="  back  "></td>
      </tr>
    </table></th>
    <td width="473" valign="top" style="padding:0"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="25" valign="top" style="padding:3px"><strong>List Applicant</strong>
      </tr>
      <tr>
        <td style="padding:0;">
        <div style="height:350px; overflow:scroll" id="listinterview">
        <table width="568" border="1" cellspacing="2" cellpadding="2">
          <tr bgcolor="#F3F3F3">
            <td width="106" height="25"><strong>Recruit ID</strong></td>
            <td width="131"><strong>Name</strong></td>
            <td width="133"><strong>Position</strong></td>
            <td width="162"><strong>Title</strong></td>
            </tr>
          <?php
				for($i=0;$i<count($lists);$i++){
					$rctid2[$i]=$lists[$i];
					$query="select * from `tbrctpersinfa` where `empid` = '".$rctid2[$i]."'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
						
					$rctname2[$i]=$r['firstname'];
					$rctname2[$i].=(!empty($r['midname']))?" ".$r['midname']:"";
					$rctname2[$i].=(!empty($r['lastname']))?" ".$r['lastname']:"";
						
					$rctposition2[$i]=$r['positionid'];
					$rcttitle2[$i]=$r['titleid'];
				}
				
				if(!empty($list)){			
					for($i=0;$i<count($lists);$i++){
		  ?>
          <tr id="list1<?php echo $i;?>" onMouseOver="changeBG('list1<?php echo $i;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list1<?php echo $i;?>', 0);">
            <td height="25" align="center" style="padding:0"><input name="rctid<?php echo $i;?>" type="text" id="rctid<?php echo $i;?>" style="font-size:9px; background:#FFF" size="18" readonly value="<?php echo $rctid2[$i];?>"></td>
            <td align="center" style="padding:0"><input name="rctname<?php echo $i;?>" type="text" id="rctname<?php echo $i;?>" style="font-size:9px; background:#FFF" size="25" readonly value="<?php echo $rctname2[$i];?>"></td>
            <td align="center" style="padding:0"><input name="rctposition<?php echo $i;?>" type="text" id="rctposition<?php echo $i;?>" style="font-size:9px; background:#FFF" size="25" readonly value="<?php echo $rctposition2[$i];?>"></td>
            <td align="center" style="padding:0"><input name="rcttitle<?php echo $i;?>" type="text" id="rcttitle<?php echo $i;?>" style="font-size:9px; background:#FFF" size="30" readonly value="<?php echo $rcttitle2[$i];?>"></td>
            </tr>
          <?php		
					}
				}
		  ?>
        </table>
        </div>
        </td>
      </tr>
    </table></td>
  </tr>
  </table>
</form>
</body>
</html>