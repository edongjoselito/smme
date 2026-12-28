<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Site settings the Super Admin can change, stored as name/value pairs.
 */
class Setting_model extends CI_Model {

	/** Values for the given names; a setting that was never saved is ''. */
	public function get(array $names)
	{
		$rows = $this->db->where_in('name', $names)->get('settings')->result_array();
		return array_column($rows, 'value', 'name') + array_fill_keys($names, '');
	}

	public function save(array $values)
	{
		foreach ($values as $name => $value)
		{
			$this->db->replace('settings', array(
				'name'       => $name,
				'value'      => $value,
				'updated_at' => date('Y-m-d H:i:s'),
			));
		}
	}
}
