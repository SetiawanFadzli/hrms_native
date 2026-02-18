<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbsecmenuipa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Menu IP Block";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if ($_POST["save"]){
		$num=$_POST["num"];
			
		$query="delete from `tbsecmenuipa`";
		sql_query($query);
		
		for($i=1; $i <= $num; $i++){
			$menu[$i]=$_POST["menuname".$i];
			$pagenm[$i]=$_POST["menupage".$i];
			$status[$i]=($_POST["chk".$i] == "on")?"c":"u";
			
			$query="insert into `tbsecmenuipa` (`menuname`, `menupage`, `cekstatus`, `updated`, `username`) ";
			$query.="values ('".$menu[$i]."', '".$pagenm[$i]."', '".$status[$i]."', '$now', '$keico_username')";
			sql_query($query);
			
			$menu[$i]=strtolower($menu[$i]);
			$menupage[$i]=strtolower($pagenm[$i]);
		}		
		
		$ip=$_SERVER['REMOTE_ADDR'];
		
		$strPage="";
		$strStatus="";
		
		unset($_SESSION["menupageallow_".$keico_username]);
		unset($_SESSION["statusallow_".$keico_username]);
		
		$query="select * from `tbseckonipa` where `ipaddr`='$ip'";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$strPage.=",".strtolower($r['menupage']);
			$strStatus.=",".strtolower($r['status']);
		}
		
		$_SESSION["menupageallow_".$keico_username]=$strPage;
		$_SESSION["statusallow_".$keico_username]=$strStatus;
			
		$strPage="";
		$strStatus="";
		
		unset($_SESSION["menupageblok_".$keico_username]);
		unset($_SESSION["statusblok_".$keico_username]);
			
		$query="select * from `tbsecmenuipa`";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$strPage.=",".strtolower($r['menupage']);
			$strStatus.=",".strtolower($r['cekstatus']);
		}
			
		$_SESSION["menupageblok_".$keico_username]=$strPage;
		$_SESSION["statusblok_".$keico_username]=$strStatus;
		
		echo "<script language='javascript'>alert('Has been process..');</script>";
	}else{
		$i=0;
		$query="select * from `tbsecmenuipa`";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$i++;
			$menu[$i]=strtolower($r['menuname']);
			$menupage[$i]=strtolower($r['menupage']);
			$status[$i]=$r['cekstatus'];
		}
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin -> Menu IP Setting</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
var isdrag=false;
var x,y;
var dobj;
var ie=document.all;
var nn6=document.getElementById&&!document.all;

function checkAll(varCount){
	for (i=1;i<=varCount;i++){
		var box=document.getElementById("chk" + i);
		if (box != null){
			box.checked = true;
		}
	}
}

function uncheckAll(varCount){
	for (i=1;i<=varCount;i++){
		var box=document.getElementById("chk" + i);
		if (box != null){
			box.checked = false;
		}
	}
}

function movemouse(e)
{
  if (isdrag)
  {
    dobj.style.left = nn6 ? tx + e.clientX - x : tx + event.clientX - x;
    dobj.style.top  = nn6 ? ty + e.clientY - y : ty + event.clientY - y;
    return false;
  }
}

function selectmouse(e) 
{
  var fobj       = nn6 ? e.target : event.srcElement;
  var topelement = nn6 ? "HTML" : "BODY";

  while (fobj.tagName != topelement && fobj.className != "dragme")
  {
    fobj = nn6 ? fobj.parentNode : fobj.parentElement;
  }

  if (fobj.className=="dragme")
  {
    isdrag = true;
    dobj = document.getElementById("controlFrm");
    tx = parseInt(dobj.style.left+0);
    ty = parseInt(dobj.style.top+0);
    x = nn6 ? e.clientX : event.clientX;
    y = nn6 ? e.clientY : event.clientY;
    document.onmousemove=movemouse;
    return false;
  }
}

document.onmousedown=selectmouse;
document.onmouseup=new Function("isdrag=false");
</script>
</head>

