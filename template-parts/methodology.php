<?php 
/** 
* Template Name: Methodology Template
*
* @package base_theme
**/ 
get_header();
// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>

<main class ="methodology pt-5 pb-5">
  <!-- fact seeker meter -->
  <section class ="fact-seeker-meter">
    <div class="container">
        <div class="fact-seeker-content">
            <div class="fact-seeker-meter-details d-flex align-items-center justify-content-center flex-column">
                <div class="fact-seeker-meter-title pt-4">
                   <h1 class="text-uppercase fw-bold mb-0"><?php the_field('fact-seeker-page-title'); ?></h1>
                </div>
                <div class="fact-seeker-meter-par">
                  <?php the_field('fact-seeker-meter-par'); ?>
                </div>    
            </div>
            <div class="fact-checked-meters pb-5 pt-3">
              <div class="row row-cols-2 row-cols-md-4 g-4 pt-4">
                <?php
                  if (have_rows('fact_meters')) :
                  while (have_rows('fact_meters')) : the_row();
                ?>
                <div class="col fact-impeession-set">
                  <div class="wrapper">
                    <div class="wrapper-img d-flex justify-content-center">
                      <img src="<?php the_sub_field('impression_image'); ?>" alt="image">
                    </div> 
                    <div class="card-body d-flex flex-column ">
                      <p class="card-title fw-bolder mb-0 text-center text-uppercase"><?php the_sub_field('impression_text'); ?></p>
                      <div class="fact-meter-img d-flex justify-content-center align-items-center">
                        <img src="<?php the_sub_field('fact_meter_image'); ?>" alt="image">
                      </div>
                      <p class="card-text text-center"><?php the_sub_field('fact_precentage'); ?></p> 
                    </div>    
                  </div>
                </div>
                <?php 
                 endwhile;
                  else :
                endif; ?>
              </div>
            </div>
        </div>
    </div>
  </section>
  
  <!-- our process -->
  <section class="our-process pt-5 pb-3">
    <div class="container">
        <div class="our-process-content border-bottom">
            <div class="title-our-process">
               <h1 class="text-uppercase fw-bold mb-0 text-center"><?php the_field('our-process-title'); ?></h1>
            </div>
            <div class="our-process-par ">
               <p class=" mb-0 text-center ps-4 pe-4 pt-2"><?php the_field('our-process-par'); ?></p> 
            </div>
            <div class="process-set ">
               <div class="row row-cols-2 row-cols-md-5 g- process-set-row">
               <?php
                  if (have_rows('process_steps')) :
                  while (have_rows('process_steps')) : the_row();
                ?>
                <div class="col process-collection d-flex justify-content-center">
                  <div class="wrapper">
                    <div class="wrapper-process-img d-flex justify-content-center">
                      <img src="<?php the_sub_field('process_image'); ?>" alt="image">
                    </div> 
                    <div class="card-body pb-5 ">
                      <p class="card-par fw-bolder mb-0 text-center"><?php the_sub_field('process_status'); ?></p>
                    </div>    
                  </div>
                </div>
                <?php 
                 endwhile;
                  else :
                endif; ?>
                </div>
            </div>
        </div>
    </div>
  </section>
  <!-- methodology -->
  <section class = "section-methodology">
    <div class="container">
      <div class="methodology-content border-bottom">
        <div class="methodology-title">
           <h2 class="text-uppercase fw-bold mb-0"><?php the_field('title-methodology'); ?></h2>
        </div>
        <div class="methodology-description pt-3 pb-3">
          <div class="methodlogy-par-two pt-2 pb-3">
           <p class="mb-0"><?php the_field('methodology-par-two'); ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- criteria -->
  <section class = "criteria pt-3 pb-3">
    <div class="container">
      <div class="criteria-content border-bottom">
        <div class="criteria-title">
          <h2 class="text-uppercase fw-bold mb-0"><?php the_field('criteria-title'); ?></h2>
        </div>
        <div class="Criteria-paragraph pt-3 pb-3">
          <?php the_field('criteria_text'); ?>
        </div>
      </div>
    </div>
  <section>
  <!-- verification process -->
  <section class = "verification-process pb-3 pt-3">
    <div class="container">
      <div class="verification-content pb-3 border-bottom">
        <div class="verification-title">
          <h2 class="text-uppercase fw-bold mb-0"><?php the_field('verification-title'); ?></h2>
        </div>
        <div class="verification-description-set pt-2 pb-3">
          <p class="mb-0"><?php the_field('verification_process_paragraph'); ?></p>
        </div>
      </div>
    </div>
  </section>

  <!-- preparing for the presentation -->
  <section class = "preparing-for-presentation pt-3 pb-3">
    <div class="container">
      <div class="preparing-content border-bottom pb-3">
        <div class="preparing-title">
          <h2 class="text-uppercase fw-bold mb-0"><?php the_field('presentation-title'); ?></h2>
        </div>
        <div class="presentation-description pt-2 pb-3">
          <p class="mb-0 pt-1 pb-1"><?php the_field('preparing_the_presentation'); ?></p>
        </div>
      </div>
    </div>
  </section>

  <!-- section-editing -->
  <section class = "section-editing pt-3 pb-3">
    <div class="container">
      <div class="editing-content border-bottom pb-3">
        <div class="editing-title">
           <h2 class="text-uppercase fw-bold mb-0"><?php the_field('editing-title'); ?></h2>
        </div>
        <div class="editing-decription pt-2 pb-3">
           <p class="mb-0  pt-1 pb-1"><?php the_field('editing_description'); ?></p>
        </div>
      </div>
    </div>
  </section>

  <!-- section publishing -->
  <section class = "section-publishing pt-3 pb-3">
    <div class="container">
      <div class="publishing-content pb-3 border-bottom">
        <div class="publishing-title">
          <h2 class="text-uppercase fw-bold mb-0"><?php the_field('publishing-title'); ?></h2>
        </div>
        <div class="publishing-description  pt-2 pb-3">
          <p class="mb-0  pt-1 pb-1"><?php the_field('publishing_paragraph'); ?></p>
        </div>
      </div>
    </div>
  </section>

  <!-- section correction -->
  <section class="section-correction pt-3 pb-3">
    <div class="container">
      <div class="correction-content border-bottom pb-3">
        <div class="title-correction">
           <h2 class="text-uppercase fw-bold mb-0"><?php the_field('correction-title'); ?></h2>
        </div>
        <div class="correction-description pt-2 pb-3">
           <p class="mb-0  pt-1 pb-1"><?php the_field('correction_paragraph'); ?></p>
        </div>
      </div>
    </div>
  </section>

  <!-- encourage views and suggestions -->
  <section class ="section-encourage pt-3 pb-3">
    <div class="container">
      <div class="encourage-content border-bottom pb-3">
        <div class="title-encourage">
           <h2 class="text-uppercase fw-bold mb-0"><?php the_field('encourage-title'); ?></h2>
        </div>
        <div class="encourage-description pt-2 pb-3 pe-3">
           <p class="mb-0  pt-1 pb-1"><?php the_field('encourage_paragraph'); ?></p>
        </div>
      </div>
    </div>
  </section>
</main>

<?php
get_footer();
