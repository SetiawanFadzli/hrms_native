<?php
	include "function_file/function_getsys.php";
	getSystem();	
	
	$valuemenu="tbtrarequestavieew.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Request Training View";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$query="select * from `hr_tra`.`tbtrarequesta` where `norequest` = '".$_GET['norequest']."'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$empid=$r['empid'];
	$name=$r['name'];
	$companyid=$r['companyid'];
	$divisionid=$r['divisionid'];
	$deptid=$r['deptid'];
	$titleid=$r['titleid'];
	$positionid=$r['positionid'];
	$topic=$r['topic'];
	$datefr=$r['datefr'];
	$datetl=$r['datetl'];
	$typetra=$r['typetra'];
	$location=$r['location'];
	$list=$r['attendee'];
	$list2=$r['names'];
	$list3=$r['title_attendee'];
	$list4=$r['position_attendee'];
	$pur1=$r['purpose1'];
	$pur2=$r['purpose2'];
	$lists=@explode(",", $list);
	$lists2=@explode(",", $list2);
	$lists3=@explode(",", $list3);
	$lists4=@explode(",", $list4);
	$purposes1=@explode("^", $pur1);
	$purposes2=@explode("^", $pur2);
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Request Training View</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<script language="javascript" src="js/event_keypress.js"></script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization" style="font-size:11px">Request Training View</span></p>
<form method="POST" name="frmTable" action="tbtralistrequesta.php">
<table width="934" border="0">
  <tr>
    <th valign="top" class="asADS" style="padding:0" scope="row"><table width="457" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <th width="130" class="asADS" scope="row">Request By</th>
        <td width="327">&nbsp;</td>
      </tr>
      <tr>
        <th height="28" class="asADS" scope="row">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Emp ID</th>
        <td style="padding:0"><input type="text" name="empid" id="empid" readonly="readonly" value="<?php echo $empid; ?>" style="background:#FFFFFF"/></td>
      </tr>
      <tr>
        <td height="28" style="padding:0"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Name</strong></td>
        <td style="padding:0"><input name="name2" type="text" id="name2" size="35" readonly="readonly" style="background:#FFF" value="<?php echo $name;?>"></td>
      </tr>
      <tr>
        <td height="28" style="padding:0"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Company</strong></td>
        <td style="padding:0"><input name="companyid" type="text" id="companyid" size="40" readonly="readonly" style="background:#FFF" value="<?php echo $companyid;?>"></td>
      </tr>
      <tr>
        <td height="28" style="padding:0"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Division</strong></td>
        <td style="padding:0"><input name="divisionid" type="text" id="divisionid" size="40" readonly="readonly" style="background:#FFF" value="<?php echo $divisionid;?>"></td>
      </tr>
      <tr>
        <td height="28" style="padding:0"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Department</strong></td>
        <td style="padding:0"><input name="deptid" type="text" id="deptid" size="40" readonly="readonly" style="background:#FFF" value="<?php echo $deptid;?>"></td>
      </tr>
      <tr>
        <td height="28" style="padding:0"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Title</strong></td>
        <td style="padding:0"><input name="titleid" type="text" id="titleid" size="40" readonly="readonly" style="background:#FFF" value="<?php echo $titleid;?>"></td>
      </tr>
      <tr>
        <td height="28" style="padding:0"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Position</strong></td>
        <td style="padding:0"><input name="positionid" type="text" id="positionid" size="40" readonly="readonly" style="background:#FFF" value="<?php echo $positionid;?>"></td>
      </tr>
      <tr>
        <th class="asADS" scope="row">&nbsp;</th>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <th height="28" class="asADS" scope="row">Topic</th>
        <td height="22" style="padding:0"><input name="topic" type="text" id="topic" style="background:#FFF" value="<?php echo $topic;?>" size="35" readonly="readonly"></td>
      </tr>
      <tr>
        <th height="28" class="asADS" scope="row">Date</th>
        <td height="22" style="padding:0">
        <input name="datefr" type="text" id="datefr" style="background:#FFFFFF" size="17" readonly="readonly" value="<?php echo $datefr;?>">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <strong>To</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input name="datefr2" type="text" id="datefr2" style="background:#FFFFFF" size="17" readonly="readonly" value="<?php echo $datetl;?>"></td>
      </tr>
      <tr>
        <th height="28" class="asADS" scope="row">Date</th>
        <td height="22" style="padding:0"><input name="textfield" type="text" id="textfield" size="25" readonly="readonly" style="background:#FFF" value="<?php echo $typetra;?>"></td>
      </tr>
      <tr>
        <th valign="top" class="asADS" scope="row" style="padding-top:5px">Location</th>
        <td style="padding-top:5px; padding-left:0"><textarea name="location" cols="30" rows="3" readonly="readonly" id="location" style="background:#FFFFFF"><?php echo $location;?></textarea></td>
      </tr>
      <tr>
        <th height="35" colspan="2" valign="top" class="asADS" style="padding:0; padding-top:5px;" scope="row"><table width="100%" border="0" cellspacing="2" cellpadding="2">
          <tr>
            <td height="20" colspan="2" valign="top" style="padding:0"><strong>Request Purpose :</strong></td>
          </tr>
          <?php
				if(!empty($pur1)){				
					for($n=0;$n<count($purposes1);$n++){
		  ?>
          <tr>
            <td width="5%" valign="top" style="padding:0"><?php echo $n + 1;?></td>
            <td width="95%" style="padding:0"><textarea name="purpose1<?php echo $n;?>" cols="45" rows="" readonly="readonly" style="background:#F8FFE8"><?php echo $purposes1[$n];?></textarea></td>
          </tr>
          <tr>
            <td style="padding:0">&nbsp;</td>
            <td style="padding:0"><textarea name="purpose2<?php echo $n;?>" cols="45" rows="" readonly="readonly" style="background:#F8FFE8"><?php echo $purposes2[$n];?></textarea></td>
          </tr>
          <?php
					}
          		}
          ?>
        </table></th>
        </tr>
      <tr>
        <th height="40" colspan="2" valign="bottom" class="asADS" style="padding:0;" scope="row"><table width="100%" border="0" cellspacing="2" cellpadding="2">
          <tr>
            <td width="5%" valign="top" style="padding:0">&nbsp;</td>
            <td width="95%" style="padding:0">&nbsp;</td>
            </tr>
          <tr>
            <td style="padding:0">&nbsp;</td>
            <td style="padding:0"><span class="asADS" style="padding:0;">
              <input type="submit" name="back" id="back" value="    back    ">
            </span></td>
            </tr>
        </table></th>
        </tr>
    </table></th>
    <td width="473" valign="top" style="padding:0"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="25" valign="top" style="padding:3px"><strong>List Attendee</strong>
      </tr>
      <tr>
        <td style="padding:0;">
        <div style="height:350px; overflow:scroll" id="listtraining">
          <table width="563" border="1" cellspacing="2" cellpadding="2">
            <tr bgcolor="#F3F3F3">
              <td width="106" height="25"><strong>Emp ID</strong></td>
              <td width="131"><strong>Name</strong></td>
              <td width="133"><strong>Position</strong></td>
              <td width="157"><strong>Title</strong></td>
              </tr>
            <?php
	  		$n=0;
			
	  		if(!empty($list)){
				for($n=0;$n<count($lists);$n++){
	  ?>
            <tr id="list2<?php echo $n;?>" onMouseOver="changeBG('list2<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list2<?php echo $n;?>', 0);">
              <td height="25" align="center" style="padding:0"><input name="t1" type="text" id="t1" style="font-size:9px; background:#FFF" size="18" readonly="readonly" value="<?php echo $lists[$n];?>"></td>
              <td align="center" style="padding:0"><input name="t2" type="text" id="t2" style="font-size:9px; background:#FFF" size="25" readonly="readonly" value="<?php echo $lists2[$n];?>"></td>
              <td align="center" style="padding:0"><input name="t3" type="text" id="t3" style="font-size:9px; background:#FFF" size="25" readonly="readonly" value="<?php echo $lists3[$n];?>"></td>
              <td align="center" style="padding:0"><input name="t4" type="text" id="t4" style="font-size:9px; background:#FFF" size="30" readonly="readonly" value="<?php echo $lists4[$n];?>"></td>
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