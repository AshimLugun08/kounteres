<style type="text/css">
  body {
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                    url('<?php echo base_url('assets/images/login_back.PNG'); ?>');
        background-size: cover;
        background-position: center;
    }
.profile-card {
            /* max-width: 450px; */
            width: 30%;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: rgba(0, 0, 0, 0.25) 0px 54px 55px, rgba(0, 0, 0, 0.12) 0px -12px 30px, rgba(0, 0, 0, 0.12) 0px 4px 6px, rgba(0, 0, 0, 0.17) 0px 12px 13px, rgba(0, 0, 0, 0.09) 0px -3px 5px;
            margin: 50px auto;
        }

        @media (max-width: 1186px) {
          .profile-card{
            width: 50%;
          }
        }

        @media (max-width: 600px) {
          .profile-card{
            width: 80%;
          }
        }

        .profile-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-header h3 {
            font-size: 22px;
            font-weight: bold;
            color: #333;
        }
        .avatar-upload {
            position: relative;
            max-width: 120px;
            margin: 0 auto 20px;
        }
        .avatar-upload .avatar-edit {
            position: absolute;
            right: 5px;
            bottom: 5px;
            z-index: 1;
        }
        .avatar-upload .avatar-edit input {
            display: none;
        }
        .avatar-upload .avatar-edit label {
            width: 30px;
            height: 30px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 1px solid #ddd;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.2);
            transition: 0.3s;
        }
        .avatar-upload .avatar-edit label:hover {
            background: #f8f9fa;
        }
        .avatar-upload .avatar-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid #ddd;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .form-control {
            font-size: 15px;
            padding: 10px;
            border-radius: 5px;
        }
        .btn-custom {
            background: #fb641b;
            color: white;
            font-weight: bold;
            font-size: 16px;
            border-radius: 5px;
            transition: 0.3s;
            width: 100%;
        }
        .btn-custom:hover {
            background: #e64a19;
        }
        .privacy-text {
            font-size: 14px;
            text-align: center;
            margin-top: 10px;
        }
        .privacy-text a {
            color: #007bff;
            text-decoration: none;
        }
        .privacy-text a:hover {
            text-decoration: underline;
        }
</style>

<div style="display: flex; justify-content: center; align-items: center; height: 100vh;">
<div class="profile-card">
        <div class="profile-header">
            <h3>Profile Details</h3>
        </div>
        <form action="<?php echo base_url('website/profiledetails'); ?>" method="POST" enctype="multipart/form-data">
            <div class="avatar-upload">
                <div class="avatar-edit">
                    <input type="file" id="imageUpload" name="img_path" accept=".png, .jpg, .jpeg">
                    <label for="imageUpload"><img src="https://cdn-icons-png.flaticon.com/512/2957/2957293.png" width="18"></label>
                </div>
                <div class="avatar-preview" id="imagePreview" style="background-image: url('https://i.pravatar.cc/120?img=7');"></div>
            </div>

            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Enter Name" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email address" required>
            </div>

            <button type="submit" class="btn btn-custom">Next</button>
            <div class="privacy-text">
                <small><a href="#">Privacy Policy</a></small>
            </div>
        </form>
    </div>
</div>



    <script>
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#imagePreview').css('background-image', 'url(' + e.target.result + ')');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#imageUpload").change(function() {
            readURL(this);
        });
    </script>