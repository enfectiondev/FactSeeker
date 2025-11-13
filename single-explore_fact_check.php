<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package base_theme
 */

get_header();
?>
<main class = "explore-fact-checking-single">
    <section class="single-explore">
        <div class="container">
           <div class="explore-single-page-title">
              <h1 class = "text-uppercase fw-semibold"><?php the_title(); ?></h1>
            </div>
            <?php
              $post_description = get_field('post_description');
              $post_image = get_field('post_image');
            ?>
            <div class="short-paragraph">
                <?php echo wpautop($post_description);?>
            </div>

        <div class="publish-details d-flex">
            <div class="publisher-name">
                <p class = "m-0">by Anonymous  |</p>
            </div>
            <div class="publish-date">
                <p class = "m-0 ms-2"><?php echo get_the_date('F j, Y');?></p>
            </div>
        </div>
        <div class="content-thumbnail-img mt-3 mb-3">
            <?php
                if (!empty($post_image)) {
                    echo '<img src="' . esc_url($post_image['url']) . '" alt="' . esc_attr($post_image['alt']) . '">';
                }
            ?>
        </div>
        <div class="news-main-paragraph">
            <p class = "">
                 The police in Sri Lanka fired tear gas and water cannon on the protest organised in Colombo by the National People’s Power against the postponement of the local government elections.
                 Following the attack, twenty-eight protestors were hospitalized after falling to the ground, being trampled and hit by tear gas bullets. While one person died after being hospitalized, another protester is still being treated in hospital in critical condition.
                 During ‘Aragalaya’ uprising last year, the police were accused of using expired tear gas to suppress the protestors. Responding to an RTI application sent to the IGP by journalist Tharindu Jayawardena, the IGP had stated that expired tear gas had not been used on that occasion.
                 On this context, we at FactSeeker investigated the effects of tear gas inhalation on human body.
                 According to the American Lung Association and Forbes magazine, long-term health effects from tear gas are more likely if exposed for a prolonged period or to a high dose while in an enclosed area.
                 “In these instances, it can lead to respiratory failure and death,” said the American Lung association.
                 Speaking with FactSeeker, respiratory specialist Dr. Bodhika Samarasekera said that since tear gas is an air pollutant, it can cause serious complications for asthma and respiratory patients. Also, smokers should be aware of the discomfort caused by inhaling it.
                 “If you inhale too much tear gas, it can cause chest tightness and coughing. If the gas is ingested in excess, it can cause suffocation. Difficulty breathing may occur,” Dr. Bodhika Samarasekera said.
                “There may be inflammation in the eyes, blurred vision and difficulty in swallowing.”
                 Especially in an enclosed space, prolonged or excessive exposure to tear gas can cause blindness, glaucoma, death from respiratory arrest, or sudden death from chemical burns of the throat and lungs, according to the US Centres for Disease Control and Prevention (CDC). 
            </p>
        </div>
        </div>
    </section>
</main>
<?php
get_footer();