<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	getSystem();

	$valuemenu="tbsecconvertera.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));	
	$hal="Setting IP Converter";
	


	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	$now=date("Y-m-d");
	if($_GET['action']=='selectuser'){
	  $idcon2 = $_GET['id'];
	  $ket=1;
	  $eduid = $_GET['eduid'];
	  if($keico_username!="admin" && empty($id)){$id=$keico_username;}
	  $sqlquery="SELECT * FROM `hr_sec`.`tbsecconverter` WHERE id='$idcon2'";
	  $Rquery=@mysql_query($sqlquery);
	  while($data=@mysql_fetch_array($Rquery)){
		$idcon=$data['id'];
		$ipaddress=$data['ip'];
		$port=$data['port'];
		$mode=$data['mode'];
	  }
	}else if($_POST["save"]){  
	  	$idcon=$_POST['idcon'];
		$idcon2=$_POST['idcon2'];
	  	$ket=$_POST['ket'];
	  	$ipaddress=$_POST['ipaddress'];
	  	$mode=$_POST['mode'];
	  	$port=$_POST['port'];
	  	save();
	}else if ($_POST['clear']){
		clear();
	}else if ($_POST['delete']){
		$idcon=$_POST['idcon'];
		delete();
	}
	
	function save() {
	  	global $keico_username; global $now; global $idcon; global $ipaddress; global $port;
	  	global $mode;  global $hal; global $msg;global $idcon2;global $fndmenu;global $arrmenuwrt;
		global $arrmenuupd;
	
	  	if(!empty($idcon2)){
			if($arrmenuupd[$fndmenu]=='c'){
				$akses=1;
			}else {
				$akses=0;
			}
			if($akses==1){
				@mysql_query("delete from `hr_sec`.`tbsecconverter` where `id`='$idcon2'");
				$query_insert="insert into `hr_sec`.`tbsecconverter` (`id`,`ip`,`port`,`mode`,`updated`,`username`) values (
				'$idcon','$ipaddress','$port','$mode','$now','$keico_username')";
			}else {
				echo"<script language=\"javascript\">alert('You Dont Have Right To Update Data........');</script>";
			}
			
		}else {
			if($arrmenuwrt[$fndmenu]=='c'){
				$akses=1;
			}else {
				$akses=0;
			}
			
		}
		if($akses==1){
			$query_insert="insert into `hr_sec`.`tbsecconverter` (`id`,`ip`,`port`,`mode`,`updated`,`username`) values (
			'$idcon','$ipaddress','$port','$mode','$now','$keico_username')";
		}else {
			echo"<script language=\"javascript\">alert('You Dont Have Right To Insert Data........');</script>";
		}
		$hasil=@mysql_query($query_insert);
		if($hasil){
			$msg="Save Process Success.............";
		}else {
			$msg="Save Process Failed.............";
		}
	}
	
	function delete(){	
		global $idcon;global $fndmenu;global $arrmenudel;
		
		
			$query_del="delete from `hr_sec`.`tbsecconverter` where `id`='$idcon'";
			$hasil=@mysql_query($query_del);    
			
			if ($hasil){
				clear(); 
				$msg="Delete process success..";
			}else{
				$msg="Delete process fail..";}	
	  	
	}
	
	function clear(){
	  	global $keico_username; global $now; global $idcon; global $ipaddress; global $port;
	  	global $mode;  global $hal; global $msg;global $idcon2;global $fndmenu;global $arrmenuwrt;
		global $arrmenuupd;
		
	  	$idcon=""; $idcon2=""; $ipaddress=""; $port=""; $mode="";
		}
	
	if(empty($ket)){$ket=0;}
	$arrID=array();
	$query_id="select * from `hr_sec`.`tbsecconverter` order by id";
	$dpt_id=@mysql_query($query_id);
	$int_id=0;
	while($ada_id=@mysql_fetch_array($dpt_id)){
		$int_id++;
		$arrID[$int_id]=$ada_id['id'];
	}
	
?>
<html>
<head>
<title>Setting -> IP Converter</title>
<link href="style/style.css" media="screen" type="text/css" rel="stylesheet" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script language="javascript" src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript">
	
	function changeBG(varID, varEvent){
		var BG=document.getElementById(varID);
		
		if(parseInt(varEvent) == 1){
			BG.style.background="#F5F5F5";
		}else{
			BG.style.background="#FFFFFF";
		}
	}
	
	function gotoLink(varLink){
		window.location = varLink;	
	}

	
function tanyadel(){
  var frm=document.forms["frmConverter"];
  var idcon=frm.idcon.value.replace(" ","");
  var ip=frm.ipaddress.value.replace(" ","");
  var port=frm.port.value.replace(" ","");
  var mode=frm.mode.value.replace(" ","");

  if(idcon!="" || ip!="" || port!="" || mode!=""){
    if(confirm("Do yo want delete data ?")){
      return true;
    }else{
      return false;
    }
  }else{
    return false;
  }
}
	
