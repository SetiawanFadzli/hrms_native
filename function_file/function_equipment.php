<?php
	session_start();
	include "function_cookies.php";
	
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db("hr_sec", $koneksi);
	
	$username=getMyCookies("keico_username");
	
	$fnd=@stristr($_SESSION["eqplist_".$username], $_GET["equipid"]);
	
	if(empty($fnd)){
		if($_GET["action"]=="add"){
			if(!empty($_SESSION["eqplist_".$username])) $_SESSION["eqplist_".$username].=",";
			$_SESSION["eqplist_".$username].=$_GET["equipid"];
		}
		
		$lists=@explode(",", $_SESSION["eqplist_".$username]);
	}else{
		if($_GET["action"]=="remove"){
			if(!empty($_SESSION["eqplist_".$username])){
				$lists=@explode(",", $_SESSION["eqplist_".$username]);
				
				for($i=0;$i<count($lists);$i++){
					if(!empty($lists[$i])){
						if($_GET["equipid"] != $lists[$i]){if(!empty($list)){$list.=",";} $list.=$lists[$i];}
					}
				}
				
				$_SESSION["eqplist_".$username]=$list;
			}
		}
		
		$lists=@explode(",", $_SESSION["eqplist_".$username]);
	}
?>
 <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
           <tr bgcolor="#E0E0E0">
            <td width="18%" height="25"><strong>Tool ID</strong></td>
            <td width="21%"><strong>Tool Name</strong></td>
            <td width="26%"><strong>Category</strong></td>
            <td width="27%">Ownership</td>
            <td width="8%"><strong>Setting</strong></td>
          </tr>
  <?php
  	if(!empty($_SESSION["eqplist_".$username])){
		
				
		for($i=0;$i<count($lists);$i++){
			$equipid[$i]=$lists[$i];
			$query="select * from  `hr_equip`.`tbequipment` where `toolid` = '".$equipid[$i]."'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
  ?>
 <tr id="list1<?php echo $i;?>" onMouseOver="changeBG('list1<?php echo $i;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list1<?php echo $i;?>', 0);" bgcolor="#FFFFFF">
             <td height="25" style="padding:0"><input name="equipid<?php echo $i;?>" type="text"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%" id="equipid<?php echo $i;?>"  value="<?php echo $equipid[$i];?>" size="15"></td>
            <td style="padding:0"><input name="t2" type="text"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%" id="t2"  value="<?php echo $r['toolname'];?>" size="25"></td>
            <td style="padding:0"><input name="t3" type="text"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%" id="t3"   value="<?php echo $r['category'];?>" size="45"></td>
            <td style="padding:0"><input name="t4" type="text"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%" id="t4"  value="<?php echo $r['ownership'];?>" size="45"></td>
           
            <td align="center" style="padding:0"><img src="image/delete.gif" width="18" height="18" title="Remove" onClick="RctList('listinterview', '<?php echo $equipid[$i];?>', 'remove')"></td>
          </tr>
  <?php		  			
	 	}
	}
  ?>
</table>
  <input name="listn" id="listn" type="hidden" value="<?php echo count($lists);?>" />