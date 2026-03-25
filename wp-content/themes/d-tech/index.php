<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div class="home-page-section">
    <div class="index-section-1">
        <div class="index-section-1-left-icon">
            <img src="<?php the_field("section_1_left_icon"); ?>" alt="">
        </div>
        <div class="container">
            <div class="row index-section-1-repeater">
                <?php if (have_rows('section_1_repeater')) : ?>
                <?php while (have_rows('section_1_repeater')) : the_row(); ?>
                <div class="col-md-6 index-section-1-description">
                    <div class="index-section-1-desc">
                        <img src="<?php the_sub_field("section_1_repeater_image");?>" alt="">
                        <div class="index-section-1-content">
                            <h3><?php the_sub_field("section_1_repeater_title"); ?></h3>
                            <?php the_sub_field("section_1_repeater_content"); ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="index-section-1-right-icon">
            <img src="<?php the_field("section_1_right_icon"); ?>" alt="">
        </div>
    </div>

    <div class="index-section-2" id="form-section">
        <div class="container">
            <div class="row">
                <div class="col-md-12 index-section-2-description">
                    <div class="index-section-2-desc">
                        <h2><?php the_field("section_2_title"); ?></h2>
                        <hr>
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="index-section-2-bg-image">
            <img src="<?php the_field("section_2_background_image"); ?>" alt="">
        </div>
    </div>

    <div class="index-section-3" style="background-image: url('<?php the_field("section_3_background_image"); ?>');">
        <div class="index-section-3-description">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 index-section-3-description">
                        <div class="index-section-3-desc">
                            <h2><?php the_field("section_3_title"); ?></h2>
                            <hr>
                            <?php the_field("section_3_content"); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>




<?php endwhile;
endif; ?>
<?php get_footer() ?>