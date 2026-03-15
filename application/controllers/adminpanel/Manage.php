<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Manage extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Manage_model');
        $this->load->library('upload');
    }





    public function banner()
    {
        $data['title'] = 'Banner';
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['banners'] = $this->Manage_model->get_all_banners();

        $this->template->load('adminpanel', 'banner', $data);
    }

    public function save_banner()
    {
        $postData = $this->input->post();
        $postData['created_on'] = date('Y-m-d');
        if (!empty($_FILES['image']['name'])) {
            $upload_path = './assets/uploads/images/';
            $allowed_types = 'jpg|jpeg|png|webp';

            $path = upload_file("image", $upload_path, $allowed_types, time());

            if ($path['status'] === true) {
                $postData['image'] = $path['path'];
            } else {
                $this->session->set_flashdata('web_err_msg', $path['msg']);
                redirect('adminpanel/manage/banner');
                return;
            }
        }

        $response = $this->Manage_model->insert_banner($postData);

        if ($response) {
            $this->session->set_flashdata('web_msg', 'Banner added successfully.');
        } else {
            $this->session->set_flashdata('web_err_msg', 'Failed to add banner.');
        }

        redirect('adminpanel/manage/banner');
    }

    public function delete_banner($id)
    {
        $response = $this->Manage_model->delete_banner($id);
        if ($response) {
            $this->session->set_flashdata('web_msg', 'Banner deleted successfully.');
        } else {
            $this->session->set_flashdata('web_err_msg', 'Failed to delete banner.');
        }
        redirect('adminpanel/manage/banner');
    }

    public function edit_banner($id)
    {
        $data['title'] = 'Edit Banner';
        $data['banner'] = $this->Manage_model->get_banner_by_id($id);

        $this->template->load('adminpanel', 'edit_banner', $data);
    }

    public function update_banner()
    {
        $postData = $this->input->post();
        $id = $postData['id'];

        if (!empty($_FILES['image']['name'])) {
            $upload_path = './assets/uploads/images/';
            $allowed_types = 'jpg|jpeg|png|webp';
            $path = upload_file("image", $upload_path, $allowed_types, time());

            if ($path['status'] === true) {
                $postData['image'] = $path['path'];
            } else {
                $this->session->set_flashdata('web_err_msg', $path['msg']);
                redirect('adminpanel/manage/banner');
                return;
            }
        }

        $response = $this->Manage_model->update_banner($id, $postData);
        if ($response) {
            $this->session->set_flashdata('web_msg', 'Banner updated successfully.');
        } else {
            $this->session->set_flashdata('web_err_msg', 'Failed to update banner.');
        }

        redirect('adminpanel/manage/banner');
    }

    public function filter()
    {
        // echo "HELLO";die;
        $data['title'] = 'Banner';
        $data['datatable'] = true;
        $data['switchery'] = true;
        // $data['banners'] = $this->Manage_model->get_all_banners();

        $this->template->load('adminpanel', 'home_filter', $data);
    }


    public function category()
    {
        // echo "HELLO";die;
        $data['title'] = 'Category';
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['categories'] = $this->Manage_model->get_all_categories();

        $this->template->load('adminpanel', 'category', $data);
    }
    public function add_category()
    {
        $name = $this->input->post('name');
        $image_path = '';

        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './assets/uploads/categories/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = time() . '_' . preg_replace('/\s+/', '_', $_FILES['image']['name']); // safe filename

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $uploadData = $this->upload->data();
                $image_path = 'assets/uploads/categories/' . $uploadData['file_name'];
            } else {
                // Optional: debug upload error
                echo $this->upload->display_errors();
                return;
            }
        }

        $data = [
            'name' => $name,
            'image' => $image_path,
            'created_on' => date('Y-m-d')
        ];

        // Debug check
        // echo '<pre>'; print_r($data); die;

        $this->Manage_model->insert_category($data);
        redirect('adminpanel/manage/category');
    }


    // Edit Category
    public function edit_category($id)
    {
        $data['title'] = 'Edit Category';
        $data['category'] = $this->Manage_model->get_category($id);
        $this->template->load('adminpanel', 'edit_category', $data);
    }

    // Update Category
    public function update_category($id)
    {
        $name = $this->input->post('name');
        $image_path = $this->input->post('old_image'); // keep old image by default

        // If a new file is uploaded
        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './assets/uploads/categories/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = time() . '_' . preg_replace('/\s+/', '_', $_FILES['image']['name']); // safe filename

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $uploadData = $this->upload->data();
                $image_path = 'assets/uploads/categories/' . $uploadData['file_name'];

                // Optional: delete old image file
                $oldImagePath = FCPATH . $this->input->post('old_image');
                if (file_exists($oldImagePath) && !empty($this->input->post('old_image'))) {
                    unlink($oldImagePath);
                }
            } else {
                // Optional: show upload errors
                echo $this->upload->display_errors();
                return;
            }
        }

        $data = [
            'name' => $name,
            'image' => $image_path
        ];

        $this->Manage_model->update_category($id, $data);
        redirect('adminpanel/manage/category');
    }


    // Delete Category
    public function delete_category($id)
    {
        $this->Manage_model->delete_category($id);
        redirect('adminpanel/manage/category');
    }



    public function subcategory()
    {
        // echo "HELLO";die;
        $data['title'] = 'Sub Category';
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['categories'] = $this->Manage_model->get_all_categories();
        $data['banners'] = $this->Manage_model->get_all_subcategories();
        $this->template->load('adminpanel', 'sub_category', $data);
    }
    public function add_subcategory()
    {
        $category_id = $this->input->post('category');
        $sub_name = $this->input->post('sub_name');


        $data = array(
            'category_id' => $category_id,
            'sub_name' => $sub_name,
        );

        $this->Manage_model->insert_subcategory($data);
        redirect('adminpanel/manage/subcategory');
    }

    // Edit page
    public function edit_subcategory($id)
    {
        $data['categories'] = $this->Manage_model->get_all_categories();
        $data['subcategory'] = $this->Manage_model->get_subcategory_by_id($id);
        $this->template->load('adminpanel/admin_template', 'adminpanel/edit_subcategory', $data);
    }

    // Update data
    public function update_subcategory($id)
    {
        $category_id = $this->input->post('category');
        $sub_name = $this->input->post('sub_name');
        $old_image = $this->input->post('old_image');
        $image_path = $old_image;

        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './assets/uploads/subcategory/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = time() . '_' . $_FILES['image']['name'];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('image')) {
                $upload_data = $this->upload->data();
                $image_path = 'assets/uploads/subcategory/' . $upload_data['file_name'];
                if (file_exists($old_image)) unlink($old_image);
            }
        }

        $data = array(
            'category_id' => $category_id,
            'sub_name' => $sub_name,
            'image' => $image_path
        );

        $this->Manage_model->update_subcategory($id, $data);
        redirect('adminpanel/manage/subcategory');
    }

    // Delete
    public function delete_subcategory($id)
    {
        $subcategory = $this->Manage_model->get_subcategory_by_id($id);
        if ($subcategory && file_exists($subcategory->image)) {
            unlink($subcategory->image);
        }
        $this->Manage_model->delete_subcategory($id);
        redirect('adminpanel/manage/subcategory');
    }



    // Show all units
    public function unit_price()
    {
        $data['title'] = 'Unit Price';
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['units'] = $this->Manage_model->get_all_units();

        $this->template->load('adminpanel', 'unit_price', $data);
    }

    // Add new unit
    public function add_unit()
    {
        $name = $this->input->post('name');
        $data = [
            'name' => $name,
        ];
        $this->Manage_model->insert_unit($data);
        $this->session->set_flashdata('success', 'Unit added successfully!');
        redirect('adminpanel/manage/unit_price');
    }

    // Edit unit (show form)
    public function edit_unit($id)
    {
        $data['title'] = 'Edit Unit';
        $data['unit'] = $this->Manage_model->get_unit_by_id($id);

        if (!$data['unit']) {
            show_404();
        }

        $this->template->load('adminpanel', 'edit_unit', $data);
    }

    // Update unit
    public function update_unit()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');

        $data = [
            'name' => $name,
        ];

        $this->Manage_model->update_unit($id, $data);
        $this->session->set_flashdata('success', 'Unit updated successfully!');
        redirect('adminpanel/manage/unit_price');
    }

    // Delete unit
    public function delete_unit($id)
    {
        $this->Manage_model->delete_unit($id);
        $this->session->set_flashdata('success', 'Unit deleted successfully!');
        redirect('adminpanel/manage/unit_price');
    }

    public function religion()
    {
        $data['title'] = 'Religion';
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['religion'] = $this->Manage_model->get_all_religion();
        $this->template->load('adminpanel', 'religion', $data);
    }
    public function add_religion()
    {
        $name = $this->input->post('name', true);

        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->insert_religion($data);
            $this->session->set_flashdata('success', 'Religion added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Religion name is required.');
        }

        redirect('adminpanel/manage/religion');
    }

    // Edit religion
    public function edit_religion($id)
    {
        $data['religion'] = $this->Manage_model->get_religion_by_id($id);
        if (empty($data['religion'])) {
            $this->session->set_flashdata('error', 'Religion not found.');
            redirect('adminpanel/manage/religion');
        }
        $data['title'] = 'Edit Religion';
        $this->template->load('adminpanel', 'edit_religion', $data);
    }

    // Update religion
    public function update_religion()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');

        if (!empty($id) && !empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->update_religion($id, $data);
            $this->session->set_flashdata('success', 'Religion updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Name cannot be empty.');
        }

        redirect('adminpanel/manage/religion');
    }

    // Delete religion
    public function delete_religion($id)
    {
        $this->Manage_model->delete_religion($id);
        $this->session->set_flashdata('success', 'Religion deleted successfully.');
        redirect('adminpanel/manage/religion');
    }


    // Range list page
    public function range()
    {
        $data['title'] = 'Range';
        $data['range'] = $this->Manage_model->get_all_range();
        $this->template->load('adminpanel', 'range', $data);
    }

    // Add new range
    public function add_range()
    {
        $name = $this->input->post('name', true);

        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->insert_range($data);
            $this->session->set_flashdata('success', 'Range added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Range name is required.');
        }

        redirect('adminpanel/manage/range');
    }

    // Edit page
    public function edit_range($id)
    {
        $data['range'] = $this->Manage_model->get_range_by_id($id);

        if (empty($data['range'])) {
            $this->session->set_flashdata('error', 'Range not found.');
            redirect('adminpanel/manage/range');
        }

        $data['title'] = 'Edit Range';
        $this->template->load('adminpanel', 'edit_range', $data);
    }

    // Update range
    public function update_range()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');

        if (!empty($id) && !empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->update_range($id, $data);
            $this->session->set_flashdata('success', 'Range updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Range name cannot be empty.');
        }

        redirect('adminpanel/manage/range');
    }

    // Delete range
    public function delete_range($id)
    {
        $this->Manage_model->delete_range($id);
        $this->session->set_flashdata('success', 'Range deleted successfully.');
        redirect('adminpanel/manage/range');
    }


    // List all card types
    public function card_type()
    {
        $data['title'] = 'Card Type';
        $data['cards'] = $this->Manage_model->get_all_card_types();
        $this->template->load('adminpanel', 'card_type', $data);
    }

    // Add new card type
    public function add_card_type()
    {
        $name = $this->input->post('name', true);

        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->insert_card_type($data);
            $this->session->set_flashdata('success', 'Card Type added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Card Type name is required.');
        }

        redirect('adminpanel/manage/card_type');
    }

    // Edit page
    public function edit_card_type($id)
    {
        $data['card'] = $this->Manage_model->get_card_type_by_id($id);

        if (empty($data['card'])) {
            $this->session->set_flashdata('error', 'Card Type not found.');
            redirect('adminpanel/manage/card_type');
        }

        $data['title'] = 'Edit Card Type';
        $this->template->load('adminpanel', 'edit_card_type', $data);
    }

    // Update card type
    public function update_card_type()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');

        if (!empty($id) && !empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->update_card_type($id, $data);
            $this->session->set_flashdata('success', 'Card Type updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Card Type name cannot be empty.');
        }

        redirect('adminpanel/manage/card_type');
    }

    // Delete card type
    public function delete_card_type($id)
    {
        $this->Manage_model->delete_card_type($id);
        $this->session->set_flashdata('success', 'Card Type deleted successfully.');
        redirect('adminpanel/manage/card_type');
    }


    // View all customized cards
    public function customized_card()
    {
        $data['title'] = 'Customized Card';
        $data['customized'] = $this->Manage_model->get_all_customized_cards();
        $this->template->load('adminpanel', 'customized_card', $data);
    }

    // Add new customized card
    public function add_customized_card()
    {
        $name = $this->input->post('name', true);

        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->insert_customized_card($data);
            $this->session->set_flashdata('success', 'Customized Card added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Card name is required.');
        }

        redirect('adminpanel/manage/customized_card');
    }

    // Edit customized card
    public function edit_customized_card($id)
    {
        $data['card'] = $this->Manage_model->get_customized_card_by_id($id);
        if (empty($data['card'])) {
            $this->session->set_flashdata('error', 'Customized Card not found.');
            redirect('adminpanel/manage/customized_card');
        }

        $data['title'] = 'Edit Customized Card';
        $this->template->load('adminpanel', 'edit_customized_card', $data);
    }

    // Update customized card
    public function update_customized_card()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');

        if (!empty($id) && !empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->update_customized_card($id, $data);
            $this->session->set_flashdata('success', 'Customized Card updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Card name cannot be empty.');
        }

        redirect('adminpanel/manage/customized_card');
    }

    // Delete customized card
    public function delete_customized_card($id)
    {
        $this->Manage_model->delete_customized_card($id);
        $this->session->set_flashdata('success', 'Customized Card deleted successfully.');
        redirect('adminpanel/manage/customized_card');
    }


    // List all ceremonies
    public function ceremony()
    {
        $data['title'] = 'Ceremony';
        $data['ceremony'] = $this->Manage_model->get_all_ceremonies();
        $this->template->load('adminpanel', 'ceremony', $data);
    }

    // Add new ceremony
    public function add_ceremony()
    {
        $name = $this->input->post('name', true);

        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->insert_ceremony($data);
            $this->session->set_flashdata('success', 'Ceremony added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Ceremony name is required.');
        }

        redirect('adminpanel/manage/ceremony');
    }

    // Edit ceremony
    public function edit_ceremony($id)
    {
        $data['ceremony'] = $this->Manage_model->get_ceremony_by_id($id);
        if (empty($data['ceremony'])) {
            $this->session->set_flashdata('error', 'Ceremony not found.');
            redirect('adminpanel/manage/ceremony');
        }

        $data['title'] = 'Edit Ceremony';
        $this->template->load('adminpanel', 'edit_ceremony', $data);
    }

    // Update ceremony
    public function update_ceremony()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');

        if (!empty($id) && !empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->update_ceremony($id, $data);
            $this->session->set_flashdata('success', 'Ceremony updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Ceremony name cannot be empty.');
        }

        redirect('adminpanel/manage/ceremony');
    }

    // Delete ceremony
    public function delete_ceremony($id)
    {
        $this->Manage_model->delete_ceremony($id);
        $this->session->set_flashdata('success', 'Ceremony deleted successfully.');
        redirect('adminpanel/manage/ceremony');
    }



    public function styles()
    {
        $data['title'] = 'Styles';
        $data['record'] = $this->Manage_model->get_all_styles();

        $this->template->load('adminpanel', 'styles', $data);
    }

    // Add new style
    public function add_style()
    {
        $name = $this->input->post('name', true);

        if (!empty($name)) {
            $data = ['name' => trim($name)];
            $this->Manage_model->insert_style($data);
            $this->session->set_flashdata('success', 'Style added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Style name is required.');
        }

        redirect('adminpanel/manage/styles');
    }

    // Edit style page
    public function edit_style($id)
    {
        $data['style'] = $this->Manage_model->get_style_by_id($id);
        if (empty($data['style'])) {
            $this->session->set_flashdata('error', 'Style not found.');
            redirect('adminpanel/manage/styles');
        }

        $data['title'] = 'Edit Style';
        $this->template->load('adminpanel', 'edit_style', $data);
    }

    // Update style
    public function update_style()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name', true);

        if (!empty($id) && !empty($name)) {
            $data = ['name' => trim($name)];
            $this->Manage_model->update_style($id, $data);
            $this->session->set_flashdata('success', 'Style updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Style name cannot be empty.');
        }

        redirect('adminpanel/manage/styles');
    }

    // Delete style
    public function delete_style($id)
    {
        if ($this->Manage_model->delete_style($id)) {
            $this->session->set_flashdata('success', 'Style deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete style.');
        }
        redirect('adminpanel/manage/styles');
    }

    // ✅ List + Add Tooltip
    public function tooltip()
    {
        $data['title'] = 'Attr1 (Tooltip)';
        $data['tooltips'] = $this->Manage_model->get_all_tooltips();
        $this->template->load('adminpanel', 'tooltip', $data);
    }

    // ✅ Add Tooltip Action
    public function add_tooltip()
    {
        $name = $this->input->post('name');
        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->insert_tooltip($data);
            $this->session->set_flashdata('success', 'Tooltip added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Please enter a name.');
        }
        redirect('adminpanel/manage/tooltip');
    }

    // ✅ Edit Tooltip Page
    public function edit_tooltips($id)
    {
        $data['tooltip'] = $this->Manage_model->get_tooltip_by_id($id);
        if (empty($data['tooltip'])) {
            $this->session->set_flashdata('error', 'Tooltip not found.');
            redirect('adminpanel/manage/tooltip');
        }
        $data['title'] = 'Edit Attr1 (Tooltip)';
        $this->template->load('adminpanel', 'edit_tooltip', $data);
    }

    // ✅ Update Tooltip Action
    public function update_tooltip($id)
    {
        $name = $this->input->post('name');
        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->update_tooltip($id, $data);
            $this->session->set_flashdata('success', 'Tooltip updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Name cannot be empty.');
        }
        redirect('adminpanel/manage/tooltip');
    }

    // ✅ Delete Tooltip
    public function delete_tooltips($id)
    {
        $this->Manage_model->delete_tooltip($id);
        $this->session->set_flashdata('success', 'Tooltip deleted successfully.');
        redirect('adminpanel/manage/tooltip');
    }

    // ✅ Show all premade items
    public function premade()
    {
        $data['title'] = 'Attr2 (Premade / Custom Card)';
        $data['premade'] = $this->Manage_model->get_all_premades();
        $this->template->load('adminpanel', 'premade', $data);
    }

    // ✅ Add new premade item
    public function add_premade()
    {
        $name = $this->input->post('name');
        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->insert_premade($data);
            $this->session->set_flashdata('success', 'Premade / Custom Card added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Please enter a name.');
        }
        redirect('adminpanel/manage/premade');
    }

    // ✅ Edit page
    public function edit_premade($id)
    {
        $data['premade'] = $this->Manage_model->get_premade_by_id($id);
        if (empty($data['premade'])) {
            $this->session->set_flashdata('error', 'Record not found.');
            redirect('adminpanel/manage/premade');
        }
        $data['title'] = 'Edit Attr2 (Premade / Custom Card)';
        $this->template->load('adminpanel', 'edit_premade', $data);
    }

    // ✅ Update record
    public function update_premade($id)
    {
        $name = $this->input->post('name');
        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->update_premade($id, $data);
            $this->session->set_flashdata('success', 'Premade / Custom Card updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Name cannot be empty.');
        }
        redirect('adminpanel/manage/premade');
    }

    // ✅ Delete record
    public function delete_premade($id)
    {
        $this->Manage_model->delete_premade($id);
        $this->session->set_flashdata('success', 'Premade / Custom Card deleted successfully.');
        redirect('adminpanel/manage/premade');
    }



    // ✅ Display all themes
    public function theme()
    {
        $data['title'] = 'Theme';
        $data['theme'] = $this->Manage_model->get_all_themes();
        $this->template->load('adminpanel', 'theme', $data);
    }

    // ✅ Add new theme
    public function add_theme()
    {
        $name = $this->input->post('name');
        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->insert_theme($data);
            $this->session->set_flashdata('success', 'Theme added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Please enter a name.');
        }
        redirect('adminpanel/manage/theme');
    }

    // ✅ Edit theme page
    public function edit_theme($id)
    {
        $data['theme'] = $this->Manage_model->get_theme_by_id($id);
        if (empty($data['theme'])) {
            $this->session->set_flashdata('error', 'Theme not found.');
            redirect('adminpanel/manage/theme');
        }
        $data['title'] = 'Edit Theme';
        $this->template->load('adminpanel', 'edit_theme', $data);
    }

    // ✅ Update theme
    public function update_theme($id)
    {
        $name = $this->input->post('name');
        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->update_theme($id, $data);
            $this->session->set_flashdata('success', 'Theme updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Name cannot be empty.');
        }
        redirect('adminpanel/manage/theme');
    }

    // ✅ Delete theme
    public function delete_theme($id)
    {
        $this->Manage_model->delete_theme($id);
        $this->session->set_flashdata('success', 'Theme deleted successfully.');
        redirect('adminpanel/manage/theme');
    }



    // ✅ Show all Printing Types
    public function printing_type()
    {
        $data['title'] = 'Printing Type';
        $data['printing_type'] = $this->Manage_model->get_all_printing_type();
        $this->template->load('adminpanel', 'printing_type', $data);
    }

    // ✅ Add new Printing Type
    public function add_printing_type()
    {
        $name = $this->input->post('name');
        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->insert_printing_type($data);
            $this->session->set_flashdata('success', 'Printing Type added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Please enter a name.');
        }
        redirect('adminpanel/manage/printing_type');
    }

    // ✅ Edit Printing Type Page
    public function edit_printing_type($id)
    {
        $data['printing_type'] = $this->Manage_model->get_printing_type_by_id($id);
        if (empty($data['printing_type'])) {
            $this->session->set_flashdata('error', 'Printing Type not found.');
            redirect('adminpanel/manage/printing_type');
        }
        $data['title'] = 'Edit Printing Type';
        $this->template->load('adminpanel', 'edit_printing_type', $data);
    }

    // ✅ Update Printing Type
    public function update_printing_type($id)
    {
        $name = $this->input->post('name');
        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->update_printing_type($id, $data);
            $this->session->set_flashdata('success', 'Printing Type updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Name cannot be empty.');
        }
        redirect('adminpanel/manage/printing_type');
    }

    // ✅ Delete Printing Type
    public function delete_printing_type($id)
    {
        $this->Manage_model->delete_printing_type($id);
        $this->session->set_flashdata('success', 'Printing Type deleted successfully.');
        redirect('adminpanel/manage/printing_type');
    }


    // ✅ Show all Orientations
    public function orientation()
    {
        $data['title'] = 'Orientation';
        $data['orientation'] = $this->Manage_model->get_all_orientation();
        $this->template->load('adminpanel', 'orientation', $data);
    }

    // ✅ Add new Orientation
    public function add_orientation()
    {
        $name = $this->input->post('name');
        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->insert_orientation($data);
            $this->session->set_flashdata('success', 'Orientation added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Please enter a name.');
        }
        redirect('adminpanel/manage/orientation');
    }

    // ✅ Edit Orientation page
    public function edit_orientation($id)
    {
        $data['orientation'] = $this->Manage_model->get_orientation_by_id($id);
        if (empty($data['orientation'])) {
            $this->session->set_flashdata('error', 'Orientation not found.');
            redirect('adminpanel/manage/orientation');
        }
        $data['title'] = 'Edit Orientation';
        $this->template->load('adminpanel', 'edit_orientation', $data);
    }

    // ✅ Update Orientation
    public function update_orientation($id)
    {
        $name = $this->input->post('name');
        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->update_orientation($id, $data);
            $this->session->set_flashdata('success', 'Orientation updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Name cannot be empty.');
        }
        redirect('adminpanel/manage/orientation');
    }

    // ✅ Delete Orientation
    public function delete_orientation($id)
    {
        $this->Manage_model->delete_orientation($id);
        $this->session->set_flashdata('success', 'Orientation deleted successfully.');
        redirect('adminpanel/manage/orientation');
    }


    public function add_product()
    {

        $data['title'] = 'Add Product';
        $data['religion'] = $this->Manage_model->get_all_religion();
        $data['range'] = $this->Manage_model->get_all_range();
        $data['types'] = $this->Manage_model->get_all_card_types();
        $data['customized'] = $this->Manage_model->get_all_customized_cards();
        $data['ceremonies'] = $this->Manage_model->get_all_ceremonies();
        $data['styless'] = $this->Manage_model->get_all_styles();
        $data['themes'] = $this->Manage_model->get_all_themes();
        $data['orientation'] = $this->Manage_model->get_all_orientation();
        $data['units'] = $this->Manage_model->get_all_units();
        $data['printing'] = $this->Manage_model->get_all_printing_type();
        $data['tooltips'] = $this->Manage_model->get_all_tooltips();
        $data['premades'] = $this->Manage_model->get_all_premades();
        $data['categories'] = $this->Manage_model->get_all_categories();
        $data['subcategories'] = $this->Manage_model->get_all_subcategories();
        $data['shapes'] = $this->Manage_model->get_all_shapes();
        $data['lamination'] = $this->Manage_model->get_all_lamination();
        $this->template->load('adminpanel', 'add_product', $data);
    }

    // SAVE PRODUCT
    public function save_product()
    {
        $data = $this->input->post();

        // Handle multi-select fields
        $data['type'] = isset($data['type']) ? implode(',', $data['type']) : '';
        $data['custom'] = isset($data['custom']) ? implode(',', $data['custom']) : '';
        $data['ceremony'] = isset($data['ceremony']) ? implode(',', $data['ceremony']) : '';
        $data['style'] = isset($data['style']) ? implode(',', $data['style']) : '';
        $data['theme'] = isset($data['theme']) ? implode(',', $data['theme']) : '';
        $data['religion'] = isset($data['religion']) ? implode(',', $data['religion']) : '';
        $data['range']     = isset($data['range']) ? implode(',', $data['range']) : '';


        // Handle uploads
        $upload_fields = ['thumb', 'gallery1', 'gallery2', 'gallery3', 'gallery4', 'gallery5'];
        $config['upload_path'] = './assets/uploads/products/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $this->load->library('upload');

        foreach ($upload_fields as $field) {
            if (!empty($_FILES[$field]['name'])) {

                $config['file_name'] = time() . '_' . preg_replace('/\s+/', '_', $_FILES[$field]['name']);
                $this->upload->initialize($config);

                if ($this->upload->do_upload($field)) {
                    $uploadData = $this->upload->data();

                    $data[$field] = 'assets/uploads/products/' . $uploadData['file_name'];
                }
            }
        }
        // echo '<pre>';
        // print_r($data);
        exit;
        $this->Manage_model->insert_product($data);
        redirect('adminpanel/manage/view_products');
    }

    // VIEW PRODUCTS LIST
    public function view_products()
    {
        $data['title'] = 'Manage Products';
        $data['products'] = $this->Manage_model->get_all_productsss();
        $this->template->load('adminpanel', 'view_products', $data);
    }

    public function view_product($id)
    {
        $data['title'] = 'View Product';
        $data['product'] = $this->Manage_model->get_products_by_id($id);

        // Load all dropdown / related data for display
        $data['religion'] = $this->Manage_model->get_all_religion();
        $data['range'] = $this->Manage_model->get_all_range();
        $data['types'] = $this->Manage_model->get_all_card_types();
        $data['customized'] = $this->Manage_model->get_all_customized_cards();
        $data['ceremonies'] = $this->Manage_model->get_all_ceremonies();
        $data['styless'] = $this->Manage_model->get_all_styles();
        $data['themes'] = $this->Manage_model->get_all_themes();
        $data['orientation'] = $this->Manage_model->get_all_orientation();
        $data['units'] = $this->Manage_model->get_all_units();
        $data['printing'] = $this->Manage_model->get_all_printing_type();
        $data['tooltips'] = $this->Manage_model->get_all_tooltips();
        $data['premades'] = $this->Manage_model->get_all_premades();
        $data['categories'] = $this->Manage_model->get_all_categories();
        $data['subcategories'] = $this->Manage_model->get_all_subcategories();
        $data['shapes'] = $this->Manage_model->get_all_shapes();
        $data['lamination'] = $this->Manage_model->get_all_lamination();

        // Load view page (read-only)
        $this->template->load('adminpanel', 'view_product', $data);
    }


    // EDIT PRODUCT
    public function edit_product($id)
    {
        $data['title'] = 'Edit Product';
        $data['product'] = $this->Manage_model->get_product_by_id($id);

        // Load same dropdown data
        $data['religion'] = $this->Manage_model->get_all_religion();
        $data['range'] = $this->Manage_model->get_all_range();
        $data['types'] = $this->Manage_model->get_all_card_types();
        $data['customized'] = $this->Manage_model->get_all_customized_cards();
        $data['ceremonies'] = $this->Manage_model->get_all_ceremonies();
        $data['styless'] = $this->Manage_model->get_all_styles();
        $data['themes'] = $this->Manage_model->get_all_themes();
        $data['orientation'] = $this->Manage_model->get_all_orientation();
        $data['units'] = $this->Manage_model->get_all_units();
        $data['printing'] = $this->Manage_model->get_all_printing_type();
        $data['tooltips'] = $this->Manage_model->get_all_tooltips();
        $data['premades'] = $this->Manage_model->get_all_premades();
        $data['categories'] = $this->Manage_model->get_all_categories();
        $data['subcategories'] = $this->Manage_model->get_all_subcategories();
        $data['shapes'] = $this->Manage_model->get_all_shapes();
        $data['lamination'] = $this->Manage_model->get_all_lamination();

        $this->template->load('adminpanel', 'edit_product', $data);
    }

    // UPDATE PRODUCT
    public function update_product($id)
    {
        $data = $this->input->post();

        $data['type'] = isset($data['type']) ? implode(',', $data['type']) : '';
        $data['custom'] = isset($data['custom']) ? implode(',', $data['custom']) : '';
        $data['ceremony'] = isset($data['ceremony']) ? implode(',', $data['ceremony']) : '';
        $data['style'] = isset($data['style']) ? implode(',', $data['style']) : '';
        $data['theme'] = isset($data['theme']) ? implode(',', $data['theme']) : '';
        $data['religion'] = isset($data['religion']) ? implode(',', $data['religion']) : '';
        $data['range']     = isset($data['range']) ? implode(',', $data['range']) : '';

        // Image upload logic same as save_product
        $upload_fields = ['thumb', 'gallery1', 'gallery2', 'gallery3', 'gallery4', 'gallery5'];
        $config['upload_path'] = './uploads/products/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $this->load->library('upload', $config);

        foreach ($upload_fields as $field) {
            if (!empty($_FILES[$field]['name'])) {
                if ($this->upload->do_upload($field)) {
                    $uploadData = $this->upload->data();
                    $data[$field] = 'uploads/products/' . $uploadData['file_name'];
                }
            }
        }

        $this->Manage_model->update_product($id, $data);
        redirect('adminpanel/manage/view_products');
    }

    // DELETE PRODUCT
    public function delete_product($id)
    {
        $this->Manage_model->delete_product($id);
        redirect('adminpanel/manage/view_products');
    }

    public function get_subcategories()
    {
        $category_id = $this->input->post('category_id');

        $subcategories = $this->Manage_model->get_subcategories_by_category($category_id);

        echo '<option value="">Select Sub Category</option>';

        if (!empty($subcategories)) {
            foreach ($subcategories as $sub) {
                echo '<option value="' . $sub->id . '">' . $sub->sub_name . '</option>';
            }
        }
    }


    // ✅ Display all laminations
    public function lamination()
    {
        $data['title'] = 'Manage Lamination';
        $data['lamination'] = $this->Manage_model->get_all_lamination();
        $this->template->load('adminpanel', 'lamination', $data);
    }

    // ✅ Add new lamination
    public function add_lamination()
    {
        $name = $this->input->post('name', true);

        if (!empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->insert_lamination($data);
            $this->session->set_flashdata('success', 'Lamination added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Lamination name is required.');
        }

        redirect('adminpanel/manage/lamination');
    }

    // ✅ Edit lamination
    public function edit_lamination($id)
    {
        $data['lamination'] = $this->Manage_model->get_lamination_by_id($id);

        if (empty($data['lamination'])) {
            $this->session->set_flashdata('error', 'Lamination not found.');
            redirect('adminpanel/manage/lamination');
        }

        $data['title'] = 'Edit Lamination';
        $this->template->load('adminpanel', 'edit_lamination', $data);
    }

    // ✅ Update lamination
    public function update_lamination()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');

        if (!empty($id) && !empty($name)) {
            $data = ['name' => $name];
            $this->Manage_model->update_lamination($id, $data);
            $this->session->set_flashdata('success', 'Lamination updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Lamination name cannot be empty.');
        }

        redirect('adminpanel/manage/lamination');
    }

    // ✅ Delete lamination
    public function delete_lamination($id)
    {
        $this->Manage_model->delete_lamination($id);
        $this->session->set_flashdata('success', 'Lamination deleted successfully.');
        redirect('adminpanel/manage/lamination');
    }


    public function shapes()
    {
        $data['title'] = 'Manage Shapes';
        $data['shapes'] = $this->Manage_model->get_all_shapes();
        $this->template->load('adminpanel', 'shapes', $data);
    }


    public function add_shape()
    {
        $name = $this->input->post('name');
        $image_path = '';

        //==== IMAGE UPLOAD ====//
        if (!empty($_FILES['image']['name'])) {

            $config['upload_path'] = './assets/uploads/shapes/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['file_name'] = time() . '_' . preg_replace('/\s+/', '_', $_FILES['image']['name']);

            // Create folder if not exists
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {

                $uploadData = $this->upload->data();
                $image_path = 'assets/uploads/shapes/' . $uploadData['file_name'];  // Save relative path

            } else {
                echo $this->upload->display_errors();
                return; // Stop execution
            }
        }

        //==== INSERT DATABASE ====//
        $data = [
            'name'  => $name,
            'image' => $image_path,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->Manage_model->insert_shape($data);

        redirect('adminpanel/manage/shapes');
    }

    public function edit_shape($id)
    {
        $data['shape'] = $this->Manage_model->get_shape_by_id($id);

        if (empty($data['shape'])) {
            $this->session->set_flashdata('error', 'Shape not found.');
            redirect('adminpanel/manage/shapes');
        }

        $data['title'] = 'Edit Shape';
        $this->template->load('adminpanel', 'edit_shape', $data);
    }

    public function update_shape()
    {
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $old_image = $this->input->post('old_image');
        $image_path = $old_image;

        //=== UPLOAD NEW IMAGE IF PROVIDED ====//
        if (!empty($_FILES['image']['name'])) {

            $config['upload_path'] = './assets/uploads/shapes/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['file_name'] = time() . '_' . preg_replace('/\s+/', '_', $_FILES['image']['name']);

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {

                // Delete old image if exists
                if (!empty($old_image) && file_exists('./' . $old_image)) {
                    unlink('./' . $old_image);
                }

                $uploadData = $this->upload->data();
                $image_path = 'assets/uploads/shapes/' . $uploadData['file_name'];
            } else {
                echo $this->upload->display_errors();
                return;
            }
        }

        //==== UPDATE DATABASE ====//
        $data = [
            'name'  => $name,
            'image' => $image_path
        ];

        $this->Manage_model->update_shape($id, $data);

        redirect('adminpanel/manage/shapes');
    }

    public function delete_shape($id)
    {
        $shape = $this->Manage_model->get_shape_by_id($id);

        if ($shape && !empty($shape['image'])) {
            $path = '.assets/uploads/shapes/' . $shape['image'];
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $this->Manage_model->delete_shape($id);

        $this->session->set_flashdata('success', 'Shape deleted successfully.');
        redirect('adminpanel/manage/shapes');
    }
    public function pincode()
    {
        $data['title'] = 'Manage Pincode';
        $data['pincode'] = $this->Manage_model->get_all_pincode();
        $this->template->load('adminpanel', 'pincode', $data);
    }
    public function add_pincode()
    {
        $data = [
            'pincode' => $this->input->post('pincode'),
            'area'    => $this->input->post('area'),
            'city'    => $this->input->post('city'),
            'state'   => $this->input->post('state'),
            'created_on' => date('Y-m-d H:i:s')
        ];

        $this->Manage_model->insert_pincode($data);

        $this->session->set_flashdata('success', 'Pincode added successfully.');
        redirect('adminpanel/manage/pincode');
    }
    public function edit_pincode($id)
    {
        $data['pincode'] = $this->Manage_model->get_pincode_by_id($id);

        if (!$data['pincode']) {
            $this->session->set_flashdata('error', 'Pincode not found.');
            redirect('adminpanel/manage/pincode');
        }

        $data['title'] = 'Edit Pincode';
        $this->template->load('adminpanel', 'edit_pincode', $data);
    }
    public function update_pincode()
    {
        $id = $this->input->post('id');

        $data = [
            'pincode' => $this->input->post('pincode'),
            'area'    => $this->input->post('area'),
            'city'    => $this->input->post('city'),
            'state'   => $this->input->post('state')
        ];

        $this->Manage_model->update_pincode($id, $data);

        $this->session->set_flashdata('success', 'Pincode updated successfully.');
        redirect('adminpanel/manage/pincode');
    }
    public function delete_pincode($id)
    {
        $this->Manage_model->delete_pincode($id);
        $this->session->set_flashdata('success', 'Pincode deleted successfully.');
        redirect('adminpanel/manage/pincode');
    }

    public function deals_of_the_day()
    {
        // $data['deals'] = $this->Manage_model->get_all();
        $data['title'] = 'Manage Deals of the day';
        $data['deals'] = $this->Manage_model->get_all_deals();
        // $data['pincode'] = $this->Manage_model->get_all_pincode();
        $this->template->load('adminpanel', 'deals_of_the_day', $data);
        // $this->load->view('admin/deals/list', $data);
    }

    public function add_deals()
    {
        if ($_POST) {

            $image_path = "";

            // ==== IMAGE UPLOAD ==== //
            if (!empty($_FILES['image']['name'])) {

                $config['upload_path'] = './assets/uploads/deals/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
                $config['file_name'] = time() . '_' . preg_replace('/\s+/', '_', $_FILES['image']['name']);

                // Auto-create folder if not exists
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }

                $this->load->library('upload');
                $this->upload->initialize($config);

                if ($this->upload->do_upload('image')) {
                    $uploadData = $this->upload->data();

                    // Save folder + filename only (relative path)
                    $image_path = 'assets/uploads/deals/' . $uploadData['file_name'];
                } else {
                    echo "<pre>";
                    print_r($this->upload->display_errors());
                    echo "</pre>";
                    return;
                }
            }

            // Insert Data
            $formData = [
                'title'      => $this->input->post('title'),
                'brand'      => $this->input->post('brand'),
                'price'      => $this->input->post('price'),
                'old_price'  => $this->input->post('old_price'),
                'countdown'  => $this->input->post('countdown'),
                'image'      => $image_path
            ];

            $this->Manage_model->insert_deals($formData);
            redirect('adminpanel/manage/deals_of_the_day');
        }

        $this->load->view('adminpanel/manage/deals_of_the_day');
    }


    //   public function edit_deals($id)
    // {
    //     $data['title'] = 'Edit Deals of the day';
    //     $data['deal']  = $this->Manage_model->get_deals_by_id($id);

    //     // Run update only on POST
    //     if ($_POST) {

    //         $image_path = $data['deal']->image; // keep old image by default

    //         //==== IMAGE UPLOAD ====//
    //         if (!empty($_FILES['image']['name'])) {

    //             $config['upload_path'] = './assets/uploads/deals/';
    //             $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
    //             $config['file_name'] = time() . '_' . preg_replace('/\s+/', '_', $_FILES['image']['name']);

    //             // Create folder if not exists
    //             if (!is_dir($config['upload_path'])) {
    //                 mkdir($config['upload_path'], 0777, true);
    //             }

    //             $this->load->library('upload');
    //             $this->upload->initialize($config);

    //             if ($this->upload->do_upload('image')) {

    //                 // Delete old image if exists
    //                 if (!empty($data['deal']->image) && file_exists($data['deal']->image)) {
    //                     unlink($data['deal']->image);
    //                 }

    //                 $uploadData = $this->upload->data();
    //                 $image_path = 'assets/uploads/deals/' . $uploadData['file_name'];  

    //             } else {
    //                 echo $this->upload->display_errors();
    //                 return;
    //             }
    //         }

    //         //==== UPDATE FORM DATA ====//
    //         $formData = [
    //             'title'      => $this->input->post('title'),
    //             'brand'      => $this->input->post('brand'),
    //             'price'      => $this->input->post('price'),
    //             'old_price'  => $this->input->post('old_price'),
    //             'countdown'  => $this->input->post('countdown'),
    //             'image'      => $image_path  // store updated or old image
    //         ];


    //         $this->Manage_model->update_deals($id, $formData);
    //         redirect('deals');
    //     }

    //     // Load the view
    //     $this->template->load('adminpanel', 'edit_deals', $data);
    // }
    public function edit_deals($id)
    {
        $data['title'] = 'Edit Deals of the day';
        $data['deal']  = $this->Manage_model->get_deals_by_id($id);

        // Load only the page — NO UPDATE HERE
        $this->template->load('adminpanel', 'edit_deals', $data);
    }
    public function update_deals($id)
    {
        $deal = $this->Manage_model->get_deals_by_id($id);

        $image_path = $deal->image; // Keep old image by default

        // ==== IMAGE UPLOAD ==== //
        if (!empty($_FILES['image']['name'])) {

            $config['upload_path'] = './assets/uploads/deals/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['file_name'] = time() . '_' . preg_replace('/\s+/', '_', $_FILES['image']['name']);

            // Create folder if not exists
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {

                // Delete old image safely
                if (!empty($deal->image) && file_exists($deal->image)) {
                    unlink($deal->image);
                }

                $uploadData = $this->upload->data();
                $image_path = 'assets/uploads/deals/' . $uploadData['file_name'];
            } else {
                echo $this->upload->display_errors();
                return;
            }
        }

        // ==== FORM DATA ==== //
        $formData = [
            'title'      => $this->input->post('title'),
            'brand'      => $this->input->post('brand'),
            'price'      => $this->input->post('price'),
            'old_price'  => $this->input->post('old_price'),
            'countdown'  => $this->input->post('countdown'),
            'image'      => $image_path
        ];

        // Update in DB
        $this->Manage_model->update_deals($id, $formData);

        redirect('adminpanel/manage/deals_of_the_day');
    }




    public function delete_deals($id)
    {
        $this->Manage_model->delete_deals($id);
        redirect('adminpanel/manage/deals_of_the_day');
    }

    public function customer_list()
    {
        $data['title'] = 'Customer List';
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['customers'] = $this->Manage_model->get_all_customers();

        $this->template->load('adminpanel', 'customer_list', $data);
    }

    public function toggle_status($id, $status)
    {
        $this->Manage_model->update_customer($id, ['status' => $status]);

        $msg = $status == 1 ? "Product Activated" : "Product Inactivated";

        $this->session->set_flashdata('success', $msg);
        redirect('adminpanel/manage/customer_list');
    }

    public function insert_venue($data)
{
    return $this->db->insert('sm_venue_bookings', $data);
}

    //---venueas--////
public function save_venue()
{
    $data = [
        'vendor_id'        => 1, 
        'venue_name'       => $this->input->post('venue_name'), // Matches line 33 in your view!
        'venue_type'       => $this->input->post('venue_type'),
        'base_price'       => $this->input->post('base_price'),
        'discounted_price' => $this->input->post('discounted_price'),
        'capacity'         => $this->input->post('capacity'),
        'address'          => $this->input->post('address'),
        'status'           => 'active'
    ];

    // Image Upload Logic...
    if (!empty($_FILES['venue_image']['name'])) {
        $config['upload_path']   = './assets/images/venues/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        
        // Use initialize instead of load if the library is already loaded
        $this->load->library('upload'); 
        $this->upload->initialize($config);

        if ($this->upload->do_upload('venue_image')) {
            $uploadData = $this->upload->data();
            $data['image'] = $uploadData['file_name'];
        }
    }

    $this->Manage_model->insert_venue($data);
    $this->session->set_flashdata('success', 'Venue Added Successfully!');
    redirect('adminpanel/manage/venue_bookings'); // Redirect to your list view
}



    // Function to show the list of venues
    public function view_venues()
    {
        $data['title'] = "View All Venues";
        $data['all_venues'] = $this->Manage_model->get_all_venues();

        // Using 'adminpanel' as the template based on your file structure
        $this->template->load('adminpanel', 'view_venues', $data);
    }

    // Function to show the add form
    public function add_venue()
    {
        $data['title'] = "Add New Venue";
        $this->template->load('adminpanel', 'add_venue', $data);
    }


    public function booked_demos()
    {
        $data['title'] = "Booked Demos";

        // Model data fetch  (sm_demo_cart table se)
        $data['booked_list'] = $this->Manage_model->get_booked_demos();

        // Path check: 'admin/includes/header'
        // $this->load->view('adminpanel/includes/header', $data);
        // $this->load->view('adminpanel/includes/sidebar');
        $this->template->load('adminpanel', 'booked_demos_view', $data);
        // Direct 'admin' folder  file load 
        // $this->load->view('adminpanel/booked_demos_view', $data);

        // $this->load->view('adminpanel/includes/footer');
    }








    public function bookings()
    {
        $data['title'] = "Venue Bookings - Kaunterss Admin";

        // Fetch all venues for the tabs
        $data['venues'] = $this->db->get('tbl_venues')->result_array();

        // Fetch bookings for the FullCalendar display
        $query = $this->db->get('tbl_venue_bookings');
        $events = [];

        if ($query) {
            foreach ($query->result_array() as $row) {
                $events[] = array(
                    'id'    => $row['id'],
                    'title' => $row['title'],
                    'start' => $row['start_date'],
                    'color' => '#dd4b39' // Matching your red icons
                );
            }
        }

        $data['events'] = json_encode($events);

        //$this->load->view('admin/includes/header', $data);
        $this->template->load('adminpanel/bookings', 'calendar_view', $data);
        //  $this->load->view('admin/includes/footer');
    }



    // public function save_venue_booking()
    // {
    // $lawn_id = $this->input->post('lawn_id');
    // $date = $this->input->post('booking_date');
    // $start = $this->input->post('start_time');
    // $end = $this->input->post('end_time');

    // 1. Overlap Validation Query
    //// $this->db->where('lawn_id', $lawn_id);
    // $this->db->where('booking_date', $date);
    // $this->db->where('booking_status !=', 'Cancelled'); // Ignore cancelled slots

    ////  $this->db->group_start();
    // $this->db->where("('$start' >= start_time AND '$start' < end_time)");
    //// $this->db->or_where("('$end' > start_time AND '$end' <= end_time)");
    // $this->db->or_where("(start_time >= '$start' AND start_time < '$end')");
    // $this->db->group_end();

    // $query = $this->db->get('sm_venue_bookings');

    // if ($query->num_rows() > 0) {
    // 2. Conflict Found
    // echo json_encode([
    //      'status' => false,
    //'message' => 'This time slot is already booked for this lawn. Please choose another time.'
    //  ]);
    //  return;
    //}

    // 3. No Conflict: Proceed to Insert
    //$data = [
    //    'lawn_id' => $lawn_id,
    //'booking_date' => $date,
    //     'start_time' => $start,
    //     'end_time' => $end,
    //    'customer_name' => $this->input->post('customer_name'),
    //       'booking_status' => 'Confirmed', // Default status
    //     'created_at' => date('Y-m-d H:i:s')
    //  ];

    //  if ($this->db->insert('sm_venue_bookings', $data)) {
    //   echo json_encode(['status' => true, 'message' => 'Booking confirmed successfully!']);
    //}
    // }//

    public function venue_calendar()
    {
        $data['title'] = "Venue Calendar | Kaunters";

        // Fetch all bookings
        $query = $this->db->select('customer_name, booking_date, start_time, end_time, booking_status, lawn_name')
            ->from('sm_venue_bookings')
            ->get()
            ->result_array();

        $event_data = array();
        foreach ($query as $row) {
            $event_data[] = array(
                'title' => $row['customer_name'] . " (" . $row['lawn_name'] . ")",
                'start' => $row['booking_date'] . 'T' . $row['start_time'],
                'end'   => $row['booking_date'] . 'T' . $row['end_time'],

                // standard keys
                'backgroundColor' => ($row['booking_status'] == 'Confirmed') ? '#28a745' : '#ffc107',
                'borderColor'     => ($row['booking_status'] == 'Confirmed') ? '#28a745' : '#ffc107',

                // Fallback for some versions of FullCalendar
                'color'           => ($row['booking_status'] == 'Confirmed') ? '#28a745' : '#ffc107',
                'textColor'       => '#ffffff'
            );
        }

        // Convert to JSON for the FullCalendar 'events' parameter
        $data['events'] = json_encode($event_data);

        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/venue_calendar', $data);
        $this->load->view('admin/includes/footer');
    }

public function save_venue_booking() {
    $data = [
    'venue_id'       => $this->input->post('venue_id') ?? 1,
    'venue_name'     => $this->input->post('lawn_name'),
    'booking_date'   => $this->input->post('booking_date'),
    'start_time'     => $this->input->post('start_time'),
    'end_time'       => $this->input->post('end_time'),
    'customer_name'  => $this->input->post('customer_name'),
    
    // Check if the JS is sending 'mobile' or 'customer_mobile'
    'mobile'         => $this->input->post('mobile') ?? $this->input->post('customer_mobile') ?? '0000000000',
    
    'event_type'     => $this->input->post('event_type'),
    'booking_status' => $this->input->post('booking_status') ?? 'pending',
    'price'          => $this->input->post('price') ?? 0
];

    $insert = $this->db->insert('sm_venue_bookings', $data);

    if ($insert) {
        echo json_encode(['status' => true, 'msg' => 'Booking saved successfully!']);
    } else {
        $db_error = $this->db->error();
        echo json_encode(['status' => false, 'msg' => 'Database Error: ' . $db_error['message']]);
    }
}

// public function save_venue_booking() {
//     $data = $this->input->post();
//     // This will force a 200 OK and show you exactly what PHP received
//     echo json_encode(['status' => false, 'msg' => 'Debug Mode', 'received' => $data]);
//     exit; 
// }


    public function orders()
    {
        $data['title'] = "Orders List";   // ADD THIS

        $data['orders'] = $this->db->get('orders')->result_array();

        $this->template->load('adminpanel/manage', 'orders', $data);
    }

    public function delete_order($id)
    {
        // delete order from database
        $this->db->where('id', $id);
        $this->db->delete('sm_orders');

        // success message
        $this->session->set_flashdata('success', 'Order deleted successfully');

        // redirect back to orders list
        redirect('adminpanel/manage/orders');
    }
    public function calendar()
    {

        $data['venues'] = $this->Manage_model->get_venues();

        // $this->load->view('adminpanel/header');
        // $this->template->load('adminpanel', 'booked_demos_view', $data);
        $this->template->view('adminpanel/manage/calendar', $data);
        // $this->load->view('adminpanel/footer');
    }

    public function get_bookings()
    {

        $venue_id = $this->input->post('venue_id');
        $lawn = $this->input->post('lawn');

        $data = $this->Manage_model->get_bookings($venue_id, $lawn);

        echo json_encode($data);
    }






    public function save_booking()
    {

        $venue_id = $this->input->post('venue_id');
        $lawn = $this->input->post('lawn');
        $date = $this->input->post('date');

        $check = $this->Manage_model->check_booking($venue_id, $lawn, $date);

        if ($check) {
            echo json_encode(['status' => false, 'msg' => 'Already booked']);
            return;
        }

        $event = $this->input->post('event');

        $color = "#3498db";

        if ($event == "Wedding") $color = "#e74c3c";
        if ($event == "Party") $color = "#f39c12";
        if ($event == "Meeting") $color = "#2ecc71";

        $data = [

            'venue_id' => $venue_id,
            'lawn_name' => $lawn,
            'booking_date' => $date,
            'customer_name' => $this->input->post('customer'),
            'mobile' => $this->input->post('mobile'),
            'event_type' => $event,
            'color' => $color

        ];

        $this->Manage_model->save_booking($data);

        echo json_encode(['status' => true]);
    }



    public function confirm_booking($id)
    {

        $this->db->where('id', $id);

        $this->db->update('sm_venue_bookings', [

            'booking_status' => "Confirmed"

        ]);

        redirect('adminpanel/manage/venue_bookings');
    }







    public function venue_bookings()
    {
        $data['title'] = 'Venue Booking';
        // Instead of calling the model method, we query directly here
$data['bookings'] = $this->db->get('sm_venue_bookings')->result_array();
        $this->template->load('adminpanel/manage', 'venue_bookings', $data);
    }


    public function get_booking()
    {

        $id = $this->input->post('id');

        $this->db->where('id', $id);

        $data = $this->db->get('sm_venue_bookings')->row_array();

        echo "

<p><b>Customer:</b> " . $data['customer_name'] . "</p>
<p><b>Mobile:</b> " . $data['mobile'] . "</p>
<p><b>Date:</b> " . $data['booking_date'] . "</p>
<p><b>Event:</b> " . $data['event_type'] . "</p>
<p><b>Lawn:</b> " . $data['lawn_name'] . "</p>
<p><b>Price:</b> ₹" . $data['price'] . "</p>

";
    }

    public function approve_vendor($id)
    {

        $this->db->where('id', $id);
        $this->db->update('sm_vendors', ['status' => 1]);

        redirect('adminpanel/manage/vendors');
    }





    // public function venue_bookings() {
    //     $data['title'] = "Venue Bookings | Kaunters";
    //     $data['bookings'] = $this->db->get('sm_venue_bookings')->result_array();

    //     $this->load->view('admin/includes/header', $data);
    //     $this->load->view('admin/venue_bookings', $data);
    //     $this->load->view('admin/includes/footer');
    // }

    // public function delete_booking() {
    //     $id = $this->input->post('id');
    //     $this->db->where('id', $id);
    //     $this->db->delete('sm_venue_bookings');
    // }

    // public function view_order($id)
    // {
    //  $data['title'] = "View Order";   // ADD THIS LINE

    //  $data['order'] = $this->db
    //   ->get_where('orders', ['id' => $id])
    //    ->row_array();

    //  $query = $this->db
    //   ->select('order_items.*, products.product_name, products.image')
    //   ->from('order_items')
    //    ->join('products', 'products.id = order_items.product_id', 'left')
    //   ->where('order_items.order_id', $id)
    //   ->get();

    // if ($query) {
    //  $data['products'] = $query->result_array();
    // } else {
    //    $data['products'] = [];
    // }

    //$this->template->load('adminpanel/manage', 'view_order', $data);

    //




    public function view_order($id)
    {

        $data['title'] = "View Order";   // ADD THIS

        $order = $this->db->where('id', $id)
            ->get('sm_orders')
            ->row();

        $data['order'] = $order;

        $this->db->where('order_id', $order->order_id);
        $data['items'] = $this->db->get('sm_order_items')->result();

        $this->template->load('adminpanel/manage', 'view_order', $data);
    }


    public function export_enquiries()
    {

        header("Content-Type: application/xls");
        header("Content-Disposition: attachment; filename=enquiries_report.xls");

        $this->db->select('*');
        $data = $this->db->get('sm_enquiries')->result();

        echo "User\tVendor\tProduct\tMessage\n";

        foreach ($data as $row) {
            echo $row->user_id . "\t" . $row->vendor_id . "\t" . $row->product_id . "\t" . $row->message . "\n";
        }
    }

    public function enquiries()
    {
        $data['title'] = "Vendor Enquiries";

        $this->db->select('e.*, v.business_name, v.owner_name');
        $this->db->from('sm_enquiry e');
        $this->db->join('sm_vendors v', 'v.id = e.vendor_id', 'left');
        $this->db->order_by('e.id', 'DESC');

        $query = $this->db->get();

        $data['enquiries'] = $query ? $query->result() : [];

        $this->template->load('adminpanel/manage', 'enquiries', $data);
    }

    //  public function vendor_enquiry()
    // {

    // $data['title'] = "Vendor Enquiry Report";

    // $this->db->select('*');
    // $this->db->from('sm_vendor_enquiry');
    //  $this->db->order_by('id', 'DESC');

    //  $data['enquiries'] = $this->db->get()->result();

    //   $this->template->load('adminpanel/manage', 'vendor_enquiry', $data);
    //  }





    //  public function vendors()
    // {
    // $data['title'] = "View Vendor";

    // Fetch vendors from database
    // $data['vendors'] = $this->db->get('vendors')->result_array();
    // echo PRE;
    // print_r($data['vendors']);
    // die;
    // Load view inside template
    // $this->template->load('adminpanel/manage', 'manage_vendors', $data);
    // }


    public function vendor_enquiry()
    {
        $data['title'] = "Vendor Enquiry Report";

        $this->db->select('ve.*, v.owner_name as vendor_name');
        $this->db->from('sm_vendor_enquiry ve');
        $this->db->join('sm_vendors v', 'v.id = ve.vendor_id', 'left');
        $this->db->order_by('ve.id', 'DESC');

        $data['enquiries'] = $this->db->get()->result();

        $this->template->load('adminpanel/manage', 'vendor_enquiry', $data);
    }

    public function view_vendor_enquiry($id)
    {
        $data['title'] = "Vendor Enquiry Details";

        $this->db->select('ve.*, v.owner_name as vendor_name');
        $this->db->from('sm_vendor_enquiry ve');
        $this->db->join('sm_vendors v', 'v.id = ve.vendor_id', 'left');
        $this->db->where('ve.id', $id);

        $data['enquiry'] = $this->db->get()->row();

        $this->template->load('adminpanel/manage', 'view_vendor_enquiry', $data);
    }

    public function reply_vendor_enquiry()
    {
        $id = $this->input->post('id');

        $data = [
            'admin_reply' => $this->input->post('admin_reply'),
            'status' => 1,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->db->where('id', $id);
        $this->db->update('sm_vendor_enquiry', $data);

        redirect('adminpanel/manage/vendor_enquiry');
    }
    public function delete_vendor_enquiry($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('sm_vendor_enquiry');

        redirect('adminpanel/manage/vendor_enquiry');
    }


    public function add_vendor_category()
    {
        $category_name = $this->input->post('category_name');

        $image = '';

        if (!empty($_FILES['image']['name'])) {

            $config['upload_path'] = './uploads/vendor_categories/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('image')) {

                $uploadData = $this->upload->data();
                $image = $uploadData['file_name'];
            }
        }

        $data = [
            'category_name' => $category_name,
            'image' => $image,
            'created_at' => date('Y-m-d H:i:s'),
            'status' => 1
        ];

        $this->db->insert('sm_vendor_categories', $data);

        redirect('adminpanel/manage/vendor_categories');
    }
    public function delete_vendor_category($id)
    {

        $this->db->where('id', $id);
        $this->db->delete('sm_vendor_categories');

        redirect('adminpanel/manage/vendor_categories');
    }





    public function vendor_categories()
    {
        $data['title'] = "Vendor Categories";

        $data['categories'] = $this->db
            ->where('status', 1)
            ->get('sm_vendor_categories')
            ->result();

        $this->template->load('adminpanel/manage', 'vendor_categories', $data);
    }





public function vendors()
{
    $data['title'] = "Vendors";

    // 1. Fetch Vendors with Category Names
    $this->db->select('sm_vendors.*, sm_vendor_categories.category_name as category');
    $this->db->from('sm_vendors');
    
    /**
     * The JOIN: 
     * We link the vendors table to the categories table.
     * 'category_id' in vendors table matches 'id' in categories table.
     */
    $this->db->join('sm_vendor_categories', 'sm_vendor_categories.id = sm_vendors.category_id', 'left');

    $query = $this->db->get();

    // Line 2306 error fix: Check if query was successful
    if ($query) {
        $data['vendors'] = $query->result(); 
    } else {
        $data['vendors'] = [];
    }

    // 2. Fetch all Active Categories for the 'Add Vendor' Dropdown
    $data['categories'] = $this->db
        ->where('status', 1)
        ->order_by('category_name', 'ASC')
        ->get('sm_vendor_categories')
        ->result();

    // 3. Load the template and view
    $this->template->load('adminpanel/manage', 'vendors', $data);
}
    public function add_vendor()
    {

        $name = $this->input->post('name');
        $category = $this->input->post('category');
        $mobile = $this->input->post('mobile');
        $email = $this->input->post('email');
        $address = $this->input->post('address');

        $image = "";

        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './uploads/vendors/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('image')) {
                $upload = $this->upload->data();
                $image = $upload['file_name'];
            }
        }

        $data = [

            'category_id' => $category,
            'name' => $name,
            'mobile' => $mobile,
            'email' => $email,
            'address' => $address,
            'image' => $image,
            'status' => 1

        ];

        $this->db->insert('sm_vendors', $data);

        redirect('adminpanel/manage/vendors');
    }

    public function delete_vendor($id)
    {

        $this->db->where('id', $id);
        $this->db->delete('sm_vendors');

        redirect('adminpanel/manage/vendors');
    }


