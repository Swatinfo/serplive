<?php

class Locations_model extends CI_Model
{
    function get_permissions($user_id)
    {
        $this->db->select('um.*, up.*');
        $this->db->from('users_modules um');
        $this->db->join('users_permissions up', 'um.module_id = up.module_id', 'inner');
        $this->db->where('um.module_name', 'locations');
        $this->db->where('up.user_id', $user_id);
        return $this->db->get()->row();
    }

    function get_all_locations()
    {
        $this->db->select('loc.*, user.username');
        $this->db->from('locations loc');
        $this->db->join('users user', 'loc.created_by = user.id', 'left');
        $this->db->where('loc.is_delete', '0');
        $this->db->order_by('loc.updated', 'DESC');
        return $this->db->get()->result();
    }

    function add_location_exist($name)
    {
        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $query = $this->db->get('locations');
        if ($query->num_rows() > 0)
            return 'FALSE';
        else
            return 'TRUE';
    }

    function location_add($data)
    {
        $this->db->insert('locations', $data);
        return $this->db->insert_id();
    }

    function enter_comment($comment)
    {
        $this->db->insert('arc_logs', $comment);
    }

    function view_location($id)
    {
        $this->db->select('loc.*, user.username');
        $this->db->from('locations loc');
        $this->db->where('loc.id', $id);
        $this->db->join('users user', 'loc.created_by = user.id', 'left');
        return $this->db->get()->result();
    }

    function update_location_exist($id, $name)
    {
        $this->db->where('name', $name);
        $this->db->where('is_delete', '0');
        $this->db->where('id !=', $id);
        $query = $this->db->get('locations');
        if ($query->num_rows() > 0)
            return 'FALSE';
        else
            return 'TRUE';
    }

    function location_update($id, $data, $comment)
    {
        $this->db->where('id', $id);
        $this->db->update('locations', $data);
        /* Comment */
        $this->db->insert('arc_logs', $comment);
    }

    function location_delete($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('locations', $data);
    }

    function get_product_from_reference($reference_no)
    {
        $this->db->select('*');
        $this->db->from('locations');
        $this->db->where('locations.name', $reference_no);
        $this->db->where('locations.is_delete', '0');
        return $this->db->get()->row();
    }

    /**
     * Get location ID by name
     *
     * @param string $locationName
     * @return int|null
     */
    public function get_location_id_by_name($locationName)
    {
        $this->db->save_queries = true;
        $this->db->select('id')
            ->from('locations')
            ->where('name', $locationName);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->id;
        } else {
            // return $this->db->last_query();
        }

        // Log if location not found
        // log_message('warning', "Location not found: $locationName");
        return null;
    }
}
