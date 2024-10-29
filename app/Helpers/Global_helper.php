<?php

use App\Libraries\Permission;

function DB()
{
    $db = \Config\Database::connect();
    return $db;
}
function Cart(){
    $ca = \Config\Services::cart();
    return $ca;
}
function test(){
    $ca = "ok";
    return $ca;
}

function newSession()
{
    $session = \Config\Services::session();
    return $session;
}



function getShortContent($long_text = '', $show = 100) {

    $filtered_text = strip_tags($long_text);
    if ($show < strlen($filtered_text)) {
        return substr($filtered_text, 0, $show) . '...';
    } else {
        return $filtered_text;
    }
}


function statusView($selected = '1') {
    $status = [
        '0' => 'Inactive',
        '1' => 'Active',
    ];

    $row = '';
    foreach ($status as $key => $option) {
        $row .= ($selected == $key) ? $option : '';
    }
    return $row;
}

function globalStatus($selected = 'sel') {
    $status = [
        '1' => 'Active',
        '0' => 'Inactive',
    ];

    $row = '';
    foreach ($status as $key => $option) {
        $row .= '<option value="' . $key . '"';
        $row .= ($selected == $key) ? ' selected' : '';
        $row .= '>' . $option . '</option>';
    }
    return $row;
}

function getLoginUserData($key = '') {
    //key: user_id, user_mail, role_id, name, photo
    $data = DB();
    $global = json_decode(base64_decode($data->input->cookie('fm_login_data', false)));
    return isset($global->$key) ? $global->$key : null;
}

function numericDropDown($i = 0, $end = 12, $incr = 1, $selected = 0) {
    $option = '';
    for ($i; $i <= $end; $i+=$incr) {
        $option .= '<option value="' . $i . '"';
        $option .= ( $selected == $i) ? ' selected' : '';
        $option .= '>' . sprintf('%02d', $i) . '</option>';
    }
    return $option;
}

function htmlRadio($name = 'input_radio', $selected = '', $array = ['Male' => 'Male', 'Female' => 'Female']) {
    $radio = '';
    $id = 0;

    if (count($array)) {
        foreach ($array as $key => $value) {
            $id++;
            $radio .= '<label>';
            $radio .= '<input type="radio" name="' . $name . '" id="' . $name . '_' . $id . '"';
            $radio .= ( trim($selected) === $key) ? ' checked ' : '';
            $radio .= 'value="' . $key . '" /> ' . $value;
            $radio .= '&nbsp;&nbsp;&nbsp;</label>';
        }
    }
    return $radio;
}


function getListInOption($selected, $tblId, $needCol, $table)
{
    $table = DB()->table($table);
    $query = $table->where('sch_id',$_SESSION['shopId'])->get();
    $options = '';
    foreach ($query->getResult() as $value) {
        $options .= '<option value="' . $value->$tblId . '" ';
        $options .= ($value->$tblId == $selected ) ? ' selected="selected"' : '';
        $options .= '>' . $value->$needCol. '</option>';
    }
    return $options;
}




function getListInOptionCheckLicens($selected, $tblId, $needCol, $table)
{
    $table = DB()->table($table);
    $query = $table->get();
    $options = '';
    foreach ($query->getResult() as $value) {
        if ($value->status != 1) {
            $options .= '<option value="' . $value->$tblId . '" ';
            $options .= ($value->$tblId == $selected ) ? ' selected="selected"' : '';
            $options .= '>' . $value->$needCol. '</option>';
        }
    }
    return $options;
}

function getListInOptionCheckLicens2($selected, $tblId, $needCol, $table)
{
    $table = DB()->table($table);
    $query = $table->get();
    $options = '';
    foreach ($query->getResult() as $value) {
            $options .= '<option value="' . $value->$tblId . '" ';
            $options .= ($value->$tblId == $selected ) ? ' selected="selected"' : '';
            $options .= '>' . $value->$needCol. '</option>';
    }
    return $options;
}


function getSectionListByClass($selected, $tblId, $table, $class)
{
    $CI =DB();
    $query = $CI->db->query("SELECT * FROM `".$table."`");
    $options = '';
    foreach ($query->result() as $value) {
        $options .= '<option value="' . $value->$tblId . '" ';
        $options .= ($value->$tblId == $selected ) ? ' selected="selected"' : '';
        $options .= '>' . $value->name.'/'.$value->nick_name. '</option>';
    }
    return $options;
}



function getAllListInOption($selected, $tblId, $needCol, $table)
{
    $table = DB()->table($table);
    $query = $table->where('sch_id',$_SESSION['shopId'])->where('deleted IS NULL')->get();
    $options = '';
    foreach ($query->getResult() as $value) {
        $options .= '<option value="' . $value->$tblId . '" ';
        $options .= ($value->$tblId == $selected ) ? ' selected="selected"' : '';
        $options .= '>' . $value->$needCol. '</option>';
    }
    return $options;
}

