<?php get_header(); ?>

<?php
$year       = get_option( 'zoe_conf_year', '2026' );
$theme      = get_option( 'zoe_conf_theme', 'She Smiles' );
$reg_url    = get_option( 'zoe_conf_register_url', '#' );
$location   = get_option( 'zoe_conf_location', 'The Life Church – Houston Levee' );
$address    = get_option( 'zoe_conf_address', '1750 Houston Mill Road' );
$fri_time   = get_option( 'zoe_friday_time', '7:00p – 10:00p' );
$fri_event  = get_option( 'zoe_friday_event', 'Evening Luau & After Party' );
$sat_time   = get_option( 'zoe_saturday_time', '10:00a – 3:00p' );
$sat_event  = get_option( 'zoe_saturday_event', 'Daytime Sessions – Lunch Included' );
$conf_dates = get_option( 'zoe_conf_dates', '' );
?>

<!-- ===== HERO ===== -->
<section id="hero">
    <!-- Decorative elements matching the collage aesthetic -->
    <div class="hero-deco deco-tl">🌼</div>
    <div class="hero-deco deco-tr">🌻</div>
    <div class="hero-deco deco-bl">🍓</div>
    <div class="hero-deco deco-br">🍦</div>
    <div class="hero-deco deco-ml">🌸</div>

    <div class="hero-badge">
        <span>ZOE</span>
        <span class="badge-year"><?php echo esc_html( $year ); ?></span>
    </div>

    <div class="hero-content">
        <?php if ( $conf_dates ) : ?>
            <p class="hero-eyebrow"><?php echo esc_html( $conf_dates ); ?></p>
        <?php endif; ?>

        <h1 class="hero-title">
            <span class="she">SHE</span>
            <span class="smiles"><?php echo esc_html( $theme ); ?></span>
        </h1>

        <p class="hero-verse">Proverbs 31:25</p>

        <div class="hero-cta">
            <a href="<?php echo esc_url( $reg_url ); ?>" class="btn-primary">Register</a>
        </div>
    </div>
</section>

