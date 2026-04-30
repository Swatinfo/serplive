<?php

class Layouts
{
    /* hold codeigniter instance */

    private $CI;

    /* hold layout title */
    private $layout_title = null;

    /* hold description */
    private $layout_description = null;
    private $includes_js = array();
    private $includes_css = array();



    /* hold includes like css and js files */
    private $includes = array();

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->load->library('session');
    }

    /* set layout title */

    public function set_title($title)
    {
        $this->layout_title = strip_tags($title);
    }

    /* set layout description */

    public function set_description($description)
    {
        $this->layout_description = $description;
    }

    /* add includes like css and js */

    public function add_include($path, $prepend_base_url = true)
    {
        if ($prepend_base_url) {
            $this->CI->load->helper('url'); /* just in case */
            $this->includes[] = base_url() . $path;
        } else {
            $this->includes[] = $path;
        }
        return $this;
    }

    public function add_include_js($path, $prepend_base_url = true)
    {

        if ($prepend_base_url) {
            $this->CI->load->helper('url'); /* just in case */
            $this->includes_js[] = base_url() . $path;
        } else {
            $this->includes_js[] = $path;
        }

        return $this;
    }

    public function add_include_css($path, $prepend_base_url = true)
    {

        if ($prepend_base_url) {
            $this->CI->load->helper('url'); /* just in case */
            $this->includes_css[] = base_url() . $path;
        } else {
            $this->includes_css[] = $path;
        }

        return $this;
    }

    /* print the includes */

    public function print_includes()
    {
        $final_includes = '';

        foreach ($this->includes as $include) {
            if (preg_match('/js$/', $include)) {
                $final_includes .= '<script src="' . $include . '"></script>' . "\n\r";
            } elseif (preg_match('/css$/', $include)) {
                $final_includes .= '<link href="' . $include . '" rel="stylesheet"/>' . "\n\r";
            }
        }
        $final_includes .= '<script src="https://kit.fontawesome.com/4a2e7e8e4c.js" crossorigin="anonymous"></script>';
        return $final_includes;
    }

    /* print the includes */

    public function print_includes_js()
    {
        $final_includes = '';

        foreach ($this->includes_js as $include) {

            $final_includes .= '<script src="' . $include . '"></script>' . "\n\r";
        }

        return $final_includes;
    }

    /* print the includes */

    public function print_includes_css()
    {
        $final_includes = '';

        foreach ($this->includes_css as $include) {

            $final_includes .= '<link href="' . $include . '" rel="stylesheet" type="text/css"/>' . "\n\r";
        }

        return $final_includes;
    }

    /* call the layouts view from the controller */

    public function view($view_name, $layouts = array(), $params = array(), $default = true)
    {

        if (is_array($layouts) && count($layouts) >= 1) {

            foreach ($layouts as $layout_key => $layout) {

                $params[$layout_key] = $this->CI->load->view($layout, $params, true);
            }
        }


        if ($default) {

            /* set layout title */
            $params['layout_title'] = $this->layout_title;

            /* set layout description */
            $params['layout_description'] = $this->layout_description;
            $params['header_css'] = $this->print_includes_css();
            $params['footer_js'] = $this->print_includes_js();
            $params['include_topmenu'] = TRUE;
            $params['include_footerjs'] = TRUE;
            $params['chat'] = TRUE;
            if (isset($params['checklogin'])) {
            } else {
                $sessionUserID = $this->CI->session->userdata('id');
                if (!$sessionUserID)
                    redirect('welcome');
            }
            /* Get all users */
            $userdata = $this->CI->session->all_userdata();
            $params['session_dataa'] = $userdata;
            $params['session_data'] = $userdata;


            /* Default header */

            $this->CI->load->view('layouts/header_sidebar', $params);

            /* render view */
            $this->CI->load->view($view_name, $params);


            /* render footer */
            $this->CI->load->view('layouts/footer');
        } else {

            /* set layout title */
            $params['layout_title'] = $this->layout_title;

            /* set layout description */
            $params['layout_description'] = $this->layout_description;

            $params['header_css'] = $this->print_includes_css();
            $params['footer_js'] = $this->print_includes_js();
            $params['include_topmenu'] = FALSE;
            $params['include_footerjs'] = FALSE;
            $params['chat'] = FALSE;
            $params['session_data'] = array('username' => '');

            /* Default header */
            $this->CI->load->view('layouts/header_sidebar', $params);

            /* render view */
            $this->CI->load->view($view_name, $params);

            /* render footer */
            $this->CI->load->view('layouts/footer');
        }
    }

    /* Methods to get data for dashboard */

    public function get_notification()
    {
        $CI = &get_instance();
        return $this->CI->Dashbord->get_notification();
    }

    public function count_arc_product()
    {
        $CI = &get_instance();
        return $this->CI->Dashbord->count_arc_product();
    }
    public function count_product_stock()
    {
        $CI = &get_instance();
        return $this->CI->Dashbord->count_product_stock();
    }

    public function count_arc_maintenance()
    {
        $CI = &get_instance();
        return $this->CI->Dashbord->count_arc_maintenance();
    }

    public function count_client_product()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_client_product();
        $total_rows = count($res);
        $active = 0;
        $deactive = 0;
        $onhold = 0;
        if ($total_rows > 0) {
            foreach ($res as $c) {
                if ($c->status_master_id === '1') {
                    $active++;
                }
                if ($c->status_master_id === '0') {
                    $deactive++;
                }
                if ($c->status_master_id === '2') {
                    $onhold++;
                }
            }
        }
        $count_client_product = array(
            'active' => $active,
            'deactive' => $deactive,
            'onhold' => $onhold,
            'total_rows' => $total_rows
        );
        return $count_client_product;
    }

    public function count_testing_tracker()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_testing_tracker();
        $total_rows = count($res);
        $pending = 0;
        $ongoing = 0;
        $completed = 0;
        if ($total_rows > 0) {
            foreach ($res as $tt) {
                if ($tt->status_master_id === '1') {
                    $pending++;
                }
                if ($tt->status_master_id === '2') {
                    $ongoing++;
                }
                if ($tt->status_master_id === '3') {
                    $completed++;
                }
            }
        }
        $count_testing_tracker = array(
            'pending' => $pending,
            'ongoing' => $ongoing,
            'completed' => $completed,
            'total_rows' => $total_rows
        );
        return $count_testing_tracker;
    }

    public function count_arc_partners()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_arc_partners();
        $total_rows = count($res);
        $active = 0;
        $deactive = 0;
        $onhold = 0;
        if ($total_rows > 0) {
            foreach ($res as $ap) {
                if ($ap->status === '1') {
                    $active++;
                }
                if ($ap->status === '0') {
                    $deactive++;
                }
                if ($ap->status === '2') {
                    $onhold++;
                }
            }
        }
        $count_arc_partners = array(
            'active' => $active,
            'deactive' => $deactive,
            'onhold' => $onhold,
            'total_rows' => $total_rows
        );
        return $count_arc_partners;
    }

    public function count_client_specification()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_client_specification();
        $total_rows = count($res);
        $in_process = 0;
        $approved = 0;
        if ($total_rows > 0) {
            foreach ($res as $cs) {
                if ($cs->is_confirm === '1') {
                    $approved++;
                } else {
                    $in_process++;
                }
            }
        }
        $count_client_specification = array(
            'in_process' => $in_process,
            'approved' => $approved,
            'total_rows' => $total_rows
        );
        return $count_client_specification;
    }

    public function count_suppliers()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_suppliers();
        $total_rows = count($res);
        $active = 0;
        $onhold = 0;
        if ($total_rows > 0) {
            foreach ($res as $s) {
                if ($s->status === '1') {
                    $active++;
                }
                if ($s->status === '2') {
                    $onhold++;
                }
            }
        }
        $count_suppliers = array(
            'active' => $active,
            'onhold' => $onhold,
            'total_rows' => $total_rows
        );
        return $count_suppliers;
    }

    public function count_clients()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_clients();
        $total_rows = count($res);
        $active = 0;
        $onhold = 0;
        if ($total_rows > 0) {
            foreach ($res as $c) {
                if ($c->status === '1') {
                    $active++;
                }
                if ($c->status === '2') {
                    $onhold++;
                }
            }
        }
        $count_clients = array(
            'active' => $active,
            'onhold' => $onhold,
            'total_rows' => $total_rows
        );
        return $count_clients;
    }


    public function count_oos()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_oos();
        $total_rows = count($res);
        $in_process = 0;
        $approved = 0;
        if ($total_rows > 0) {
            foreach ($res as $c) {
                if ($c->status == 1) {
                    $in_process++;
                } else {
                    $approved++;
                }
            }
        }
        $count_client_product = array(
            'in_process' => $in_process,
            'approved' => $approved,

            'total_rows' => $total_rows
        );
        return $count_client_product;
    }
    public function count_incident()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_incident();
        $total_rows = count($res);
        $in_process = 0;
        $approved = 0;
        if ($total_rows > 0) {
            foreach ($res as $c) {
                if ($c->is_approved === '1') {
                    $approved++;
                }
                if ($c->is_approved === '0') {
                    $in_process++;
                }
            }
        }
        $count_client_product = array(
            'in_process' => $in_process,
            'approved' => $approved,
            'total_rows' => $total_rows
        );
        return $count_client_product;
    }
    public function count_deviation()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_deviation();
        $total_rows = count($res);
        $in_process = 0;
        $is_closed = 0;
        if ($total_rows > 0) {
            foreach ($res as $c) {
                if ($c->is_closed === '1') {
                    $is_closed++;
                }
                if ($c->is_closed === '0') {
                    $in_process++;
                }
            }
        }
        $count_client_product = array(
            'in_process' => $in_process,
            'is_closed' => $is_closed,
            'total_rows' => $total_rows
        );
        return $count_client_product;
    }

    public function count_change_control()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_change_control();
        $total_rows = count($res);
        $in_process = 0;
        $is_closed = 0;
        if ($total_rows > 0) {
            foreach ($res as $c) {
                if ($c->is_closed === '1') {
                    $is_closed++;
                }
                if ($c->is_closed === '0') {
                    $in_process++;
                }
            }
        }
        $count_client_product = array(
            'in_process' => $in_process,
            'is_closed' => $is_closed,
            'total_rows' => $total_rows
        );
        return $count_client_product;
    }
    public function count_sops()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_sops();
        $total_rows = count($res);
        $in_process = 0;
        $is_closed = 0;
        if ($total_rows > 0) {
            foreach ($res as $c) {
                if ($c->is_approved === '1') {
                    $is_closed++;
                }
                if ($c->is_approved === '0') {
                    $in_process++;
                }
            }
        }
        $count_count_sops = array(
            'in_process' => $in_process,
            'is_closed' => $is_closed,
            'total_rows' => $total_rows
        );
        return $count_count_sops;
    }
    public function count_capa()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_capa();
        $total_rows = count($res);
        $in_process = 0;
        $is_closed = 0;
        if ($total_rows > 0) {
            foreach ($res as $c) {
                if ($c->status === '2') {
                    $is_closed++;
                }
                if ($c->status === '1') {
                    $in_process++;
                }
            }
        }
        $count_client_product = array(
            'in_process' => $in_process,
            'is_closed' => $is_closed,
            'total_rows' => $total_rows
        );
        return $count_client_product;
    }
    public function count_audit()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_audit();
        $total_rows = count($res);
        $in_process = 0;
        $is_closed = 0;
        if ($total_rows > 0) {
            foreach ($res as $c) {
                if ($c->is_approved === '1') {
                    $is_closed++;
                }
                if ($c->status === '0') {
                    $in_process++;
                }
            }
        }
        $count_client_product = array(
            'in_process' => $in_process,
            'is_closed' => $is_closed,
            'total_rows' => $total_rows
        );
        return $count_client_product;
    }
    public function count_stability()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_stability();
        $total_rows = count($res);
        $in_process = 0;
        $is_closed = 0;
        if ($total_rows > 0) {
            foreach ($res as $c) {
                if ($c->is_completed === '1') {
                    $is_closed++;
                }
                if ($c->is_completed === '0') {
                    $in_process++;
                }
            }
        }
        $count_client_product = array(
            'in_process' => $in_process,
            'is_closed' => $is_closed,
            'total_rows' => $total_rows
        );
        return $count_client_product;
    }
    public function count_training()
    {
        $CI = &get_instance();
        $res = $this->CI->Dashbord->count_training();
        $total_rows = count($res);
        $in_process = 0;
        $is_closed = 0;
        if ($total_rows > 0) {
            foreach ($res as $c) {
                if ($c->status === '3') {
                    $is_closed++;
                }
                if ($c->status !== '3') {
                    $in_process++;
                }
            }
        }
        $count_client_product = array(
            'in_process' => $in_process,
            'is_closed' => $is_closed,
            'total_rows' => $total_rows
        );
        return $count_client_product;
    }
}
