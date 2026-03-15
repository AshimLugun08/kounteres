<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <title>Delete Data</title>
</head>

<body style="background: aliceblue;">
    <section class="content my-5">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-header bg-primary">
                            <h5 class="text-light">Request to Delete Data</h5>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('website/deleteform') ?>" method="POST">
                                <div class="row">
                                    <div class="col-md-6 my-2">
                                        <label>Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" required placeholder=" Enter Here">
                                    </div>

                                    <div class="col-md-6 my-2">
                                        <label>Email Id <span class="text-danger">*</span></label>
                                        <input type="text" name="email_id" class="form-control" required placeholder=" Enter Here">
                                    </div>

                                    <div class="col-md-6 my-2">
                                        <label>Mobile <span class="text-danger">*</span></label>
                                        <input type="text" name="mobile" class="form-control" required placeholder=" Enter Here">
                                    </div>

                                    <div class="col-md-6 my-2">
                                        <label>Password <span class="text-danger">*</span></label>
                                        <input type="text" name="password" class="form-control" required placeholder=" Enter Here">
                                    </div>

                                    <div class="col-md-12 my-2">
                                        <center><input type="submit" onclick="showAlert()" class="btn btn-sm btn-success"></center>
                                    </div>

                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <script>
    function showAlert() {
        alert("Data sent successfully");
    }
</script>
</body>

</html>