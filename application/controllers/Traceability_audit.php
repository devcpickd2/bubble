<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/Traceability.php';

class Traceability_audit extends Traceability
{
	public $is_audit = 1;
	protected $base = 'traceability_audit';
}