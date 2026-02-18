<?php
if((strtolower(substr($_GET['menu'],0,3))!="rpt") && ($sqlmysetting != 1)){
?>
<style>
ul{
	padding:0; !important
}
#chat_form{
	cursor:pointer;
	padding:0;
}
#ul_chat li{
	
	border-bottom: 1px solid #efeff0;
	width: 100%;
	height: 2.75em;
	line-height: 2.75em;
	text-indent: 2.75em;
	display: block;
	position: relative;
	font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
	font-size: 0.923em;
	font-weight: 400;
	color: #fff;
}
.header_chat_with{
background: #0F808F;
	border-bottom: 1px solid #efeff0;
	width: 100%;
	height: 2.75em;
	line-height: 2.75em;
	text-indent: 2.75em;
	display: block;
	position: relative;
	font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
	font-size: 0.923em;
	font-weight: 400;
	color: #fff;
}
.header_chat_with{

	padding-top:5px;
	height:20px;
}
.header_chat_with a{
	text-decoration:none;
}
.header_chat_with .header_chat{
	color:#fff;
	margin-top:5px;
}
.close_chat{
	float:right;
	color:#800000;
	margin-right:5px;
}
.txtchat{
	resize:none;
	/*padding:0;
	margin:0;*/
}
.btnChat{
	margin-bottom:20px;
	display:none;
}
.content_chat{
	font-size:11px;
}
.lisender span{
	color:#FA0000;
}
.lireceiver span{
	color:#0000FF;
}
.notif{
	
	background-color:#10E075; 
	-webkit-animation-name:blinker;
	-webkit-animation-duration:1s;
	 -webkit-animation-iteration-count: infinite;  
  -webkit-animation-timing-function: cubic-bezier(.5, 0, 1, 1);
	
}

.unnotif{
	background: #0F808F; 
}

@-webkit-keyframes blinker {  
    0% { opacity: 1.0; }
    50% { opacity: 0.0; }
    100% { opacity: 1.0; }
}