public function get_calendar_bookings()
{
    if (ob_get_length()) ob_clean(); 
    header('Content-Type: application/json');

    $events = [];

    // 1. Fetch from sm_offline_bookings (Green)
    $offline = $this->db->get('sm_offline_bookings')->result_array();
    foreach ($offline as $row) {
        $events[] = [
            'id'    => 'off_' . $row['id'],
            'title' => "[OFF] " . $row['customer_name'],
            'start' => $row['booking_date'],
            'color' => '#28a745', // Green
            'extendedProps' => [
                'type'   => 'Offline Booking',
                'mobile' => $row['mobile'] ?? 'N/A',
                'venue'  => $row['lawn_name'] ?? 'N/A',
                'time'   => ($row['start_time'] ?? '10:00') . " - " . ($row['end_time'] ?? '22:00')
            ]
        ];
    }

    // 2. Fetch from sm_venue_bookings (Blue) - Using columns from your screenshot
    $venue = $this->db->get('sm_venue_bookings')->result_array();
    foreach ($venue as $row) {
        $events[] = [
            'id'    => 'ven_' . $row['id'],
            'title' => "[VEN] " . ($row['customer_name'] ?? 'Booking'),
            'start' => $row['booking_date'], // Screenhot ke hisaab se sahi hai
            'color' => '#007bff', // Blue
            'extendedProps' => [
                'type'   => 'Venue/Online Booking',
                'mobile' => $row['mobile'] ?? 'N/A',
                'venue'  => $row['venue_name'] ?? 'N/A',
                'time'   => ($row['start_time'] ?? 'N/A') . " - " . ($row['end_time'] ?? 'N/A'),
                'status' => $row['booking_status'] ?? 'pending'
            ]
        ];
    }

    echo json_encode($events);
    exit;
}

    // ===============================
    // VENDOR CATEGORY LIST
    // ===============================
    public function vendorcategories()
    {
        $data['title'] = "Vendor Categories";

        $data['categories'] = $this->db
            ->get('sm_vendor_categories')
            ->result();

        $this->template->load('adminpanel/manage', 'vendorcategories', $data);
    }


    // ===============================
    // ADD CATEGORY
    // ===============================
    public function addvendor_category()
    {
        $category_name = $this->input->post('category_name');
        $image = '';

        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './uploads/vendor_categories/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('image')) {
                $uploadData = $this->upload->data();
                $image = $uploadData['file_name'];
            }
        }

        $data = [
            'category_name' => $category_name,
            'image' => $image,
            'status' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('sm_vendor_categories', $data);

        redirect('adminpanel/manage/vendor_categories');
    }


    // ===============================
    // EDIT CATEGORY
    // ===============================
    public function editcategory($id)
    {
        $data['title'] = "Edit Vendor Category";

        $data['category'] = $this->db
            ->where('id', $id)
            ->get('sm_vendor_categories')
            ->row();

        $this->template->load('adminpanel/manage', 'edit_category', $data);
    }



    // ===============================
    // UPDATE CATEGORY
    // ===============================
    public function updatecategory()
    {
        $id = $this->input->post('id');

        $data = [
            'category_name' => $this->input->post('category_name')
        ];

        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './uploads/vendor_categories/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('image')) {
                $uploadData = $this->upload->data();
                $data['image'] = $uploadData['file_name'];
            }
        }

        $this->db->where('id', $id);
        $this->db->update('sm_vendor_categories', $data);

        redirect('adminpanel/manage/vendor_categories');
    }


    // ===============================
    // DELETE CATEGORY
    // ===============================
    public function deletecategory($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('sm_vendor_categories');

        redirect('adminpanel/manage/vendor_categories');
    }

    public function delete_booking($id)
    {

        $this->db->where('id', $id);
        $this->db->delete('venue_bookings');

        redirect('adminpanel/manage/venue_bookings');
    }






    public function view_booking($id)
    {
        $this->db->select('*');
        $data['title'] = "Booking Details";
        $this->db->from('venue_bookings');
        $this->db->where('id', $id);
        $data['booking'] = $this->db->get()->row();
        $this->template->load('adminpanel/manage', 'view_booking', $data);
    }


    public function save_quick_booking()
    {

        $data = array(

            'venue_id'       => 1,
            'user_id'        => 1,
            'lawn_name'      => $this->input->post('lawn'),
            'booking_date'   => $this->input->post('date'),
            'customer_name'  => $this->input->post('customer_name'),
            'mobile'         => $this->input->post('mobile'),
            'event_type'     => $this->input->post('event_type'),
            'booking_status' => $this->input->post('status'),
            'price'          => $this->input->post('price')
        );

        $this->db->insert('sm_venue_bookings', $data);

        redirect('adminpanel/manage/venue_bookings');
    }

    public function manage_venue_bookings()
    {

        $data['bookings'] = $this->db
            ->order_by('id', 'DESC')
            ->get('sm_venue_bookings')
            ->result_array();

        $data['page'] = 'admin/manage_venue_bookings';

        $this->template->load('adminpanel/manage', '', $data);
    }