function getAllListInOptionWithStatus($selected, $tblId, $needCol, $table,$orderBy)
{
    $table = DB()->table($table);
//    $orderWhere = "orderBy('customer_name','ASC')";

    $query = $table->where('sch_id',$_SESSION['shopId'])->where('status','1')->where('deleted IS NULL')->orderBy($orderBy,'ASC')->get();
    $options = '';
    foreach ($query->getResult() as $value) {
        $options .= '<option value="' . $value->$tblId . '" ';
        $options .= ($value->$tblId == $selected ) ? ' selected="selected"' : '';
        $options .= '>' . $value->$needCol. '</option>';
    }
    return $options;
}

function getTwoValueInOptionWithStatus($selected, $tblId,$needCol,$needCol2, $table)
{
    $table = DB()->table($table);
    $query = $table->where('sch_id',$_SESSION['shopId'])->where('status','1')->where('deleted IS NULL')->get();
    $options = '';
    foreach ($query->getResult() as $value) {
        $options .= '<option value="' . $value->$tblId . '" ';
        $options .= ($value->$tblId == $selected ) ? ' selected="selected"' : '';
        $options .= '>' .$value->$needCol.'--'.$value->$needCol2. '</option>';
    }
    return $options;
}


function getTwoValueInOption($selected, $tblId,$needCol,$needCol2, $table)
{
    $table = DB()->table($table);
    $query = $table->where('sch_id',$_SESSION['shopId'])->where('deleted IS NULL')->get();
    $options = '';
    foreach ($query->getResult() as $value) {
        $options .= '<option value="' . $value->$tblId . '" ';
        $options .= ($value->$tblId == $selected ) ? ' selected="selected"' : '';
        $options .= '>' .$value->$needCol.'--'.$value->$needCol2. '</option>';
    }
    return $options;
}


function getCatListInOption($selected, $tblId, $needCol, $table)
{
    $table = DB()->table($table);
    $query = $table->where('parent_pro_cat',0)->where('sch_id',$_SESSION['shopId'])->where("status !=", 1)->where("deleted IS NULL")->get();
//    $query = $CI->db->get_where($table, array('parent_pro_cat' => 0, 'sch_id'=> $_SESSION['shopId'], "status !=" => 1, "deleted" => null));
    $options = '';
    foreach ($query->getResult() as $value) {
        $options .= '<option value="' . $value->$tblId . '" ';
        $options .= ($value->$tblId == $selected ) ? ' selected="selected"' : '';
        $options .= '>' . $value->$needCol. '</option>';
    }
    return $options;
}


function subCategoryListOption($selected)
{
    $table = DB()->table('product_category');
    $query = $table->where('parent_pro_cat',0)->where('sch_id',$_SESSION['shopId'])->where('status !=',1)->where('deleted IS NULL')->get()->getResult();
//    $query = $CI->db->get_where('product_category', array('parent_pro_cat' => 0, 'sch_id'=> $_SESSION['shopId'],"status !=" => 1, "deleted" => null));

    $options = '';
    foreach ($query as $value) {
        $options .= '<option value="' . $value->prod_cat_id . '" ';
        $options .= ($value->prod_cat_id == $selected ) ? ' selected="selected"' : '';
        $options .= '>' . $value->product_category. '</option>';
    }
    return $options;
}

function categoryListInOption($categoryId)
{
    $table  = DB()->table('product_category');
    $query = $table->where('parent_pro_cat',0)->where('sch_id',$_SESSION['shopId'])->where('status!=',1)->where('deleted IS NULL')->get();

    $catId = get_data_by_id('parent_pro_cat','product_category','prod_cat_id',$categoryId);

    $options = '';
    if (!empty($catId)) {
        foreach ($query->getResult() as $value) {
            $options .= '<option value="' . $value->prod_cat_id . '" ';
            $options .= ($value->prod_cat_id == $catId ) ? ' selected="selected"' : '';
            $options .= '>' .$value->product_category. '</option>';
        }
    }else{
        foreach ($query->getResult() as $value) {
            $options .= '<option value="' . $value->prod_cat_id . '" ';
            $options .= ($value->prod_cat_id == $categoryId ) ? ' selected="selected"' : '';
            $options .= '>' .$value->product_category. '</option>';
        }
    }

    return $options;

}
function subCatListInOption($categoryId)
{
    $table  = DB()->table('product_category');
    $catId = get_data_by_id('parent_pro_cat','product_category','prod_cat_id',$categoryId);
    $query = $table->where('parent_pro_cat',$catId)->where('sch_id',$_SESSION['shopId'])->where('deleted IS NULL')->get();

    $options = '';


        foreach ($query->getResult() as $value) {
            $options .= '<option value="' . $value->prod_cat_id . '" ';
            $options .= ($value->prod_cat_id == $categoryId ) ? ' selected="selected"' : '';
            $options .= '>' .$value->product_category. '</option>';
        }


    return $options;

}

