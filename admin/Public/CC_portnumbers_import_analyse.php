<?php

/* vim: set expandtab tabstop=4 shiftwidth=4 softtabstop=4: */

include '../lib/admin.defines.php';
include '../lib/admin.module.access.php';
include '../lib/admin.smarty.php';

set_time_limit(0);

if (!has_rights(ACX_CUSTOMER)) {
    Header("HTTP/1.0 401 Unauthorized");
    Header("Location: PP_error.php?c=accessdenied");
    die();
}

check_demo_mode();

getpost_ifset(array('task', 'status', 'uploadedfile_name', 'uploadedfile_type', 'port_type'));

$savecsv = $_GET['savecsv'];

$port_type = strtolower((string) $port_type);
if ($port_type !== 'in' && $port_type !== 'out') {
    echo gettext("No Port Type selected ! Go back and choose Port In or Port Out.");
    exit();
}

$field[0] = "Number";
$field[1] = "Port Type";

$FG_DEBUG = 0;
$FG_TABLE_ALTERNATE_ROW_COLOR[] = "#FFFFFF";
$FG_TABLE_ALTERNATE_ROW_COLOR[] = "#F2F8FF";

$my_max_file_size = (int) MY_MAX_FILE_SIZE_IMPORT;

if ($task == 'upload') {
    $the_file_name = $_FILES['the_file']['name'];
    $the_file_type = $_FILES['the_file']['type'];
    $the_file = $_FILES['the_file']['tmp_name'];

    if (count($_FILES) > 0) {
        $errortext = validate_upload($the_file, $the_file_type);
        if ($errortext != "" || $errortext != false) {
            echo $errortext;
            exit;
        }
        $new_filename = "/tmp/" . MDP(6) . ".csv";
        if (file_exists($new_filename)) {
            echo $_FILES["file"]["name"] . " already exists. ";
        } else {
            if (!move_uploaded_file($_FILES["the_file"]["tmp_name"], $new_filename)) {
                echo gettext("File Save Failed, FILE=" . $new_filename);
            }
        }
        $the_file = $new_filename;
    } else {
        $the_file_type = $uploadedfile_type;
        $the_file = $uploadedfile_name;
    }

    $fp = fopen($the_file, "r");
    if (!$fp) {
        echo gettext('Error: Failed to open the file.');
        exit();
    }

    $nb_imported = 0;
    $nb_skipped_duplicate = 0;
    $nb_skipped_invalid = 0;
    $DBHandle = DbConnect();

    if ($savecsv != 'false') {
        while (!feof($fp)) {
            $ligneoriginal = trim(fgets($fp, 4096));

            if (empty($ligneoriginal)) continue;

            $ligne = str_replace(array('"', "'"), '', $ligneoriginal);
            $val = preg_split('/[;,]/', $ligne);
            $val = array_map('trim', $val);

            if (substr($ligne, 0, 1) == '#' || empty($val[0])) continue;

            // Only the number is read from the file — the port type is the one
            // global selection made on the upload form, applied to every row.
            $number = $val[0];

            if (!preg_match('/^\d{3,20}$/', $number)) { $nb_skipped_invalid++; continue; }

            $dup_check = $DBHandle->Execute("SELECT id FROM cc_port_numbers WHERE number = " . $DBHandle->qstr($number));
            if ($dup_check && !$dup_check->EOF) { $nb_skipped_duplicate++; continue; }

            $query = "INSERT INTO cc_port_numbers (number, port_type) VALUES ("
                . $DBHandle->qstr($number) . ", "
                . $DBHandle->qstr($port_type) . ")";

            $result_query = $DBHandle->Execute($query);
            if ($result_query) {
                $nb_imported++;
            }
        }
        fclose($fp);
    } else {
        // Preview pass: read only the first data line for the confirmation screen.
        while (!feof($fp)) {
            $ligneoriginal = trim(fgets($fp, 4096));
            if (empty($ligneoriginal)) continue;
            $ligne = str_replace(array('"', "'"), '', $ligneoriginal);
            if (substr($ligne, 0, 1) == '#') continue;
            $val = array_map('trim', preg_split('/[;,]/', $ligne));
            if (empty($val[0])) continue;
            break;
        }
        fclose($fp);
    }
}

$smarty->display('main.tpl');

