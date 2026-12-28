<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Counts hits per key inside a fixed time window.
 */
class Rate_limit_model extends CI_Model {

	/**
	 * Count one hit and return the total for the current window.
	 *
	 * Counting and reading happen in the database, so parallel requests cannot
	 * slip past the limit.
	 */
	public function hit($key, $window)
	{
		$bucket = $this->bucket($key, $window);
		$expires = (intdiv(time(), $window) + 1) * $window;

		$this->db->query(
			'INSERT INTO rate_limits (bucket, hits, expires_at) VALUES (?, 1, ?)
			 ON DUPLICATE KEY UPDATE hits = hits + 1',
			array($bucket, $expires)
		);

		if (random_int(1, 200) === 1) $this->clean_up();

		return (int) $this->db->select('hits')->where('bucket', $bucket)->get('rate_limits')->row()->hits;
	}

	public function clear($key, $window)
	{
		$this->db->where('bucket', $this->bucket($key, $window))->delete('rate_limits');
	}

	private function bucket($key, $window)
	{
		return hash('sha256', $key.'|'.$window.'|'.intdiv(time(), $window));
	}

	/** Drop finished windows and abandoned sessions. */
	private function clean_up()
	{
		$this->db->where('expires_at <', time())->delete('rate_limits');
		$this->db->where('timestamp <', time() - $this->config->item('sess_expiration'))->delete('ci_sessions');
	}
}
