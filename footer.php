<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package base_theme
 */
// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>
<footer class="footer">
    <div class="footer-content">
      <section class = "footer-top">
         <div class="container">
            <div class="row">
                <div class="col-12 col-md-3 col-lg-3">
                    <div class="left-titles">
                        <h1 class = "m-0"><?php the_field('title1', 'option'); ?></h1>
                        <h1 class = "m-0"><?php the_field('title2', 'option'); ?></h1>
                        <h1 class = "m-0"><?php the_field('title3', 'option'); ?></h1>
                    </div>
                    <div class="left-content pt-2">
                        <p><?php the_field('left-par', 'option'); ?></p>
                        <p><?php the_field('left-par-1', 'option'); ?></p>
                    </div>
                </div>
                <div class="col-12 col-md-3 col-lg-3">
                    <div class="second-col-par">
                       <h3><?php the_field('second-col-par', 'option'); ?></h3>
                    </div>
                </div>
                <div class="col-12 col-md-3 col-lg-3 col-quick-links flex-column">
                    <div class="quick-links">
                        <div class="quick-links-title">
                            <h3 class = "text-white">Quick Links</h3>
                        </div>
                        <div class="links-wrapper">
                          <div class="link-navigate">
                            <a href = "http://localhost/FactSeeker/" class = "text-white">
                              <p><?php the_field('home', 'option'); ?></p>  
                            </a>
                          </div>
                           <div class="link-navigate">
                            <a href = "http://localhost/FactSeeker/fact-checked/" class = "text-white">
                              <p><?php the_field('fact-checked', 'option'); ?></p>  
                            </a>
                           </div>
                           <div class="link-navigate">
                            <a href = "http://localhost/FactSeeker/methodology/" class = "text-white">
                              <p><?php the_field('methodology', 'option'); ?></p>  
                            </a>
                           </div>
                           <div class="link-navigate">
                            <a href = "http://localhost/FactSeeker/about-us/" class = "text-white">
                              <p><?php the_field('about_us', 'option'); ?></p>  
                            </a>
                           </div>
                           <div class="link-navigate">
                            <a href = "http://localhost/FactSeeker/explore-fact-checking/" class = "text-white">
                              <p><?php the_field('explore_fact_checking', 'option'); ?></p>  
                            </a>
                           </div>
                           <div class="link-navigate">
                            <a href = "http://localhost/FactSeeker/publications/" class = "text-white">
                              <p><?php the_field('publications', 'option'); ?></p>  
                            </a>
                           </div>
                           <div class="link-navigate">
                            <a href = "http://localhost/FactSeeker/contact-us/" class = "text-white">
                              <p><?php the_field('contact_us', 'option'); ?></p>  
                            </a>
                           </div>
                        </div> 
                    </div>
                </div>
                <div class="col-12 col-md-3 col-lg-3 col-topics">
                 <div class="topics">
                    <div class="title-topic">
                        <h3 class ="text-white">Topics</h3>
                    </div>
                    <div class="topic-wrap">
                       <div class="link-topic">
                            <a href = "http://localhost/FactSeeker/" class = "text-white">
                              <p><?php the_field('fact-checked', 'option'); ?></p>  
                            </a>
                          </div>
                           <div class="link-topic">
                            <a href = "http://localhost/FactSeeker/fact-checked/" class = "text-white">
                              <p><?php the_field('politics', 'option'); ?></p>  
                            </a>
                           </div>
                           <div class="link-topic">
                            <a href = "http://localhost/FactSeeker/methodology/" class = "text-white">
                              <p><?php the_field('health', 'option'); ?></p>  
                            </a>
                           </div>
                           <div class="link-topic">
                            <a href = "http://localhost/FactSeeker/about-us/" class = "text-white">
                              <p><?php the_field('society', 'option'); ?></p>  
                            </a>
                           </div>
                           <div class="link-topic">
                            <a href = "http://localhost/FactSeeker/explore-fact-checking/" class = "text-white">
                              <p><?php the_field('environment', 'option'); ?></p>  
                            </a>
                           </div>
                           <div class="link-topic">
                              <a href = "http://localhost/FactSeeker/publications/" class = "text-white">
                                <p><?php the_field('economy', 'option'); ?></p>  
                              </a>
                           </div>
                    </div>
                 </div>
                </div>
              </div>
        </div>
      </section> 
      <section class = "footer-bottom">
        <div class="container">
          <div class="row">
            <div class="col-12 col-md-3 col-lg-3"></div>
            <div class="col-12 col-md-3 col-lg-3"></div>
            <div class="col-12 col-md-3 col-lg-3 bottom-content">
                <div class="follow-us d-flex flex-row justify-content-between ">
                        <div class="follow-us-title">
                          <p class ="text-white fw-bold">Follow Us</p>
                        </div>
                    </div>
                </div>
            <div class="col-12 col-md-3 col-lg-3">
              <div class="social-media-links">
                <ul class ="list-unstyled d-flex">
					        <li><a href="https://facebook.com"><i class="ri-facebook-fill"></i></a></li>
					        <li><a href="https://instagram.com"><i class="ri-instagram-fill"></i></a></li>
                  <li><a href="https://twitter.com"><i class="ri-twitter-fill"></i></a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class = "section-copyright pt-5 pb-3">
        <div class="container">
           <div class="copyright-text">
              <p>Copyright <?php echo date('Y'); ?> &copy; FactSeeker-Sri Lanka Press Institute. All Rights Reserved. Design & Developed by <a href = "https://www.enfection.com/" class = "text-primary">Enfection</a></p>   
           </div>
        </div>
      </section>
    </div> 
</footer>
</div><!-- #page we need this extra closing tag here -->
<?php wp_footer(); ?>
</body>

</html>