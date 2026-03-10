<?php
/**
 * Zoe Conference 2026 — functions.php
 */

// ---- Theme Setup ----
function zoe_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'gallery', 'caption' ] );
    add_theme_support( 'custom-logo' );

    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'zoe-conference' ),
        'footer'  => __( 'Footer Navigation', 'zoe-conference' ),
    ] );
}
add_action( 'after_setup_theme', 'zoe_setup' );

// ---- Enqueue Styles & Scripts ----
function zoe_enqueue_assets() {
    wp_enqueue_style( 'zoe-main', get_template_directory_uri() . '/assets/css/main.css', [], '1.0.0' );
    wp_enqueue_script( 'zoe-main', get_template_directory_uri() . '/assets/js/main.js', [], '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'zoe_enqueue_assets' );

// ---- Custom Post Type: Speakers ----
function zoe_register_speakers() {
    register_post_type( 'speaker', [
        'labels' => [
            'name'          => __( 'Speakers', 'zoe-conference' ),
            'singular_name' => __( 'Speaker', 'zoe-conference' ),
            'add_new_item'  => __( 'Add New Speaker', 'zoe-conference' ),
        ],
        'public'        => true,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-groups',
        'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
        'show_in_rest'  => true,
        'rewrite'       => [ 'slug' => 'speakers' ],
    ] );
}
add_action( 'init', 'zoe_register_speakers' );

// ---- Custom Post Type: FAQ ----
function zoe_register_faq() {
    register_post_type( 'faq', [
        'labels' => [
            'name'          => __( 'FAQs', 'zoe-conference' ),
            'singular_name' => __( 'FAQ', 'zoe-conference' ),
            'add_new_item'  => __( 'Add New FAQ', 'zoe-conference' ),
        ],
        'public'       => true,
        'has_archive'  => false,
        'menu_icon'    => 'dashicons-editor-help',
        'supports'     => [ 'title', 'editor' ],
        'show_in_rest' => true,
    ] );
}
add_action( 'init', 'zoe_register_faq' );

// ---- Speaker Meta: Title / Ministry ----
function zoe_speaker_meta_box() {
    add_meta_box(
        'speaker_details',
        __( 'Speaker Details', 'zoe-conference' ),
        'zoe_speaker_meta_box_html',
        'speaker',
        'side'
    );
}
add_action( 'add_meta_boxes', 'zoe_speaker_meta_box' );

function zoe_speaker_meta_box_html( $post ) {
    $ministry = get_post_meta( $post->ID, '_speaker_ministry', true );
    wp_nonce_field( 'zoe_speaker_nonce', 'zoe_speaker_nonce_field' );
    ?>
    <p>
        <label for="speaker_ministry"><strong><?php _e( 'Ministry / Organization', 'zoe-conference' ); ?></strong></label><br/>
        <input type="text" id="speaker_ministry" name="speaker_ministry" value="<?php echo esc_attr( $ministry ); ?>" style="width:100%;margin-top:6px;" />
    </p>
    <?php
}

function zoe_save_speaker_meta( $post_id ) {
    if ( ! isset( $_POST['zoe_speaker_nonce_field'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['zoe_speaker_nonce_field'], 'zoe_speaker_nonce' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( isset( $_POST['speaker_ministry'] ) ) {
        update_post_meta( $post_id, '_speaker_ministry', sanitize_text_field( $_POST['speaker_ministry'] ) );
    }
}
add_action( 'save_post_speaker', 'zoe_save_speaker_meta' );

// ---- Helper: Get Conference Options ----
function zoe_get_option( $key, $default = '' ) {
    return get_option( 'zoe_' . $key, $default );
}

// ---- Settings Page ----
function zoe_add_settings_page() {
    add_menu_page(
        __( 'Conference Settings', 'zoe-conference' ),
        __( 'Zoe Conference', 'zoe-conference' ),
        'manage_options',
        'zoe-settings',
        'zoe_settings_page_html',
        'dashicons-star-filled',
        3
    );
}
add_action( 'admin_menu', 'zoe_add_settings_page' );

function zoe_settings_page_html() {
    if ( ! current_user_can( 'manage_options' ) ) return;
    if ( isset( $_POST['zoe_save_settings'] ) && check_admin_referer( 'zoe_settings' ) ) {
        $fields = [
            'conf_year', 'conf_dates', 'conf_location', 'conf_address',
            'conf_register_url', 'conf_theme', 'conf_tagline',
            'friday_time', 'friday_event',
            'saturday_time', 'saturday_event',
            'rate_early', 'rate_early_deadline',
            'rate_regular', 'rate_regular_deadline',
            'rate_lastchance', 'rate_lastchance_deadline',
            'rate_student', 'rate_child',
            'foundation_text',
        ];
        foreach ( $fields as $field ) {
            if ( isset( $_POST[ $field ] ) ) {
                update_option( 'zoe_' . $field, sanitize_textarea_field( $_POST[ $field ] ) );
            }
        }
        echo '<div class="updated"><p>Settings saved!</p></div>';
    }
    ?>
    <div class="wrap">
        <h1>🌸 Zoe Conference Settings</h1>
        <form method="post">
            <?php wp_nonce_field( 'zoe_settings' ); ?>
            <h2>General</h2>
            <table class="form-table">
                <tr><th>Conference Year</th><td><input name="conf_year" value="<?php echo esc_attr( get_option('zoe_conf_year','2026') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Theme / Title</th><td><input name="conf_theme" value="<?php echo esc_attr( get_option('zoe_conf_theme','She Smiles') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Tagline</th><td><input name="conf_tagline" value="<?php echo esc_attr( get_option('zoe_conf_tagline','') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Dates (display text)</th><td><input name="conf_dates" value="<?php echo esc_attr( get_option('zoe_conf_dates','') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Location Name</th><td><input name="conf_location" value="<?php echo esc_attr( get_option('zoe_conf_location','The Life Church – Houston Levee') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Address</th><td><input name="conf_address" value="<?php echo esc_attr( get_option('zoe_conf_address','1750 Houston Mill Road') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Registration URL</th><td><input name="conf_register_url" value="<?php echo esc_attr( get_option('zoe_conf_register_url','#') ); ?>" class="regular-text"/></td></tr>
            </table>
            <h2>Schedule</h2>
            <table class="form-table">
                <tr><th>Friday Time</th><td><input name="friday_time" value="<?php echo esc_attr( get_option('zoe_friday_time','7:00p – 10:00p') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Friday Event</th><td><input name="friday_event" value="<?php echo esc_attr( get_option('zoe_friday_event','Evening Luau & After Party') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Saturday Time</th><td><input name="saturday_time" value="<?php echo esc_attr( get_option('zoe_saturday_time','10:00a – 3:00p') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Saturday Event</th><td><input name="saturday_event" value="<?php echo esc_attr( get_option('zoe_saturday_event','Daytime Sessions – Lunch Included') ); ?>" class="regular-text"/></td></tr>
            </table>
            <h2>Rates</h2>
            <table class="form-table">
                <tr><th>Early Rate</th><td><input name="rate_early" value="<?php echo esc_attr( get_option('zoe_rate_early','$69/person') ); ?>" class="regular-text"/> <input name="rate_early_deadline" placeholder="Deadline" value="<?php echo esc_attr( get_option('zoe_rate_early_deadline','') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Regular Rate</th><td><input name="rate_regular" value="<?php echo esc_attr( get_option('zoe_rate_regular','$75/person') ); ?>" class="regular-text"/> <input name="rate_regular_deadline" placeholder="Deadline" value="<?php echo esc_attr( get_option('zoe_rate_regular_deadline','') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Last Chance Rate</th><td><input name="rate_lastchance" value="<?php echo esc_attr( get_option('zoe_rate_lastchance','$80/person') ); ?>" class="regular-text"/> <input name="rate_lastchance_deadline" placeholder="Deadline" value="<?php echo esc_attr( get_option('zoe_rate_lastchance_deadline','') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Student Rate</th><td><input name="rate_student" value="<?php echo esc_attr( get_option('zoe_rate_student','$25/person') ); ?>" class="regular-text"/></td></tr>
                <tr><th>Child Rate</th><td><input name="rate_child" value="<?php echo esc_attr( get_option('zoe_rate_child','$10/child (Babies Free)') ); ?>" class="regular-text"/></td></tr>
            </table>
            <h2>Life Women's Foundation</h2>
            <table class="form-table">
                <tr><th>Foundation Text</th><td><textarea name="foundation_text" rows="6" class="large-text"><?php echo esc_textarea( get_option('zoe_foundation_text','') ); ?></textarea></td></tr>
            </table>
            <p><input type="submit" name="zoe_save_settings" class="button-primary" value="Save Settings" /></p>
        </form>
    </div>
    <?php
}