@-moz-keyframes blinker {  
    0% { opacity: 1.0; }
    50% { opacity: 0.0; }
    100% { opacity: 1.0; }
}
</style>
<script type="text/javascript" src="common/script/jquery-1.3.2.js"></script>
<script type="text/javascript" src="common/script/jquery-2.1.1.js"></script>
<script type="text/javascript" src="common/script/jquery-migrate-1.2.1.min.js"></script>
<script>
	var notif=[];
	var countnotif=[];
	var totalnotif = 0;
	var notifUser=[];
	$(document).ready(function(e){
		
		var tes = "open";
		var tes2= "close";
		$('#show_chat').val(tes);
		$('#chat_form').css("right","-53px");
		$('#chat_form').css("bottom","-900px");
		$('#chat_label').attr("title","Maximize");
		$('#chat_label').click(function(){
			var show_chat=$('#show_chat').val();
		
			if(show_chat == "open"){
				$('#chat_form').css("transition","all 0.3s").css("bottom","-520px");
				$('#show_chat').val(tes2);
				$('#chat_label').attr("title","Minimize");
			}else{
				$('#chat_form').css("transition","all 0.3s").css("bottom","-900px");
				$('#show_chat').val(tes);
				$('#chat_label').attr("title","Maximize");
			}
		});
		
		
		var menu_ul = $('.menu > li > ul'),
	    menu_a  = $('.menu > li > a');
	
	    menu_a.click(function(e) {
	        e.preventDefault();//
			// alert('tes masuk'); 
			if($(this).attr('class') == 0){
				$(this).removeClass('active');
	            $(this).next().stop(true,true).slideUp('normal');
				$(this).attr('class', 1);
			}else{
				 $(this).addClass('active').next().stop(true,true).slideDown('normal');
				 $(this).attr('class', 0);
			}
	    });
		
	});
	
	setTimeout("$('#chat_form').fadeIn('slow')", 1000);
	setInterval(cekNotif,1000);
	setInterval(ceksesi,1000);
	setInterval(check_message,1000);
	
	
	function cekNotif(){
		$.ajax({
			type:"POST",
			url:"check_notif_chat.php",
			data:"tes=31",
			success:function(data){
				user=data.split(",");
				count_user=user.length - 1;
				for(a=1;a<=count_user;a++){
					notifUser[user[a]]=user[a];
				}
				
			}
		});
	}
	
	function ceksesi(){
		// var my_account = $('#sender').val();
		$.ajax({
			type:"POST",
			url:"user_chat.php",
			data:"tes=31",
			success:function(data){
				var user;
				var count_user;
				var a;
				var ul_li
				var data;
				
				user=data.split(",");
				count_user=user.length - 1;
				ul_li="";
				//totalnotif=0;
				for(a=1;a<=count_user;a++){
					// if(user[a] != my_account){
						//notif[user[a]]=0;
						// alert(notifUser[user[a]]);
						// if(((typeof notif[user[a]] != "undefined") && ( notif[user[a]] != 0)) || (notifUser[user[a]]==user[a])){
						if(notifUser[user[a]]==user[a]){
							
							//notif[user[a]]=notif[user[a]];
							countnotif[user[a]]=notif[user[a]];
							classnotif="notif";
						}else{
							//notif[user[a]]="";
							countnotif[user[a]]=0;
							classnotif="unnotif";
						} 
						// ul_li= ul_li + ("<li onClick='chat_with(" + a +")' class='" + user[a] + " " + classnotif + " current' id='"+a+"' title='"+user[a]+"'><a href='#'>"+user[a]+"</a></li>");
						// ul_li= ul_li + ("<li  class='" + user[a] + " " + classnotif + " current' id='"+a+"' title='"+user[a]+"'><a href='#'>"+user[a]+"</a><ul><li><a href='#'>Tes</a></li></ul></li>");
					// }
				}
				if(totalnotif==0){
					totalnotif="";
				}
				// $('#totalnotif').html(totalnotif);
				// $('#ul_chat').html(ul_li);
			}
		});
	};
	
	
	
	function chat_with(usr){
		var user_chat_with = $("#" + usr).attr('title');
		var style_chat = $('#chat_with' + usr).attr("title");
		
		update_chat(usr);
		
		if(style_chat == "1"){
		
		}else{
			if(typeof user_chat_with != "undefined"){
				width_input =$('#right_width').val();
				width=305 + parseInt(width_input);
				$('#right_width').val(width);
				$('#body_chat').append("<div title='1' id='chat_with"+usr+"' style='width:298px; height:30px; background-color:#333; right: " + width + "px; float:right; bottom:0; z-index:30; position:fixed; margin-right:5px;'><div id='header_chat_with"+user_chat_with+"' class='header_chat_with'><a class='header_chat' onClick='show(" + usr + "); update_chat(" + usr + ")' href='#'>"+user_chat_with+"</a><a class='close_chat' onClick='remove_div(" + usr + ")' href='#'> X </a></div><div class='content_chat' style='width:300px; height:250px; background-color:#fff; overflow:auto'><ul id='ul_message_"+user_chat_with+"'></ul></div><div><textarea onClick='update_chat(" + usr + ")'  onKeyPress='cekKeyCode(event.keyCode,"+usr+"); update_chat(" + usr + ")' cols='31' rows='1' class='txtchat' id='message_"+ user_chat_with +"'></textarea><input id='buttonchat_"+usr+"' class='btnChat' type='button' value='send' onClick='send_chat(" + usr + ")'/><input type='hidden' id='receiver_"+user_chat_with+"' value='0'/><input type='hidden' id='show_chat_with_"+user_chat_with+"' value='close'/></div></div>");
			}
		}
	}
	
	function cekKeyCode(e,usr){
		if(e==13){
			$('#buttonchat_' + usr).trigger("click");
		}
	}
	
	function show(usr){
		var user_chat_with = $("#" + usr).attr('title');
		var show_with_chat=$('#show_chat_with_' + user_chat_with).val();
		
		if(show_with_chat =="close"){
			$('#chat_with'+usr).css("height","300px").css("transition","all 0.1s");
			$('#show_chat_with_'+user_chat_with).val("open");
		}else{
			$('#chat_with'+usr).css("height","30px").css("transition","all 0.1s");
			$('#show_chat_with_'+user_chat_with).val("close");
		}
	}
	
	function check_message(){
		var receiver=$('#sender').val();
		var data_split;
		var message_split;
		var message;
		var sender;
		var count_message;
		var ul_li_message;
		var user_split;
		
		$.ajax({
			type:"POST",
			url:"cek_message_chat.php",
			data:"receiver=" + receiver,
			enctype: true,
			datatype:"jsonp",
			success:function(data){
				var json=$.parseJSON(data);

				$.each(json, function(index, value){
					
					var sender= json[index].sender;
					var receiver_x = json[index].receiver;
					var message = json[index].message;
					var date = json[index].date;
					var status = json[index].status;
					var date_new=date;
					var date_ex;
					var date_split_space;
					var date_space_count;
					var date_space;
					var id_chat=json[index].id_chat;
					var fornotif=json[index].notif;
					
					if(receiver == sender){
						receiver_x=receiver_x;
						liststyle="lisender";
					}else{
						receiver_x=sender;
						liststyle="lireceiver";
					}
					
					date_ex=date.split(":");
					date_split_space=date_ex[0].split(" ");
					date_space_count=date_split_space.length;
					date_space="";
					
					for(i=0;i<date_space_count;i++){
						date_space=date_space + date_split_space[i];
					}
					
					date=date_space + date_ex[1] + id_chat;
					var title_li=$("#" + receiver_x + sender + date).attr("title");
					
					totalnotif=fornotif;
					notif[receiver_x]=fornotif;
					if((status==0) && (sender != receiver)){
						//$('#header_chat_with' + receiver_x).css("background-color","#35AC19");
						//pop_chat(receiver_x);
						//notif[receiver_x]=parseInt(notif[receiver_x]) + 1;
						
					}
					
					if(typeof title_li == "undefined"){
						$('#ul_message_' + receiver_x).append("<li class='"+liststyle+"' id='"+receiver_x + sender + date + "' title='0'><span> "+sender + "</span> :<br/>" + message+"<span style='font-size:8px; color:#808080'><i>&nbsp;&nbsp;&nbsp; Sent on "+date_new+"</i></span></li>");
						$("#"+receiver_x + sender + date).attr("title","1");
					}
						
				});
			}
		});
	}
	
	function pop_chat(user_chat_with){
		var usr = $("."+user_chat_with).attr("id");
		
		chat_with(usr);
	}
	
	function send_chat(usr){
		var receiver = $("#" + usr).attr('title');
		var message = $('#message_' + receiver).val();
		var sender = $('#sender').val();
		var id_chat;
		
		$.ajax({
			type:"POST",
			url : "send_chat.php",
			data:"receiver=" + receiver + "&message=" +message + "&sender=" + sender,
			success:function(data){
				
			}
		});
		
		$('#message_' + receiver).val('');
	}
	
	function remove_div(usr){
		width_input =$('#right_width').val();
		width=parseInt(width_input) - 305;
		$('#right_width').val(width);
		$('#chat_with' + usr).remove();
	}
	
	function update_chat(usr){
		var sender = $("#" + usr).attr('title');
		notifUser[sender]="";
		$('#header_chat_with' + sender).css("background-color","#0F808F");
		$.ajax({
			type:"POST",
			data:"sender=" + sender,
			url:"update_chat.php",
			success:function(data){
				
			}
		});
	}
	