function tanyasave(){
  var frm=document.forms["frmConverter"];
  var idcon=frm.idcon.value.replace(" ","");
  var ip=frm.ipaddress.value.replace(" ","");
  var port=frm.port.value.replace(" ","");
  var mode=frm.mode.value.replace(" ","");
  
  if(idcon!="" && ip!="" && port!="" && mode!=""){
    if(confirm("Do yo want to save data ?")){
      return true;
    }else{
      return false;
    }
  }else{
    return false;
  }
}
	
	
</script>	
</head>

<body >
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">IP Converter</span></p>
<form method="POST" name="frmConverter" id="frmConverter" action="<?php echo $_SERVER['PHP_SELF'];?>">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Converter Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="149" height="27"><strong>ID Converter</strong></td><input type="hidden" name="ket" id="ket" value="<?php echo $ket;?>">
        <td width="687">
		<select name="idcon" id="idcon">
        <option value="">== Select One ==</option>
		<?php
			for($x=1;$x<=20;$x++){
				if($ket==1){
					$ya=($x==$idcon)?"selected":"";
					echo"<option value=\"$x\" $ya>$x</option>";
				}else {
					$ono=array_search($x,$arrID);
					if(!$ono){
						$ya=($x==$idcon)?"selected":"";
						echo"<option value=\"$x\" $ya>$x</option>";
					}
					
				}
				
			}
			
		?>
        </select><input type="hidden" name="idcon2" id="idcon2" value="<?php echo $idcon2;?>">
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>IP Address</strong></td>
        <td><input name="ipaddress" id="ipaddress" type="text" value="<?php echo $ipaddress; ?>" size="34" /></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Port</strong></td>
        <td><input name="port" type="text" onKeyPress="return NumberOnly(event)" value="<?php echo $port; ?>" size="34"/></td>
      </tr>
       <tr>
        <td height="27" scope="row"><strong>Mode</strong></td>
        <td><select name="mode" id="mode">
        <option value="">== Select One ==</option>
        <?php
		$arrMod=array(1=>"1","2");
		$arrMode=array(1=>"Server","Client");
		for($y=1;$y<=count($arrMod);$y++){
			$yuup=($arrMod[$y]==$mode)?"selected":"";
			echo"<option value=\"$arrMod[$y]\" $yuup>$arrMode[$y]</option>";
			
		}
		?>
        </select></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS"><input type="submit" name="save" value="   save   " onClick="return tanyasave();"/>
          <?php
		if (strtolower($arrmenudel[$fndmenu])=='c'){
	?>
          <input type="submit" name="delete" id="delete" value="  delete  " onClick="return tanyadel();">
          <?php
		}
	?>
          
          <input type="submit" name="clear" value="   clear   ">
          
	
          <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
<span style="color:#F00000;font-weight:bold"><br /><br />
      &nbsp;&nbsp;&nbsp;* = Require</span>
      </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</form>

<br /><br />
<table width="765" border="1" id="tbempducationa">
<tr>
<td bgcolor="#F3F3F3" colspan="6" height="25"><strong>List IP Converter</strong></td></tr>
<tr bgcolor="#F3F3F3">
<td width="96" height="25"><b>ID Converter</b></td>
<td width="236"><b>IP Address</b></td>
<td width="125"><b>Port</b></td>
<td width="123"><b>Mode</b></td>
</tr>
<?php
		$Rlimit = 10;
		$page = @$_GET['page'];
		
		if (empty($page)){
			$position = 1;
			$page = 1;
		}else{
			$position = ($page * $Rlimit)-$Rlimit+1;
		}
	
		$n=0;
		
		
		$sqlquery="SELECT * FROM `hr_sec`.`tbsecconverter` order by id asc";
		$Rquery=@mysql_query($sqlquery);
		while($data=@mysql_fetch_array($Rquery)){
			$inccolor+=1; $modcolor=$inccolor%2;
		
			if (($inccolor>=$position) && ($inccolor<($position+$Rlimit))){	
				$n++;
				$ketemu=array_search($data['mode'],$arrMod);
				$jpt="";
				if($ketemu){
					$jpt=$arrMode[$ketemu];
				}
				$link="tbsecconvertera.php?action=selectuser&id=".$data['id'];	
?>
<tr id="list<?php echo $n;?>" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0)" onClick="gotoLink('<?php echo $link;?>');">
<?php
				echo"<td height='25'>".$data['id']."<br></td>";
				echo"<td>".$data['ip']."<br></td>";
				echo"<td>".$data['port']."<br></td>";
				echo"<td>".$jpt."<br></td>";
				echo"<tr>";
			}
		}
?>

</table>
<?php
		$Rcount=@mysql_num_rows($Rquery);
		$Rpages = ceil($Rcount/$Rlimit);
		
		$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
		$PagingPage->PrintLinkPage();
	
?>
</form>

</body>
