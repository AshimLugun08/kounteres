<div class="bg-light py-5 mb-5 shadow-sm">
    <div class="container text-center">
        <h1 class="display-4 font-weight-bold text-dark">Premium Venue Services</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?= base_url(); ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Venues</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container">
    <div class="row">
        <?php if (!empty($venues)): foreach ($venues as $v): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-lg" style="border-radius: 15px; overflow: hidden; transition: transform 0.3s ease-in-out;">

                        <div style="position: absolute; top: 15px; left: 15px; z-index: 10;">
                            <span class="badge badge-primary px-3 py-2" style="border-radius: 50px; font-size: 0.8rem;">
                                <?= $v['venue_type']; ?>
                            </span>
                        </div>

                        <img src="https://via.placeholder.com/600x400?text=<?= urlencode($v['venue_name']); ?>" class="card-img-top" alt="<?= $v['venue_name']; ?>">

                        <div class="card-body p-4">
                            <h4 class="card-title font-weight-bold mb-2 text-dark"><?= $v['venue_name']; ?></h4>
                            <p class="text-muted small"><i class="fa fa-map-marker-alt text-danger mr-1"></i> <?= $v['address']; ?></p>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-secondary small">
                                    <i class="fa fa-users mr-1"></i> <?= $v['capacity']; ?> Guests
                                </div>
                                <div class="text-success font-weight-bold h5 mb-0">
                                    ₹<?= number_format($v['discounted_price']); ?>
                                    <small class="text-muted" style="text-decoration: line-through; font-size: 0.8rem;">₹<?= number_format($v['base_price']); ?></small>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-0 pb-4 px-4">
                            <a href="<?= base_url('website/venue_details/' . $v['id']); ?>" class="btn btn-block py-2 font-weight-bold" style="background-color: #ff5e00; color: white; border-radius: 8px; box-shadow: 0 4px 10px rgba(255, 94, 0, 0.3);">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach;
        else: ?>
            <div class="col-12 text-center py-5">
                <h3 class="text-muted">No Venues Available Currently!</h3>
                <p>Please check back later or contact us for offline booking.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-10px);
    }
</style>