function getSubjectListByClassSection($selected, $classId, $sectionId)
{
    $CI =DB();
    $query = $CI->db->query("SELECT * FROM `subject` WHERE `sch_id` = ".$_SESSION['schoolId']." AND `class_id` = ".$classId." AND `section_id` = ".$sectionId);
    $options = '';
    foreach ($query->result() as $value) {
        $options .= '<option value="' . $value->subject_id . '" ';
        $options .= ($value->subject_id == $selected ) ? ' selected="selected"' : '';
        $options .= '>' . $value->name. '</option>';
    }
    return $options;
}




function showDataFromArray($selected = '', $array = null) {

    $result = '';
    if (count($array)) {
        foreach ($array as $key => $value) {
            $result .= ($key == $selected ) ? $value : '';
        }
    }
    return $result;
}

/*
 * We will use it into header.php or footer.php or any view page
 * to load module wise css or js file
 */

function load_module_asset($module = null, $type = 'css', $script = null) {

    $file = ($type == 'css') ? 'style.css.php' : 'script.js.php';
    if ($script) {
        $file = $script;
    }

    $path = APPPATH . '/modules/' . $module . '/assets/' . $file;
    if ($module && file_exists($path)) {
        include ($path);
    }
}


function ageCalculator($date = null) {
    if ($date) {
        $tz = new DateTimeZone('Europe/London');
        $age = DateTime::createFromFormat('Y-m-d', $date, $tz)
            ->diff(new DateTime('now', $tz))
            ->y;
        return $age . ' years';
    } else {
        return 'Unknown';
    }
}

function sinceCalculator($date = null) {

    if ($date) {

        $date = date('Y-m-d', strtotime($date));
        $tz = new DateTimeZone('Europe/London');
        $age = DateTime::createFromFormat('Y-m-d', $date, $tz)
            ->diff(new DateTime('now', $tz));

        $result = '';
        $result .= ($age->y) ? $age->y . 'y ' : '';
        $result .= ($age->m) ? $age->m . 'm ' : '';
        $result .= ($age->d) ? $age->d . 'd ' : '';
        $result .= ($age->h) ? $age->h . 'h ' : '';
        return $result;
    } else {
        return 'Unknown';
    }
}

function password_encription($string = '') {
    return password_hash($string, PASSWORD_BCRYPT);
}


function get_admin_email() {
    return getSettingItem('IncomingEmail');
}

function getSettingItem($setting_key = null) {
    $ci = DB();
    $setting = $ci->db->get_where('settings', ['label' => $setting_key])->row();
    return isset($setting->value) ? $setting->value : false;
}

function userStatus($selected = null) {
    $status = ['Pending', 'Active', 'Inactive'];
    $options = '';
    foreach ($status as $row) {
        $options .= '<option value="' . $row . '" ';
        $options .= ($row == $selected ) ? 'selected="selected"' : '';
        $options .= '>' . $row . '</option>';
    }
    return $options;
}




function bdDateFormat($data = '0000-00-00') {
    return ($data == '0000-00-00') ? 'Unknown' : date('d/m/y', strtotime($data));
}

function isCheck($checked = 0, $match = 1) {
    $checked = ($checked);
    return ($checked == $match) ? 'checked="checked"' : '';
}

function getCurrency($selected = '&pound') {
    $codes = [
        '&pound' => "&pound; GBP",
        '&dollar' => "&dollar; USD",
        '&nira' => "&#x20A6; NGN"
    ];

    $row = '<select name="data[Setting][Currency]" class="form-control">';
    foreach ($codes as $key => $option) {
        $row .= '<option value="' . htmlentities($key) . '"';
        $row .= ($selected == $key) ? ' selected' : '';
        $row .= '>' . $option . '</option>';
    }
    $row .= '</select>';
    return $row;
}


function showWithCurrencySymbol($money) {
    $table = DB()->table('gen_settings');
    $currency_before_symbol = $table->where('sch_id',$_SESSION['shopId'])->where('label','currency_before_symbol')->get()->getRow();
    $currency_after_symbol = $table->where('sch_id',$_SESSION['shopId'])->where('label','currency_after_symbol')->get()->getRow();
    $result = $currency_before_symbol->value." ".number_format($money, 2, '.', ',')." ".$currency_after_symbol->value;
    return $result;
    //number_format($money, 2, '.', ',')
}

function showWithCurrencySymbolSuper($shopId,$money) {
    $table = DB()->table('gen_settings');
    $currency_before_symbol = $table->where('sch_id',$shopId)->where('label','currency_before_symbol')->get()->getRow();
    $currency_after_symbol = $table->where('sch_id',$shopId)->where('label','currency_after_symbol')->get()->getRow();
    $result = $currency_before_symbol->value." ".number_format($money, 2, '.', ',')." ".$currency_after_symbol->value;
    return $result;
    //number_format($money, 2, '.', ',')
}

