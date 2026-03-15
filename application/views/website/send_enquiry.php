<style>
    body {
        background: #f5f5f5;
    }

    .vendor-card {
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .vendor-img {
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
    }

    .btn-enquiry {
        background: #ff6a00;
        color: white;
        border: none;
    }

    .btn-enquiry:hover {
        background: #e85d00;
    }
</style>

<div class="container mt-5">

    <h3>Send Enquiry</h3>

    <form method="post" action="<?= base_url('website/save_enquiry') ?>">

        <input type="hidden" name="vendor_id" value="<?= $vendor_id ?>">

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Contact</label>
            <input type="text" name="contact" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Message</label>
            <textarea name="message" class="form-control" required></textarea>
        </div>

        <button class="btn btn-primary">Send Enquiry</button>

    </form>

</div>