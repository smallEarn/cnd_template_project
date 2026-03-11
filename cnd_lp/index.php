<?php ob_start(); ?>
<?php
$root        = './';
?>



<?php
// end content
?>
<?php $content = ob_get_contents(); ?>
<?php ob_end_clean(); ?>
<?php
include($root . '_layout.php');
?>