<body>
<p class="title_top_content">Menu IP Setting</span></p>
<form name="frmSEC" method="post" action="<?php echo $uri; ?>?menu=tbsecmenuipa.php">
  <table width="450" border="0" cellspacing="2" cellpadding="2">
    <tr bgcolor="#CCCCCC">
      <td width="364" height="27" align="center" style="color:#F00;"><strong>Menu Name</strong></td>
      <td width="72" align="center" style="color:#F00;"><strong>Block IP</strong></td>
    </tr>
    <?php		
		$query="SELECT * FROM `tbsecmenulista` where `statusmenu`='3sub' ORDER BY `modulename`, `mainmenu`, `statusmenu`, `countmenu` ASC";
		$mysql=sql_query($query);
		$num=sql_num_rows($mysql);
		
		$query="SELECT * FROM `tbsecmenulista` ORDER BY `modulename`, `mainmenu`, `statusmenu`, `countmenu` ASC";
		$mysql=sql_query($query);
	?>
    <tr bgcolor="#E2E9E6">
      <td height="27">&nbsp;</td>
      <td align="center">
      <div onClick="checkAll('<?php echo $num;?>')" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:50%; text-align:right;">
      <img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
      </div>	
      <div onClick="uncheckAll('<?php echo $num;?>')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:50%;">
      &nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
      </div>
      </td>
    </tr>
    <?php
		$i=0;
		while($r=sql_fetch_array($mysql)){
			if (strtolower($r['statusmenu']) == "1module"){
	?>
    <tr bgcolor="#CAE1FF">
      <td height="27" style="color:#000"><strong><?php echo $r["modulename"];?></strong></td>
      <td align="center"></td>
    </tr>
    <?php			
			}else if (strtolower($r['statusmenu']) == "2main"){				
	?>
    <tr bgcolor="#CAE1FF">
      <td height="27" style="padding-left:30px; color:#000"><strong>-&nbsp;&nbsp;<?php echo $r["mainmenu"];?></strong></td>
      <td align="center"></td>
    </tr>
    <?php			
			}else{
				$i++;
				
				$searchArr=@array_search(strtolower($r["valuemenu"]), $menupage);
				$checked=(strtolower($status[$searchArr]) == "c")?"checked='checked'":"";
	?>
    <tr bgcolor="#CAE1FF">
      <td height="27" style="padding-left:60px; color:#000"><strong>&bull;&nbsp;&nbsp;<?php echo $r["submenu"];?></strong>
        <input name="menuname<?php echo $i;?>" type="hidden" value="<?php echo $r["submenu"];?>">
      <input name="menupage<?php echo $i;?>" type="hidden" value="<?php echo $r["valuemenu"];?>"></td>
      <td align="center"><input type="checkbox" name="chk<?php echo $i;?>" id="chk<?php echo $i;?>" <?php echo $checked;?>></td>
    </tr>
    <?php
			}
		}
	?>
    <tr bgcolor="#E2E9E6">
      <td height="27">&nbsp;</td>
      <td>
      <div onClick="checkAll('<?php echo $num;?>')" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:50%; text-align:right;">
      <img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
      </div>	
      <div onClick="uncheckAll('<?php echo $num;?>')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:50%;">
      &nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
      </div>
      </td>
    </tr>
  </table>
  <input name="num" type="hidden" value="<?php echo $num;?>">
  <div id="controlFrm" style="position:absolute; top:45px; left:540px; width:300px; background:#E2E9E6; text-align:center; height:80px;">
  <div class="dragme" style="height:30px; text-align:center; color:#F00; line-height:30px; background:#CCC; margin:2px; cursor:move"><strong>Control Form</strong></div>
 	<?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>

  <div style="padding-top:10px;"><input name="save" type="submit" class="button_add" value="Save" <?php echo $dis ?> />&nbsp;&nbsp;<input name="reload" type="submit" class="button_other" value="Reload" /></div>
  </div>
</form>
</body>
</html>