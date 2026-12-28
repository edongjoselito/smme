<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Keeps the database in step with the code, so putting a new version online
 * needs no SQL by hand. The first request after an update does the work.
 *
 * To add a table or a column:
 *   1. Add a step at the end of steps(). Never change or renumber an old one.
 *   2. Make the same change in database/smme.sql, for new installs.
 *
 * The number of the last finished step is the schema_version setting. A step
 * skips what is already there, so it is safe on a database updated by hand.
 */
class Schema_model extends CI_Model {

	private function steps()
	{
		return array(
			1 => function () {
				return $this->create_table('settings', "
					name       VARCHAR(60)  NOT NULL,
					value      VARCHAR(255) NOT NULL,
					updated_at DATETIME     NOT NULL,
					PRIMARY KEY (name)");
			},
			2 => function () {
				return $this->add_column('admin_users', 'role', "ENUM('admin', 'super_admin') NOT NULL DEFAULT 'admin' AFTER password_hash");
			},
			3 => function () {
				return $this->create_table('admin_profiles', "
					admin_id  INT UNSIGNED NOT NULL,
					full_name VARCHAR(80)  NOT NULL DEFAULT '',
					photo     MEDIUMBLOB   NULL,
					photo_at  DATETIME     NULL,
					PRIMARY KEY (admin_id),
					CONSTRAINT fk_profile_admin FOREIGN KEY (admin_id) REFERENCES admin_users (id) ON DELETE CASCADE");
			},
		);
	}

	/** Do the steps this database has not had yet. FALSE when one fails; PHP's error log says why. */
	public function update()
	{
		// A failed query must not stop the page, and before step 1 there is no settings table.
		$debug = $this->db->db_debug;
		$this->db->db_debug = FALSE;

		$steps = $this->steps();
		$done  = $this->version() >= count($steps) || $this->run($steps);

		$this->db->db_debug = $debug;
		return $done;
	}

	private function run(array $steps)
	{
		// Visitors arriving together wait here for the first one to finish.
		$lock = 'schema '.$this->db->database;
		$this->db->query('SELECT GET_LOCK(?, 20)', array($lock));

		$done = TRUE;
		foreach (array_slice($steps, $this->version(), NULL, TRUE) as $number => $step)
		{
			if ( ! $step())
			{
				$error = $this->db->error();
				error_log("SMME database update {$number} failed: {$error['message']}");
				$done = FALSE;
				break;
			}
			$this->db->replace('settings', array('name' => 'schema_version', 'value' => $number, 'updated_at' => date('Y-m-d H:i:s')));
		}

		$this->db->query('SELECT RELEASE_LOCK(?)', array($lock));
		return $done;
	}

	private function version()
	{
		$result = $this->db->select('value')->where('name', 'schema_version')->get('settings');
		$row    = $result ? $result->row() : NULL;
		return $row ? (int) $row->value : 0;
	}

	private function create_table($name, $columns)
	{
		return $this->db->table_exists($name)
			OR $this->db->query("CREATE TABLE IF NOT EXISTS {$name} ({$columns}) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
	}

	private function add_column($table, $column, $definition)
	{
		return $this->db->field_exists($column, $table)
			OR $this->db->query("ALTER TABLE {$table} ADD COLUMN {$column} {$definition}");
	}
}