function showWithPhoneNummberCountryCode($number) {
    $table = DB()->table('gen_settings');
    $phoneCode = $table->where('label' , "phone_code")->get()->getRow();
    $result = $phoneCode->value." ".$number;
    return $result;
}


function globalDateTimeFormat($datetime = '0000-00-00 00:00:00') {

    if ($datetime == '0000-00-00 00:00:00' or $datetime == '0000-00-00' or $datetime == '') {
        return 'Unknown';
    }
    return date('h:i A d/m/y', strtotime($datetime));
}

function invoiceDateFormat($datetime = '0000-00-00 00:00:00') {

    if ($datetime == '0000-00-00 00:00:00' or $datetime == '0000-00-00' or $datetime == '') {
        return 'Unknown';
    }
    return date('d M Y h:i A ', strtotime($datetime));
}

function saleDate($datetime = '0000-00-00 00:00:00') {

    if ($datetime == '0000-00-00 00:00:00' or $datetime == '0000-00-00' or $datetime == '') {
        return 'Unknown';
    }

    $date = date('d/m/y', strtotime($datetime));
    $time = date('h:i a', strtotime($datetime));

    return $date . '<br/>' . $time;
}

function globalTimeStamp($datetime = '0000-00-00 00:00:00') {
    return date('d-M-y - h:i A ', strtotime($datetime));
}

function globalDateFormat($datetime = '0000-00-00 00:00:00') {

    if ($datetime == '0000-00-00 00:00:00' or $datetime == '0000-00-00' or $datetime == null) {
        return 'Unknown';
    }
    return date('d M y', strtotime($datetime));
}

function globalTimeOnly($datetime = '0000-00-00 00:00:00') {

    if ($datetime == '0000-00-00 00:00:00' or $datetime == '0000-00-00' or $datetime == null) {
        return 'Unknown';
    }
    return date('h:i A', strtotime($datetime));
}

function returnJSON($array = []) {
    return json_encode($array);
}

function ajaxRespond($status = 'FAIL', $msg = 'Fail! Something went wrong') {
    return returnJSON([ 'Status' => strtoupper($status), 'Msg' => $msg]);
}

function ajaxAuthorized() {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        return true;
    } else {
        //die( ajaxRespond('Fail', 'Access Forbidden') );

        $html = '';
        $html .= '<center>';
        $html .= '<h1 style="color:red;">Access Denied !</h1>';
        $html .= '<hr>';
        $html .= '<p>It seems that you might come here via an unauthorised way</p>';
        $html .= '</center>';

        die($html);
    }
}

function globalCurrencyFormat($string = 0, $prefix = '৳ ', $sufix = '') {

    if (is_null($string) or empty($string)) {
        return 0 . $sufix;
    } else {
        //return $prefix . number_format($string, 0 ) . $sufix;
        return number_format($string, 2) . $sufix;
    }
}

function bdContactNumber($contact = null) {

    if ($contact && strlen($contact) == 11) {
        return substr($contact, 0, 5) . '-' . substr($contact, 5, 3) . '-' . substr($contact, 8, 3);
    } else {
        return $contact;
    }
}

function getPaginatorLimiter($selected = 100) {
    $range = [100, 500, 1000, 2000, 5000];
    $option = '';
    foreach ($range as $limit) {
        $option .= '<option';
        $option .= ( $selected == $limit) ? ' selected' : '';
        $option .= '>' . $limit . '</option>';
    }
    return $option;
}



function formatNumberToText($tk = 0, $extension = 'BDT') {
    $f = new NumberFormatter("en", NumberFormatter::SPELLOUT);
    return $f->format($tk) . $extension;
}

function convertNumberToWord($num = false) {
    //$price = new NumbersToWords();
    //return  $price->convert( $num );
    return convert_number($num);
}



function get_data_by_id($needCol, $table, $whereCol, $whereInfo)
{
    $table = DB()->table($table);

    $query = $table->where($whereCol,$whereInfo)->get();
    $findResult = $query->getRow();
    if (!empty($findResult)) {
        $col = ($findResult->$needCol == NULL) ? NULL: $findResult->$needCol;
    }else {
        $col = false;
    }
    return $col;
}


function get_data_by_columns($needCol, $table, $whereArray)
{
    $CI =DB();

    $query = $CI->db->select($needCol)->from($table)->where($whereArray)->get();

    $findResult = $query->num_rows();
    $result = $query->row();
    if ($findResult > 0) {
        $col = ($result->$needCol == NULL) ? NULL: $result->$needCol;
    }else {
        $col = false;
    }
    return $col;
}


function get_total_student_count_by_parentID($parentID)
{
    $CI =DB();
    $result = $CI->db->query("SELECT * FROM `student` WHERE `parent_id` = ".$parentID)->num_rows();
    return $result;

}


