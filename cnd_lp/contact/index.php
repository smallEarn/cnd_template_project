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

<article id="wrap" class="contact-page">
    <section class="contact-card">
        <header class="contact-head">
            <h2 class="contact-title">お問い合わせ</h2>
            <p class="contact-lead">
                <span>ご不安なことやご質問が<br class="u-sp">ありましたら、</span>
                <span>小さなことでも構いませんので、<br class="u-sp">どんなことでもお気軽に<br class="u-sp">ご相談ください。</span>
                <span>見学をご希望の際は、<br class="u-sp">ご都合のよい日時を</span>
                <span>メッセージ欄に<br class="u-sp">ご記入いただけますと幸いです。</span>
            </p>
        </header>

        <form method="post" action="../confirm/" class="contact-form" id="form01">
            <div class="contact-fields">
                <div class="field">
                    <div class="field-label required">お名前</div>

                    <div class="field-grid field-grid--2">
                        <div class="field-col">
                            <div class="field-box">
                                <input
                                    type="text"
                                    name="inputLname"
                                    value="<?= htmlspecialchars($formTool->currentValue('inputLname') ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                    required
                                >
                            </div>
                            <div class="field-note">姓</div>
                        </div>

                        <div class="field-col">
                            <div class="field-box">
                                <input
                                    type="text"
                                    name="inputFname"
                                    value="<?= htmlspecialchars($formTool->currentValue('inputFname') ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                    required
                                >
                            </div>
                            <div class="field-note">名</div>
                        </div>
                    </div>
                </div>

                <div class="field next">
                    <div class="field-label">
                        <span class="required">電話番号</span><span class="field-sub">（ハイフン無）</span>
                    </div>
                    <div class="field-box">
                        <input
                            type="tel"
                            name="inputTel"
                            value="<?= htmlspecialchars($formTool->currentValue('inputTel') ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            pattern="[0-9]+"
                        >
                    </div>
                </div>

                <div class="field">
                    <div class="field-label required">メールアドレス</div>
                    <div class="field-box">
                        <input
                            type="email"
                            name="inputMail"
                            value="<?= htmlspecialchars($formTool->currentValue('inputMail') ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                    </div>
                </div>

                <div class="field">
                    <div class="field-label required">メッセージ</div>
                    <div class="field-box field-box--textarea">
                        <textarea
                            name="inputContent"
                            rows="6"
                            required
                        ><?= htmlspecialchars($formTool->currentValue('inputContent') ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                </div>
            </div>

            <?php $token = new \APP\CsrfValidator(); ?>
            <input type="hidden" name="token" value="<?= $token->generate(); ?>">
            <input type="hidden" name="pageKind" value="1">

            <div class="contact-actions">
                <button type="submit" class="btn-main" name="submitConfirm">
                    入力内容の確認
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
