<?php ob_start(); ?>
<?php
$root        = '.././';
$pageTitle = 'TOTOFULL - じぶんらしさを、力に変える。';
?>
<section class="recruit" id="recruit">
    <div class="recruit__inner">
        <img src="/assets/img/nav7.svg" alt="Recruitment Header Image" class="recruit__headerimg" />
        <h1 class="recruit__heading">採用情報</h1>

        <div class="recruit__card">
            <dl class="recruit__table">
                <div class="recruit__row">
                    <dt class="recruit__th">待遇</dt>
                    <dd class="recruit__td">正社員</dd>
                </div>

                <div class="recruit__row">
                    <dt class="recruit__th">勤務時間</dt>
                    <dd class="recruit__td">9:00〜18:00（休憩1時間）</dd>
                </div>

                <div class="recruit__row">
                    <dt class="recruit__th">勤務日</dt>
                    <dd class="recruit__td">月曜日〜土曜日のうち週5日</dd>
                </div>

                <div class="recruit__row">
                    <dt class="recruit__th">休日・休暇</dt>
                    <dd class="recruit__td">
                        <span>年間休日120日・週休2日制・有給休暇（法定通り）・年末年始休暇・夏季休暇・</span>
                        </span>育児休暇・産前産後休暇</span>
                    </dd>
                </div>

                <div class="recruit__row">
                    <dt class="recruit__th">資格・経験</dt>
                    <dd class="recruit__td">
                        <span>公認心理師・臨床心理士・臨床発達心理士・言語聴覚士・作業療法士・理学療法士・</span>
                        <span>社会福祉士・保育士・幼稚園教諭・特別支援学校教諭・又はそれに準ずる資格・経験のいずれか</span>
                    </dd>
                </div>

                <div class="recruit__row">
                    <dt class="recruit__th">給与</dt>
                    <dd class="recruit__td">
                        教室長候補 月給30万円以上<br>
                        指導員 月給22万円以上（資格資格・経験により変更あり）
                    </dd>
                </div>
            </dl>
        </div>

        <div class="recruit__card nextcard">
            <dl class="recruit__table below">
                <div class="recruit__row">
                    <dt class="recruit__th">待遇</dt>
                    <dd class="recruit__td">パートタイム</dd>
                </div>

                <div class="recruit__row">
                    <dt class="recruit__th">勤務時間</dt>
                    <dd class="recruit__td">
                        火曜〜土曜<br class = u-sp> 9：00〜18：00の間で6時間以上<br class = u-sp> 週1勤務から可能
                    </dd>
                </div>

                <div class="recruit__row">
                    <dt class="recruit__th">資格・経験</dt>
                    <dd class="recruit__td">
                        <span>公認心理師・臨床心理士・臨床発達心理士・言語聴覚士・作業療法士・理学療法士・</span>
                        <span>社会福祉士・保育士・幼稚園教諭・特別支援学校教諭・又はそれに準ずる資格・経験のいずれか</span>
                    </dd>
                </div>

                <div class="recruit__row">
                    <dt class="recruit__th">給与</dt>
                    <dd class="recruit__td">時給1,500円〜2,000円（資格・経験により変更あり）</dd>
                </div>
            </dl>
        </div>

        <div class="recruit__sched">
            <p class="recruit__schedTitle">一日の流れ</p>

            <div class="recruit__schedRow">
                <p class="recruit__time recruit__time--green">9：00〜10：00</p>
                <p class="recruit__text">朝礼・掃除</p>
            </div>

            <div class="recruit__schedRow ">
                <p class="recruit__time recruit__time--pink">10：00〜15：00</p>
                <p class="recruit__text">
                    <span>指導準備・お子様の指導・</span>
                    <span>親御様へのフィードバック・</span>
                    <span>指導片付け・指導記録記入・自己学習等</span>
                </p>
            </div>

            <div class="recruit__schedRow">
                <p class="recruit__time recruit__time--blue">17：00〜18：00</p>
                <p class="recruit__text">終礼・明日の指導準備</p>
            </div>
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