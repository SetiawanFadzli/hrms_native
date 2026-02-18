<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="All Log Employee";
	$empid=$_GET['empid'];
	
	valSecurity();
	
	if($_GET["action"]=="delete"){
		$a=$_GET["name"]; $b=$_GET["status"]; $c=$_GET["address"]; $d=$_GET["telp"];
			
		save_History('`tbempfamilyh`','`tbempfamilya`','empid',$id);
		$query="delete from `tbempfamilya` where `empid`='$empid' and `name_family`='$a' and `status_family`='$b'";
		//$query.=" and `address`='$c' and `telpnum`='$d'";
			
		sql_query($query);
		
		
		
		
		$s="select * from `tbempfamilya` where empid='$empid' and status_family='Wife'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		if($d['empid']<>""){
			$istri=1;
		}

		$s="select * from `tbempfamilya` where empid='$empid' and status_family='Children'";
		$q=sql_query($s);
		$anak=0;
		while($d=sql_fetch_array($q)){
			$anak++;
		}
		
		if($istri<>0){
			if($anak==1){
				$st="3,K1";
			}elseif($anak==2){
				$st="4,K2";
			}elseif($anak>=3){
				$st="5,K3";
			}else{
				$st="2,K0";
			}
		}else{
			if($anak==1){
				$st="6,TK1";
			}elseif($anak==2){
				$st="7,TK2";
			}elseif($anak>=3){
				$st="8,TK3";
			}else{
				$st="1,S0";
			}
		}
		
		
		$s="select * from `tbemptaxstatusa` where empid='$empid' order by datet DESC limit 1";
				
				$q=sql_query($s);
				$d=sql_fetch_array($q);
				$datet=$d['datet'];
				
				
				$s="UPDATE  `tbemptaxstatusa` set maritalcid='$st' where empid='$empid' and datet='$datet'";
				
				
				sql_query($s);
	}
		
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companys=@explode(",", $r['companyid']);
		$positions=@explode(",", $r['positionid']);
		$divisions=@explode(",", $r['divisionid']);
		$departments=@explode(",", $r['deptid']);
		$titles=@explode(",", $r['titleid']);
		$company=$companys[1];
		$position=$positions[1];
		if(strtolower($position) == "director" || strtolower($position) == "general manager" || strtolower($position) == "manager representatif"){
			$division="===All Branch===";
			$department="===All Branch===";
			$title="===All Branch===";
		}else if(strtolower($position) == "manager"){
			$division=$divisions[1];
			$department="===All Branch===";
			$title="===All Branch===";
		}else if(strtolower($position) == "head department"){
			$division=$divisions[1];
			$department=$departments[1];
			$title="===All Branch===";
		}else{
			$division=$divisions[1];
			$department=$departments[1];
			$title=$titles[1];
		}
		$supervisor=$r['supervisor'];
		$place=$r['placeofjob'];
		$jobdesc=$r['jobdesc'];
	}	
	
	$property="style='background:#FFF' readonly='readonly'";
	$property2="style='width:100%; background:#FFF; font-size:9px' readonly='readonly'";
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
a:link, a:visited{text-decoration:none; color:#C33; line-height:18px;}
#tabs{
  overflow: hidden;
  width: 1000px;
  margin: 0;
  padding: 0;
  list-style: none;
}

#tabs li{
  float: left;
  margin: 0 .5em 0 0;
}

#tabs a{
  position: relative;
  background: #ddd;
  background-image: linear-gradient(to bottom, #fff, #ddd);  
  padding: .3em 1.5em;
  float: left;
  text-decoration: none;
  color: #444;
  text-shadow: 0 1px 0 rgba(255,255,255,.8);
  border-radius: 5px 0 0 0;
  box-shadow: 0 2px 2px rgba(0,0,0,.4);
}

#tabs a:hover,
#tabs a:hover::after,
#tabs a:focus,
#tabs a:focus::after{
  background: #fff;
}

#tabs a:focus{
  outline: 0;
}

#tabs a::after{
  content:'';
  position:absolute;
  z-index: 1;
  top: 0;
  right: -.5em;  
  bottom: 0;
  width: 1em;
  background: #ddd;
  background-image: linear-gradient(to bottom, #fff, #ddd);  
  box-shadow: 2px 2px 2px rgba(0,0,0,.4);
  transform: skew(10deg);
  border-radius: 0 5px 0 0;  
}

#tabs #current a,
#tabs #current a::after{
  background: #fff;
  z-index: 3;
}

#content
{
	background: #fff;
	padding: 2em;
	height: 300px;
	width:940px;
	position: relative;
	z-index: 2;
	border-radius: 0 5px 5px 5px;
	box-shadow: 0 -2px 3px -2px rgba(0, 0, 0, .5);
	background-color: #FFFFFF;
}

