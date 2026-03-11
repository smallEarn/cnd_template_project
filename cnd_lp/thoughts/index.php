<?php ob_start(); ?>
<?php
$root        = '.././';
$pageTitle = 'TOTOFULL - じぶんらしさを、力に変える。';
?>

<section class="thoughts" id="thoughts">
    <div class="thoughts__inner">
        <img src="/assets/img/nav2.svg" alt="" class="thoughts__headerimg" />

        <h1 class="thoughts__title">療育への思い</h1>

        <p class="thoughts__text">
            <span>TOTOFULLは、発達の特性を<br class="u-sp">「できないこと」ではなく、</span>
            <span>その子がもともと持っている<br class="u-sp">個性やカラーだと考えています。</span>
            <span>困りごとは、子どもの異常行動や<br class="u-sp">課題ではなく、</span>
            <span>子ども・環境・関わり方のミスマッチから<br class="u-sp">生まれるものです。</span>
            <span>癇癪やこだわりの強さ、切り替えの難しさ。</span>
            <span>それらは「問題行動」ではなく、</span>
            <span>不安や戸惑い、伝えきれない<br class="u-sp">気持ちのサインです。</span>
            <span>私たちは、行動の見た目だけで<br class="u-sp">判断するのではなく、</span>
            <span>その背景に目を向け、</span>
            <span>安心して過ごせる土台を整えることを<br class="u-sp">何より大切にしています。</span>
            <span>そして、支えるのは子どもだけでは<br class="u-sp">ありません。</span>
            <span>家族も含めて、誰ひとり孤立させない。</span>
            <span>それが、TOTOFULLの揺るがない姿勢です。</span>
        </p>

        <div class="thoughts__graph">
            <img
                src="/assets/img/thoughts-graph.png"
                alt="TOTOFULLの支援方針グラフ"
                class="thoughts__graphImage thoughts__graphImage--pc"
            />

            <img
                src="/assets/img/graph-sp.png"
                alt="TOTOFULLの支援方針グラフ"
                class="thoughts__graphImage thoughts__graphImage--sp"
            />

            <p class="thoughts__graphText">
                <span>十人十色の特性や個性が、<br class="u-sp">そのまま「色」として尊重され、</span>
                <span>新しい価値が生まれる場所、<br class="u-sp">TOTOFULL。</span>
            </p>
        </div>
    </div>
</section>



<?php
// end content
?>
<?php $content = ob_get_contents(); ?>
<?php ob_end_clean(); ?>
<?php
include($root . '_layout.php');
?>