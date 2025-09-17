<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>観光案内サイト・旅行会社向け 無料ホームページテンプレート tp_travel1</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="ここにサイト説明を入れます">
<link rel="stylesheet" href="css/siki.css">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/sakura.css">
<script src="js/header.js"></script>
</head>
<body>
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>
    <div class="cherry-blossom-container">
    <span class="petal" style="width: 12px; height: 12px; left: 489px;"></span>
        <div id="container">
        <div id="contents" class="bg2">
            <main>
                <h2>春<span class="small">Spring</span></h2>
                <!--大きな画像を読み込む為のボックスなので削除しないで下さい-->
                <div class="thumbnail-view-parts"></div>
                <!--サムネイルブロック-->
                <div class="thumbnail-parts">
                    <img src="images/4.jpg" alt="">
                    <img src="images/randoseru.jpg" alt="">
                    <img src="images/koinobori.jpg" alt="">
                </div>
                <section>
                        <h6>特徴</h6>
                        <div class="center">
                            <p>春は日本の四季の中でも特に華やかな季節で、冬の寒さが和らぎ、生命が再び息を吹き返すような自然の変化が楽しめます。</p>
                            <br>
                            <h5>• 気候:</h5>
                            <p>3月はまだ少し肌寒い日もありますが、4月からは日中が暖かくなり、朝晩も徐々に穏やかになります。特に5月は快晴の日が多く、観光にはベストシーズンです。</p>
                            <br>
                            <h5>• 自然の変化:</h5>
                            <p>桜が咲き誇り、新緑や藤の花、菜の花も見頃を迎えます。北日本では4月下旬から5月にかけて桜が見られるため、「桜前線」を追いかける旅も人気です。</p>
                        </div>
                        <h6>魅力</h6>
                        <div class="center">
                            <h5>1. 桜の美しさとその文化</h5>
                            <p>日本中で桜の開花が祝福され、花見や桜並木の散策が楽しめます。桜は新しいスタートの象徴でもあり、日本の風景を語る上で欠かせない存在です。</p>
                            <br>
                            <h5>2. 新生活の始まり</h5>
                            <p>春は卒業式、入学式、新年度のスタートなど、節目の季節。希望に満ちた雰囲気が社会全体を包み込みます。</p>
                            <br>
                            <h5>3. 穏やかな気候でのアクティビティ</h5>
                            <p>ピクニックやハイキング、庭園めぐりが楽しめ、特に京都や奈良では寺社と花々の共演が見事です。</p>
                            <br>
                            <h5>4. 旬の味覚</h5>
                            <p>たけのこ、山菜、桜えび、イチゴなどの春の食材は、爽やかな味わいで季節感を満喫できます。</p>
                        </div>
                        <h6>イベント</h6>
                        <div class="center">
                            <h5>1. 花見（3月下旬～4月中旬）</h5>
                            <p>桜の名所での宴会や散策が定番。上野公園（東京）、嵐山（京都）、弘前公園（青森）などが人気スポット。</p>
                            <br>
                            <h5>2. ひな祭り（3月3日）</h5>
                            <p>女の子の健やかな成長を願う行事で、雛人形を飾り、ちらし寿司やひなあられを食べます。</p>
                            <br>
                            <h5>3. 春祭り</h5>
                            <p>各地で春を祝う祭りが開催されます。<br>
                            高山春祭り（岐阜）: 豪華な屋台の曳き回し。<br>
                            三社祭（東京）: 神輿や屋台で賑わう。</p>
                            <br>
                            <h5>4. お彼岸（春分の日付近）</h5>
                            <p>先祖を供養するために墓参りをする行事で、おはぎを食べる習慣があります。</p>
                        </div>
                </section>
            </main>
        </div>
    </div>
    <!--/#contents-->
    </div>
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
<!--sakura-->
<script src="sakura.js"></script>
</body>
</html>
