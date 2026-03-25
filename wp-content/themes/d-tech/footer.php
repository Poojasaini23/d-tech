<!-- footer -->
<?php wp_footer(); ?>

<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-5 footer-left-section footer-section">
                <div class="copyright-content">
                    <?php the_field("copyright_content", "options"); ?>
                </div>
                <a class="footer-navbar-brand" href="<?php echo get_home_url(); ?>">
                    <img src="<?php the_field("footer_logo", "options"); ?>" alt="" />
                </a>
            </div>
            <div class="col-md footer-center-section footer-section">
                <div class="footer-center-content">
                    <?php the_field("footer_content", "options"); ?>
                </div>
                <div class="footer-center-mail">
                    <span><?php the_field("footer_mail_text", "options"); ?></span>
                    <a href="mailto:<?php the_field("footer_mail", "options"); ?>">
                        <?php the_field("footer_mail", "options"); ?>
                    </a>
                </div>
            </div>

            <div class="col-md footer-right-section footer-section">
                <div class="footer-office-number footer-right-number">
                    <h2><?php the_field("footer_office_text", "options"); ?></h2>
                    <a href="tel:<?php the_field("footer_office_number", "options"); ?>">
                        <?php the_field("footer_office_number", "options"); ?>
                    </a>
                </div>
                <div class="footer-residential-number footer-right-number">
                    <h2><?php the_field("footer_residential_text", "options"); ?></h2>
                    <a href="tel:<?php the_field("footer_residential_number", "options"); ?>">
                        <?php the_field("footer_residential_number", "options"); ?>
                    </a>
                </div>
            </div>

        </div>
    </div>
</footer>
</body>

</html>