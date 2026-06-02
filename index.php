<?php
require_once "db.php";
?>
<html>

<head>
<meta http-equiv="Content-Language" content="pt-br">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Welcome to Gabrovk</title>
<script language="JavaScript">
<!--
function FP_swapImg() {//v1.0
 var doc=document,args=arguments,elm,n; doc.$imgSwaps=new Array(); for(n=2; n<args.length;
 n+=2) { elm=FP_getObjectByID(args[n]); if(elm) { doc.$imgSwaps[doc.$imgSwaps.length]=elm;
 elm.$src=elm.src; elm.src=args[n+1]; } }
}

function FP_preloadImgs() {//v1.0
 var d=document,a=arguments; if(!d.FP_imgs) d.FP_imgs=new Array();
 for(var i=0; i<a.length; i++) { d.FP_imgs[i]=new Image; d.FP_imgs[i].src=a[i]; }
}

function FP_getObjectByID(id,o) {//v1.0
 var c,el,els,f,m,n; if(!o)o=document; if(o.getElementById) el=o.getElementById(id);
 else if(o.layers) c=o.layers; else if(o.all) el=o.all[id]; if(el) return el;
 if(o.id==id || o.name==id) return o; if(o.childNodes) c=o.childNodes; if(c)
 for(n=0; n<c.length; n++) { el=FP_getObjectByID(id,c[n]); if(el) return el; }
 f=o.forms; if(f) for(n=0; n<f.length; n++) { els=f[n].elements;
 for(m=0; m<els.length; m++){ el=FP_getObjectByID(id,els[n]); if(el) return el; } }
 return null;
}
// -->
</script>
</head>

<body onload="FP_preloadImgs(/*url*/'button2.jpg', /*url*/'button3.jpg', /*url*/'button5.jpg', /*url*/'button6.jpg')">

<p align="center"><font face="Arial" size="6">Welcome to Gabrovk!</font></p>
<p align="center"><font face="Arial" size="6">to use this instance follow these 
steps</font></p>
<p align="center"><font face="Arial" size="6">1. Open OpenVK app </font></p>
<p align="center"><font face="Arial" size="6">2. Go to instances </font></p>
<p align="center"><font face="Arial" size="6">3. Click on +</font></p>
<p align="center"><font face="Arial" size="6">4. Put this url,only use https 
mode if your site have https</font></p>
<p align="center"><font face="Arial" size="6">5. Create a account on Register 
Page</font></p>
<p align="center"><font face="Arial" size="6">6. after registering put the email 
you used on the account and your password and start blog on Gabrovk</font></p>
<p align="center"><font size="5" face="Arial">Copyright © 2026 Gabe Clevin K.
</font>&nbsp;
<a href="https://github.com/gabeclevink/Gabrovk">
<img border="0" id="img1" src="button1.jpg" height="20" width="100" alt="Original Source" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'button2.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'button1.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'button3.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'button2.jpg')" fp-style="fp-btn: Embossed Rectangle 1" fp-title="Original Source"></a>
<a href="register.php">
<img border="0" id="img2" src="button4.jpg" height="20" width="100" alt="Register Page" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'button5.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'button4.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'button6.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'button5.jpg')" fp-style="fp-btn: Embossed Rectangle 1" fp-title="Register Page"></a></p>
<p align="center">&nbsp;</p>

</body>

</html>
