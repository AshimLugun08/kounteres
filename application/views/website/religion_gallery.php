<main class="main">
    <div class="container mt-50 mb-50">
        <div class="section-title style-2">
            <h3><?= ucfirst($selected_religion); ?> Wedding Cards Collection</h3>
        </div>
        <div class="row product-grid-4">
            <?php if(!empty($products)): foreach($products as $p): ?>
                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                    <div class="product-cart-wrap mb-30">
                        <div class="product-img-action-wrap">
                            <div class="product-img">
                                <a href="<?= base_url('website/shopproductright/'.$p['id']); ?>">
                                    <img src="<?= base_url($p['image']); ?>" alt="Card">
                                </a>
                            </div>
                        </div>
                        <div class="product-content-wrap">
                            <h2><a href="#"><?= $p['product_name']; ?></a></h2>
                            <div class="product-price">
                                <span>₹<?= $p['price']; ?></span>
                            </div>
                            <div class="add-cart mt-10">
                                <a class="add" href="<?= base_url('website/addtocart/'.$p['id']); ?>">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <div class="col-12 text-center">
                    <p>No designs found for this category yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>