function profile_image(){
    $table = DB()->table('shops');

    $shopId = isset($_SESSION['shopId']) ? $_SESSION['shopId'] : "0";

    if ($shopId != 0) {
        $query = $table->where('sch_id',$shopId)->get()->getRow();
        $result = $query->image;
    }else{
        $result = "#";
    }
    return $result;
}



function profile_name(){
    $table = DB()->table('shops');

    $shopId = isset($_SESSION['shopId']) ? $_SESSION['shopId'] : "0";

    if ($shopId != 0) {
        $query = $table->where('sch_id',$shopId)->get()->getRow();

        $result = $query->name;

    }else{
        $result = "#";
    }
    return $result;
}

function super_profile_name(){
    $table = DB()->table('admin');

    $supeId = $_SESSION['userIdSuper'];
    $query = $table->where('user_id',$supeId)->get()->getRow();
    $result = $query->name;
    return $result;
}


function logo_image(){
    $table = DB()->table('shops');

    $shopId = isset($_SESSION['shopId']) ? $_SESSION['shopId'] : "0";

    if ($shopId != 0) {
        $query = $table->where('sch_id',$shopId)->get()->getRow();
        $result = $query->logo;
    }else{
        $result = "no_image_logo.jpg";
    }
    return $result;
}

function address(){
    $table = DB()->table('shops');

    $shopId = isset($_SESSION['shopId']) ? $_SESSION['shopId'] : "0";

    if ($shopId != 0) {
        $query = $table->where('sch_id',$shopId)->get()->getRow();
        $result = '<div style="float: right;  text-align: right; border-right: 3px solid #decf77;padding: 5px;" >
                    '.$query->name.'</br>
                    '.$query->mobile.'</br>
                    '.$query->address.'</br>
                </div>';
    }else{
        $result = "No address found";
    }
    return $result;
}

function parents_name_by_userID($name)
{
    $CI =DB();

    $result = $CI->db->query("SELECT `parent_id` FROM `parents` WHERE `name` = '".$name."'")->row();
    $col = $result->parent_id;
    return $col;

}

function parents_userID_by_name($parent_id)
{
    $CI =DB();

    $query = $CI->db->query("SELECT `name` FROM `parents` WHERE `parent_id` = '".$parent_id."'");

    $result = $query->num_rows();

    if ($result == 0) {
        $data = "No parent selected";
    }else{
        $data = $query->row()->name;
    }

    return $data;

}

function admin_cash()
{
    $shopTable = DB()->table('shops');
    $result = '';
    if (!empty($_SESSION['shopId'])){
        $query = $shopTable->where("sch_id", $_SESSION['shopId'])->countAllResults();
        $result = $query;
    }

    if ($result == 0) {
        $data = "No Cash Available";
    }else{
        $shopTable2 = DB()->table('shops');
        $query2 = $shopTable2->where("sch_id", $_SESSION['shopId'])->get()->getRow();
        $data = showWithCurrencySymbol($query2->cash);
    }
    return $data;
}


function getBankBalance($bankID)
{
    $CI =DB();
    $CI->db->select("balance");
    $query = $CI->db->get_where("bank", array("bank_id" => $bankID, "sch_id" => $_SESSION['shopId']));
    $result = $query->num_rows();
    if ($result == 0) {
        $data = "No available balance";
    }else{
        $data = $query->row()->balance;
    }
    return $data;
}


function data_exist($data)
{
    $view = $data ? $data: '<span style="color: #999; "><i>Not Set</i></span>';

    return $view;
}


function checkBankBalance($bankID, $requiredBalance){
    $table  = DB()->table('bank');
    $result = $table->where("bank_id", $bankID)->where("sch_id" , $_SESSION['shopId'])->countAllResults();

    if ($result == 0) {
        $data = false;
    }else{
        $bank  = DB()->table('bank');
        $qu = $bank->where("bank_id", $bankID)->where("sch_id" , $_SESSION['shopId'])->get();
        $balance = $qu->getRow()->balance;
        if ($balance >= $requiredBalance) {
            $data = true;
        }else{
            $data = false;
        }
    }
    return $data;
}

function checkNagadBalance($requiredBalance){
    $table = DB()->table('shops');
    $result = $table->where('sch_id',$_SESSION['shopId'])->countAllResults();
    if ($result == 0) {
        $data = false;
    }else{
        $shops = DB()->table('shops');
        $query = $shops->where('sch_id',$_SESSION['shopId'])->get()->getRow()->cash;
        $balance = $query;
        if ($balance >= $requiredBalance) {
            $data = true;
        }else{
            $data = false;
        }
    }
    return $data;
}

