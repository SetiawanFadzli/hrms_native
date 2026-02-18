<?php
	include "function_file/function_getsys.php";
	
	$id=$_GET["id"];
	$title=$_GET["title"];
	
	echo $grabber;
	
	if($_POST["save"]){
		$w=intval(str_replace("px", "", $_POST["imgWidth"])); 
		$h=intval(str_replace("px", "", $_POST["imgHeight"])); 
		$l=intval(str_replace("px", "", $_POST["imgLeft"])); 
		$t=intval(str_replace("px", "", $_POST["imgTop"])); 
		$t2=intval(str_replace("px", "", $_POST["imgLeft2"])); 
		$l2=intval(str_replace("px", "", $_POST["imgTop2"]));
		
		if($_POST["logoImg"] != "") $redir="parent.frames.document.getElementById('img').src='".$_POST["logoImg"]."';";
			echo "<script>
			parent.frames.document.getElementById('logoImg').value='".$_POST["logoImg"]."';
			parent.frames.document.getElementById('w').value='".$_POST["w"]."';
			parent.frames.document.getElementById('h').value='".$_POST["h"]."';
			parent.frames.document.getElementById('border').value='".$_POST["border"]."';
			parent.frames.document.getElementById('t').value='".$_POST["t"]."';
			parent.frames.document.getElementById('l').value='".$_POST["l"]."';
			parent.frames.document.getElementById('t2').value='".$_POST["t2"]."';
			parent.frames.document.getElementById('l2').value='".$_POST["l2"]."';
			$redir
			parent.frames.changeImg();
			parent.frames.document.getElementById('cboxClose').click();
			</script>";
	}else{
		if($title == "company"){
			$query="SELECT * FROM `tbtcompanya` WHERE `companyid`='$id'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$w=intval(str_replace("px", "", $r["imgWidth"])); 
			$h=intval(str_replace("px", "", $r["imgHeight"])); 
			$l=intval(str_replace("px", "", $r["imgLeft"])); 
			$t=intval(str_replace("px", "", $r["imgTop"])); 
			$l2=intval(str_replace("px", "", $r["imgLeft2"]));
			$t2=intval(str_replace("px", "", $r["imgTop2"])); 
			$border=trim($r["imgBorder"]);
		}
	}
	
	if($w=="" && $h==""){
		$w=150;
		$h=100; 
		$t=25;
		$l=150;
		$t2=35;
		$l2=60;
		$border=0;
	}
	
	if($w==100 && $h==100 && $border=="0" || $w==0){$frame="square";}
	else if($w==100 && $h==100 && $border=="100px"){ $frame="circle";}
	else if($w==150 && $h==100 && $border=="0"){ $frame="rectangle";}
	else if($w==150 && $h==100 && $border=="100px/50px"){ $frame="oval";}
	else if($w==100 && $h==125 && $border=="0"){ $frame="potrait";}
?>
<script>
	$(document).ready(function(e) {
		$("input[name='bingkai']").change(function(){
			var frame=$(this).val();
			
			if(frame=="square"){
				var w="100px";
				var h="100px";
				var border="0";
				var t="25px";
				var l="170px";
				var t2="35px";
				var l2="35px";
			}else if(frame=="rectangle"){
				var w="150px";
				var h="100px";
				var border="0";
				var t="25px";
				var l="150px";
				var t2="35px";
				var l2="60px";
			}else if(frame=="circle"){
				var w="100px";
				var h="100px";
				var border="100px";
				var t="25px";
				var l="170px";
				var t2="35px";
				var l2="35px";
			}else if(frame=="oval"){
				var w="150px";
				var h="100px";
				var border="100px/50px";
				var t="25px";
				var l="150px";
				var t2="35px";
				var l2="60px";
			}else if(frame=="potrait"){
				var w="100px";
				var h="125px";
				var border="0px";
				var t="10px";
				var l="170px";
				var t2="50px";
				var l2="35px";
			}
			
			$("input#w").val(w);
			$("input#h").val(h);
			$("input#border").val(border);
			$("input#t").val(t);
			$("input#l").val(l);
			$("input#t2").val(t2);
			$("input#l2").val(l2);
			
			$("img#img").css({width: w, height: h, borderRadius: border});
			$("div#frameImg").css({width: w, height: h, borderRadius: border, top: t, left: l});
			$("img#imgUpload").css({top: t2, left: l2});
		});
	});
	
	function showUpload(){
		$("div#uploadImg").css("display", "block");
	}
	
	function hideUpload(){
		$("div#uploadImg").css("display", "none");
	}
	
	$(document).ready(function(){
		$("img#imgUpload").click(function(){
			$("input#image").click();
		});
		
		$("input#image").change(function(){
			var formData=new FormData($('#frmUpload')[0]);
			var inputs = $("input[type=file]");
			files = [];
			
			for (var i = 0; i < inputs.length; i++){
				files.push(inputs.eq(i).prop("files")[0]);
			}
			
			formData.append("image", files);
			
			$.ajax({
				url: "common/function/uploadImg.php?action=upload",
				type: "POST",
				data: formData,
				success: function(data){
					$("img#img").attr("src", data);
					$("input#logoImg").val(data);
				},
				contentType: false,
				processData: false
			});
		});
	});
