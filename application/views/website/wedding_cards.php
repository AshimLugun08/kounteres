<div class="container py-5">
    <div class="row">
        <?php foreach ($wedding_cards as $card): ?>
            <div class="col-md-4 mb-4">
                <div class="card product-card shadow-sm">
                    <img src="<?= base_url('assets/imgs/products/' . $card['image']); ?>" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title"><?= $card['product_name']; ?></h5>
                        <p class="text-muted small"><?= $card['description']; ?></p>
                        <h4 class="text-danger">₹ <?= $card['price']; ?></h4>
                        <button class="btn btn-primary add-to-cart" data-id="<?= $card['id']; ?>">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>