#content1
{
	background: #fff;
	height: 10px;
	width:1000px;
	position: relative;
	z-index: 2;
	border-radius: 0 0 0 0;
	box-shadow: 0 -2px 3px -2px rgba(192, 192, 192, .5);
	background-color:#FFF;
}
#isi
{
	background: #fff;
	padding: 2em;
	height: 50px;
	width:600px;
	position: relative;
	z-index: 2;
	border-radius: 0 5px 5px 5px;
	box-shadow: 0 -2px 3px -2px rgba(0, 0, 0, .5);
	background-color:  #FFFFFF;
}



</style>
<script>
	$(document).ready(function() {
		//$("#content div").hide(); // Initially hide all content
		$("#tabs li:first").attr("id","current"); // Activate first tab
		$("#content div:first").fadeIn(); // Show first tab content
		
		$('#tabs a').click(function(e) {
			e.preventDefault();
			if ($(this).closest("li").attr("id") == "current"){ //detection for current tab
			 return       
			}
			else{             
			$("#content div").hide(); //Hide all content
			$("#tabs li").attr("id",""); //Reset id's
			$(this).parent().attr("id","current"); // Activate this
			$('#' + $(this).attr('name')).fadeIn(); // Show content for current tab
			}
		});
		
		
	});
	
	var stile = "top=150, left=250, width=800, height=800,scrollbars=1";
	
    function Popup(apri) {
		window.open(apri, "", stile);
    }
</script>
</head>

<body>

<form method="POST" name="frmTable" action="<?php echo $uri;?>?menu=tbemplogFamily.php">

<div id="content" >
  
        <table width="100%" border="0" cellspacing="2" cellpadding="2">
         
          
          <tr>
            <td>
            <?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?><a href="javascript:void();" onClick="gotoLink('', 'family')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Family" title="Add Family">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD FAMILY</span></a><br /><?php }?>
              <br />
			  <div id="listluar">			
				<table cellspacing="0" cellpadding="1" border="0" width="100%">
					<tbody>
						<tr>
							<td>
								<div class="listheader">
									<table cellspacing="0" cellpadding="0" border="0" width="100%">
											<td align="left" style="color: #FFF; font-weight: bold; padding-left: 10px; font-size: 14px;">&nbsp;<strong id="tes">Family Information</strong></td>
											<td align="center"></td>
											<td align="center"></td>
											<td align="center"></td>
																		</table>
								</div>
							</td>
						</tr>
					</tbody>
				</table>
				<table cellspacing="0" cellpadding="0" border="0" width="100%">
					<tbody>
					<tr>
						<td class="fieldname"  colspan="1">Action</td>
						<td class="fieldname" nowrap="">Name</td>
						<td class="fieldname" nowrap="">Status</td>
						<td class="fieldname" nowrap="">Address</td>
						<td class="fieldname" nowrap="">No. Telp</td>
					</tr>
					 <?php
                $query="Select * From `tbempfamilya` where `empid` = '$empid' order by `name_family` asc"; 
                $mysql=sql_query($query);
                while($r=sql_fetch_array($mysql)){
              ?>
                <tr>
					<?php 
					if(strtolower($keico_username) !='everyone'){
					?>
						<td class="fieldvalue" style="text-align: center; width: 60px;">
							<?php 
							if(strtolower($arrmenuupd[$fndmenu])=='c'){ 
							?>
								<a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>', 'family')" onMouseOver="this.cursor.style='pointer'">
									<img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle">
								</a>
								<?php 
								}
								?>
								&nbsp; 
								<?php 
								if(strtolower($arrmenudel[$fndmenu])=='c'){
								?>
									<a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>', 'family')" onMouseOver="this.cursor.style='pointer'">
										<img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle">
									</a>
								<?php 
								}
								?>
						</td>
					<?php 
					}
					?>
					<td class="fieldvalue">
						<input type="text" style="border:none; font-size:11px; width:98%; height: 100%;" name="t8" id="t15" <?php echo $property2;?> value="<?php echo $r['name_family'];?>">
					</td>
					<td class="fieldvalue">
						<input type="text" style="border:none; font-size:11px; width:98%; height: 100%;" name="t8" id="t16" <?php echo $property2;?> value="<?php echo $r['status_family'];?>">
					</td>
					<td class="fieldvalue">
						<input type="text" style="border:none; font-size:11px; width:98%; height: 100%;" name="t8" id="t17" <?php echo $property2;?> value="<?php echo $r['address'];?>">
					</td>
					<td class="fieldvalue">
						<input type="text" style="border:none; font-size:11px; width:98%; height: 100%;" name="t8" id="t18" <?php echo $property2;?> value="<?php echo $r['telpnum'];?>">
					</td>	
                </tr>
                <?php
                }
              ?>
					</tbody>
				</table>
			  </div>
			  
			 </td>
          </tr>
          <tr>
            <td height="5"></td>
          </tr>
      </table>
  
    
  </div>
</div>
 
</form>
</body>
</html>