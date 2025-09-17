<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <link rel="stylesheet" href="css/reset.css"> -->
    <link rel="stylesheet" href="css/report.css">
    <link rel="stylesheet" href="css/common.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<header>
    <div id="header-top">
    </div>
    
    <div class="header-inner">
    
    <p id="logo"><a href="index.php"><img src="images/logo_home.png" alt="Travel Logo"></a></p>
    
    <!--開閉ブロック-->
    <div id="menubar">
    
    <nav>
    <ul>
        <li><a href="index.php">ホーム<span>Home</span></a></li>
        <li><a href="destinations.php">マップ<span>Map</span></a>
            <ul>
                <li><a href="hokkaido.php#link1">北海道</a></li>
                <li><a href="destinations.php#link2">東北</a></li>
                <li><a href="destinations.php#link3">関東</a></li>
                <li><a href="destinations.php#link4">中部</a></li>
                <li><a href="destinations.php#link5">近畿</a></li>
                <li><a href="destinations.php#link6">中国・四国</a></li>
                <li><a href="destinations.php#link7">九州</a></li>
                <li><a href="destinations.php#link8">沖縄</a></li>
            </ul>
        </li>
        <li><a href="activities.php">四季<span>Season</span></a>
            <ul>
                <li><a href="activities_itemharu.php">春</a></li>
                <li><a href="activities_itemnatsu.php">夏</a></li>
                <li><a href="activities_itemaki.php">秋</a></li>
                <li><a href="activities_itemhuyu.php">冬</a></li>
            </ul>
        </li>
        <li><a href="events.php">レビュー<span>Review</span></a></li>
        <li><a href="my_account.php">マイページ<span>Mypage</span></a></li>
    </ul>
    </nav>
    
    </div>
    <!--/#menubar-->
    
    </div>
    
</header>
        <link href='https://fonts.googleapis.com/css?family=Lato:100,300,400,700' rel='stylesheet' type='text/css'>
<div id="perspective">
        <div id="container">
          <div class="face front">
                <div id="white"><h1>Contact Me!<br><span>--------</span></h1></div>
            </div>
            <div class="face back">
                <div id="open"></div>
                <div id="folds"></div>
                <div class="button con">contact form</div>
                <div id="letter">
                    <hgroup>
                        <h1 id="info">P: 123.456.7890</h1>
      									<h2>---- or ----</h2>
                    </hgroup>
                    <p>

    <form action="submit_report.php" method="post" novalidate="novalidate" id="myform">
      
           <span class="Name">
             <input type="text" name="Name" value="" size="40" class="nameinput" aria-required="true" aria-invalid="false" placeholder="なまえ">
          </span>
             
          <span class="Email">
                <input id="item_id" name="item_id" type="text" placeholder="都道府県" class="emailinput" required>
          </span>
            
          <div class="stars">
            <span>
                <input id="review01" type="radio" name="rating" value="★★★★★"><label for="review01">★</label>
                <input id="review02" type="radio" name="rating" value="★★★★"><label for="review02">★</label>
                <input id="review03" type="radio" name="rating" value="★★★"><label for="review03">★</label>
                <input id="review04" type="radio" name="rating" value="★★"><label for="review04">★</label>
                <input id="review05" type="radio" name="rating" value="★"><label for="review05">★</label>
            </span>
        </div>        
            
          <span class="Message">
            <textarea name="Message" cols="40" rows="10" aria-invalid="false" placeholder="REVIEW"></textarea>
          </span>
            
          <input type="submit" value="Send" class="button send">
           
    </form>
    </p>
                </div>
            </div>
        </div>
</div>
<div id="wrapper"></div>    <script>
    /*/Still need to add:
-form validation
-fix send button
-fix middle close
-open on one click?
-fix nudge after opening
-rework form color scheme
*/
// window.alert("sometext");
var C = $('#container'),
A = $('#open'),
L = $('#letter'),
B = $('.button.con'),
H = $('#letter hgroup h2'),
F = $('.front'),
W = $('#wrapper'),
P = $('#perspective'),
closed = true;
$(function() {
// Handler for .ready() called.
$("textarea").text("");
});

F.click(function(){
C.css({
'transition':'all 1s',
'transform':'rotateY(180deg)',
});
A.css({
'transition':'all 1s .5s',
'transform':'rotateX(180deg)',
'z-index': '0'
});
W.css({
'visibility':'visible'
});
});

// open/close and spin
W.click(function() {
var message =$.trim($('textarea').val());
if (message.length > 0) {//they wrote something in the message
var r=confirm("You have not sent your message, would you still like to close the form?");
if (r==false)//they don't want to close
{
return;
}
else //they do want to close. clear message
{
document.getElementById("myform").reset();
}
}
if(closed===false){
L.css({
'transition':'all .7s',
'top':'3px',
'height':'200px'
});
P.css({
'transform':'translateY(0px)'
});
F.css({
'transform':'rotateZ(0deg)'
}); 
H.css({
'transition':'all .5s',
'transform':'rotateZ(0deg)'
});
C.css({
'transition':'all 1.2s .95s'
});
A.css({
'transition':'all 1.2s .7s'
});
H.css({
'transition':'all .5s'
});
document.getElementById("info").innerHTML = "P:123.456.7890";
closed=true;
}
else{
C.css({
'transition':'all 1s .5s',
});
A.css({
'transition':'all .5s',
});  
closed=false;
}
C.css({
'transform':'rotateY(0deg) rotate(3deg)'
});
A.css({
'transform':'rotateX(0deg)',
'z-index': '10'
});  
W.css({
//'transition':'all .5s',
'visibility':'hidden'
}); 
});
// Open letter
B.click(function() {

L.css({
'transition':'all .5s 1s',
'top':'-600px',
'height':'550px'
});
P.css({
'transition':'all 1s',
'transform':'translateY(450px)'
});
H.css({
'transition':'all 1s',
'transform':'rotateZ(180deg)'
});
document.getElementById("info").innerHTML = "Contact Me!";
}); 


</script>
<?php require_once dirname(__FILE__) . '../temp/footer.php'; ?>

<!--ページの上部へ戻るボタン-->
<div class="pagetop"><a href="#"><i class="fas fa-angle-double-up"></i></a></div>

<!--開閉ボタン（ハンバーガーアイコン）-->
<div id="menubar_hdr">
    <div class="menu-icon">
      <span></span><span></span><span></span>
    </div>
  </div>
  <!--jQueryの読み込み-->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <!--スライドショー（slick）-->
  <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
  <script src="js/slick.js"></script>
  <!--パララックス（inview）-->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/protonet-jquery.inview/1.1.2/jquery.inview.min.js"></script>
  <script src="js/jquery.inview_set.js"></script>
  <!--このテンプレート専用のスクリプト-->
  <script src="js/main.js"></script>
</body>
</html>