function numberTowords(float $number)
{
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $hundred = null;
    $digits_length = strlen($no);
    $i = 0;
    $str = array();
    $words = array(0 => '', 1 => 'one', 2 => 'two',
        3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
        7 => 'seven', 8 => 'eight', 9 => 'nine',
        10 => 'ten', 11 => 'eleven', 12 => 'twelve',
        13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
        16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
        19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
        40 => 'forty', 50 => 'fifty', 60 => 'sixty',
        70 => 'seventy', 80 => 'eighty', 90 => 'ninety');
    $digits = array('', 'hundred','thousand','lakh', 'crore');
    while( $i < $digits_length ) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
        } else $str[] = null;
    }
    $Rupees = implode('', array_reverse($str));
    $paise = ($decimal > 0) ? "(point)." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) : '';
    return ($Rupees ? $Rupees : '') . $paise;
}
//function numberTowords($number)
//{
//    $words = array(
//        '0'=> '' ,'1'=> 'one' ,'2'=> 'two' ,'3' => 'three','4' => 'four','5' => 'five',
//        '6' => 'six','7' => 'seven','8' => 'eight','9' => 'nine','10' => 'ten',
//        '11' => 'eleven','12' => 'twelve','13' => 'thirteen','14' => 'fouteen','15' => 'fifteen',
//        '16' => 'sixteen','17' => 'seventeen','18' => 'eighteen','19' => 'nineteen','20' => 'twenty',
//        '30' => 'thirty','40' => 'fourty','50' => 'fifty','60' => 'sixty','70' => 'seventy',
//        '80' => 'eighty','90' => 'ninty');
//
//    //First find the length of the number
//    $number_length = strlen($number);
//    //Initialize an empty array
//    $number_array = array(0,0,0,0,0,0,0,0,0);
//    $received_number_array = array();
//
//    //Store all received numbers into an array
//    for($i=0;$i<$number_length;$i++){
//        $received_number_array[$i] = substr($number,$i,1);
//    }
//
//    //Populate the empty array with the numbers received - most critical operation
//    for($i=9-$number_length,$j=0;$i<9;$i++,$j++){
//        $number_array[$i] = $received_number_array[$j];
//    }
//
//    $number_to_words_string = "";
//
//    for($i=0,$j=1;$i<9;$i++,$j++){
//        if($i==0 || $i==2 || $i==4 || $i==7){
//            if($number_array[$j]==0 || $number_array[$i] == "1"){
//                $number_array[$j] = intval($number_array[$i])*10+$number_array[$j];
//                $number_array[$i] = 0;
//            }
//
//        }
//    }
//
//    $value = "";
//    for($i=0;$i<9;$i++){
//        if($i==0 || $i==2 || $i==4 || $i==7){
//            $value = $number_array[$i]*10;
//        }
//        else{
//            $value = $number_array[$i];
//        }
//        if($value!=0)         {    $number_to_words_string.= $words["$value"]." "; }
//        if($i==1 && $value!=0){    $number_to_words_string.= "Crores "; }
//        if($i==3 && $value!=0){    $number_to_words_string.= "Lakhs ";    }
//        if($i==5 && $value!=0){    $number_to_words_string.= "Thousand "; }
//        if($i==6 && $value!=0){    $number_to_words_string.= "Hundred "; }
//
//    }
//    if($number_length>9){ $number_to_words_string = "Sorry This does not support more than 99 Crores"; }
//    return ucwords(strtolower($number_to_words_string));
//}


// suppliers Total Purchase Amount
function suppliersTotalPurchaseAmount($supplierId){
    $table = DB()->table('ledger_suppliers');
    $result = $table->selectSum("amount")->where("supplier_id", $supplierId)->where("sch_id", $_SESSION['shopId'])->where("trangaction_type", 'Cr.')->get()->getRow();

    if (!empty($result)) {
        $balance = showWithCurrencySymbol($result->amount);
    }else{
        $balance = "No Pursess Available Amount";
    }
    return $balance;
}
//Customer Total Sale Amount
function CustomerTotalSaleAmount($customerId){
    $table = DB()->table('ledger');
    $result = $table->selectSum('amount')->where("customer_id", $customerId)->where("sch_id", $_SESSION['shopId'])->where("trangaction_type", 'Cr.')->get()->getRow();

    if (!empty($result)) {
        $balance = showWithCurrencySymbol($result->amount);
    }else{
        $balance = "No Pursess Available Amount";
    }
    return $balance;
}

function transaction_type_message($type) {
    if ($type == 'Cr.') {
        $row = 'খরচ (Cr.)';
    }else{
        $row = 'জমা (Dr.)';
    }
    return $row;
}



function checkUniqueField($value, $colam, $table)
{
    $CI =DB();
    $shopId = $_SESSION['shopId'];

    $query = $CI->db->query("SELECT `".$colam."` FROM `".$table."` WHERE `".$colam."` =  '".$value."' AND `deleted` IS NULL AND `sch_id` = ".$shopId);

    $result = $query->num_rows();

    if ($result == 0) {
        $data = true;
    }else{
        $data = false;
    }

    return $data;
}

