<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="common/script/script.js"></script>
<title>Untitled Document</title>
<style type="text/css">
html{
	max-width: 1136px;	
}


body {
	background-color: #FFF;
	background-image: url(images/BckEmp.jpg);
	background-repeat: no-repeat;
}

</style>
<link href="common/style/table.css" rel="stylesheet" media="screen" type="text/css"></link>
<link href="common/style/colorbox.css" rel="stylesheet" media="screen" type="text/css"></link>
<script type="text/javascript" src="common/script/jquery-1.9.1.min.js"></script>
<script type="text/javascript" src="common/script/jquery-migrate-1.1.1.min.js"></script>
<script type="text/javascript" src="common/script/jquery.colorbox-min.js"></script>
<script>
	$(document).ready(function(){
		$('.iframe').colorbox({
			iframe:true, 
			fastIframe:false, 
			width:'95%', 
			height:'90%', 
			transition:'flat', 
			scrolling : true
		});
	});
	
	function showcolorbox(){
				$("a#clrbox").trigger("click");
			}
</script></head>

<body>
	<a class="iframe" id="clrbox" href="notification.php?menu=ntfmain.php&data=request" ></a>
<p>&nbsp;</p> 
<p>&nbsp;</p>
<p>&nbsp;</p>
</body>
</html>