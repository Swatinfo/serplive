<?php

class Product_model extends CI_Model
{

    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'product');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_all_products()
    {
        $this->db->select('p.*, m.id as m_id, m.name as m_name, user.username, u.id as u_id, u.short_name, s.id as s_id, s.name as s_name, s.supplier_code');
        $this->db->from('products p');
        $this->db->join('material_types m', 'p.material_type_id = m.id', 'left');
        $this->db->join('unit_masters u', 'p.unit_master_id = u.id', 'left');
        $this->db->join('users user', 'p.created_by = user.id', 'left');
        $this->db->join('suppliers s', 'p.supplier_id = s.id', 'left');
        $this->db->where('p.is_delete', '0');
        $this->db->order_by('p.updated', 'DESC');
        return $this->db->get()->result();
    }

    function get_all_products_ajax()
    {

        $this->db->save_queries = TRUE;
        $display = "display:none;";
        if ($this->session->userdata('is_sys_admin') === '1') {
            //                    $display = "";
        }
        $permissions = $this->get_permissions($this->session->userdata('id'));


        $current_time = strtotime(date('d-m-Y'));

        $month_end_current = date("t-m-Y");
        $next_2_month_end = date("t-m-Y", strtotime("+2 month", strtotime(date('d-m-Y'))));
        $next_4_month_end = date("t-m-Y", strtotime("+4 month", strtotime(date('t-m-Y'))));
        $current_date = date('d-m-Y');

        $aColumns = array(
            'p.id',
            'p.id',
            'p.arc_ref',
            'm.name',
            'p.name',
            'p.batch_no',
            'p.expiry_date',
            'p.id',
            'p.qty',
            'u.short_name',
            'p.packsize',
            's.supplier_code',
            'p.material_desc',
            'user.username',
            'p.created',
        );
        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);
        $sEcho = $this->input->get_post('sEcho', true);

        $statusSearch = $this->input->get_post('status', true);
        $material_type_id = $this->input->get_post('material_type_id', true);


        // Paging
        if (isset($iDisplayStart) && $iDisplayLength != '-1') {
            $this->db->limit($this->db->escape_str($iDisplayLength), $this->db->escape_str($iDisplayStart));
        }
        // Ordering
        if (isset($iSortCol_0)) {
            //            echo $iSortingCols;
            for ($i = 0; $i < intval($iSortingCols); $i++) {
                $iSortCol = $this->input->get_post('iSortCol_' . $i, true);
                $bSortable = $this->input->get_post('bSortable_' . intval($iSortCol), true);
                $sSortDir = $this->input->get_post('sSortDir_' . $i, true);

                if ($bSortable == 'true') {
                    $this->db->order_by($aColumns[intval($this->db->escape_str($iSortCol))], $this->db->escape_str($sSortDir));
                }
            }
        }
        /*
         * Filtering
         * NOTE this does not match the built-in DataTables filtering which does it
         * word by word on any field. It's possible to do here, but concerned about efficiency
         * on very large tables, and MySQL's regex functionality is very limited
         */
        //        $this->db->where('application_form.is_delete', 0);
        $this->db->where('p.is_delete', '0');
        $this->db->order_by('p.updated', 'DESC');
        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                if ($column == "p.created") {
                    $searchDate = date("Y-m-d H:i:s", strtotime($this->db->escape_like_str($sSearch)));
                    $this->db->or_where($column . " >=", $searchDate);
                } else {
                    if ($column == "user.username") {
                    } else {
                        $this->db->or_like($column, $this->db->escape_like_str($sSearch));
                    }
                }
            }
            $this->db->like("user.username", $this->db->escape_like_str($sSearch));
            $this->db->group_end();
        }

        $this->db->select('SQL_CALC_FOUND_ROWS p.*,p.id,p.name,p.material_desc,p.batch_no,p.expiry_date,p.qty,p.packsize,p.arc_ref,p.attachment,p.allow_print,p.created_by,p.created, m.id as m_id, m.name as m_name, user.username, u.id as u_id, u.short_name, s.id as s_id, s.name as s_name, s.supplier_code', FALSE);
        $this->db->from('products p');
        $this->db->join('material_types m', 'p.material_type_id = m.id', 'left');
        $this->db->join('unit_masters u', 'p.unit_master_id = u.id', 'left');
        $this->db->join('users user', 'p.created_by = user.id', 'left');
        $this->db->join('suppliers s', 'p.supplier_id = s.id', 'left');
        $this->db->where('p.is_delete', '0');
        $this->db->order_by('p.updated', 'DESC');

        if ($material_type_id > 0) {
            $this->db->where('p.material_type_id', $material_type_id);
        }
        if ($statusSearch == 1) {
            $this->db->where('p.calculated_date >=', date('Y-m-01'));
            $this->db->where('p.calculated_date <=', date("Y-m-t"));
        }

        if ($statusSearch == 2) {
            $this->db->where('p.calculated_date >=', date('Y-m-01'));
            $this->db->where('p.calculated_date <=', date("Y-m-t", strtotime("+2 month", strtotime(date('d-m-Y')))));
        }

        if ($statusSearch == 3) {
            $this->db->where('p.calculated_date >=', date('Y-m-01'));
            $this->db->where('p.calculated_date <=', date("Y-m-t", strtotime("+4 month", strtotime(date('d-m-Y')))));
        }

        if ($statusSearch == 4) {
            $this->db->where('p.calculated_date >=', date("Y-m-t", strtotime("+4 month", strtotime(date('d-m-Y')))));
            // $this->db->where('p.calculated_date >=', date('Y-m-d'));
        }

        if ($statusSearch == 5) {
            $this->db->where('p.calculated_date <=', date('Y-m-d'));
            //            $this->db->where('p.calculated_date <=', date("Y-m-t", strtotime("+4 month", strtotime(date('d-m-Y')))));
        }

        if ($statusSearch == 6) {
            $this->db->group_start()
                ->where('p.expiry_date', 'NA')
                ->or_group_start()
                ->where('p.expiry_date', 'N/A')                
                ->where('p.expiry_date', 'n/a')                
                ->group_end()
                ->group_end();
            // $this->db->where('p.expiry_date', 'NA');
            //            $this->db->where('p.calculated_date <=', date("Y-m-t", strtotime("+4 month", strtotime(date('d-m-Y')))));
        }

        $rResult = $this->db->get();

        $query = $this->db->last_query();
        $this->db->select('FOUND_ROWS() AS found_rows');
        $iFilteredTotal = $this->db->get()->row()->found_rows;

        // Total data set length
        $iTotal = $rResult->num_rows();
        // Output
        $output = array(
            'query' => $query . " <br> \n",

            'sEcho' => intval($sEcho),
            'iTotalRecords' => $iTotal,
            'iTotalDisplayRecords' => $iFilteredTotal,
            'month_end_current' => $month_end_current,
            'next_2_month_end' => $next_2_month_end,
            'next_4_month_end' => $next_4_month_end,
            'Allstatus' => "",
            'status' => "",
            'statusSearch' => $statusSearch,
            'current_date' => $current_date,

            'aaData' => array(),
        );


        foreach ($rResult->result_array() as $key => $p) {
            $p = (object)$p;
            $p_ori = $p;
            $mainExpDate = $p->expiry_date;
            $pdate = "";
            $edate = "";
            if ($p->expiry_date !== "N.A" && $p->expiry_date !== "N A" && $p->expiry_date !== "N/A" && $p->expiry_date !== "N / A" && $p->expiry_date !== "n/a") {
                $ori = $p->expiry_date;
                $sdate = explode(".", trim($p->expiry_date));
                if (count($sdate) == 2) {
                    if (strlen($sdate[1]) == 2) {
                        $sdate[1] = "20" . $sdate[1];
                    }
                    $p->expiry_date = "01-" . $sdate[0] . "-" . $sdate[1];
                    $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                } else if (count($sdate) == 3) {
                    //                                            print_r($sdate);
                    if (strlen($sdate[2]) == 2) {
                        $sdate[2] = "20" . $sdate[2];
                    }
                    $p->expiry_date = "01-" . $sdate[1] . "-" . $sdate[2];
                    $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                }

                $new_sdate = str_replace(" ", "-", trim($p->expiry_date));
                $new_sdate = explode("-", $new_sdate);
                if (count($new_sdate) == 2) {
                    if (strlen($new_sdate[1]) == 2) {
                        $new_sdate[1] = "20" . $new_sdate[1];
                    }
                    $p->expiry_date = "01" . "-" . $new_sdate[0] . "-" . $new_sdate[1];
                    $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                } else if (count($new_sdate) == 3) {
                    if (strlen($new_sdate[2]) == 2) {
                        $new_sdate[2] = "20" . $new_sdate[2];
                    }
                    $p_ori->expiry_date = $new_sdate[0] . "-" . $new_sdate[1] . "-" . $new_sdate[2];
                    $p->expiry_date = "01" . "-" . $new_sdate[1] . "-" . $new_sdate[2];
                    $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                }

                $sdate = explode("-", trim($p->expiry_date));
                if (count($sdate) == 2) {
                    if (strlen($sdate[1]) == 2) {
                        $sdate[1] = "20" . $sdate[1];
                    }
                    $p->expiry_date = "01-" . $sdate[0] . "-" . $sdate[1];
                    $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                } elseif (count($sdate) == 3) {
                    //                    if ($this->session->userdata('id') == 1) {

                    if (strlen($sdate[2]) == 2) {
                        $sdate[2] = "20" . $sdate[2];
                    }
                    if (is_int($sdate[1])) {
                        $pdate = $sdate[0] . "-" . $sdate[1] . "-" . $sdate[2];
                    } else {
                        $pdate = date("d-m-Y", strtotime($sdate[0] . "-" . $sdate[1] . "-" . $sdate[2]));
                    }
                    $p->expiry_date = $pdate;
                }


                $sdate = explode("/", trim($p->expiry_date));
                if (count($sdate) == 2) {
                    if (strlen($sdate[1]) == 2) {
                        $sdate[1] = "20" . $sdate[1];
                    }
                    $p->expiry_date = "01-" . $sdate[0] . "-" . $sdate[1];
                    $p->expiry_date = date("t-m-Y", strtotime($p->expiry_date));
                } elseif (count($sdate) == 3) {

                    //                    if ($this->session->userdata('id') == 1) {
                    if (strlen($sdate[2]) == 2) {
                        $sdate[2] = "20" . $sdate[2];
                    }
                    if (is_int($sdate[1])) {
                        $pdate = $sdate[0] . "-" . $sdate[1] . "-" . $sdate[2];
                    } else {
                        $pdate = date("d-m-Y", strtotime($sdate[0] . "-" . $sdate[1] . "-" . $sdate[2]));
                    }
                    $p->expiry_date = $pdate;
                }
                $edate = str_replace(" ", '-', trim($p->expiry_date));
                $edate = str_replace("/", "-", $edate);
                $edate = date("d-m-Y", strtotime($edate));
            } else {
                $ori = "N/A";
                $edate = "N/A";
            }


            $ori_date = "";
            //            if ($this->session->userdata('id') == 1) {
            /* active */
            $color = "color:#34a853;";
            $background_color = "#34a853";
            $status = 4;
            $text_status = "";
            if ($edate !== "N/A") {
                $ori_date = $p->expiry_date;
                if ($this->session->userdata('id') == 1) {
                    $ori_date = date("d-m-Y", strtotime($p->calculated_date));
                    //                    echo $ori_date;
                } else {
                    if (strtotime($p->calculated_date) !== false) {
                        $ori_date = date("d-m-Y", strtotime($p->calculated_date));
                    }
                }


                if (strtotime($ori_date) > strtotime($current_date)) {

                    if (strtotime($ori_date) <= strtotime($month_end_current)) {
                        /* ends in current month */
                        $color = "color:#fbbc05;font-weight:bold;";
                        $background_color = "#fbbc05";
                        $status = 1;
                    }
                    if (strtotime($ori_date) <= strtotime($next_4_month_end)) {
                        /* ends in next 4 month */
                        $color = "color:#4285f4;font-weight:bold;";
                        $background_color = "#4285f4";
                        $status = 3;
                    }

                    if (strtotime($ori_date) <= strtotime($next_2_month_end)) {
                        /* ends in next 2 month */
                        $color = "color: #ffffff;font-weight: bold;background: #6c1e69;padding: 5px;border-radius: 15px;";
                        $background_color = "#6c1e69";
                        $status = 2;
                    }
                } else {
                    /* expired */
                    $color = "color:#ea4335;font-weight:bold;";
                    $background_color = "#ea4335";
                    $status = 5;
                }
            } else {
                /* not applicable */
                $color = "color:#757575;";
                $background_color = "#757575";
                $status = 6;
            }
            if ($statusSearch > 1) {
                $output['Allstatus'] .= $status . ",";
                if ($statusSearch != $status) {
                    continue;
                }
                $output['status'] .= $status . ",";
            }

            //            } else {
            //                /* active */
            //                $color = "color:#34a853;";
            //                $background_color = "#34a853";
            //                $status = 4;
            //                $text_status = "";
            //                if ($edate !== "N/A") {
            //                    $current_month = strtotime(date('t-m-Y'));
            //                    $next_month = date("t-m-Y", strtotime("+1 month"));
            //
            //                    $today_time = strtotime(date('d-m-Y'));
            //                    $ori_time = strtotime(date("d-m-Y", strtotime($edate)));
            //
            //
            //                    $next_month = strtotime(date("t-m-Y", strtotime("+1 month")));
            //
            //                    if ($ori_time > $today_time) {
            //
            //                        if ($current_month == $ori_time) {
            //                            /* ends in current month */
            //                            $color = "color:#fbbc05;font-weight:bold;";
            //                            $background_color = "#fbbc05";
            //                            $status = 1;
            //                        } else if ($next_month == $ori_time) {
            //                            /* ends in next month */
            //                            $color = "color:#4285f4;font-weight:bold;";
            //                            $background_color = "#4285f4";
            //                            $status = 2;
            //                        }
            //                    } else {
            //                        /* expired */
            //                        $color = "color:#ea4335;font-weight:bold;";
            //                        $background_color = "#ea4335";
            //                        $status = 3;
            //                    }
            //                } else {
            //                    /* not applicable */
            //                    $color = "color:#757575;";
            //                    $background_color = "#757575";
            //                    $status = 5;
            //                }
            //            }

            $first_td = "<td>";
            if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= '<a href="' . site_url() . '/product/view/' . $p->id . '" class="btn btn-primary">View</a>';
            }
            if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= '<a href="' . site_url() . '/product/edit/' . $p->id . '" class="btn btn-primary">Edit</a>';
            }
            if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= '<button type="button" id="delete" class="btn btn-danger delete" value="' . $p->id . '">Delete</button>';
            }
            $allow_print = "disabled=''";
            if ($p->allow_print == "1") {
                $allow_print = "";
            }

            $first_td .= '<a ' . $allow_print . ' target="_blank" href="' . site_url() . '/generate_barcode/generate_barcode_print/' . $p->arc_ref . '/' . $p->qty . '" class="btn btn-success print_barcode">Print</a>';
            $first_td .= "</td>";

            $second_td = "<td>";
            $second_td .= '<font style="display:none;">' . $status . '</font>';
            if ($this->session->userdata('is_sys_admin') === '1') {
                $second_td .= '<font style="display:none;">&' . $p->id . '</font>';
                $second_td .= '<font style="display:none;">&' . $mainExpDate . '</font>';
                $second_td .= '<font style="display:none;">&' . date("Y-m-d H:i:s", strtotime($p->updated)) . '</font>';
                $second_td .= '<font style="display:none;">&' . date("Y-m-d", strtotime($edate)) . '</font>';
                $second_td .= '<font style="display:none;">&' . date("Y-m-d", strtotime($p->calculated_date)) . '</font>';
            }
            $second_td .= '<span class="col-sm-3 col-sm-push-4" style="width:15px; height: 30px; border-radius: 50px; background-color:' . $background_color . '"></span>';
            $second_td .= "</td>";

            $third_td = "";
            $third_td .= '<td id="arc_ref">' . $p->arc_ref . '</td>';

            $fourth_td = "";
            $fourth_td .= '<td><a href="' . site_url() . '/material_types/view/' . $p->m_id . '">' . $p->m_name . '</a></td>';

            $fifth_td = "";
            $fifth_td .= '<td style="width:120px;">' . $p->name . '</td>';

            $sixth_td = "";
            $sixth_td .= '<td>' . $p->batch_no . '</td>';

            $seventh_td = "";
            //            if ($this->session->userdata('id') == 1) {
            //                $seventh_td .= '<td> <span style="' . $color . '"> ' . $ori . '<div>' . $p->expiry_date . "<br />" . $ori . '</div></span></td>';
            //            } else {
            $seventh_td .= '<td> <span style="' . $color . '">' . $ori . '</span></td>';
            //            }


            $eighth_td = "";
            $eighth_td .= '<td style="' . $display . '">' . date('d-m-Y', strtotime($edate)) . '</td>';


            $ninth_td = "";
            $ninth_td .= '<td>' . $p->qty . '</td>';

            $tenth_td = "";
            $tenth_td .= '<td>' . $p->packsize . '</td>';

            $eleventh_td = "";
            $eleventh_td .= '<td><a href="' . site_url() . '/unit_masters/view/' . $p->u_id . '">' . $p->short_name . '</a></td>';

            $twelth_td = "";
            $twelth_td .= '<td><a href="' . site_url() . '/suppliers/view/' . $p->s_id . '">' . $p->supplier_code . '</a></td>';

            $thirtinth_td = "";
            $thirtinth_td .= '<td>' . $p->material_desc . '</td>';

            $fourteenth_td = "";
            $fourteenth_td .= '<td><a href="' . base_url() . $p->attachment . '" >Download</a></td>';

            $fiftheenth_td = "";
            $fiftheenth_td .= '<td>' . $p->username . ' ' . date('d-M-Y H:i:s', strtotime($p->created)) . '</td>';

            $sixteenth_td = "";
            $sixteenth_td .= '<td >' . date('d-M-Y', strtotime($p->created)) . '</td>';

            $seventeenth_td = "";
            $seventeenth_td .= '<td>' . $p->name . " " . $p->packsize . " " . $p->short_name . '</td>';

            $row = array(
                $first_td,
                $second_td,
                $third_td,
                $fourth_td,
                $fifth_td,
                $sixth_td,

                $seventh_td,
                $fourteenth_td,
                $eighth_td,
                $ninth_td,
                $tenth_td,
                $eleventh_td,
                $twelth_td,
                $thirtinth_td,

                $fiftheenth_td,
                $sixteenth_td,
                $seventeenth_td,
            );


            $output['aaData'][] = $row;
        }
        echo json_encode($output);
    }

    function get_materials()
    {

        $current_year = date("Y");

        $query = "select m.*, m.id as m_id, m_records.* from material_type_records m_records "
            . " inner join material_types m on m_records.material_type_id= m.prefix"
            . " where m.is_delete = 0 and m_records.is_delete = 0 and m_records.year = " . $current_year
            . " and (m_records.used_for != 'Client Product')"
            . " order by m_records.year desc ";

        $materials_reocrds = $this->db->query($query)->result();
        return $materials_reocrds;
    }

    function get_all_suppliers()
    {
        $this->db->select('*');
        $this->db->from('suppliers');
        $this->db->where('is_delete', '0');
        $this->db->where('status', '1');
        return $this->db->get()->result();
    }

    function updateProduct($data)
    {
    }

    function getProducts()
    {
        $this->db->select('p.*, user.username, m.id as m_id, m.name as m_name, u.id as u_id, u.short_name, s.id as s_id, s.name as s_name');
        //        $this->db->from('products_clone p');
        $this->db->from('products p');
        $this->db->join('material_types m', 'p.material_type_id = m.id', 'left');
        $this->db->join('unit_masters u', 'p.unit_master_id = u.id', 'left');
        $this->db->join('suppliers s', 'p.supplier_id = s.id', 'left');
        $this->db->join('users user', 'p.created_by = user.id', 'left');
        $this->db->where('p.calculated_date', 'NULL');
        $this->db->where('p.is_delete', '0');
        return $this->db->get()->result();
        //        echo $this->db->last_query();
        //        return $res;
    }

    function get_product_from_reference($reference_no)
    {
        $this->db->select('p.*, m.id as m_id, m.name as m_name, u.id as u_id, u.short_name, s.id as s_id, s.name as s_name,s.supplier_code');
        $this->db->from('products p');
        $this->db->join('material_types m', 'p.material_type_id = m.id', 'left');
        $this->db->join('unit_masters u', 'p.unit_master_id = u.id', 'left');
        $this->db->join('suppliers s', 'p.supplier_id = s.id', 'left');
        $this->db->where('p.arc_ref', $reference_no);
        $this->db->where('p.is_delete', '0');
        return $this->db->get()->row();
    }

    function update_print_label($table_name, $reference_no, $data)
    {
        $this->db->where('arc_ref', $reference_no);
        $this->db->update($table_name, $data);
    }

    function arc_product_add($product, $year, $prefix, $material)
    {
        /* $this->db->insert('products', $product);

          $this->db->where('material_type_id', $prefix);
          $this->db->where('year', $year);
          $this->db->where('used_for', 'Internal Product');
          $this->db->update('material_type_records', $material); */

        $this->db->insert('products', $product);
        $last_insert_id = $this->db->insert_id();
        /* $this->db->where('material_type_id', $prefix);
          $this->db->where('year', $year);
          $this->db->where('used_for', 'Internal Product');
          $this->db->update('material_type_records', $material); */
        $year = date("Y");

        $data = array(
            "material_type_id" => $prefix,
            "year" => $year,
            "used_for" => 'Internal Product',
            "total_record" => '1',
            'created' => date('Y-m-d H:i:S')
        );
        $sql = $this->db->insert_string('material_type_records', $data) . ' ON DUPLICATE KEY UPDATE total_record = total_record + 1';
        $this->db->query($sql);
        //        return $this->db->insert_id();

        return $last_insert_id;
    }

    function view_arc_products($id)
    {
        $this->db->select('p.*, user.username, m.id as m_id, m.name as m_name, u.id as u_id, u.short_name, s.id as s_id, s.name as s_name');
        $this->db->from('products p');
        $this->db->join('material_types m', 'p.material_type_id = m.id', 'left');
        $this->db->join('unit_masters u', 'p.unit_master_id = u.id', 'left');
        $this->db->join('suppliers s', 'p.supplier_id = s.id', 'left');
        $this->db->join('users user', 'p.created_by = user.id', 'left');
        $this->db->where('p.id', $id);
        $this->db->where('p.is_delete', '0');
        return $this->db->get()->result();
    }

    function arc_product_update($p_id, $product, $year, $prefix, $material, $comment, $is_edit = 0)
    {
        $this->db->where('id', $p_id);
        $this->db->update('products', $product);

        $this->db->where('material_type_id', $prefix);
        $this->db->where('year', $year);
        $this->db->where('used_for', 'Internal Product');
        $this->db->update('material_type_records', $material);
        /* Comment */

        if ($is_edit == 1) {
            $this->db->insert('arc_logs', $comment);
        }
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

    function arc_product_delete($id, $data, $comment)
    {
        $this->db->where('id', $id);
        $this->db->update('products', $data);

        $this->db->insert('arc_logs', $comment);
    }


    function get_all_products_ajax1()
    {


        $display = "display:none;";
        if ($this->session->userdata('is_sys_admin') === '1') {
            //                    $display = "";
        }
        $permissions = $this->get_permissions($this->session->userdata('id'));

        $aColumns = array(
            'p.id',
            'p.id',
            'p.arc_ref',
            'm.name',
            'p.name',
            'p.batch_no',
            'p.expiry_date',
            'p.qty',
            'u.short_name',
            's.supplier_code',
            'p.material_desc',
            'user.username',
        );
        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);
        $sEcho = $this->input->get_post('sEcho', true);

        $statusSearch = $this->input->get_post('status', true);
        $material_type_id = $this->input->get_post('material_type_id', true);

        // Paging
        if (isset($iDisplayStart) && $iDisplayLength != '-1') {
            $this->db->limit($this->db->escape_str($iDisplayLength), $this->db->escape_str($iDisplayStart));
        }
        // Ordering
        if (isset($iSortCol_0)) {
            //            echo $iSortingCols;
            for ($i = 0; $i < intval($iSortingCols); $i++) {
                $iSortCol = $this->input->get_post('iSortCol_' . $i, true);
                $bSortable = $this->input->get_post('bSortable_' . intval($iSortCol), true);
                $sSortDir = $this->input->get_post('sSortDir_' . $i, true);

                if ($bSortable == 'true') {
                    $this->db->order_by($aColumns[intval($this->db->escape_str($iSortCol))], $this->db->escape_str($sSortDir));
                }
            }
        }
        /*
         * Filtering
         * NOTE this does not match the built-in DataTables filtering which does it
         * word by word on any field. It's possible to do here, but concerned about efficiency
         * on very large tables, and MySQL's regex functionality is very limited
         */
        //        $this->db->where('application_form.is_delete', 0);
        $this->db->where('p.is_delete', '0');
        $this->db->order_by('p.updated', 'DESC');
        if (isset($sSearch) && !empty($sSearch)) {
            $this->db->group_start();
            foreach ($aColumns as $key => $column) {
                $this->db->or_like($column, $this->db->escape_like_str($sSearch));
            }
            $this->db->group_end();
        }

        $this->db->select('SQL_CALC_FOUND_ROWS p.*,p.id,p.name,p.material_desc,p.batch_no,p.expiry_date,p.qty,p.packsize,p.arc_ref,p.attachment,p.allow_print,p.created_by,p.created, m.id as m_id, m.name as m_name, user.username, u.id as u_id, u.short_name, s.id as s_id, s.name as s_name, s.supplier_code', FALSE);
        $this->db->from('products p');
        $this->db->join('material_types m', 'p.material_type_id = m.id', 'left');
        $this->db->join('unit_masters u', 'p.unit_master_id = u.id', 'left');
        $this->db->join('users user', 'p.created_by = user.id', 'left');
        $this->db->join('suppliers s', 'p.supplier_id = s.id', 'left');
        $this->db->where('p.is_delete', '0');
        $this->db->order_by('p.updated', 'DESC');

        if ($material_type_id > 0) {
            $this->db->where('p.material_type_id', $material_type_id);
        }

        $rResult = $this->db->get();
        $query = $this->db->last_query();
        $this->db->select('FOUND_ROWS() AS found_rows');
        $iFilteredTotal = $this->db->get()->row()->found_rows;

        // Total data set length
        $iTotal = $rResult->num_rows();
        // Output
        $output = array(
            'query' => $query . " <br> \n",
            'sEcho' => intval($sEcho),
            'iTotalRecords' => $iTotal,
            'iTotalDisplayRecords' => $iFilteredTotal,
            'aaData' => array(),
        );

        foreach ($rResult->result_array() as $key => $p) {
            $p = (object)$p;
            $p_ori = $p;
            $pdate = "";
            $edate = "";


            $ori = $p->calculated_date;
            if ($p->calculated_date != "NA") {
                $edate = date("d-m-Y", strtotime($p->calculated_date));
                $p->expiry_date = date("d-m-Y", strtotime($p->calculated_date));
                $ori = date("d/m/Y", strtotime($p->calculated_date));
            } else {
                $edate = "N/A";
                $ori = "N/A";
            }
            $ori_date = "";
            //            if ($this->session->userdata('id') == 1) {
            /* active */
            $color = "color:#34a853;";
            $background_color = "#34a853";
            $status = 4;
            $text_status = "";
            if ($edate !== "N/A") {
                $ori_date = $p->expiry_date;
                $current_time = strtotime(date('d-m-Y'));

                $month_end_current = date("t-m-Y");
                $next_2_month_end = date("t-m-Y", strtotime("+2 month", strtotime(date('d-m-Y'))));
                $next_4_month_end = date("t-m-Y", strtotime("+4 month", strtotime(date('t-m-Y'))));
                $current_date = date('d-m-Y');

                if (strtotime($ori_date) > strtotime($current_date)) {

                    if (strtotime($ori_date) <= strtotime($month_end_current)) {
                        /* ends in current month */
                        $color = "color:#fbbc05;font-weight:bold;";
                        $background_color = "#fbbc05";
                        $status = 1;
                    } else if (strtotime($ori_date) <= strtotime($next_2_month_end)) {
                        /* ends in next 2 month */
                        $color = "color: #ffffff;font-weight: bold;background: #6c1e69;padding: 5px;border-radius: 15px;";
                        $background_color = "#6c1e69";
                        $status = 2;
                    }
                    if (strtotime($ori_date) <= strtotime($next_4_month_end)) {
                        /* ends in next 4 month */
                        $color = "color:#4285f4;font-weight:bold;";
                        $background_color = "#4285f4";
                        $status = 3;
                    }
                } else {
                    /* expired */
                    $color = "color:#ea4335;font-weight:bold;";
                    $background_color = "#ea4335";
                    $status = 6;
                }
            } else {
                /* not applicable */
                $color = "color:#757575;";
                $background_color = "#757575";
                $status = 5;
            }

            if ($statusSearch > 0) {
                if ($statusSearch != $status) {
                    continue;
                }
            }

            $first_td = "<td>";
            if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= '<a href="' . site_url() . '/product/view/' . $p->id . '" class="btn btn-primary">View</a>';
            }
            if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= '<a href="' . site_url() . '/product/edit/' . $p->id . '" class="btn btn-primary">Edit</a>';
            }
            if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                $first_td .= '<button type="button" id="delete" class="btn btn-danger delete" value="' . $p->id . '">Delete</button>';
            }
            $allow_print = "disabled=''";
            if ($p->allow_print == "1") {
                $allow_print = "";
            }

            $first_td .= '<a ' . $allow_print . ' target="_blank" href="' . site_url() . '/generate_barcode/generate_barcode_print/' . $p->arc_ref . '/' . $p->qty . '" class="btn btn-success print_barcode">Print</a>';
            $first_td .= "</td>";

            $second_td = "<td>";
            $second_td .= '<font style="display:none;">' . $status . '</font>';
            $second_td .= '<span class="col-sm-3 col-sm-push-4" style="width:15px; height: 30px; border-radius: 50px; background-color:' . $background_color . '"></span>';
            $second_td .= "</td>";

            $third_td = "";
            $third_td .= '<td id="arc_ref">' . $p->arc_ref . '</td>';

            $fourth_td = "";
            $fourth_td .= '<td><a href="' . site_url() . '/material_types/view/' . $p->m_id . '">' . $p->m_name . '</a></td>';

            $fifth_td = "";
            $fifth_td .= '<td style="width:120px;">' . $p->name . '</td>';

            $sixth_td = "";
            $sixth_td .= '<td>' . $p->batch_no . '</td>';

            $seventh_td = "";
            //            if ($this->session->userdata('id') == 1) {
            //                $seventh_td .= '<td> <span style="' . $color . '"> ' . $ori . '<div>' . $p->expiry_date . "<br />" . $ori . '</div></span></td>';
            //            } else {
            $seventh_td .= '<td> <span style="' . $color . '">' . $ori . '</span></td>';
            //            }


            $eighth_td = "";
            $eighth_td .= '<td style="' . $display . '">' . date('d-m-Y', strtotime($edate)) . '</td>';


            $ninth_td = "";
            $ninth_td .= '<td>' . $p->qty . '</td>';

            $tenth_td = "";
            $tenth_td .= '<td>' . $p->packsize . '</td>';

            $eleventh_td = "";
            $eleventh_td .= '<td><a href="' . site_url() . '/unit_masters/view/' . $p->u_id . '">' . $p->short_name . '</a></td>';

            $twelth_td = "";
            $twelth_td .= '<td><a href="' . site_url() . '/suppliers/view/' . $p->s_id . '">' . $p->supplier_code . '</a></td>';

            $thirtinth_td = "";
            $thirtinth_td .= '<td>' . $p->material_desc . '</td>';

            $fourteenth_td = "";
            $fourteenth_td .= '<td><a href="' . base_url() . $p->attachment . '" >Download</a></td>';

            $fiftheenth_td = "";
            $fiftheenth_td .= '<td>' . $p->username . ' ' . date('d-M-Y H:i:s', strtotime($p->created)) . '</td>';

            $sixteenth_td = "";
            $sixteenth_td .= '<td >' . date('d-M-Y', strtotime($p->created)) . '</td>';

            $seventeenth_td = "";
            $seventeenth_td .= '<td>' . $p->name . " " . $p->packsize . " " . $p->short_name . '</td>';

            $row = array(
                $first_td,
                $second_td,
                $third_td,
                $fourth_td,
                $fifth_td,
                $sixth_td,

                $seventh_td,
                $fourteenth_td,
                $eighth_td,
                $ninth_td,
                $tenth_td,
                $eleventh_td,
                $twelth_td,
                $thirtinth_td,

                $fiftheenth_td,
                $sixteenth_td,
                $seventeenth_td,
            );


            $output['aaData'][] = $row;
        }
        echo json_encode($output);
    }
}
