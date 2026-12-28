<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * FAQ groups and their questions.
 *
 * A group whose `page` is set (smea, sbm, siif, sgc) also feeds the FAQ
 * section on that program page. The two methods used by public pages return
 * nothing when the database is down, so those pages still load.
 */
class Faq_model extends CI_Model {

	/* ------------------------------- public site ------------------------------ */

	/** Published questions of the group shown on a program page. */
	public function for_page($page)
	{
		if ( ! $this->db->conn_id) return array();

		return $this->db->select('f.*')->from('faqs f')
			->join('faq_groups g', 'g.id = f.group_id')
			->where('g.page', $page)->where('f.is_published', 1)
			->order_by('f.sort_order, f.id')->get()->result();
	}

	/** Groups with their questions, in display order. */
	public function grouped($published_only)
	{
		if ( ! $this->db->conn_id) return array();

		if ($published_only) $this->db->where('is_published', 1);
		$by_group = array();
		foreach ($this->db->order_by('sort_order, id')->get('faqs')->result() as $faq)
		{
			$by_group[$faq->group_id][] = $faq;
		}

		$groups = array();
		foreach ($this->groups() as $group)
		{
			$group->faqs = isset($by_group[$group->id]) ? $by_group[$group->id] : array();
			if ($group->faqs OR ! $published_only) $groups[] = $group;
		}
		return $groups;
	}

	/* -------------------------------- questions ------------------------------- */

	public function find($id)
	{
		return $this->db->where('id', (int) $id)->get('faqs')->row();
	}

	/** Create (no $id) or update a question. Returns its ID. */
	public function save(array $data, $id = NULL)
	{
		$data['updated_at'] = date('Y-m-d H:i:s');
		$current = $id ? $this->find($id) : NULL;

		// New questions, and questions moved to another group, go last.
		if ( ! $current OR (int) $current->group_id !== (int) $data['group_id'])
		{
			$data['sort_order'] = $this->next_position('faqs', array('group_id' => $data['group_id']));
		}

		if ($current)
		{
			$this->db->where('id', (int) $id)->update('faqs', $data);
			return (int) $id;
		}

		$data['created_at'] = $data['updated_at'];
		$this->db->insert('faqs', $data);
		return (int) $this->db->insert_id();
	}

	public function set_published($id, $published)
	{
		$this->db->where('id', (int) $id)->update('faqs', array(
			'is_published' => $published ? 1 : 0,
			'updated_at'   => date('Y-m-d H:i:s'),
		));
	}

	public function delete($id)
	{
		$this->db->where('id', (int) $id)->delete('faqs');
	}

	public function move($faq, $direction)
	{
		$this->shift('faqs', array('group_id' => $faq->group_id), $faq->id, $direction);
	}

	/* --------------------------------- groups --------------------------------- */

	public function groups()
	{
		return $this->db->order_by('sort_order, id')->get('faq_groups')->result();
	}

	public function find_group($id)
	{
		return $this->db->where('id', (int) $id)->get('faq_groups')->row();
	}

	public function save_group(array $data, $id = NULL)
	{
		$data['updated_at'] = date('Y-m-d H:i:s');

		if ($id)
		{
			$this->db->where('id', (int) $id)->update('faq_groups', $data);
			return (int) $id;
		}

		$data['slug']       = $this->unique_slug($data['name']);
		$data['sort_order'] = $this->next_position('faq_groups', array());
		$data['created_at'] = $data['updated_at'];
		$this->db->insert('faq_groups', $data);
		return (int) $this->db->insert_id();
	}

	public function count_in_group($id)
	{
		return $this->db->where('group_id', (int) $id)->count_all_results('faqs');
	}

	public function delete_group($id)
	{
		$this->db->where('id', (int) $id)->delete('faq_groups');
	}

	public function move_group($id, $direction)
	{
		$this->shift('faq_groups', array(), $id, $direction);
	}

	/* --------------------------------- helpers -------------------------------- */

	private function next_position($table, array $where)
	{
		return (int) $this->db->select_max('sort_order')->where($where)->get($table)->row()->sort_order + 1;
	}

	/** Swap a row with its neighbour and renumber the list. */
	private function shift($table, array $where, $id, $direction)
	{
		$ids = array_map('intval', array_column(
			$this->db->select('id')->where($where)->order_by('sort_order, id')->get($table)->result_array(), 'id'
		));
		$from = array_search((int) $id, $ids, TRUE);
		$to   = $direction === 'up' ? $from - 1 : $from + 1;
		if ($from === FALSE OR ! isset($ids[$to])) return;

		list($ids[$from], $ids[$to]) = array($ids[$to], $ids[$from]);

		$this->db->trans_start();
		foreach ($ids as $position => $row_id)
		{
			$this->db->where('id', $row_id)->update($table, array('sort_order' => $position + 1));
		}
		$this->db->trans_complete();
	}

	private function unique_slug($name)
	{
		$base = trim(substr(url_title(convert_accented_characters($name), '-', TRUE), 0, 50), '-');
		if ($base === '') $base = 'group';

		$slug = $base;
		for ($n = 2; $this->db->where('slug', $slug)->count_all_results('faq_groups') > 0; $n++)
		{
			$slug = $base.'-'.$n;
		}
		return $slug;
	}
}
