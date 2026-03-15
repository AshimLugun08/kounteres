<div id="edit-profile" class="content-section" style="display: block; margin: 28px;">
            <h2 style="color: #942f50; border-bottom: 3px solid #942f50; padding-bottom: 10px; font-size: 20px;">Edit Profile</h2>
            <form id="edit-profile-form" action="<?= base_url('website/update_profile') ?>" method="post" enctype="multipart/form-data" style="margin-top: 20px;">
                
            <div style="margin-bottom: 20px;">
                <label for="name" style="display: block; font-weight: bold; color: #555;">Name:</label>
                <input type="text" id="name" name="name" value="<?= $this->session->userdata('userdetails')['name']; ?>" style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px;">
            </div>
            <div style="margin-bottom: 20px;">
                <label for="email" style="display: block; font-weight: bold; color: #555;">Email:</label>
                <input type="email" id="email" name="email" value="<?= $this->session->userdata('userdetails')['email']; ?>" style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px;">
            </div>
            <div style="margin-bottom: 20px;">
                <label for="mobile" style="display: block; font-weight: bold; color: #555;">Mobile:</label>
                <input type="text" id="mobile" name="mobile" value="<?= $this->session->userdata('userdetails')['username']; ?>" style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px;" readonly>
                <label for="mobile" style="font-size: 12px; color: #ff0000ba;">Mobile Number Not Allow to edit</label>
            </div>
            <button type="submit" style="padding: 12px 25px; background-color: rgb(223 57 72 / 69%); color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 15px; transition: background-color 0.3s;" onmouseover="this.style.backgroundColor='rgb(240 40 40 / 75%)'" onmouseout="this.style.backgroundColor='rgb(223 57 72 / 69%)'">Save Changes</button>
            </form>
            <div style="margin-top: 30px; padding: 15px; background-color: #f9f9f9; border: 1px solid #e0e0e0; border-radius: 8px;">
            <h3 style="font-size: 16px; font-weight: bold; color: #555;">Profile Update Tips:</h3>
            <ul style="list-style: disc; padding-left: 20px; font-size: 14px; color: #666;">
                <li>Ensure your name is spelled correctly to avoid any issues with order processing.</li>
                <li>Use a valid email address to receive important updates and notifications.</li>
                <li>Your mobile number is used for order confirmations and delivery updates, so keep it accurate.</li>
            </ul>
            </div>
        </div>