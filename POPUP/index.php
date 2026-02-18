<!DOCTYPE html>
<html>
    <head>
        <meta charset='utf-8'/>
        <title>Example : a popup contact form using jQuery and ColorBox plugin </title>

        <link rel="stylesheet" href="css/colorbox.css" />
     <script src="js/jquery.min.js"></script>
        <script src="js/jquery.colorbox-min.js"></script>

        <script>
            $(document).ready(function(){
                $(".iframe").colorbox({iframe:true, fastIframe:false, width:"90%", height:"90%", transition:"flat", scrolling   : false});
            });
        </script>
       
       
        <style>
            #cboxOverlay{ background:#666666; }
        </style>
               
    </head>
   
    <body>
        <p><h3>Click here for the popup form demo : <a class='iframe' href="isi.php" title="">Contact Us</a></h3></p>
    </body>
</html>