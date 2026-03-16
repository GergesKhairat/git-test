<?php
// require_once '../App.php';
$session->get("errors");
if ($session->get("errors")) {
    foreach ($session->get("errors") as $err) { ?>
        <div class="alert alert-danger"><?php echo $err ?></div>
    <?php }
    $session->remove("errors");
}
if ($session->get("success")) { ?>
    <div class="alert alert-success"><?php echo $session->get("success") ?></div>
<?php
    $session->remove("success");
}