?>

<script type="text/javascript">
<!--
function sendtoupload(form) {
    document.forms["myform"].elements["task"].value = "upload";
    document.forms["myform"].submit();
}
//-->
</script>

<center>
<?php if ($status != "ok") { ?>

<?php echo gettext("The first line of your import is previewed below, please check to ensure everything is correct"); ?>.

<table align="center" border="0" cellpadding="2" cellspacing="2" width="400">
    <tr class="form_head">
        <td class="tableBody" style="padding: 2px;" align="center" width="50%"><strong><span class="white_link"><?php echo gettext("FIELD") ?></span></strong></td>
        <td class="tableBody" style="padding: 2px;" align="center" width="50%"><strong><span class="white_link"><?php echo gettext("VALUE") ?></span></strong></td>
    </tr>
    <?php
    // field[0] (Number) comes from the previewed CSV line; field[1] (Port Type) is
    // the single global selection from the upload form, not a CSV column.
    $preview_value = array(isset($val[0]) ? $val[0] : '', $port_type);
    for ($i = 0; $i < count($field); $i++) { ?>
    <tr bgcolor="<?php echo $FG_TABLE_ALTERNATE_ROW_COLOR[$i % 2] ?>">
        <td class="tableBody" align="left" valign="top"><b><?php echo strtoupper($field[$i]) ?></b></td>
        <td class="tableBody" align="center" valign="top"><?php echo htmlspecialchars($preview_value[$i]) ?></td>
    </tr>
    <?php } ?>
</table>

<br><br>
<table width="95%" border="0" cellspacing="2" align="center" class="records">
    <form name="myform" enctype="multipart/form-data" action="CC_portnumbers_import_analyse.php" method="post">
        <tr>
            <td colspan="2">
                <div align="center"><span class="textcomment">
                    <?php echo gettext("Please check if the data above is correct.") ?> <br><b><?php echo gettext("If Yes") ?></b>, <?php echo gettext("you can continue the import. Otherwise you must fix your csv file!") ?>
                </span></div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <p align="center">
                    <input type="hidden" name="MAX_FILE_SIZE" value="<?php echo $my_max_file_size ?>">
                    <input type="hidden" name="task" value="upload">
                    <input type="hidden" name="status" value="ok">
                    <input type="hidden" name="port_type" value="<?php echo $port_type ?>">
                    <input type="hidden" name="uploadedfile_name" value="<?php echo $new_filename ?>">
                    <input type="hidden" name="uploadedfile_type" value="<?php echo $the_file_type ?>">
                    <input type="submit" value="<?php echo gettext("Continue to Import the Port Numbers"); ?>" onFocus=this.select() class="form_input_button" name="submit1" onClick="sendtoupload(this.form);">
                </p>
            </td>
        </tr>
    </form>
</table>

<?php } else { ?>

<br>
<table width="75%" border="0" cellspacing="2" align="center" class="records">
    <tr>
        <td style="border-bottom: medium dotted #ED2525" align="center">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="2" class="bgcolor_015" style="padding-left: 5px; padding-right: 3px;" align=center>
            <div align="center"><span class="textcomment">
                <br>
                <?php
                $log = new Logger();
                $log->insertLog($_SESSION["admin_id"], 2, "PORT NUMBERS IMPORTED", "$nb_imported imported, $nb_skipped_duplicate duplicate, $nb_skipped_invalid invalid", '', $_SERVER['REMOTE_ADDR'], $_SERVER['REQUEST_URI'], '');
                $log = null;
                ?>
                <?php echo gettext("Success"); ?> — <?php echo $nb_imported; ?> <?php echo gettext("new port numbers have been imported."); ?><br>
                <?php if ($nb_skipped_duplicate > 0) { ?><?php echo $nb_skipped_duplicate; ?> <?php echo gettext("skipped (number already registered)."); ?><br><?php } ?>
                <?php if ($nb_skipped_invalid > 0) { ?><?php echo $nb_skipped_invalid; ?> <?php echo gettext("skipped (invalid number)."); ?><br><?php } ?>
            </span></div>
            <br><br>
        </td>
    </tr>
</table>

<?php } ?>

<br>

<?php
if ($uploadedfile_name != "") {
    unlink($uploadedfile_name);
}
$smarty->display('footer.tpl');