function getRoleIdListInOption($selected, $tblId, $needCol, $table)
{
    $table = DB()->table($table);
    $shopId = $_SESSION['shopId'];

    $query = $table->where('sch_id',$shopId)->get();
    $options = '';
    foreach ($query->getResult() as $value) {
        if ($value->$tblId != 1 ) {
            $options .= '<option value="' . $value->$tblId . '" ';
            $options .= ($value->$tblId == $selected ) ? ' selected="selected"' : '';
            $options .= '>' . $value->$needCol. '</option>';
        }

    }
    return $options;
}

function is_default($Id, $col, $table)
{
    $table = DB()->table($table);
    $query = $table->where($col,$Id)->get();
    return $query->getRow()->is_default;
}

function get_total_nogodBalance($tbl,$sumRow,$trnsType,$start_date=0, $end_date=0)
{
    $table = DB()->table($tbl);
    $shopId = $_SESSION['shopId'];
    $query = $table->selectSum($sumRow)->where('trangaction_type' , $trnsType)->where('sch_id',$shopId )->get()->getRow()->$sumRow;
    if (($start_date == 0) && ($end_date == 0)) {
        $query = $table->selectSum($sumRow)->where('trangaction_type' , $trnsType)->where('sch_id',$shopId )->get()->getRow()->$sumRow;
    }else {
        $query = $table->selectSum($sumRow)->where(array('trangaction_type' => $trnsType,'sch_id'=>$shopId,'createdDtm >=' => $start_date.' 00:00:00', 'createdDtm <=' => $end_date.' 23:59:59' ))->get()->getRow()->$sumRow;
    }

    return $query;

}

function get_total($tbl,$sumRow,$trnsType,$wherId,$byId, $start_date=0, $end_date=0)
{
    $shopId = $_SESSION['shopId'];
    if (($start_date == 0) && ($end_date == 0)) {
        $table  = DB()->table($tbl);
        $query = $table->selectSum($sumRow)->where('trangaction_type', $trnsType)->where($wherId, $byId)->where('sch_id',$shopId)->get()->getRow()->$sumRow;
    }else {
        $table  = DB()->table($tbl);
        $query = $table->selectSum($sumRow)->where('trangaction_type', $trnsType)->where($wherId, $byId)->where('sch_id',$shopId)->where('createdDtm >=', $start_date.' 00:00:00')->where('createdDtm <=', $end_date.' 23:59:59')->get()->getRow()->$sumRow;
    }

    return $query;
}

//unite Function (start)
function unitArray() {
    $status = [
        '1' => 'Piece',
        '2' => 'KG',
        '3' => 'LETTER',
        '4' => 'TON'
    ];
    return $status;
}

function showUnitName($selected = '1') {
    $status = unitArray();
    $row =  $status[$selected];
    return $row;
}
//unite Function (end)

function selectOptions($selected = '', $array = null) {

    $options = '';
    if (count($array)) {
        foreach ($array as $key => $value) {
            $options .= '<option value="' . $key . '" ';
            $options .= ($key == $selected ) ? ' selected="selected"' : '';
            $options .= '>' . $value . '</option>';
        }
    }
    return $options;
}


function profile_image_super($Id){
    $table = DB()->table('admin');

    if ($Id != 0) {
        $query = $table->where('user_id',$Id)->get()->getRow();

        $result = $query->pic;

    }else{
        $result = "#";
    }
    return $result;
}


function check_user_two_condition($table, $whereArray)
{
    $CI =DB();

    $query = $CI->db->from($table)->where($whereArray)->get();
    $findResult = $query->num_rows();

    if ($findResult > 0) {
        $col = true;
    }else {
        $col = false;
    }
    return $col;
}

function shop_opening_status(){
    $table = DB()->table('shops');
    $shopId = $_SESSION['shopId'];
    $query = $table->where('sch_id',$shopId)->get();
    $col = $query->getRow()->opening_status;

    return $col;
}

function ledger_exists($table, $whereCol, $whereInfo){
    $table  = DB()->table($table);
    $shopId = $_SESSION['shopId'];
    $findResult = $table->where('sch_id',$shopId)->where($whereCol,$whereInfo)->countAllResults();

    if ($findResult == 0) {
        $col = true;
    }else {
        $col = false;
    }
    return $col;
}

function no_image_view($image_path,$no_image_path,$imageName = '1'){
    $imgPathcheck = FCPATH.$image_path;
    if ((empty($imageName))||(!file_exists($imgPathcheck))){
        return base_url().$no_image_path;
    }else{
        return base_url().$image_path;
    }
}

function check_shop($table,$whereID,$id){
    $table = DB()->table($table);
    $shopId = $_SESSION['shopId'];
    $query = $table->where($whereID, $id)->where( 'sch_id', $shopId)->countAllResults();

    if (!empty($query)){
        $row = 1;
    }else{
        $row = 0;
    }

    return $row;
}

