<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menus extends CI_Controller {
  public function __construct() {
    parent::__construct();
    check_access();
    $this->load->model('Menu_model');
  }

  public function index($edit_id = NULL) {
    $data['title']     = 'Manajemen Menu';
    $data['menus']     = get_user_menus();
    $data['all_menus'] = $this->Menu_model->get_all();
    $data['edit_menu'] = $edit_id ? $this->Menu_model->get_by_id($edit_id) : NULL;

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('menus/index', $data);
    $this->load->view('templates/footer');
  }

  public function store() {
    $this->form_validation->set_rules('title', 'Nama Menu', 'required|trim');
    $this->form_validation->set_rules('url', 'Segmen URL', 'required|trim|alpha_dash');
    $this->form_validation->set_rules('icon', 'Ikon Nucleo', 'required|trim');

    if ($this->form_validation->run() == FALSE) {
      return $this->index();
    }

    $this->Menu_model->insert([
      'title'     => $this->input->post('title', TRUE),
      'url'       => strtolower($this->input->post('url', TRUE)),
      'icon'      => $this->input->post('icon', TRUE),
      'is_active' => $this->input->post('is_active', TRUE) ? 1 : 0
    ]);

    $this->session->set_flashdata('success', 'Menu berhasil ditambahkan.');
    redirect('menus');
  }

  public function update($id) {
    $this->form_validation->set_rules('title', 'Nama Menu', 'required|trim');
    $this->form_validation->set_rules('url', 'Segmen URL', 'required|trim|alpha_dash');
    $this->form_validation->set_rules('icon', 'Ikon Nucleo', 'required|trim');

    if ($this->form_validation->run() == FALSE) {
      return $this->index($id);
    }

    $this->Menu_model->update($id, [
      'title'     => $this->input->post('title', TRUE),
      'url'       => strtolower($this->input->post('url', TRUE)),
      'icon'      => $this->input->post('icon', TRUE),
      'is_active' => $this->input->post('is_active', TRUE) ? 1 : 0
    ]);

    $this->session->set_flashdata('success', 'Menu berhasil diperbarui.');
    redirect('menus');
  }

  public function delete($id) {
    $this->Menu_model->delete($id);
    $this->session->set_flashdata('success', 'Menu berhasil dihapus.');
    redirect('menus');
  }
}
