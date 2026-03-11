<?php ob_start(); ?>
<?php
require_once __DIR__ . '/../vendor/autoload.php';
ini_set('display_errors', 0);

use \APP\Form;
use \APP\CsrfValidator;
use \Dotenv\Dotenv;

// 他サイトでiframe引用を禁止
header('X-FRAME-OPTIONS: SAMEORIGIN');

// セッションの開始
session_cache_expire(0);
session_cache_limiter('private_no_expire');
session_start();

// 環境で振り分けできるように.envの読み込み
$dotenv = new Dotenv(__DIR__ . '/../');
$dotenv->load();

// フォームクラスの作成
$formTool = new Form();

// .envを読み込んでメールアドレスをセット
$thisEnv = getenv('THIS_ENV');
$formTool->setAdminToEmail(getenv($thisEnv . '_ADMIN_TO_EMAIL'));
$formTool->setAdminFromEmail(getenv($thisEnv . '_ADMIN_FORM_EMAIL'));
$formTool->setAdminFromName(getenv($thisEnv . '_ADMIN_FORM_NAME'));
$formTool->setAdminReturnPath(getenv($thisEnv . '_ADMIN_RETURN_PATH'));

$formTool->setUserFormEmail(getenv($thisEnv . '_USER_FORM_EMAIL'));
$formTool->setUserFormName(getenv($thisEnv . '_USER_FORM_NAME'));
$formTool->setUserReturnPath(getenv($thisEnv . '_USER_RETURN_PATH'));

$formTool->setSmtpUserName(getenv($thisEnv . '_SMTP_USER'));
$formTool->setSmtpPassword(getenv($thisEnv . '_SMTP_PASSWORD'));
$formTool->setSmtpHost(getenv($thisEnv . '_SMTP_HOST'));
$server = getenv('MAIN_SERVER');

// フォームとバリデーションルールを設定
$formTool->setForms([
    'inputPropertyInfo' => [
        'name'    => '物件情報',
        'type'    => 'text',
        'require' => false,
        'rule'    => []
    ],

    'inputCheck' => [
        'name'    => 'お問い合わせ種別',
        'type'    => 'checkbox',
        'require' => true,
        'rule'    => []
    ],

    'inputLname' => [
        'name'    => '氏名（姓）',
        'type'    => 'text',
        'require' => true,
        'rule'    => [
            'min' => 1,
            'max' => 50,
        ]
    ],

    'inputFname' => [
        'name'    => '氏名（名）',
        'type'    => 'text',
        'require' => true,
        'rule'    => [
            'min' => 1,
            'max' => 50,
        ]
    ],

    'inputTel' => [
        'name'    => '電話番号',
        'type'    => 'text',
        'require' => true,
        'rule'    => []
    ],

    'inputZip' => [
        'name'    => '郵便番号',
        'type'    => 'text',
        'require' => true,
        'rule'    => []
    ],

    'inputMail' => [
        'name'    => 'メールアドレス',
        'type'    => 'text',
        'require' => true,
        'rule'    => [
            'mail' => true
        ]
    ],

    'inputAddress' => [
        'name'    => '住所 ',
        'type'    => 'text',
        'require' => true,
        'rule'    => [
            'min' => 2,
            'max' => 50,
        ]
    ],

    'inputContent' => [
        'name'    => 'その他（ご質問・ご要望）',
        'type'    => 'text',
        'require' => true,
        'rule'    => [
            'min' => 0,
            'max' => 1000,
        ]
    ]
]);

// メッセージバッグの初期化
if ($formTool->getMessages() === false) {
    $formTool->setMessages([]);
    $messages = $formTool->getMessages();
}

// バリデーション
$isComplete = false;
if (!empty($_POST)) {
    // POST値のバリデーション
    $formTool->validate();

    // バリデーションエラーが格納される
    $messages   = $formTool->getMessages();
    $isComplete = $formTool->isComplete($messages);
}

$isEmptyPost         = empty($_POST);
$hasValidayteError   = (!empty($_POST) && !empty($messages)) || (isset($_POST["send"]) && $_POST["send"] == "false");
$hasNotValidateError = (!isset($_POST["send"]) || $_POST["send"] != "false") && (empty($messages) || !empty($_POST["send"]));
$alreadySendMail     = isset($_SESSION["sendMail"]) && $_SESSION["sendMail"] == 1 ? true : false;

$isIndex    = (($isEmptyPost || $hasValidayteError) && !$isComplete) || $alreadySendMail;
$isConfirm  = !$isEmptyPost && $hasNotValidateError && !$isComplete && !$alreadySendMail;
$isComplete = !$isEmptyPost && $isComplete && !$alreadySendMail;

$protocol  = empty($_SERVER["HTTPS"]) ? "http://" : "https://";
$canonical = $protocol . $_SERVER["HTTP_HOST"];

if ($isIndex) {
    unset($_POST["send"]);
}

if (isset($_SESSION['sendMail'])) {
    unset($_SESSION['sendMail']);
    $_POST = [];
}

