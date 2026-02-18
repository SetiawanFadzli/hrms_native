<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="All Log Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemplistloga.php"); exit;}
	 $empid=$_GET['empid'];
	 if(empty($empid)){
		$empid=getMyCookies("empidcookies");
	 }
		
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplistloga.php';
			  </script>";
		exit;
	}
	
	if($_GET["action"]=="delete"){
		$a=$_GET["company"]; $b=$_GET["address"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["lastposition"];
			
		save_History('`tbempexprhisth`','`tbempexprhista`','empid',$id);
		$query="delete from `tbempexprhista` where `empid`='$empid' and `company`='$a' and `address`='$b' and ";
		$query.="`datefr`='$c' and `datetl`='$d' and `lastposition`='$e'";
			
		sql_query($query);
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

<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogexperience.php">

<div id="content" >
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'experience')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EXPERIENCE</span></a><br /><?php }?>
        <br />
          <div id="listluar">			
				<table cellspacing="0" cellpadding="1" border="0" width="100%">
					<tbody>
						<tr>
							<td>
								<div class="listheader">
									<table cellspacing="0" cellpadding="0" border="0" width="100%">
											<td align="left" style="color: #FFF; font-weight: bold; padding-left: 10px; font-size: 14px;">&nbsp;<strong>Work Experience Information</strong></td>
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
						<td class="fieldname" nowrap="">Action</td>
						<td class="fieldname" nowrap="">Company</td>
						<td class="fieldname" nowrap="">Address</td>
						<td class="fieldname" nowrap="">Date</td>
						<td class="fieldname" nowrap="">Last Position</td>
					</tr>
					<?php
		  	$query="Select * From `tbempexprhista` where `empid` = '$empid' order by `company` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
                <tr>
					<?php 
					if(strtolower($keico_username) !='everyone'){
					?>
						<td class="fieldvalue" style="text-align: center; width: 60px;"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&company=<?php echo $r['company'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&lastposition=<?php echo $r['lastposition'];?>', 'experience')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
            &nbsp;<?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&company=<?php echo $r['company'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&lastposition=<?php echo $r['lastposition'];?>', 'experience')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
            </td>
					<?php 
					}
					?>
					<td class="fieldvalue">
						<input type="text" style="border:none; font-size:11px; width:98%; height: 100%;" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['company'];?>">
					</td>
					<td class="fieldvalue">
						<input type="text" name="t2" style="border:none; font-size:11px" id="t2" <?php echo $property2;?> value="<?php echo $r['address'];?>">
					</td>
					<td class="fieldvalue">
						<input type="text" name="t3" style="border:none; font-size:11px" id="t3" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>">
					</td>
					<td class="fieldvalue">
						<input type="text" style="border:none; font-size:11px; width:98%; height: 100%;" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['lastposition'];?>">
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
 
</form>
</body>
</html>