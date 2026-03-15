<main class="main">
    <div class="container mb-80 mt-50">
        <div class="row">
            <div class="col-lg-7">
                <div class="billing-details">
                    <h3 class="mb-30">Shipping Details</h3>
                    <form action="<?= base_url('website/place_order') ?>" method="post">

                        <input type="text" name="full_name" required>
                        <input type="text" name="mobile" required>
                        <input type="email" name="email" required>
                        <input type="text" name="pincode" required>

                        <textarea name="address" required></textarea>

                        <button type="submit">PLACE ORDER</button>

                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="border p-40 cart-totals ml-30">
                    <h4 class="mb-10">Order Summary</h4>
                    <table class="table no-border">
                        <tbody>
                            <?php
                            $total = 0;
                            if (!empty($demo_items)):
                                foreach ($demo_items as $item):
                                    // Using array notation to match controller data
                                    $total += $item['price'];
                            ?>
                                    <tr>
                                        <td class="text-muted"><?php echo $item['product_name']; ?></td>
                                        <td class="text-end">₹<?php echo number_format($item['price'], 2); ?></td>
                                    </tr>
                            <?php
                                endforeach;
                            endif;
                            ?>
                            <tr>
                                <th>Total Payable</th>
                                <td class="text-end text-brand">
                                    <h4>₹<?php echo number_format($total, 2); ?></h4>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>