// エラー時はindexに飛ばす
if ($hasValidayteError) {
    echo "<form method='post' action='../' id='form01'>";
    foreach ($_POST as $key => $val) {
        if ($key === 'inputCheck' && !empty($formTool->currentValue($key))) {
            foreach ($formTool->currentValue($key) as $value) {
                echo '<input type="hidden" style="display:none;" name="' . $key . '[]" value="' . $value . '" >';
            }
        } else {
            echo '<input type="hidden" id="' . $key . '" name="' . $key . '" value="' . $formTool->currentValue($key) . '" >';
        }
    }
    echo '<input type="hidden" id="pageKind" name="pageKind" value="1">';
    echo '</form>';
    echo '<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>';
    echo '<script>$("#form01").submit();</script>';
    exit;
}

$root        = '../';
$title       = 'ページタイトル';
$description = 'ページディスクリプション';

// start content
?>

<article id="wrap" class="confirm-page">
    <section class="confirm">
        <h2 class="confirm__title">お問い合わせ内容確認</h2>

        <p class="confirm__lead">
            <span>以下の内容でよろしければ、</span>
            <span>「送信する」ボタンを押してください。</span>
            <span>内容を修正する場合は、<br class="u-sp">「戻る」からご変更いただけます。</span>
        </p>

        <form method="post" action="../complete/" class="confirm__form" id="form01">
            <div class="confirm__box">
                <div class="c-row">
                    <div class="c-row__label">お名前</div>
                    <div class="c-row__value">
                        <?php
                        $inputLname = $formTool->currentValue('inputLname') ?? '';
                        $inputFname = $formTool->currentValue('inputFname') ?? '';

                        $fullName = trim($inputLname . ' ' . $inputFname);

                        if ($fullName === '') {
                            $fullName = '山田 さくら';
                        }

                        echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8');
                        ?>
                    </div>
                </div>

                <div class="c-row">
                    <div class="c-row__label">電話番号</div>
                    <div class="c-row__value">
                        <?php
                        $tel = $formTool->currentValue('inputTel') ?? '';

                        if ($tel === '') {
                            $tel = '09012345678';
                        }

                        echo htmlspecialchars($tel, ENT_QUOTES, 'UTF-8');
                        ?>
                    </div>
                </div>

                <div class="c-row">
                    <div class="c-row__label">メールアドレス</div>
                    <div class="c-row__value">
                        <?php
                        $mail = $formTool->currentValue('inputMail') ?? '';

                        if ($mail === '') {
                            $mail = 'sakura.yamada@example.com';
                        }

                        echo htmlspecialchars($mail, ENT_QUOTES, 'UTF-8');
                        ?>
                    </div>
                </div>

                <div class="c-row c-row--message">
                    <div class="c-row__label">メッセージ</div>
                    <div class="c-row__value">
                        <?php
                        $content = $formTool->currentValue('inputContent') ?? '';

                        if ($content === '') {
                            $content = "はじめまして。
                ホームページを拝見し、支援の考え方に共感しました。年中の子どもについて、癇癪や切り替えの難しさがあり、一度お話を伺えたらと思いお問い合わせしました。見学も検討しており、可能でしたら平日の午前中でご案内いただける日があれば教えていただきたいです。よろしくお願いいたします。
                日があれば教えていただきたいです。よろしくお願いいたします。日があれば教えていただきたいです。よろしくお願いいたします。日があれば教えていただきたいです。よろしくお願いいたします。日があれば教えていただきたいです。よろしくお願いいたします。日があれば教えていただきたいです。よろしくお願いいたします。日があれば教えていただきたいです。よろしくお願いいたします。日があれば教えていただきたいです。よろしくお願いいたします。
                日があれば教えていただきたいです。よろしくお願いいたします。";
                        }

                        echo nl2br(htmlspecialchars($content, ENT_QUOTES, 'UTF-8'));
                        ?>
                    </div>
                </div>
            </div>

            <?php
            $token     = new \APP\CsrfValidator();
            $formValue = $formTool->getForms();

            foreach ($formValue as $key => $value) {
                if ($key === 'inputCheck' && !empty($formTool->currentValue($key))) {
                    foreach ($formTool->currentValue($key) as $val) {
                        echo '<input type="hidden" name="' . $key . '[]" value="' . htmlspecialchars($val, ENT_QUOTES, 'UTF-8') . '">';
                    }
                } else {
                    echo '<input type="hidden" id="' . $key . '" name="' . $key . '" value="' . htmlspecialchars($formTool->currentValue($key) ?? '', ENT_QUOTES, 'UTF-8') . '">';
                }
            }
            ?>

            <input type="hidden" name="token" value="<?php echo $token->generate(); ?>">
            <input type="hidden" name="send" value="true" class="sendFlg">
            <input type="hidden" id="pageKind" name="pageKind" value="2">

            <div class="confirm__buttons">
                <button type="button" class="confirm__btn confirm__btn--back" id="back_btn">
                    <span>戻る</span>
                </button>
                <button type="submit" class="confirm__btn confirm__btn--send" name="submitConfirm" id="comp_btn">
                    <span>送信する</span>
                </button>
            </div>
        </form>
    </section>
</article>




<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script>
$(function () {
    $('#back_btn').on('click', function () {
        $('#form01').attr('action', '../');
        $('#form01').submit();
    });
    $('#comp_btn').on('click', function () {
        $('#form01').submit();
    });
});
</script>

<?php
// end content
?>
<?php $content = ob_get_contents(); ?>
<?php ob_end_clean(); ?>
<?php
include($root . '_layout.php');
?>
