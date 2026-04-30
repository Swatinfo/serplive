<?php
// defined('BASEPATH') or exit('No direct script access allowed');


if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';
require_once("./vendor/autoload.php");

use Dompdf\Dompdf;
use Dompdf\Options;
use Spipu\Html2Pdf\Html2Pdf;

class Stock_report extends Secure_area
{

    public function __construct()
    {
        parent::__construct();


        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }


        $this->load->model('Stock_report_model');
        $this->load->library('form_validation');
        $this->load->helper(array('url', 'form', 'date'));

        // Add authentication check here if needed
        // $this->check_auth();



        $this->layouts->set_title(PRODUCT_NAME . " Product Stock Report");

        $this->layouts
            // ->add_include_css("css/sweetalert.css")
            ->add_include_css("css/bootstrap.min.css")
            ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
            ->add_include_css("css/AdminLTE.min.css")
            ->add_include_css("css/skin-blue.min.css");

        $this->layouts
            ->add_include_js("js/jquery.js")
            //                /->add_include_js("js/jQuery-2.1.4.min.js")
            ->add_include_js("js/validate.js")
            ->add_include_js("js/bootstrap.min.js")
            ->add_include_js("js/app.min.js")
            ->add_include_js("js/datepicker/datepicker.js")
            // ->add_include_js("js/sweetalert.min.js");
            ->add_include_js("https://cdn.jsdelivr.net/npm/sweetalert2@11", false);
    }

    /**
     * Main report page
     */
    public function index()
    {
        $data = array();

        // Get filter options
        $data['clients'] = $this->Stock_report_model->get_clients();
        $data['status_masters'] = $this->Stock_report_model->get_status_masters();

        // Get filter values from GET/POST
        $filters = $this->get_filters();
        $data['filters'] = $filters;

        // Get transactions based on filters
        $data['transactions'] = $this->Stock_report_model->get_stock_transactions($filters);

        // Get summary statistics
        $data['summary'] = $this->Stock_report_model->get_summary_stats($filters);

        // Pagination setup (optional)
        $this->load->library('pagination');
        $config['base_url'] = site_url('stock_report/index');
        $config['total_rows'] = count($data['transactions']);
        $config['per_page'] = 50;
        $config['use_page_numbers'] = TRUE;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';

        // Pagination styling (Bootstrap)
        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['first_link'] = 'First';
        $config['last_link'] = 'Last';
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';
        $config['prev_link'] = '&laquo;';
        $config['prev_tag_open'] = '<li class="prev">';
        $config['prev_tag_close'] = '</li>';
        $config['next_link'] = '&raquo;';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="active"><a href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';

        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();


        $this->layouts
            //                ->add_include_css("css/datatable/jquery.dataTables.css")
            ->add_include_css("css/custom_datatable.css")
            ->add_include_css("css/datatable/dataTables.bootstrap.min.css")
            ->add_include_css("css/datatable/buttons.bootstrap.min.css");

        $this->layouts
            //                ->add_include_js("js/datatable/jquery-1.12.4.js")
            ->add_include_js("js/datatable/jquery.dataTables.min.js")
            ->add_include_js("js/datatable/dataTables.buttons.min.js")
            ->add_include_js("js/datatable/dataTables.bootstrap.min.js")
            ->add_include_js("js/datatable/buttons.bootstrap.min.js")
            ->add_include_js("js/datatable/buttons.flash.js")
            ->add_include_js("js/datatable/jszip.min.js")
            ->add_include_js("js/datatable/pdfmake.min.js")
            ->add_include_js("js/datatable/vfs_fonts.js")
            ->add_include_js("js/datatable/buttons.html5.min.js")
            ->add_include_js("js/datatable/buttons.print.js");


        $data['permissions'] = $this->ProductStock_model->get_permissions($this->session->userdata('id'));


        $this->layouts->view('stock_report/index', array(), $data, true);


        // $this->load->view('stock_report/index', $data);
    }

    /**
     * AJAX method to get filtered data
     */
    public function get_filtered_data()
    {
        if ($this->input->is_ajax_request()) {
            $filters = $this->get_filters(true);

            $data = array();
            $data['transactions'] = $this->Stock_report_model->get_stock_transactions($filters);
            $data['summary'] = $this->Stock_report_model->get_summary_stats($filters);

            // Return JSON response
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($data));
        } else {
            show_404();
        }
    }

    /**
     * Export to CSV
     */
    public function export_csv()
    {
        $filters = $this->get_filters();

        $filename = $this->Stock_report_model->export_to_csv($filters);

        if ($filename) {
            $filepath = FCPATH . 'exports/' . $filename;

            if (file_exists($filepath)) {
                $this->load->helper('download');
                force_download($filename, file_get_contents($filepath));

                // Delete the file after download
                unlink($filepath);
            } else {
                $this->session->set_flashdata('error', 'Export file not found.');
                redirect('stock_report');
            }
        } else {
            $this->session->set_flashdata('error', 'No data to export.');
            redirect('stock_report');
        }
    }

    /**
     * Get filters from request
     */
    private function get_filters($is_ajax = false)
    {
        $filters = array();

        // Date range filters
        $filters['date_from'] = $this->input->get_post('date_from');
        $filters['date_to'] = $this->input->get_post('date_to');

        if ($filters['date_from'] == '' && $filters['date_to'] == ''  && $is_ajax == false) {
            // Default to last month if no date range is provided
            $filters['date_from'] = date('Y-m-01', strtotime('-1 month'));
            $filters['date_to'] = date('Y-m-t', strtotime('-1 month'));
        }

        // Status filter
        $filters['status_id'] = $this->input->get_post('status_id');

        if ($filters['status_id'] == '' && $is_ajax == false) {
            $filters['status_id'] = 7; // Convert empty string to null for filtering
        }

        // Transaction type filter
        $filters['transaction_type'] = $this->input->get_post('transaction_type');
        if ($filters['transaction_type'] == ''  && $is_ajax == false) {
            $filters['transaction_type'] = "out"; // Convert empty string to null for filtering
        }

        // Client filter
        $filters['client_id'] = $this->input->get_post('client_id');

        // Remove empty filters
        $filters = array_filter($filters, function ($value) {
            return $value !== '' && $value !== null;
        });

        return $filters;
    }

    /**
     * Print report
     */
    public function print_report()
    {
        $filters = $this->get_filters();

        $data = array();
        $data['transactions'] = $this->Stock_report_model->get_stock_transactions($filters);
        $data['summary'] = $this->Stock_report_model->get_summary_stats($filters);
        $data['filters'] = $filters;
        $data['clients'] = $this->Stock_report_model->get_clients();
        $data['status_masters'] = $this->Stock_report_model->get_status_masters();

        $this->load->view('stock_report/print', $data);
    }

    /**
     * Get client products via AJAX
     */
    public function get_client_products()
    {
        if ($this->input->is_ajax_request()) {
            $client_id = $this->input->post('client_id');

            if ($client_id) {
                $this->db->select('id, name, product_code, strength, unit');
                $this->db->from('client_products');
                $this->db->where('client_id', $client_id);
                $this->db->where('is_delete', 0);
                $this->db->where('status_master_id', 1); // Active
                $this->db->order_by('name', 'ASC');

                $query = $this->db->get();
                $products = $query->result_array();

                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($products));
            } else {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(array()));
            }
        } else {
            show_404();
        }
    }

    /**
     * Reset filters
     */
    public function reset_filters()
    {
        redirect('stock_report');
    }
}