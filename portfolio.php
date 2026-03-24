<?php require 'parts/header.php'; ?>
<?php include_once 'functions.php'; ?>

<main>
    <section class="banner">
        <div class="container text-white">
            <h1>Portfólio</h1>
        </div>
    </section>

    <section class="container">
        <div class="portfolio-container">
            <?php generatePortfolio('img/portfolio'); ?>
        </div>
    </section>
</main>

<?php include 'parts/footer.php'; ?>