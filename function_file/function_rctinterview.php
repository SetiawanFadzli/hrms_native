<?php
	session_start();
	include "function_cookies.php";
	include "../common/function/function.php";
	
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($server, $user, $pass) or die("error");
	$pilih_db=sql_select_db($DB, $koneksi);
	$username=getMyCookies("keico_username");
	$fnd=@stristr($_SESSION["rctlist_".$username], $_GET["empid"]);
	
	if(empty($fnd)){
		if($_GET["action"]=="add"){
			if(!empty($_SESSION["rctlist_".$username])) $_SESSION["rctlist_".$username].=",";
			$_SESSION["rctlist_".$username].=$_GET["empid"];
		}
		
		$lists=@explode(",", $_SESSION["rctlist_".$username]);
	}else{
		if($_GET["action"]=="remove"){
			if(!empty($_SESSION["rctlist_".$username])){
				$lists=@explode(",", $_SESSION["rctlist_".$username]);
				
				for($i=0;$i<count($lists);$i++){
					if(!empty($lists[$i])){
						if($_GET["empid"] != $lists[$i]){if(!empty($list)){$list.=",";} $list.=$lists[$i];}
					}
				}
				
				$_SESSION["rctlist_".$username]=$list;
			}
		}
		
		$lists=@explode(",", $_SESSION["rctlist_".$username]);
	}
?>
<table width="600" border="0" cellspacing="0" cellpadding="0">
  <tbody>
		<tr>
			<td>
				<div id="listluar">
					<table width="100%" border="0" cellpadding="1" cellspacing="0">
						<tbody>
							<tr>
								<td>
									<div class="listheader">
										<table width="100%" cellpadding="0" cellspacing="0" border="0">
											<tbody>
												<tr>
													<td width="5" align="center"></td>
													<td width="25" align="center"></td>
													<td width="25" align="center"></td>
												</tr>
											</tbody>
										</table>
									</div>
								</td>
							</tr>
						</tbody>
					</table>
					<table width="100%" cellpadding="0" cellspacing="0" border="0">
						<tbody>
							<tr>
								<td class="fieldlisth"  width="100"><strong>Applicant ID</strong></td>
								<td class="fieldlisth"  width="100"><strong>Name</strong></td>
								<td class="fieldlisth" 	width="100"><strong>Position</strong></td>
								<Td class="fieldlisth" width="100"><strong>Title</strong></td>
								<td class="fieldlisth" width="100"><strong>Action</strong></td>
							</tr>
							<?php
								if(!empty($_SESSION["rctlist_".$username])){
									for($i=0;$i<count($lists);$i++){
										$rctid[$i]=$lists[$i];
										
										$query="select * from `tbrctpersinfa` where `empid` like '".$rctid[$i]."'";
										$mysql=sql_query($query);
										$r=sql_fetch_array($mysql);
										
										$rctname[$i]=$r['firstname'];
										$rctname[$i].=(!empty($r['midname']))?" ".$r['midname']:"";
										$rctname[$i].=(!empty($r['lastname']))?" ".$r['lastname']:"";
										$rctposition[$i]=$r['positionid'];
										$rcttitle[$i]=$r['titleid'];
									}
											
									for($i=0;$i<count($lists);$i++){
							?>
										<tr id="list1<?php echo $i;?>" onMouseOver="changeBG('list1<?php echo $i;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list1<?php echo $i;?>', 0);" bgcolor="#FFFFFF">
											<td class="fieldvalue"><input name="rctid<?php echo $i;?>" type="text" id="rctid<?php echo $i;?>" style="font-size:10px; background:#FFF; width:100%; border:0;" size="18" readonly="readonly" value="<?php echo $rctid[$i];?>"></td>
											<td class="fieldvalue"><input name="rctname<?php echo $i;?>" type="text" id="rctname<?php echo $i;?>" style="font-size:10px; background:#FFF; width:100%; border:0;" size="25" readonly="readonly" value="<?php echo $rctname[$i];?>"></td>
											<td class="fieldvalue"><input name="rctposition<?php echo $i;?>" type="text" id="rctposition<?php echo $i;?>" style="font-size:10px; background:#FFF; width:100%; border:0;" size="25" readonly="readonly" value="<?php echo $rctposition[$i];?>"></td>
											<td class="fieldvalue"><input name="rcttitle<?php echo $i;?>" type="text" id="rcttitle<?php echo $i;?>" style="font-size:10px; background:#FFF; width:100%; border:0;" size="30" readonly="readonly" value="<?php echo $rcttitle[$i];?>"></td>
											<td class="fieldvalue"><img src="image/delete.gif" width="18" height="18" title="Remove" onClick="RctList('listinterview', '<?php echo $rctid[$i];?>', 'remove')"></td>
										</tr>
							  <?php		  			
									}
								}
							  ?>
						</tbody>
					</table>
				</div>
			</td>
		</tr>
  </tbody>
 
  
</table>
  <input name="listn" id="listn" type="hidden" value="<?php echo count($lists);?>" />