</script>
<script type="text/javascript" src="common/script/unicorn.js"></script>
<script type="text/javascript" src="common/script/jquery.min.js"></script>
<link rel="stylesheet" href="common/style/bootstrap.css"/>
<link rel="stylesheet" href="common/style/styles_side_menu.css">
<body id="body_chat">
	<div id="chat_with" style='width:1200px; right:300px; position:fixed;  z-index:30; bottom:0;'>
		<div style="width:300px; height:30px; right:300px; float:right;"></div>
		<div style="width:300px; height:30px; right:300px; float:right;"></div>
	</div>
	<input type="hidden" id="right_width" value="0"/>
	<div id="chat_form" style="width:300px;  position:fixed; z-index:30; display:none; background-color:#0A384A;">
	<div id="chat_label" style="background-color:#0A384A; width:241px; padding:5px;  color:#fff">
			Chatting &nbsp;&nbsp;<span id="totalnotif"></span> &nbsp;<img style="float:right" src="images/Chat_icon.png" width="20" height="20"/>
		</div>
		<div id="div_list_user" style="width:250px;   height:900px;">
			<!--<div style="height:650px; background-color:#0A384A;">
				<ul id="ul_chat" style="list-style:none"></ul>
			</div>-->
			<div id="wrapper_side_menu" style="width:250px;   height:900px;">
				<!--<ul class='menu' id="ul_chat" style="list-style:none">
					<li class='current' title=''><a class="1" href='#'>User 1</a>
						<ul>
							<li><a href='#'>Tes 1</a></li>
							<li><a href='#'>Tes 2</a></li>
						</ul>
					</li>
					<li class='current' id='' title=''><a class="1" href='#'>User 2</a>
						<ul>
							<li><a href='#'>Tes 1</a></li>
							<li><a href='#'>Tes 2</a></li>
						</ul>
					</li>
				</ul>-->
				<?php
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));
	$sql="SELECT `grpmenuaccessa` FROM `tbsecusernamea` WHERE `username`='$username'";	
	$sql2="SELECT [grpmenuaccessa] FROM [dbo].[tbsecusernamea] WHERE [username]='$username'";	
	$result=sql_query($sql, $sql2);
	$r=sql_fetch_array($result);
	if(empty($r['grpmenuaccessa'])) $thisuser=trim(getMyCookies('keico_username')); else $thisuser=$r['grpmenuaccessa'];

    $query="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
    $mysql=sql_query($query);
    $r=sql_fetch_array($mysql);
    $type=$r["type"];

	echo "<ul class='menu'>";
	$query="SELECT DISTINCT(`mainmenu`) FROM `tbsecmenulista` WHERE `statusmenu`='2main' AND `modulename`='admin' AND `via`='web'";
	$query2="SELECT DISTINCT([mainmenu]) FROM [dbo].[tbsecmenulista] WHERE [statusmenu]='2main' AND [modulename]='admin' AND `via`='web'";
	$mysql=sql_query($query, $query2);
	while($r=sql_fetch_array($mysql)):
		$query="SELECT DISTINCT(`submenu`), `valuemenu`, `countmenu` FROM `tbsecmenuaccessa` WHERE 
				`read`='c' AND `modulename`='admin' AND `mainmenu`='" . $r["mainmenu"] . "' 
				AND `grpmenuaccessa`='$thisuser' AND `submenu` <> '' AND `via`='web' ORDER BY `countmenu` ASC";
		$query2="SELECT DISTINCT([submenu]), [valuemenu], [countmenu] FROM [dbo].[tbsecmenuaccessa] WHERE 
				[read]='c' AND [modulename]='admin' AND [mainmenu]='" . $r["mainmenu"] . "' 
				AND [grpmenuaccessa]='$thisuser' AND [submenu] <> '' AND `via`='web' ORDER BY [countmenu] ASC";
		$sql=sql_query($query, $query2);
		$num=sql_num_rows($sql);
		if($num > 0)
			$submenu.="<li class=\"current\"><a href=\"#\" class=\"1\" id=\"1\">" . $r["mainmenu"] . "</a><ul>";
			
		while($data=sql_fetch_array($sql)):
			 $submenu .= "<li><a href=\"" . $data["valuemenu"] . "\" target=\"mainFrame\">" . $data["submenu"] . "</a></li>";
			/*
		   if(strtolower($data["submenu"]) == "user login"){

                if($thisuser=="admin"){ //($type == 1)
                    $submenu.="<li><a href=\"" . $data["valuemenu"] . "\" target=\"mainFrame\">" . $data["submenu"] . "</a></li>";
                }
            } else {
                $submenu .= "<li><a href=\"" . $data["valuemenu"] . "\" target=\"mainFrame\">" . $data["submenu"] . "</a></li>";
            }*/
		endwhile;
		if($num > 0) $submenu.="</ul>";
		$submenu.="</li>";
	endwhile;
	echo $submenu."<ul>";
?>
			</div>
			<input type="hidden" id="sender" value="<?php echo getMyCookies("keico_username");?>"/>
			<input type="hidden" id="show_chat" />
			<input type="hidden" id="pop_chat" value="0"/>
			<div>
				Chat With : <span id="label_chat_with"></span>
				<input type="hidden" id="receiver"/>
				<input type="hidden" id="sender" value="<?php echo getMyCookies("keico_username");?>"/>
			</div>
			<div style="height:250px; background-color:#fff;">
				<ul id="ul_message" style="list-style:none">
					
				</ul>
			</div>
			<div>
				<textarea id="message"></textarea>
				<input onClick="send_chat()" type="button" value="Send"/>
				<input type="hidden" id="show_chat" />
			</div>
		</div>
	</div>
</body>
<?php
	}
?>