</script>
<style type="text/css">
	#boxFrame{
		width: 400px;
		margin: 10px 0;
	}
	
	#boxFrame .clean{
		clear: both;
	}
	
	#boxFrame .topFrameL{
		width: 200px;
		float: left;
	}
	
	#boxFrame .topFrameR{
		width: 200px;
		float: left;
	}
	
	#boxFrame .midFrameL{
		width: 200px;
		float: left;
	}
	
	#boxFrame .midFrameR{
		width: 200px;
		float: left;
	}
	
	#boxFrame .bottomFrameL{
		width: 200px;
		float: left;
	}
	
	#boxFrame .bottomFrameR{
		width: 200px;
		float: left;
	}
	
	.title{
		font-size: 13px;
		font-weight: bold;	
	}
	
	#frameImg{
		border: 1px #CCC solid;
		position: absolute;
		width: <?php echo $w; ?>px;
		height: <?php echo $h; ?>px;
		left: <?php echo $l; ?>px;
		top: <?php echo $t; ?>px;
		border-radius: <?php echo $border; ?>;
	}
	
	#markUpload{
		position: absolute; width: 200px; height: 150px; left: 0px; top: 26px;
	}
	
	#imgUpload{
		position: absolute; left: <?php echo $l2; ?>px; top: <?php echo $t2; ?>px; cursor: pointer;
	}
</style>
<form name="frmUpload" id="frmUpload" enctype="multipart/form-data" method="post" runat="server">
<div style="height: 150px; margin: 0 auto 10px auto; width: 100%; text-align: center;">
<div id="frameImg">
<img id="img" src="function_file/function_setimage.php?action=<?php echo $title; ?>&id=<?php echo $id; ?>" alt="Company Logo" width="<?php echo $w; ?>" height="<?php echo $h; ?>" title="  Company Logo  " longdesc="image/default.jpg" onMouseOver="showUpload();" style="border-radius: <?php echo $border; ?>;" /><div id="uploadImg" style="display: none;" onMouseOut="hideUpload();"><div id="markUpload"></div><img id="imgUpload" src="image/uploadImg.gif" width="35" height="35" style="" title="  Upload Image  " longdesc="image/uploadImg.gif" /></div>
</div>
</div>
<span class="title">Frame:</span><br />
<div id="boxFrame">
<div class="topFrameL">
<input type="radio" name="bingkai" value="square"<?php if($frame == "square") echo " checked"; ?> /> Square (100px X 100px)
</div>
<div class="topFrameR">
<input type="radio" name="bingkai" value="rectangle"<?php if($frame == "rectangle") echo " checked"; ?> /> Rectangle (150px X 100px)
</div>
<div class="clean"></div>
<div class="midFrameL">
<input type="radio" name="bingkai" value="circle"<?php if($frame == "circle") echo " checked"; ?> /> Circle (100px X 100px) 
</div>
<div class="midFrameR">
<input type="radio" name="bingkai" value="oval"<?php if($frame == "oval") echo " checked"; ?> /> Oval (150px X 100px)
</div>
<div class="clean"></div>
<div class="bottomFrameL">
<input type="radio" name="bingkai" value="potrait"<?php if($frame == "potrait") echo " checked"; ?> /> Potrait (100px X 125px) 
</div>
<div class="midFrameR">

</div>
<div class="clean"></div>
</div>
<input type="file" name="image" id="image" style="display: none;" />
<input type="text" name="logoImg" id="logoImg" style="display: none;" />
<input type="text" name="w" id="w" style="display: none;" />
<input type="text" name="h" id="h" style="display: none;" />
<input type="text" name="border" id="border" style="display: none;" />
<input type="text" name="t" id="t" style="display: none;" />
<input type="text" name="l" id="l" style="display: none;" />
<input type="text" name="t2" id="t2" style="display: none;" />
<input type="text" name="l2" id="l2" style="display: none;" />
<div style="width: 90%; text-align: right; margin-top: 20px;"><input type="submit" name="save" value="   DONE   " class="button_other" /></div>
</form>
