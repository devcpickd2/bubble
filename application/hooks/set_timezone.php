<?php
function set_mysql_timezone() {
    $CI =& get_instance();
    $CI->db->query("SET time_zone = '+07:00'");
}
