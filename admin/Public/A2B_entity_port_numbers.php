<?php

include '../lib/admin.defines.php';
include '../lib/admin.module.access.php';
include '../lib/Form/Class.FormHandler.inc.php';
include './form_data/FG_var_port_numbers.inc';
include '../lib/admin.smarty.php';

if (!has_rights(ACX_CUSTOMER)) {
    Header("HTTP/1.0 401 Unauthorized");
    Header("Location: PP_error.php?c=accessdenied");
    die();
}

$HD_Form->setDBHandler(DbConnect());
$HD_Form->init();

if ($id != "" || !is_null($id)) {
    $HD_Form->FG_EDITION_CLAUSE = str_replace("%id", "$id", $HD_Form->FG_EDITION_CLAUSE);
}

if (!isset($form_action)) $form_action = "list";
if (!isset($action))      $action      = $form_action;

/* Duplicate-number guard: the generic FormHandler Add flow has no pre-insert
 * duplicate check of its own — on a genuine UNIQUE constraint violation (the
 * `number` column), Add_table() just returns false, no redirect happens (that
 * only fires on success), and the framework's generic render path for a form
 * still sitting on "add" (as opposed to "ask-add") produces a broken, truncated
 * response instead of a normal page. Catching it here, before perform_action()
 * ever runs the insert, avoids hitting that framework quirk at all. */
$port_number_duplicate_error = '';
if ($form_action === 'add' && isset($number) && $number !== '') {
    $dup_check = $HD_Form->DBHandle->Execute(
        "SELECT id FROM cc_port_numbers WHERE number = " . $HD_Form->DBHandle->qstr($number)
    );
    if ($dup_check && !$dup_check->EOF) {
        $port_number_duplicate_error = sprintf(
            gettext("Number %s is already registered — edit or delete the existing entry instead."),
            htmlspecialchars($number)
        );
        $form_action = 'ask-add';
    }
}

$list = ($form_action === 'ask-add' && $port_number_duplicate_error !== '')
    ? null
    : $HD_Form->perform_action($form_action);

$smarty->display('main.tpl');

if ($form_action == "list") {
    $HD_Form->create_search_form();
}

if ($port_number_duplicate_error !== '') {
    echo '<center><p style="color:red;font-weight:bold;">' . $port_number_duplicate_error . '</p></center>';
}

$HD_Form->create_toppage($form_action);
$HD_Form->create_form($form_action, $list, $id = null);
$smarty->display('footer.tpl');