function is_unique($table,$whereField,$field){
    $table = DB()->table($table);
    $shopId = $_SESSION['shopId'];
    $query = $table->where($whereField , $field)->where('sch_id' , $shopId)->countAllResults();
    if (!empty($query)){
        $row = false;
    }else{
        $row = true;
    }
    return $row;
}

function is_unique_update($table,$whereField,$field,$whereClause,$id){
    $table = DB()->table($table);
    $shopId = $_SESSION['shopId'];
    $query = $table->where($whereField , $field)->where($whereClause.'!=' , $id)->where('sch_id' , $shopId)->countAllResults();
    if (!empty($query)){
        $row = false;
    }else{
        $row = true;
    }
    return $row;
}

function get_sup_settings_by_lavel($lavel){
    $table = DB()->table('gen_settings_super');
    $query = $table->where('label',$lavel)->get()->getRow();
    if (!empty($query)){
        $row = $query->value;
    }else{
        $row = 'no data available';
    }
    return $row;
}

function bank_ledger($bankId,$date){
    $searchDate = (empty($date))? date('Y-m-d') :$date;

    $ledger_bankTab = DB()->table('ledger_bank');
    $data = $ledger_bankTab->where("bank_id",$bankId)->like('createdDtm',$searchDate)->limit(30)->orderBy("createdDtm","DESC")->get()->getResult();

    return $data;
}

function bank_ledger_prev_restBalance($bankId,$date){
    $searchDate = (empty($date))? date('Y-m-d') :$date;

    $ledger_bankTab = DB()->table('ledger_bank');
    $balance = $ledger_bankTab->where("bank_id",$bankId)->where('createdDtm <',$searchDate)->limit(1)->orderBy("createdDtm","DESC")->get()->getRow();

    $pre_restBalance = empty($balance)? 0 : $balance->rest_balance;
    return $pre_restBalance;
}
function bank_ledger_restBalance($bankId,$date){
    $searchDate = (empty($date))? date('Y-m-d') :$date;

    $ledger_bankTab = DB()->table('ledger_bank');
    $balance = $ledger_bankTab->where("bank_id",$bankId)->like('createdDtm',$searchDate)->limit(1)->orderBy("createdDtm","DESC")->get()->getRow();

    $restBalance = empty($balance)? 0 : $balance->rest_balance;
    return $restBalance;
}


function add_main_ajax_based_menu_with_permission($title, $url, $roleId, $icon, $ajaxUrl, $module_name){

    $active_url  = current_url(true);

    $permission = new Permission();

    // $module_name = ucfirst($url);
    $menu       = '';

    $access = $permission->have_access($roleId, $module_name, 'mod_access');
    if ($access == 1) {

        $class_active   = ($active_url === $url ) ? ' class="active"' : '';

        $menu .= '<li '.$class_active.'><a href="#" onclick="showData(\''.site_url($ajaxUrl).'\', \''.$url.'\'),activeTab(this)">';
        $menu .= '<i class="fa '. $icon .'"></i>';
        $menu .= '<span>'.$title .'</span>';
        $menu .= '</a><li>';

        return $menu;

    }




}

function all_menu_permission_check($module_name_array,$role_id){
    $permission = new Permission();

    foreach ($module_name_array as $module_name){
        $access[] = $permission->have_access($role_id, $module_name, 'mod_access');
    }

    if (empty(array_filter($access))){
        $result = false;
    }else{
        $result = true;
    }

    return $result;
}

function add_main_menu($title, $url, $access, $icon){
    // $title, $url, $icon, $access.
    $active_url  = current_url();


    $menu       = '';
    $class_active   = ($active_url == base_url('index.php'.$url) ) ? 'class="active"' : '';

    $menu .= '<li '.$class_active.'><a href="'. base_url() .$url .'">';
    $menu .= '<i class="fa '. $icon .'"></i>';
    $menu .= '<span>'.$title .'</span>';
    $menu .= '</a><li>';
    return $menu;

}

function is_unique_super($table,$whereField,$field){
    $table = DB()->table($table);
    $query = $table->where($whereField , $field)->countAllResults();
    if (!empty($query)){
        $row = false;
    }else{
        $row = true;
    }
    return $row;
}

function is_unique_super_update($table,$whereField,$field,$whereClause,$id){
    $table = DB()->table($table);
    $query = $table->where($whereField , $field)->where($whereClause.'!=' , $id)->countAllResults();
    if (!empty($query)){
        $row = false;
    }else{
        $row = true;
    }
    return $row;
}

function is_unique_bank($table,$whereField,$field,$orWhereField,$orField){
    $table = DB()->table($table);
    $shopId = $_SESSION['shopId'];
    $query = $table->where($whereField , $field)->where($orWhereField , $orField)->where('sch_id' , $shopId)->countAllResults();
    if (!empty($query)){
        $row = false;
    }else{
        $row = true;
    }
    return $row;
}