<!-- ===== ABOUT ===== -->
<section id="about">
    <div class="container">
        <div class="about-inner">
            <div class="about-image-wrap">
                <?php
                $about_image = get_option('zoe_about_image_id');
                if ( $about_image ) {
                    echo wp_get_attachment_image( $about_image, 'large' );
                } else { ?>
                    <div style="background:linear-gradient(135deg,#E85D3E,#F4A7B9);aspect-ratio:3/4;border-radius:12px;border:4px solid #2C1810;display:flex;align-items:center;justify-content:center;">
                        <span style="font-size:4rem;">🌸</span>
                    </div>
                <?php } ?>
                <div class="about-year-badge">10</div>
            </div>

            <div class="about-text">
                <h2 class="section-title">About<br/>Zoe Conference</h2>
                <?php
                $about_page = get_page_by_path( 'about' );
                if ( $about_page ) {
                    $content = $about_page->post_content;
                    $excerpt = wp_trim_words( $content, 80, '...' );
                    echo '<p>' . esc_html( $excerpt ) . '</p>';
                    echo '<a href="' . get_permalink( $about_page ) . '" class="btn-primary" style="margin-top:24px;display:inline-block;">Read More</a>';
                } else { ?>
                    <p>This year we celebrate the legacy of Zoe Conference at The Life Church — a place where women gather to grow in faith, develop deeper friendships, and look boldly to the future together.</p>
                    <p>We look forward to having you join us this year for an amazing company of women.</p>
                    <p class="about-signature">— Leslie Sieberling &amp; The ZOE Team</p>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<!-- ===== QUOTE BANNER ===== -->
<section id="quote-banner" class="gingham">
    <div class="quote-banner-inner">
        <blockquote>
            "Clothed in strength and dignity, with nothing to fear,
            <strong>SHE SMILES</strong>
            when she thinks about the future."
        </blockquote>
        <p class="quote-ref">— Proverbs 31:25</p>
    </div>
</section>

<!-- ===== CONFERENCE DETAILS ===== -->
<section id="details">
    <div class="container">
        <h2 class="section-title">Conference Details</h2>
        <div class="details-grid">

            <!-- Location & Schedule -->
            <div class="details-card">
                <h3>📍 Location</h3>
                <div class="location-info">
                    <p><strong><?php echo esc_html( $location ); ?></strong><br/>
                    <?php echo esc_html( $address ); ?></p>
                    <p style="margin-top:12px;">
                        <a href="https://maps.google.com/?q=<?php echo urlencode($address); ?>" target="_blank" rel="noopener">
                            Get Directions →
                        </a>
                    </p>
                </div>
            </div>

            <div class="details-card">
                <h3>📅 Schedule</h3>
                <div class="schedule-item">
                    <div class="schedule-day">Friday</div>
                    <div class="schedule-time"><?php echo esc_html( $fri_time ); ?></div>
                    <div class="schedule-event"><?php echo esc_html( $fri_event ); ?></div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-day">Saturday</div>
                    <div class="schedule-time"><?php echo esc_html( $sat_time ); ?></div>
                    <div class="schedule-event"><?php echo esc_html( $sat_event ); ?></div>
                </div>
            </div>

            <!-- Rates -->
            <div class="details-card" style="grid-column: span 2;">
                <h3>💛 Registration Rates</h3>
                <table class="rates-table">
                    <tr>
                        <td>Early Bird<span class="rate-note"><?php echo esc_html(get_option('zoe_rate_early_deadline','')); ?></span></td>
                        <td><?php echo esc_html(get_option('zoe_rate_early','$69/person')); ?></td>
                    </tr>
                    <tr>
                        <td>Regular<span class="rate-note"><?php echo esc_html(get_option('zoe_rate_regular_deadline','')); ?></span></td>
                        <td><?php echo esc_html(get_option('zoe_rate_regular','$75/person')); ?></td>
                    </tr>
                    <tr>
                        <td>Last Chance<span class="rate-note"><?php echo esc_html(get_option('zoe_rate_lastchance_deadline','')); ?></span></td>
                        <td><?php echo esc_html(get_option('zoe_rate_lastchance','$80/person')); ?></td>
                    </tr>
                    <tr>
                        <td>Students<span class="rate-note">9th Grade – College (up to age 25)</span></td>
                        <td><?php echo esc_html(get_option('zoe_rate_student','$25/person')); ?></td>
                    </tr>
                    <tr>
                        <td>Children<span class="rate-note">Babies Free</span></td>
                        <td><?php echo esc_html(get_option('zoe_rate_child','$10/child')); ?></td>
                    </tr>
                </table>
                <div style="margin-top:24px;text-align:center;">
                    <a href="<?php echo esc_url($reg_url); ?>" class="btn-primary">Register Now</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===== SPEAKERS ===== -->
<section id="speakers" class="gingham">
    <div class="container">
        <h2 class="section-title">Guest Speakers</h2>
        <p class="section-subtitle">Women who inspire</p>

        <div class="speakers-grid">
        <?php
        $speakers = new WP_Query( [
            'post_type'      => 'speaker',
            'posts_per_page' => 4,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        ] );
        if ( $speakers->have_posts() ) :
            while ( $speakers->have_posts() ) : $speakers->the_post(); ?>
                <div class="speaker-card">
                    <div class="speaker-img-wrap">
                        <?php if ( has_post_thumbnail() ) {
                            the_post_thumbnail( 'large' );
                        } else { ?>
                            <div style="background:linear-gradient(135deg,#E85D3E22,#F4A7B944);width:100%;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;font-size:5rem;">👩</div>
                        <?php } ?>
                        <div class="speaker-name-overlay">
                            <h3><?php the_title(); ?></h3>
                        </div>
                    </div>
                    <div class="speaker-body">
                        <?php the_excerpt(); ?>
                    </div>
                </div>
            <?php endwhile;
            wp_reset_postdata();
        else : ?>
            <!-- Fallback placeholder speakers -->
            <?php
            $placeholders = [
                [ 'name' => 'Christine Caine', 'desc' => 'Christine Caine is a speaker, activist, and best-selling author. She and her husband Nick founded A21, an initiative to abolish injustice in the 21st century, and Propel Women. She is known worldwide for her passionate and relevant messages.' ],
                [ 'name' => 'Chad Veach', 'desc' => 'Chad Veach is the lead pastor of Zoe Church in Los Angeles and host of The Chad Veach Podcast. He is the author of multiple books and a sought-after voice for this generation.' ],
            ];
            foreach ( $placeholders as $p ) : ?>
                <div class="speaker-card">
                    <div class="speaker-img-wrap">
                        <div style="background:linear-gradient(135deg,#E85D3E,#F4A7B9);width:100%;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;font-size:5rem;">🌟</div>
                        <div class="speaker-name-overlay">
                            <h3><?php echo esc_html($p['name']); ?></h3>
                        </div>
                    </div>
                    <div class="speaker-body">
                        <p><?php echo esc_html($p['desc']); ?></p>
                    </div>
                </div>
            <?php endforeach;
        endif; ?>
        </div>
    </div>
</section>

<!-- ===== FOUNDATION ===== -->
<?php $foundation_text = get_option('zoe_foundation_text', ''); if ($foundation_text || true) : ?>
<section id="foundation">
    <div class="container">
        <div class="foundation-inner">
            <div class="foundation-text">
                <h2 class="section-title">Life Women's Foundation</h2>
                <p><?php echo nl2br( esc_html( $foundation_text ?: 'Life Women\'s Foundation was established to share God\'s kindness and to honor the calling of women in our generation. Every year at Zoe Conference, we partner with community causes to lift the lives of women — both locally and globally. Each year we celebrate the lives of the families in our community. We invite you to join us in this mission of grace and generosity.' ) ); ?></p>
                <div style="margin-top:28px;">
                    <a href="<?php echo home_url('/about'); ?>" class="btn-primary">Learn More</a>
                </div>
            </div>
            <div class="foundation-image">
                <div style="background:linear-gradient(135deg,#6B9B6E,#F2C455);aspect-ratio:4/3;border-radius:12px;border:4px solid #2C1810;display:flex;align-items:center;justify-content:center;box-shadow:8px 8px 0 #6B9B6E;">
                    <span style="font-size:5rem;">🌿</span>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php get_footer(); ?>
