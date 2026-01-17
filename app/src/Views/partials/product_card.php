<?php

/**@var \Models\ProductModel $product */
?>

<div class="container py-4">
    <ul class="list-unstyled row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
        <?php foreach ($vm->products as $product) { ?>
            <li class="col">
                <div class="card h-100" style="width: 18rem;">
                    <img src="<?php echo htmlspecialchars($product->image ?? 'https://picsum.photos/seed/placeholder/600/600', ENT_QUOTES, 'UTF-8'); ?>"
                        class="card-img-top"
                        alt="<?php echo htmlspecialchars($product->title ?? 'Product image', ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-2">
                            <?php echo htmlspecialchars($product->title, ENT_QUOTES, 'UTF-8'); ?>
                        </h5>
                        <p class="card-text text-muted mb-3">
                            <?php echo htmlspecialchars($product->description ?? '', ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                        <div class="mt-auto d-flex align-items-center justify-content-between">
                            <span class="fw-semibold">$<?php echo number_format((float)($product->price ?? 0), 2); ?></span>
                            <a href="/product/<?php echo urlencode($product->id); ?>" class="btn btn-primary btn-sm">View
                                details</a>
                        </div>
                    </div>
                </div>
            </li>
        <?php } ?>
    </ul>
</div>