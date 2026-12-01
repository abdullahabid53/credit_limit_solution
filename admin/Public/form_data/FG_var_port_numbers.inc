<?php

getpost_ifset(array(
    'id', 'number', 'port_type',
));

$HD_Form = new FormHandler("cc_port_numbers", gettext("Port In/Out Number"));

$HD_Form->FG_DEBUG               = 0;
$HD_Form->FG_TABLE_DEFAULT_ORDER = "id";
$HD_Form->FG_TABLE_DEFAULT_SENS  = "DESC";

/* SELECT LISTS */
$porttype_list = array(
    "in"  => array("Port In",  "in"),
    "out" => array("Port Out", "out"),
);

/* LIST VIEW */
$HD_Form->AddViewElement(gettext("ID"),     "id",        "15%", "center", "sort");
$HD_Form->AddViewElement(gettext("NUMBER"), "number",    "55%", "center", "sort");
$HD_Form->AddViewElement(gettext("TYPE"),   "port_type", "30%", "center", "sort");
$HD_Form->FieldViewElement("id, number, port_type");

$HD_Form->CV_NO_FIELDS                      = gettext("NO PORT NUMBERS FOUND");
$HD_Form->CV_DISPLAY_LINE_TITLE_ABOVE_TABLE = false;
$HD_Form->CV_DISPLAY_FILTER_ABOVE_TABLE     = false;

/* SEARCH / FILTER */
$HD_Form->FG_FILTER_SEARCH_FORM = true;
$HD_Form->AddSearchElement_C1(gettext("NUMBER"), 'number', 'numbertype');
$HD_Form->AddSearchElement_Select(gettext("SELECT TYPE"), null, null, null, null, null, "port_type", 0, $porttype_list);

$HD_Form->FG_LIST_ADDING_BUTTON1      = true;
$HD_Form->FG_LIST_ADDING_BUTTON_LINK1 = "A2B_entity_port_numbers.php?form_action=ask-add";
$HD_Form->FG_LIST_ADDING_BUTTON_ALT1  = $HD_Form->FG_LIST_ADDING_BUTTON_MSG1 = gettext("Add Port Number");

$HD_Form->FG_ADDITION = true;
$HD_Form->FG_EDITION  = true;
$HD_Form->FG_DELETION = true;

$HD_Form->AddEditElement(
    gettext("NUMBER"), "number", '$value', "INPUT", "size=20 maxlength=32",
    "11", gettext("The ported phone number (bare digits, no leading 0/966 — same convention as other registered numbers)"), "", "", "", "", "", "", "", ""
);
$HD_Form->AddEditElement(
    gettext("TYPE"), "port_type", "in", "SELECT", "",
    "", gettext("In = the caller/called party is charged onnet. Out = charged offnet."), "list", "", "", "", $porttype_list, "%1", "", ""
);

$HD_Form->FieldEditElement("number, port_type");

$HD_Form->FG_INTRO_TEXT_ADD          = gettext("Register a Port In/Out number.");
$HD_Form->FG_INTRO_TEXT_EDITION      = gettext("Modify the port number entry.");
$HD_Form->FG_INTRO_TEXT_ASK_DELETION = gettext("Remove this port number entry?");
$HD_Form->FG_INTRO_TEXT_ADITION      = '';
$HD_Form->FG_TEXT_ADITION_CONFIRMATION = gettext("Port number saved.");

$HD_Form->FG_GO_LINK_AFTER_ACTION_ADD    = "A2B_entity_port_numbers.php?form_action=list&id=";
$HD_Form->FG_GO_LINK_AFTER_ACTION_EDIT   = "A2B_entity_port_numbers.php?form_action=list&id=";
$HD_Form->FG_GO_LINK_AFTER_ACTION_DELETE = "A2B_entity_port_numbers.php?form_action=list&id=";
