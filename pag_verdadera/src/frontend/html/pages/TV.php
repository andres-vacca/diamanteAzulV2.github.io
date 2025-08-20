<?php

$styles = ['../../css/styles.css', '../../css/TV.css'];

require '../../../backend/php/views/partials/header.php'

?>




<!DOCTYPE html>
<html lang="en">

    <section class="product-details">
        <div class="container">
            <h2>TVs</h2>
            <p>Bienvenido a la sección de TVs. Aquí encontrará una variedad de televisores de alta calidad para satisfacer sus necesidades.</p>
            <div class="tv-products-grid" style="display: flex; gap: 2rem; flex-wrap: wrap; justify-content: center; margin-top: 2rem;">
                <div class="tv-product-card" style="width: 220px; text-align: center;">
                    <div id="tv-image1"></div>
                    <h3>TV Modelo A</h3>
                    <p>Descripción breve del TV Modelo A.</p>
                    <p><strong>Precio:</strong> $500</p>
                </div>
                <div class="tv-product-card" style="width: 220px; text-align: center;">
                    <div id="tv-image2" style="background-image: url('https://images.unsplash.com/photo-1573496771234-123456789abc?auto=format&fit=crop&w=600&q=80');"></div>
                    <h3>TV Modelo B</h3>
                    <p>Descripción breve del TV Modelo B.</p>
                    <p><strong>Precio:</strong> $700</p>
                </div>
                <div class="tv-product-card" style="width: 220px; text-align: center;">
                    <div id="tv-image3" style="background-image: url('https://images.unsplash.com/photo-1567016549637-123456789def?auto=format&fit=crop&w=600&q=80');"></div>
                    <h3>TV Modelo C</h3>
                    <p>Descripción breve del TV Modelo C.</p>
                    <p><strong>Precio:</strong> $900</p>
                </div>
            </div>
        </div>
    </section>

    <?php

        require '../../../backend/php/views/partials/footer.php'

    ?>

</body>
</html>
