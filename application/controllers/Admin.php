<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * FAQ manager. Admin_Controller makes sure only a signed-in admin gets here.
 */
class Admin extends Admin_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('text');
		$this->load->library('form_validation');
		$this->load->model('Faq_model');
	}

	public function index()
	{
		$this->render('faqs', array(
			'title'  => 'FAQs',
			'groups' => $this->Faq_model->grouped(FALSE),
		));
	}

	/* -------------------------------- questions ------------------------------- */

	public function faq_form($id = NULL)
	{
		$faq = $id ? $this->faq_or_404($id) : (object) array(
			'id' => NULL, 'group_id' => (int) $this->input->get('group'), 'question' => '', 'answer' => '', 'is_published' => 1,
		);
		$groups = $this->Faq_model->groups();

		if ($this->input->method() === 'post')
		{
			$this->form_validation
				->set_rules('group_id', 'group', array('required', array('known_group', function ($value) use ($groups) {
					return in_array((string) $value, array_column($groups, 'id'), TRUE);
				})), array('required' => 'Choose a group.', 'known_group' => 'Choose a group.'))
				->set_rules('question', 'question', 'trim|required|max_length[255]',
					array('required' => 'Write the question.', 'max_length' => 'Keep the question within 255 characters.'))
				->set_rules('answer', 'answer', 'trim|required|max_length[5000]',
					array('required' => 'Write the answer.', 'max_length' => 'Keep the answer within 5,000 characters.'));

			$valid = $this->form_validation->run();
			$faq->group_id     = (int) $this->input->post('group_id');
			$faq->question     = (string) $this->input->post('question');
			$faq->answer       = (string) $this->input->post('answer');
			$faq->is_published = $this->input->post('is_published') ? 1 : 0;

			if ($valid)
			{
				$saved = $this->Faq_model->save(array(
					'group_id'     => $faq->group_id,
					'question'     => $faq->question,
					'answer'       => $faq->answer,
					'is_published' => $faq->is_published,
				), $id);
				$this->done($id ? 'Question saved.' : 'Question added.', '#faq-'.$saved);
			}
		}

		$this->render('faq_form', array(
			'title'  => $id ? 'Edit question' : 'Add a question',
			'faq'    => $faq,
			'groups' => $groups,
			'errors' => $this->form_validation->error_array(),
		));
	}

	public function faq_move($id)
	{
		$this->require_post();
		$this->Faq_model->move($this->faq_or_404($id), $this->input->post('direction'));
		redirect('admin#faq-'.(int) $id);
	}

	public function faq_publish($id)
	{
		$this->require_post();
		$faq = $this->faq_or_404($id);
		$this->Faq_model->set_published($faq->id, ! $faq->is_published);
		$this->done($faq->is_published ? 'Question hidden from the site.' : 'Question is now on the site.', '#faq-'.$faq->id);
	}

	public function faq_delete($id)
	{
		$this->require_post();
		$faq = $this->faq_or_404($id);
		$this->Faq_model->delete($faq->id);
		$this->done('Deleted “'.$faq->question.'”.', '#group-'.$faq->group_id);
	}

	/* --------------------------------- groups --------------------------------- */

	public function group_form($id = NULL)
	{
		$group = $id ? $this->group_or_404($id) : (object) array(
			'id' => NULL, 'name' => '', 'heading' => '', 'description' => '', 'page' => NULL,
		);

		if ($this->input->method() === 'post')
		{
			$this->form_validation
				->set_rules('name', 'name', 'trim|required|max_length[60]',
					array('required' => 'Give the group a short name.', 'max_length' => 'Keep the name within 60 characters.'))
				->set_rules('heading', 'heading', 'trim|required|max_length[160]',
					array('required' => 'Write the heading.', 'max_length' => 'Keep the heading within 160 characters.'))
				->set_rules('description', 'description', 'trim|max_length[400]',
					array('max_length' => 'Keep the description within 400 characters.'));

			$valid = $this->form_validation->run();
			foreach (array('name', 'heading', 'description') as $field)
			{
				$group->$field = (string) $this->input->post($field);
			}

			if ($valid)
			{
				$saved = $this->Faq_model->save_group(array(
					'name'        => $group->name,
					'heading'     => $group->heading,
					'description' => $group->description,
				), $id);
				$this->done($id ? 'Group saved.' : 'Group added. It appears on the site once it has a visible question.', '#group-'.$saved);
			}
		}

		$this->render('group_form', array(
			'title'     => $id ? 'Edit group' : 'Add a group',
			'group'     => $group,
			'questions' => $id ? $this->Faq_model->count_in_group($id) : 0,
			'errors'    => $this->form_validation->error_array(),
		));
	}

	public function group_move($id)
	{
		$this->require_post();
		$this->Faq_model->move_group($this->group_or_404($id)->id, $this->input->post('direction'));
		redirect('admin#group-'.(int) $id);
	}

	public function group_delete($id)
	{
		$this->require_post();
		$group = $this->group_or_404($id);

		if ($group->page !== NULL OR $this->Faq_model->count_in_group($group->id) > 0)
		{
			$this->session->set_flashdata('error', 'Only an empty group that is not tied to a program page can be deleted.');
			redirect('admin/groups/'.$group->id.'/edit');
		}

		$this->Faq_model->delete_group($group->id);
		$this->done('Deleted the “'.$group->name.'” group.');
	}

	/* --------------------------------- helpers -------------------------------- */

	private function done($message, $anchor = '')
	{
		$this->session->set_flashdata('notice', $message);
		redirect('admin'.$anchor);
	}

	private function faq_or_404($id)
	{
		$faq = $this->Faq_model->find($id);
		if ( ! $faq) show_404();
		return $faq;
	}

	private function group_or_404($id)
	{
		$group = $this->Faq_model->find_group($id);
		if ( ! $group) show_404();
		return $group;
	}
}