public function getVenueBookings() 
    {
        return $this->db->get('sm_venue_bookings')->result_array();
    }

    

public function save_offline_booking()
{
    // Output buffer clear karein taaki JSON clean rahe
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $data = [
        'customer_name' => $this->input->post('customer_name'),
        'mobile'        => $this->input->post('mobile'), // AB YE SAHI KAAM KAREGA
        'booking_date'  => $this->input->post('booking_date'),
        'lawn_name'     => $this->input->post('lawn_name'),
        'start_time'    => $this->input->post('start_time'),
        'end_time'      => $this->input->post('end_time'),
        'status'        => $this->input->post('status') ?? 'Confirmed'
    ];

    $insert = $this->db->insert('sm_offline_bookings', $data);

    if ($insert) {
        echo json_encode(['status' => true, 'message' => 'Booking Saved Successfully!']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Database Error occurred.']);
    }
    exit;
}

// Status Update karne ke liye function
public function update_enquiry_status($id, $status)
{
    $this->db->where('id', $id);
    $update = $this->db->update('sm_vendor_enquiry', ['status' => $status]);

    if ($update) {
        // Wapas usi page par bhej dega jahan se click kiya tha
        redirect($_SERVER['HTTP_REFERER']);
    } else {
        echo "Error updating status";
    }
}


}
