<?php

/* vim: set expandtab tabstop=4 shiftwidth=4 softtabstop=4: */

include ("../lib/admin.defines.php");
include ("../lib/admin.module.access.php");
include ("../lib/admin.smarty.php");

set_time_limit(0);

if (!has_rights(ACX_CUSTOMER)) {
    Header("HTTP/1.0 401 Unauthorized");
    Header("Location: PP_error.php?c=accessdenied");
    die();
}

$my_max_file_size = (int) MY_MAX_FILE_SIZE_IMPORT;

$smarty->display('main.tpl');

?>

<script language="JavaScript" type="text/javascript">
<!--
function sendtoupload(form) {
    if (form.port_type.value.length < 1) {
        alert('<?php echo addslashes(gettext("Please, you must first select Port In or Port Out !")); ?>');
        form.port_type.focus();
        return (false);
    }
    if (form.the_file.value.length < 2) {
        alert('<?php echo addslashes(gettext("Please, you must first select a file !")); ?>');
        form.the_file.focus();
        return (false);
    }
    document.forms["prefs"].elements["task"].value = "upload";
    document.prefs.submit();
}
// -->
</script>

<center>
    <b><?php echo gettext("New Port In/Out numbers have to be imported from a CSV file."); ?></b><br><br>
    <table width="95%" border="0" cellspacing="2" align="center" class="records">
        <form name="prefs" enctype="multipart/form-data" action="CC_portnumbers_import_analyse.php?savecsv=false" method="post">
            <tr>
                <td colspan="2" align="center">
                    <?php echo gettext("All numbers in this file will be imported as"); ?> :
                    <select name="port_type" size="1" style="width=150" class="form_input_select">
                        <option value=""><?php echo gettext("Choose Port In or Port Out"); ?></option>
                        <option value="in"><?php echo gettext("Port In"); ?></option>
                        <option value="out"><?php echo gettext("Port Out"); ?></option>
                    </select>
                    <br><br>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div align="center"><span class="textcomment">
                        <?php echo gettext("Use the example below to format the CSV file — just the numbers, one per line."); ?><br/>
                        <?php echo gettext("Lines starting with # are treated as comments and skipped."); ?><br/>
                        <?php echo gettext("A number already registered (same NUMBER value) is skipped, not overwritten — remove/edit it first via the Port Numbers list if you need to change it."); ?>
                    </span></div>
                    <br/>
                    <center>
                        <div class="myscroll" style="width:600px;height:80px;overflow:auto;border:1px solid #ddd;background-color:#fff;padding:5px;text-align:left;">
# number<br>
966500112233<br>
966500112244<br>
                        </div>
                    </center>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <p align="center"><span class="textcomment">
                        <?php echo gettext("The maximum file size is "); ?>
                        <?php echo $my_max_file_size / 1024 ?> KB
                    </span><br>
                        <input type="hidden" name="MAX_FILE_SIZE" value="<?php echo $my_max_file_size ?>">
                        <input type="hidden" name="task" value="upload">
                        <input name="the_file" type="file" size="50" onFocus=this.select() class="saisie1">
                        <input type="button" value="<?php echo gettext("Import Port Numbers"); ?>" onFocus=this.select() class="form_input_button" name="submit1" onClick="sendtoupload(this.form);">
                    </p>
                </td>
            </tr>
        </form>
    </table>
</center>

<?php

$smarty->display('footer.tpl');
