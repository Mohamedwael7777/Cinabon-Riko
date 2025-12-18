<?php include 'header.php'; ?>

<section class="page-header">
    <h1>Our Menu & Location</h1>
</section>

<section class="menu-container">
    <h2>Fresh from Our Kitchen</h2>
    <div class="menu-grid">
        <?php 
        $items = [
            ["name" => "Cinabon", "price" => "55LE", "desc" => "Dought ,sauce , Cinamon."],
            ["name" => "Profiterol", "price" => "70LE", "desc" => "Dought , sauce ,Caster."],
            ["name" => "Donuts", "price" => "40LE", "desc" => " Dought , sauce. "],
            ["name" => "Eclair", "price" => "25LE", "desc" => "Dought ,sauce ,Caster."]
        ];

        foreach($items as $item) {
            echo '<div class="menu-card">';
            echo '<h3>' . $item['name'] . '</h3>';
            echo '<p class="desc">' . $item['desc'] . '</p>';
            echo '<span class="price">' . $item['price'] . '</span>';
            echo '</div>';
        }
        ?>
    </div>
</section>

<section class="location-container">
    <h2>Find Us Here</h2>
    <p>Samannoud, Al-Shahatiyah, Mansour Street, in front of Grandpa Hamo's house</p>
    <div class="map-responsive">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d598.170840540014!2d31.243570985223894!3d30.96704457203118!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14f7a2eaad480117%3A0x283ca478d01a11ff!2z2LPZhdmG2YjYr9iMINmF2K_ZitmG2Kkg2LPZhdmG2YjYr9iMINiz2YXZhtmI2K_YjCDZhdit2KfZgdi42Kkg2KfZhNi62LHYqNmK2KkgNjc4MzUwNA!5e0!3m2!1sar!2seg!4v1766056301904!5m2!1sar!2seg" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>
        <script src="script.js"></script>

<?php include 'footer.php'; ?>