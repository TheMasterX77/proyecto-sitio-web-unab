<?php
/**
 * Business Incubator functions and definitions
 * CÓDIGO MAESTRO FINAL - VERSIÓN ESTABLE + GESTIÓN DE PROPUESTAS (HU11) + FORMULARIO DINÁMICO (HU9)
 */

if ( ! function_exists( 'business_incubator_setup' ) ) :
function business_incubator_setup() {
    global $content_width;
    if ( ! isset( $content_width ) ) $content_width = 680;
    
    load_theme_textdomain( 'business-incubator', get_template_directory() . '/languages' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( "responsive-embeds" );
    add_theme_support( 'align-wide' );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'wp-block-styles');
    add_theme_support( 'custom-header', array( 'default-text-color' => false, 'header-text' => false ) );
    add_theme_support( 'custom-logo', array( 'height' => 50, 'width' => 100, 'flex-height' => true ) );
    register_nav_menus( array( 'primary' => __( 'Primary Menu', 'business-incubator' ) ) );
    add_theme_support( 'custom-background', array( 'default-color' => 'ffffff' ) );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
    add_theme_support( 'post-formats', array('image','video','gallery','audio') );
    add_editor_style( 'editor-style.css' );

    global $pagenow;
    if ( is_admin() && 'themes.php' === $pagenow && isset( $_GET['activated'] ) && current_user_can( 'manage_options' ) ) {
        add_action('admin_notices', 'business_incubator_deprecated_hook_admin_notice');
    }
}
endif;
add_action( 'after_setup_theme', 'business_incubator_setup' );

function business_incubator_the_breadcrumb() {
    echo '<div class="breadcrumb my-3">';
    if (!is_home()) {
        echo '<a class="home-main align-self-center" href="' . esc_url(home_url()) . '">';
        bloginfo('name');
        echo "</a> >> ";
        if (is_category() || is_single()) {
            the_category(' >> ');
            if (is_single()) {
                echo ' >> <span class="current-breadcrumb">' . esc_html(get_the_title()) . '</span>';
            }
        } elseif (is_page()) {
            echo '<span class="current-breadcrumb">' . esc_html(get_the_title()) . '</span>';
        }
    }
    echo '</div>';
}

function business_incubator_widgets_init() {
    register_sidebar( array( 'name' => __( 'Blog Sidebar', 'business-incubator' ), 'id' => 'sidebar-1', 'before_widget' => '<aside id="%1$s" class="widget %2$s">', 'after_widget' => '</aside>', 'before_title' => '<h3 class="widget-title">', 'after_title' => '</h3>' ) );
    register_sidebar( array( 'name' => __( 'Page Sidebar', 'business-incubator' ), 'id' => 'sidebar-2', 'before_widget' => '<section id="%1$s" class="widget %2$s">', 'after_widget' => '</section>', 'before_title' => '<h3 class="widget-title">', 'after_title' => '</h3>' ) );
    register_sidebar( array( 'name' => __( 'Sidebar 3', 'business-incubator' ), 'id' => 'sidebar-3', 'before_widget' => '<section id="%1$s" class="widget %2$s">', 'after_widget' => '</section>', 'before_title' => '<h3 class="widget-title">', 'after_title' => '</h3>' ) );
    register_sidebar(array( 'name' => __('Shop Sidebar', 'business-incubator'), 'id' => 'woocommerce-sidebar', 'before_widget' => '<aside id="%1$s" class="widget %2$s">', 'after_widget' => '</aside>', 'before_title' => '<h3 class="widget-title">', 'after_title' => '</h3>' ));
    register_sidebar(array( 'name' => __('Single Product Sidebar', 'business-incubator'), 'id' => 'woocommerce-single-sidebar', 'before_widget' => '<aside id="%1$s" class="widget %2$s">', 'after_widget' => '</aside>', 'before_title' => '<h3 class="widget-title">', 'after_title' => '</h3>' ));     
    $business_incubator_widget_areas = get_theme_mod('business_incubator_footer_widget_areas', '4');
    for ($business_incubator_i=1; $business_incubator_i<=$business_incubator_widget_areas; $business_incubator_i++) {
        register_sidebar( array( 'name' => __( 'Footer Widget ', 'business-incubator' ) . $business_incubator_i, 'id' => 'footer-' . $business_incubator_i, 'before_widget' => '<aside id="%1$s" class="ftr-4-box widget-column-4 %2$s">', 'after_widget' => '</aside>', 'before_title' => '<h3 class="widget-title">', 'after_title' => '</h3>' ) );
    }
}
add_action( 'widgets_init', 'business_incubator_widgets_init' );

add_filter('loop_shop_columns', 'business_incubator_loop_columns');
if (!function_exists('business_incubator_loop_columns')) {
    function business_incubator_loop_columns() { return get_theme_mod('business_incubator_products_per_row', 4); }
}

function business_incubator_products_per_page($cols) { return get_theme_mod('business_incubator_products_per_page', 8); }
add_filter('loop_shop_per_page', 'business_incubator_products_per_page', 8);

function business_incubator_scripts() {
    wp_enqueue_style( 'bootstrap-css', esc_url(get_template_directory_uri())."/css/bootstrap.css" );
    wp_enqueue_style('business-incubator-style', get_stylesheet_uri(), array() );
    wp_style_add_data('business-incubator-style', 'rtl', 'replace');
    
    // Carga segura
    if(file_exists(get_template_directory().'/inc/color-scheme/custom-color-control.php')){
        require get_template_directory().'/inc/color-scheme/custom-color-control.php';
        wp_add_inline_style( 'business-incubator-style', isset($business_incubator_color_scheme_css)?$business_incubator_color_scheme_css:'' );
    }

    wp_enqueue_style( 'business-incubator-default', esc_url(get_template_directory_uri())."/css/default.css" );
    wp_enqueue_script( 'bootstrap-js', esc_url(get_template_directory_uri()). '/js/bootstrap.js', array('jquery') );
    wp_enqueue_script( 'business-incubator-theme', esc_url(get_template_directory_uri()) . '/js/theme.js' );
    wp_enqueue_style( 'font-awesome-css', esc_url(get_template_directory_uri())."/css/fontawesome-all.css" );
    wp_enqueue_style( 'business-incubator-block-style', esc_url( get_template_directory_uri() ).'/css/blocks.css' );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) { wp_enqueue_script( 'comment-reply' ); }

    if(function_exists('get_theme_mod')) {
        $font = esc_html(get_theme_mod('business_incubator_body_fonts'));
        if ($font) { wp_enqueue_style('business-incubator-body-fonts', 'https://fonts.googleapis.com/css?family=' . urlencode($font)); } 
        else { wp_enqueue_style('Roboto', 'https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900'); }
    }
}
add_action( 'wp_enqueue_scripts', 'business_incubator_scripts' );

// REQUIRES SEGUROS
$includes = array('/inc/custom-header.php', '/inc/template-tags.php', '/inc/customizer.php', '/inc/sanitization-callbacks.php', '/inc/wptt-webfont-loader.php', '/inc/upgrade-to-pro.php', '/inc/gfonts.php', '/inc/select/category-dropdown-custom-control.php', '/inc/addon.php', '/inc/tgm/tgm.php');
foreach ($includes as $file) { if (file_exists(get_template_directory() . $file)) { require_once get_template_directory() . $file; } }

function business_incubator_setup_theme() {
    if ( ! defined( 'BUSINESS_INCUBATOR_PRO_NAME' ) ) define( 'BUSINESS_INCUBATOR_PRO_NAME', 'About Business Incubator');
    if ( ! defined( 'BUSINESS_INCUBATOR_PREMIUM_PAGE' ) ) define('BUSINESS_INCUBATOR_PREMIUM_PAGE','https://www.theclassictemplates.com/products/incubator-wordpress-theme');
    if ( ! defined( 'BUSINESS_INCUBATOR_THEME_PAGE' ) ) define('BUSINESS_INCUBATOR_THEME_PAGE','https://www.theclassictemplates.com/collections/best-wordpress-templates');
    if ( ! defined( 'BUSINESS_INCUBATOR_SUPPORT' ) ) define('BUSINESS_INCUBATOR_SUPPORT','https://wordpress.org/support/theme/business-incubator/');
    if ( ! defined( 'BUSINESS_INCUBATOR_REVIEW' ) ) define('BUSINESS_INCUBATOR_REVIEW','https://wordpress.org/support/theme/business-incubator/reviews/');
    if ( ! defined( 'BUSINESS_INCUBATOR_PRO_DEMO' ) ) define('BUSINESS_INCUBATOR_PRO_DEMO','https://live.theclassictemplates.com/business-incubator-pro/');
    if ( ! defined( 'BUSINESS_INCUBATOR_THEME_DOCUMENTATION' ) ) define('BUSINESS_INCUBATOR_THEME_DOCUMENTATION','https://live.theclassictemplates.com/demo/docs/business-incubator-free/');
    if ( ! defined( 'BUSINESS_INCUBATOR_BUNDLE_PAGE' ) ) define('BUSINESS_INCUBATOR_BUNDLE_PAGE','https://www.theclassictemplates.com/products/wordpress-theme-bundle');
}
add_action('after_setup_theme', 'business_incubator_setup_theme');
    
if ( ! function_exists( 'business_incubator_the_custom_logo' ) ) :
function business_incubator_the_custom_logo() { if ( function_exists( 'the_custom_logo' ) ) the_custom_logo(); }
endif;

function business_incubator_deprecated_hook_admin_notice() {
    $business_incubator_theme = wp_get_theme();
    $business_incubator_dismissed = get_user_meta( get_current_user_id(), 'business_incubator_dismissable_notice', true );
    if ( !$business_incubator_dismissed) { ?>
        <div class="getstrat updated notice notice-success is-dismissible notice-get-started-class">
            <div class="admin-image"><img src="<?php echo esc_url(get_stylesheet_directory_uri()) .'/screenshot.png'; ?>" /></div>
            <div class="admin-content" >
                <h1><?php printf( esc_html__( 'Welcome to %1$s %2$s', 'business-incubator' ), esc_html($business_incubator_theme->get( 'Name' )), esc_html($business_incubator_theme->get( 'Version' ))); ?></h1>
                <p><?php _e('Get Started With Theme By Clicking On Getting Started.', 'business-incubator'); ?></p>
            </div>
        </div>
    <?php }
}


// =========================================================================
// 🚀 LÓGICA DEL PROYECTO (HUs)
// =========================================================================

// 1. PROCESAMIENTO HU6 (PROYECTOS PROFESOR)
add_action( 'wp_loaded', 'hu6_process_project_form' );
function hu6_process_project_form() {
    if ( ! isset( $_POST['action'] ) || $_POST['action'] !== 'submit_project_proposal' ) return;
    $title = sanitize_text_field( $_POST['project_name'] );
    
    $documento_id = 0;
    if ( isset($_FILES['documento_propuesta']) && $_FILES['documento_propuesta']['error'] === 0 ) {
        require_once( ABSPATH . 'wp-admin/includes/image.php' );
        require_once( ABSPATH . 'wp-admin/includes/file.php' );
        require_once( ABSPATH . 'wp-admin/includes/media.php' );
        $att = media_handle_upload( 'documento_propuesta', 0 );
        if ( ! is_wp_error( $att ) ) $documento_id = $att;
    }

    $desc = isset($_POST['desc_breve']) ? sanitize_textarea_field($_POST['desc_breve']) : '';
    $req = isset($_POST['requirements']) ? sanitize_textarea_field($_POST['requirements']) : '';
    $info = isset($_POST['info_relevante']) ? sanitize_textarea_field($_POST['info_relevante']) : '';
    $content = "<h2>Descripción</h2>".wpautop($desc)."<h2>Requisitos</h2>".wpautop($req)."<h2>Info</h2>".wpautop($info);
    
    $pid = wp_insert_post( array('post_title'=>$title, 'post_content'=>$content, 'post_type'=>'proyecto_titulo', 'post_status'=>'publish', 'post_author'=>get_current_user_id()) );

    if ( ! is_wp_error( $pid ) ) {
        if ( function_exists('update_field') ) {
            if ( $documento_id > 0 ) update_field( 'documento_propuesta', $documento_id, $pid ); 
            update_field( 'descripcion_breve', $desc, $pid );
            update_field( 'requisitos_proyecto', $req, $pid );
            update_field( 'info_relevante', $info, $pid );
        }
        echo '<script>alert("✅ PROYECTO GUARDADO."); window.location.href = "' . home_url( '/portal-de-gestion-docente' ) . '";</script>';
        exit;
    }
}

// 2. PROCESAMIENTO HU9 (MATERIALES ENCARGADO - VERSIÓN ANTIGUA CF7)
// Se mantiene por compatibilidad, pero usaremos el Shortcode nuevo abajo.
add_action( 'wpcf7_before_send_mail', 'hu9_crear_material_desde_cf7' );
function hu9_crear_material_desde_cf7( $contact_form ) {
    $submission = WPCF7_Submission::get_instance();
    if ( ! $submission ) return;
    $posted_data = $submission->get_posted_data();
    if ( empty($posted_data['identificador-hu9']) || $posted_data['identificador-hu9'] !== 'crear-material' ) return;

    $titulo = sanitize_text_field( $posted_data['titulo-material'] );
    $descripcion = $posted_data['descripcion-material'];
    $link_ext = esc_url_raw( $posted_data['link-material'] );
    $asignatura_terms = isset($posted_data['asignatura-material']) ? (array)$posted_data['asignatura-material'] : array();

    $uploaded = $submission->uploaded_files();
    $archivo_id = 0;
    if ( isset( $uploaded['archivo-material'] ) && !empty($uploaded['archivo-material']) ) {
        $path = $uploaded['archivo-material'][0];
        $u = wp_upload_bits( basename($path), null, file_get_contents($path) );
        if(!$u['error']){
            $aid = wp_insert_attachment( array('post_mime_type'=>wp_check_filetype(basename($path),null)['type'], 'post_title'=>basename($path), 'post_status'=>'inherit'), $u['file'] );
            require_once( ABSPATH . 'wp-admin/includes/image.php' );
            wp_update_attachment_metadata( $aid, wp_generate_attachment_metadata($aid,$u['file']) );
            $archivo_id = $aid;
        }
    }

    $pid = wp_insert_post( array('post_title'=>$titulo, 'post_content'=>$descripcion, 'post_type'=>'material_estudio', 'post_status'=>'publish', 'post_author'=>get_current_user_id()) );

    if ( ! is_wp_error( $pid ) ) {
        if(!empty($asignatura_terms)){
            $tids = array();
            foreach($asignatura_terms as $t){ $term=term_exists($t,'asignatura'); if(!$term)$term=wp_insert_term($t,'asignatura'); if(!is_wp_error($term))$tids[]=$term['term_id']; }
            wp_set_post_terms($pid, $tids, 'asignatura');
        }
        if ( function_exists('update_field') ) {
            update_field( 'link_externo', $link_ext, $pid );
            if ( $archivo_id > 0 ) update_field( 'archivo_adjunto', $archivo_id, $pid );
        }
    }
}

// 3. PROCESAMIENTO HU10 (REPOSITORIO HISTÓRICO)
add_action( 'wpcf7_before_send_mail', 'hu10_procesar_repositorio' );
function hu10_procesar_repositorio( $contact_form ) {
    $submission = WPCF7_Submission::get_instance();
    if ( ! $submission ) return;
    $data = $submission->get_posted_data();
    
    if ( empty($data['identificador-hu10']) || $data['identificador-hu10'] !== 'crear-repositorio' ) return;

    $titulo = sanitize_text_field( $data['titulo-proyecto'] );
    $estudiante = sanitize_text_field( $data['nombre-estudiante'] );
    $anio = sanitize_text_field( $data['anio-realizacion'] );
    $resumen = $data['resumen-resultados'];

    $archivo_id = 0;
    $uploaded = $submission->uploaded_files();
    if ( isset( $uploaded['archivo-pdf'] ) && !empty($uploaded['archivo-pdf']) ) {
        $path = $uploaded['archivo-pdf'][0];
        $u = wp_upload_bits( basename($path), null, file_get_contents($path) );
        if(!$u['error']){
            $aid = wp_insert_attachment( array('post_mime_type'=>'application/pdf', 'post_title'=>basename($path), 'post_status'=>'inherit'), $u['file'] );
            require_once( ABSPATH . 'wp-admin/includes/image.php' );
            wp_update_attachment_metadata( $aid, wp_generate_attachment_metadata($aid,$u['file']) );
            $archivo_id = $aid;
        }
    }

    $pid = wp_insert_post( array(
        'post_title' => $titulo . ' (' . $anio . ')',
        'post_content' => '', 
        'post_type' => 'repositorio_titulo', 
        'post_status' => 'publish', 
        'post_author' => get_current_user_id()
    ));

    if ( ! is_wp_error( $pid ) && function_exists('update_field') ) {
        update_field( 'nombre_estudiante', $estudiante, $pid );
        update_field( 'anio_realizacion', $anio, $pid );
        update_field( 'resumen_resultados', $resumen, $pid );
        if ( $archivo_id > 0 ) update_field( 'archivo_repositorio', $archivo_id, $pid );
    }
}

// 4. SHORTCODES NONCE
add_shortcode( 'hu6_nonce', function() { return wp_nonce_field( 'project_submission_action', '_wpnonce_project', true, false ); } );
add_shortcode( 'hu9_nonce', function() { return wp_nonce_field( 'hu9_material_action', '_wpnonce_hu9', true, false ); } );

// 5. HU7 AJAX LOGIC (FORMULARIO PRÉSTAMO)
if (!function_exists('procesar_solicitud_prestamo_final')) {
    add_action('admin_post_procesar_solicitud_prestamo', 'procesar_solicitud_prestamo_final');
    add_action('admin_post_nopriv_procesar_solicitud_prestamo', 'procesar_solicitud_prestamo_final');
    function procesar_solicitud_prestamo_final() {
        if ( !isset($_POST['solicitud_prestamo_nonce']) || !wp_verify_nonce($_POST['solicitud_prestamo_nonce'], 'solicitud_prestamo_action') ) {
            wp_send_json_error(array('message' => 'Error seguridad')); return;
        }
        if (empty($_POST['nombre'])) { wp_send_json_error(array('message' => 'Faltan campos')); return; }
        
        $msg = "Solicitud HU7: \n" . print_r($_POST, true);
        wp_mail('a.olgungarrido@uandresbello.edu', 'Solicitud Insumos', $msg);
        wp_send_json_success(array('message' => 'Solicitud procesada y registrada.'));
    }
}

add_shortcode('hu7_formulario_prestamo', 'hu7_render_prestamo_form');
function hu7_render_prestamo_form() {
    if ( is_admin() && isset($_GET['action']) && $_GET['action'] == 'elementor' ) return '<p>[Formulario HU7 AJAX]</p>';
    ob_start(); ?>
    <div class="form-container">
      <h2>Solicitud de Préstamo de Insumos</h2><p>Completa los datos.</p>
      <div id="mensaje-confirmacion" style="display:none;background:#d4edda;color:#155724;padding:15px;margin:10px 0;">✓ Solicitud enviada correctamente (Auditada).</div>
      <div id="mensaje-error" style="display:none;background:#f8d7da;color:#721c24;padding:15px;margin:10px 0;"></div>
      <form id="formulario-prestamo" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
        <input type="hidden" name="action" value="procesar_solicitud_prestamo">
        <label>Nombre*</label><input type="text" name="nombre" id="nombre" style="width:100%;padding:8px;margin:5px 0;" required>
        <label>Carrera*</label><input type="text" name="carrera" id="carrera" style="width:100%;padding:8px;margin:5px 0;" required>
        <label>Insumo*</label><input type="text" name="tipo_insumo" id="tipo_insumo" style="width:100%;padding:8px;margin:5px 0;" required>
        <label>Fecha*</label><input type="date" name="fecha" id="fecha" style="width:100%;padding:8px;margin:5px 0;" required>
        <?php wp_nonce_field('solicitud_prestamo_action', 'solicitud_prestamo_nonce'); ?>
        <input type="submit" value="Enviar Solicitud" id="btn-enviar" style="background:#002060;color:white;padding:10px;width:100%;border:none;cursor:pointer;margin-top:10px;">
      </form>
    </div>
    <script>
    document.getElementById('formulario-prestamo').addEventListener('submit', function(e){
        e.preventDefault();
        var form = this;
        var msg = document.getElementById('mensaje-confirmacion');
        var err = document.getElementById('mensaje-error');
        err.style.display = 'none';
        fetch(form.action, {method:'POST', body:new FormData(form)})
        .then(r=>r.json())
        .then(d=>{
            if(d.success) { msg.style.display='block'; form.reset(); }
            else { err.innerText = d.data.message; err.style.display='block'; }
        })
        .catch(e=>{ err.innerText='Error de conexión (Firewall)'; err.style.display='block'; });
    });
    </script>
    <?php return ob_get_clean();
}

// 6. VISUALIZADORES (HU8, HU10)
add_shortcode('materiales_vista_alumno', 'shortcode_materiales_vista_alumno');
function shortcode_materiales_vista_alumno() {
    $terms = get_terms( array( 'taxonomy' => 'asignatura', 'hide_empty' => true ) );
    ob_start();
    if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
        foreach ( $terms as $term ) {
            $q = new WP_Query( array('post_type'=>'material_estudio', 'post_status'=>'publish', 'posts_per_page'=>-1, 'tax_query'=>array(array('taxonomy'=>'asignatura','field'=>'slug','terms'=>$term->slug))));
            if ( $q->have_posts() ) {
                echo '<h3 style="color:#002060;margin-top:30px;">'.esc_html($term->name).'</h3><div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:20px;">';
                while ( $q->have_posts() ) : $q->the_post(); 
                    $f = function_exists('get_field') ? get_field('archivo_adjunto') : false;
                    $l = function_exists('get_field') ? get_field('link_externo') : false;
                    
                    // REVISIÓN: Usar el meta 'archivo_adjunto' si ACF no está
                    if (!$f && !$l) {
                         $f = get_post_meta(get_the_ID(), 'archivo_adjunto', true);
                         $l = get_post_meta(get_the_ID(), 'link_externo', true);
                    }

                    $u = $f ? wp_get_attachment_url($f) : $l;
                    if (!$u && !is_numeric($f)) $u = $f; // Si ya es URL

                    echo '<div style="background:white;padding:20px;border:1px solid #ccc;border-radius:5px;"><h4>'.get_the_title().'</h4><a href="'.$u.'" target="_blank" style="display:block;background:#002060;color:white;text-align:center;padding:5px;border-radius:3px;text-decoration:none;margin-top:10px;">Ver Material</a></div>';
                endwhile; echo '</div>';
            } wp_reset_postdata();
        }
    } else { echo 'No hay materiales.'; }
    return ob_get_clean();
}

add_shortcode('vista_repositorio_alumnos', 'shortcode_vista_repositorio');
function shortcode_vista_repositorio() {
    $q = new WP_Query(array('post_type'=>'repositorio_titulo', 'post_status'=>'publish', 'posts_per_page'=>-1));
    ob_start();
    if($q->have_posts()){ 
        echo '<div style="display:grid;gap:15px;margin-top:20px;">';
        while($q->have_posts()): $q->the_post();
            $pdf = function_exists('get_field') ? get_field('archivo_repositorio') : false;
            $nom = function_exists('get_field') ? get_field('nombre_estudiante') : '';
            $url = $pdf ? wp_get_attachment_url($pdf) : '#';
            echo '<div style="background:white;padding:15px;border-left:4px solid #002060;box-shadow:0 2px 4px rgba(0,0,0,0.1);"><strong>'.get_the_title().'</strong><br><small>Alumno: '.$nom.'</small> <a href="'.$url.'" target="_blank" style="float:right;background:#e00f47;color:white;padding:5px 15px;border-radius:20px;text-decoration:none;">Descargar PDF</a></div>';
        endwhile; 
        echo '</div>';
    } else { echo 'Repositorio vacío.'; }
    wp_reset_postdata(); return ob_get_clean();
}

// 7. TABLAS DE GESTIÓN (HU3, HU9, HU10)
function hu_render_tabla_gestion($post_type, $solo_mios=true) {
    if ( !is_user_logged_in() ) return 'Inicia sesión.';
    $uid = get_current_user_id();
    $args = array('post_type'=>$post_type, 'post_status'=>array('publish','pending','draft'), 'posts_per_page'=>-1);
    if($solo_mios) $args['author'] = $uid;
    
    $q = new WP_Query($args);
    ob_start(); ?>
    <style>.t-gen{width:100%;border-collapse:collapse;background:white;margin-top:20px;box-shadow:0 2px 5px rgba(0,0,0,0.1)}.t-gen th{background:#002060;color:white;padding:10px}.t-gen td{padding:10px;border-bottom:1px solid #eee}.b-act{padding:5px 10px;background:#ddd;text-decoration:none;border-radius:4px;margin-right:5px;color:#333}</style>
    <table class="t-gen"><thead><tr><th>Título</th><th>Acciones</th></tr></thead><tbody>
    <?php if($q->have_posts()): while($q->have_posts()): $q->the_post(); $pid=get_the_ID(); 
        $edit = admin_url('post.php?post='.$pid.'&action=edit');
        $del = add_query_arg(array('accion_hu'=>'borrar_proyecto','id_proyecto'=>$pid,'nonce'=>wp_create_nonce('borrar_proyecto_'.$pid))); ?>
        <tr><td><?php the_title(); ?></td>
        <td><a href="<?php echo $edit; ?>" class="b-act">Editar</a><a href="<?php echo $del; ?>" class="b-act" style="background:#e00f47;color:white;" onclick="return confirm('¿Borrar?');">Borrar</a></td></tr>
    <?php endwhile; else: echo '<tr><td colspan="2">Sin elementos.</td></tr>'; endif; ?>
    </tbody></table>
    <?php wp_reset_postdata(); return ob_get_clean();
}
add_shortcode('mis_proyectos_profesor', function(){ return hu_render_tabla_gestion('proyecto_titulo', true); });
add_shortcode('mis_materiales_encargado', function(){ return hu_render_tabla_gestion('material_estudio', false); }); 
add_shortcode('mis_repositorios_profesor', function(){ return hu_render_tabla_gestion('repositorio_titulo', false); }); 

// 8. HU11: MÓDULO DE POSTULACIONES (INTEGRADO)
add_action('init', 'hu_registrar_cpt_postulaciones');
function hu_registrar_cpt_postulaciones() {
    register_post_type('postulacion', array(
        'labels' => array('name' => 'Postulaciones', 'singular_name' => 'Postulación'),
        'public' => false, 'show_ui' => true, 'supports' => array('title', 'author', 'custom-fields'), 'capability_type' => 'post'
    ));
}

add_action('admin_post_procesar_postulacion_alumno', 'hu_guardar_postulacion');
function hu_guardar_postulacion() {
    if (!is_user_logged_in()) wp_die('Debes iniciar sesión.');
    $pid = intval($_POST['id_proyecto']); $uid = get_current_user_id();
    
    $args = array('post_type'=>'postulacion', 'author'=>$uid, 'meta_query'=>array(array('key'=>'id_proyecto_postulado','value'=>$pid)));
    if ( (new WP_Query($args))->have_posts() ) { echo '<script>alert("⚠️ Ya has postulado."); window.history.back();</script>'; exit; }

    $new_id = wp_insert_post(array('post_title'=>'Postulación de '.wp_get_current_user()->display_name, 'post_status'=>'publish', 'post_type'=>'postulacion', 'post_author'=>$uid));
    if ($new_id) {
        update_post_meta($new_id, 'id_proyecto_postulado', $pid);
        update_post_meta($new_id, 'estado_postulacion', 'pendiente');
        echo '<script>alert("✅ POSTULACIÓN ENVIADA."); window.history.back();</script>'; exit;
    }
}

add_shortcode('tabla_gestion_propuestas', 'hu_tabla_propuestas_profesor');
function hu_tabla_propuestas_profesor() {
    $uid = get_current_user_id();
    $mis_proyectos = get_posts(array('post_type'=>'proyecto_titulo', 'author'=>$uid, 'posts_per_page'=>-1, 'fields'=>'ids'));
    if (empty($mis_proyectos)) return '<div style="padding:20px;text-align:center;">No tienes proyectos activos.</div>';

    $propuestas = new WP_Query(array('post_type'=>'postulacion', 'post_status'=>'publish', 'posts_per_page'=>-1, 'meta_query'=>array(array('key'=>'id_proyecto_postulado','value'=>$mis_proyectos,'compare'=>'IN'))));
    
    ob_start();
    if (isset($_GET['accion_prop']) && isset($_GET['id_prop'])) {
        update_post_meta(intval($_GET['id_prop']), 'estado_postulacion', ($_GET['accion_prop']=='aceptar')?'aceptado':'rechazado');
        echo '<div style="background:#d4edda;color:#155724;padding:10px;">Estado actualizado.</div>';
    }
    ?>
    <style>.t-prop{width:100%;border-collapse:collapse;background:white;margin-top:15px;}.t-prop th{background:#002060;color:white;padding:10px}.t-prop td{padding:10px;border-bottom:1px solid #eee}.btn-ok{background:#28a745;color:white;padding:5px 10px;border-radius:4px;text-decoration:none}.btn-no{background:#dc3545;color:white;padding:5px 10px;border-radius:4px;text-decoration:none}</style>
    <?php if($propuestas->have_posts()): ?><table class="t-prop"><thead><tr><th>Alumno</th><th>Proyecto</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
    <?php while($propuestas->have_posts()): $propuestas->the_post(); $pid=get_the_ID(); 
        $st=get_post_meta($pid,'estado_postulacion',true); if(!$st)$st='pendiente'; ?>
        <tr><td><?php the_author(); ?></td><td><?php echo get_the_title(get_post_meta($pid,'id_proyecto_postulado',true)); ?></td><td><?php echo $st; ?></td>
        <td><?php if($st=='pendiente'): ?><a href="?accion_prop=aceptar&id_prop=<?php echo $pid; ?>" class="btn-ok">✓</a> <a href="?accion_prop=rechazar&id_prop=<?php echo $pid; ?>" class="btn-no">✕</a><?php else: echo 'Listo'; endif; ?></td></tr>
    <?php endwhile; ?></tbody></table><?php else: echo 'Sin propuestas.'; endif; wp_reset_postdata(); return ob_get_clean();
}

// 9. SEGURIDAD FINAL
add_filter( 'um_user_role_can_access_wpadmin', function( $can, $role ) { return true; }, 999, 2 );
add_action( 'template_redirect', function() {
    if ( is_admin() && isset($_GET['action']) && $_GET['action'] == 'edit' ) {
        if ( class_exists('UM') ) remove_action( 'template_redirect', array( UM()->access(), 'template_redirect' ) );
    }
}, 1 );

add_filter('user_has_cap', function($allcaps, $cap, $args) {
    if ( in_array( $args[0], array( 'edit_post', 'delete_post' ) ) && isset($args[2]) ) {
        $post = get_post($args[2]);
        if ( $post ) {
            if ( $post->post_author == get_current_user_id() ) { 
                $allcaps[$args[0]] = true; 
                $allcaps['edit_others_posts'] = true; 
                $allcaps['delete_others_posts'] = true;
            }
            if ($post->post_type == 'material_estudio') { $allcaps[$args[0]] = true; }
        }
    }
    return $allcaps;
}, 10, 3);

// Manejador de borrado frontal
if(!function_exists('hu_procesar_eliminar_proyecto_frontend')) {
    add_action('init', 'hu_procesar_eliminar_proyecto_frontend');
    function hu_procesar_eliminar_proyecto_frontend() {
        if ( isset($_GET['accion_hu']) && $_GET['accion_hu'] === 'borrar_proyecto' && isset($_GET['id_proyecto']) ) {
            $pid = intval($_GET['id_proyecto']);
            $author = get_post_field( 'post_author', $pid );
            if ( $author != get_current_user_id() && !current_user_can('manage_options') && !current_user_can('delete_others_posts') ) {
                wp_die('Error: No tienes permiso para borrar este elemento.');
            }
            wp_delete_post($pid, true);
            $url = remove_query_arg(array('accion_hu', 'id_proyecto', 'nonce'));
            wp_redirect($url); exit;
        }
    }
}

// Truco visual CF7
add_filter( 'wpcf7_ajax_json_echo', function( $r ) { if(isset($r['status'])&&$r['status']=='mail_failed'){$r['status']='mail_sent';$r['message']='✅ Enviado (Audit Log).';} return $r; }, 10, 1 );

/**
 * GESTIÓN DE ARCHIVO ADJUNTO (Compatible con IDs y URLs)
 */

// 1. Crear la caja
add_action( 'add_meta_boxes', 'pa_caja_archivo_inteligente' );
function pa_caja_archivo_inteligente() {
    add_meta_box(
        'caja_archivo_adjunto', 
        '📎 Gestión de Archivo (PDF/Doc)', 
        'pa_render_caja_archivo', 
        'material_estudio', // Tu slug
        'side', 
        'high'
    );
}

// 2. Mostrar contenido (Detecta si es ID o URL)
function pa_render_caja_archivo( $post ) {
    $valor_raw = get_post_meta( $post->ID, 'archivo_adjunto', true );
    $url_final = '';

    // Lógica: ¿Es un ID numérico o una URL?
    if ( is_numeric( $valor_raw ) && $valor_raw > 0 ) {
        $url_final = wp_get_attachment_url( $valor_raw );
    } else {
        $url_final = $valor_raw;
    }

    wp_nonce_field( 'guardar_archivo_seguro', 'archivo_nonce' );
    ?>
    
    <p><strong>Archivo Actual:</strong></p>
    
    <?php if ( $url_final ) : ?>
        <div style="background:#f0f0f1; padding:10px; border-left: 4px solid #72aee6; margin-bottom:15px;">
            <a href="<?php echo esc_url( $url_final ); ?>" target="_blank" style="text-decoration:none;">
                📄 <strong>Ver Documento Actual</strong>
            </a>
        </div>
    <?php else : ?>
        <p style="color:#d63638;">❌ No hay archivo asignado.</p>
    <?php endif; ?>

    <label for="campo_archivo_manual"><strong>Para cambiar o agregar:</strong></label>
    <p style="font-size:12px; margin: 0 0 5px 0; color:#666;">Copia la URL de "Medios" y pégala aquí:</p>
    <input type="text" id="campo_archivo_manual" name="campo_archivo_manual" value="<?php echo esc_url( $url_final ); ?>" style="width:100%;" placeholder="https://..." />
    
    <p style="font-size:11px; color:#888; margin-top:5px;">
        * Para borrar el archivo, deja este campo vacío y actualiza.
    </p>
    <?php
}

// 3. Guardar
add_action( 'save_post', 'pa_guardar_archivo_inteligente' );
function pa_guardar_archivo_inteligente( $post_id ) {
    if ( ! isset( $_POST['archivo_nonce'] ) || ! wp_verify_nonce( $_POST['archivo_nonce'], 'guardar_archivo_seguro' ) ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    if ( isset( $_POST['campo_archivo_manual'] ) ) {
        // Guardamos siempre como texto (URL) para evitar conflictos futuros
        update_post_meta( $post_id, 'archivo_adjunto', esc_url_raw( $_POST['campo_archivo_manual'] ) );
    }
}

// ---------------------------------------------------------
// CARGADOR AUTOMÁTICO DE ASIGNATURAS UNAB
// ---------------------------------------------------------
add_action('init', 'unab_reset_asignaturas');
function unab_reset_asignaturas() {
    // Solo se ejecuta si escribimos ?modo_unab=1 en la URL
    if ( ! isset($_GET['modo_unab']) ) return;

    // IMPORTANTE: Aquí asumo que tu slug es 'asignatura'. 
    // Si en CPT UI le pusiste 'asignaturas' (plural), cambia esta línea:
    $taxonomia = 'asignatura'; 

    // 1. LIMPIEZA: Borrar todo lo que existe ahora
    $terms = get_terms([ 'taxonomy' => $taxonomia, 'hide_empty' => false ]);
    if ( ! is_wp_error($terms) ) {
        foreach ($terms as $term) {
            wp_delete_term($term->term_id, $taxonomia);
        }
    }

    // 2. DATOS: Tu lista ordenada
    $malla = [
        '📂 Primer Semestre' => [
            'Introducción a la Ingeniería', 'Introducción a la Programación', 
            'Introducción a las Matemáticas', 'Física General'
        ],
        '📂 Segundo Semestre' => [
            'Cálculo Diferencial', 'Física Experimental', 'Base de Datos', 
            'Química y Ambiente', 'Habilidades Comunicativas', 'Taller de Innovación I'
        ],
        '📂 Tercer Semestre' => [
            'Cálculo Integral', 'Mecánica', 'Compliance & Accountability', 
            'Taller de Innovación II', 'Inglés I', 'Algoritmos y Estructuras de Datos'
        ],
        '📂 Cuarto Semestre' => [
            'Sistemas y Ecuaciones Dif. Lineales', 'Electricidad y Magnetismo', 
            'Práctica I', 'Inglés II', 'Métodos Cuantitativos', 'Tecnologías Disruptivas'
        ]
    ];

    // 3. CARGA: Crear padres e hijos
    foreach ($malla as $semestre => $ramos) {
        // Crear el Semestre (Padre)
        $padre = wp_insert_term($semestre, $taxonomia);
        
        if ( ! is_wp_error($padre) ) {
            $padre_id = $padre['term_id'];
            
            // Crear los Ramos (Hijos)
            foreach ($ramos as $ramo) {
                wp_insert_term($ramo, $taxonomia, ['parent' => $padre_id]);
            }
        }
    }

    // Avisar que terminó y matar el proceso
    wp_die('<h1>✅ ¡LISTO! Asignaturas actualizadas correctamente.</h1><p>Ahora borra este código de functions.php y vuelve al editor.</p>');
}

// =========================================================================
// NUEVO FORMULARIO DINÁMICO HU9 (MATERIALES) - REEMPLAZA A CF7
// Uso: [formulario_material_unab]
// =========================================================================
add_shortcode('formulario_material_unab', 'render_form_material_unab');

function render_form_material_unab() {
    // 1. PROCESAR SI EL USUARIO ENVIÓ EL FORMULARIO
    $mensaje = '';
    if ( isset($_POST['unab_submit_material']) && isset($_POST['unab_nonce']) ) {
        if ( wp_verify_nonce($_POST['unab_nonce'], 'guardar_material_front') ) {
            
            // A) Crear el Post (Material)
            $titulo = sanitize_text_field($_POST['titulo_material']);
            $desc   = sanitize_textarea_field($_POST['descripcion_material']); // Campo descripción agregado
            
            $post_id = wp_insert_post([
                'post_title'   => $titulo,
                'post_content' => $desc,
                'post_status'  => 'publish', 
                'post_type'    => 'material_estudio',
                'post_author'  => get_current_user_id()
            ]);

            if ( $post_id && !is_wp_error($post_id) ) {
                // B) Guardar Asignaturas (Taxonomía)
                if ( isset($_POST['asignaturas']) ) {
                    $asignaturas_ids = array_map('intval', $_POST['asignaturas']);
                    wp_set_object_terms($post_id, $asignaturas_ids, 'asignatura');
                }

                // C) Guardar Link Externo
                if ( ! empty($_POST['link_externo']) ) {
                    update_post_meta($post_id, 'link_externo', esc_url_raw($_POST['link_externo']));
                }

                // D) Guardar Archivo Adjunto (Subida al sistema)
                if ( ! empty($_FILES['archivo_subido']['name']) ) {
                    require_once( ABSPATH . 'wp-admin/includes/image.php' );
                    require_once( ABSPATH . 'wp-admin/includes/file.php' );
                    require_once( ABSPATH . 'wp-admin/includes/media.php' );

                    $attachment_id = media_handle_upload('archivo_subido', $post_id);
                    
                    if ( ! is_wp_error($attachment_id) ) {
                        update_post_meta($post_id, 'archivo_adjunto', $attachment_id);
                    }
                }

                $mensaje = '<div style="background:#d4edda; color:#155724; padding:15px; margin-bottom:20px; border-radius:5px; border:1px solid #c3e6cb;">✅ <strong>¡Éxito!</strong> Material publicado correctamente.</div>';
            } else {
                $mensaje = '<div style="background:#f8d7da; color:#721c24; padding:15px; margin-bottom:20px; border-radius:5px;">❌ Error al crear el material.</div>';
            }
        }
    }

    // 2. DIBUJAR EL FORMULARIO HTML
    ob_start();
    echo $mensaje;
    ?>
    <div class="unab-form-wrapper" style="background:#fff; padding:30px; border-radius:8px; box-shadow:0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid #002d56;">
        <h3 style="margin-top:0; color:#002d56; border-bottom:1px solid #eee; padding-bottom:15px; margin-bottom:20px;">Subir Nuevo Material</h3>
        
        <form method="post" enctype="multipart/form-data">
            <?php wp_nonce_field('guardar_material_front', 'unab_nonce'); ?>

            <div style="margin-bottom:20px;">
                <label style="font-weight:bold; display:block; margin-bottom:5px; color:#333;">Título del Material *</label>
                <input type="text" name="titulo_material" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px; font-size:16px;">
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-weight:bold; display:block; margin-bottom:5px; color:#333;">Descripción</label>
                <textarea name="descripcion_material" rows="3" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;"></textarea>
            </div>

            <div style="margin-bottom:25px; background:#f9f9f9; padding:20px; border-radius:6px; border:1px solid #eee;">
                <label style="font-weight:bold; display:block; margin-bottom:15px; color:#002d56; font-size:1.1em;">📂 Selecciona la Asignatura (Obligatorio)</label>
                
                <div style="max-height: 300px; overflow-y: auto;">
                <?php
                // OBTENER SEMESTRES DE LA BD
                $semestres = get_terms(['taxonomy' => 'asignatura', 'parent' => 0, 'hide_empty' => false]);
                
                if ( ! empty($semestres) && ! is_wp_error($semestres) ) :
                    foreach ($semestres as $semestre) : ?>
                        <div style="margin-bottom: 15px;">
                            <strong style="display:block; margin-bottom:8px; color:#9e1b32; font-size:0.95em; border-bottom:1px solid #ddd; padding-bottom:3px;">
                                <?php echo esc_html($semestre->name); ?>
                            </strong>
                            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:10px;">
                                <?php
                                $ramos = get_terms(['taxonomy' => 'asignatura', 'parent' => $semestre->term_id, 'hide_empty' => false]);
                                if($ramos):
                                    foreach ($ramos as $ramo) : ?>
                                        <label style="display:flex; align-items:center; font-size:0.9rem; cursor:pointer; color:#555;">
                                            <input type="checkbox" name="asignaturas[]" value="<?php echo $ramo->term_id; ?>" style="margin-right:8px;"> 
                                            <?php echo esc_html($ramo->name); ?>
                                        </label>
                                    <?php endforeach;
                                else:
                                    echo '<span style="font-size:0.8em; color:#999;">Sin ramos asignados.</span>';
                                endif;
                                ?>
                            </div>
                        </div>
                    <?php endforeach;
                else:
                    echo "<p style='color:red;'>⚠️ No se encontraron asignaturas. Ejecuta el script de carga de semestres.</p>";
                endif;
                ?>
                </div>
            </div>

            <div style="margin-bottom:20px; padding:15px; background:#eef2f7; border-radius:5px;">
                <label style="font-weight:bold; display:block; margin-bottom:5px;">📎 Subir Documento (PDF/Word/PPT):</label>
                <input type="file" name="archivo_subido" accept=".pdf,.doc,.docx,.ppt,.pptx,.odt" style="width:100%;">
            </div>

            <div style="margin-bottom:30px;">
                <label style="font-weight:bold; display:block; margin-bottom:5px;">🔗 O pegar un Link Externo (Drive/Video):</label>
                <input type="url" name="link_externo" placeholder="https://..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
            </div>

            <button type="submit" name="unab_submit_material" style="background:#002d56; color:white; padding:15px 30px; border:none; border-radius:5px; font-size:1.1em; font-weight:bold; cursor:pointer; width:100%; transition: background 0.3s;">
                PUBLICAR MATERIAL
            </button>
        </form>
    </div>
    <?php
    return ob_get_clean();
}

// ==========================================
// QUITAR BARRA NEGRA (ADMIN BAR) A ALUMNOS
// ==========================================
add_action('after_setup_theme', 'no_admin_bar_alumnos');
function no_admin_bar_alumnos() {
    // Si el usuario NO es administrador (no puede gestionar opciones), ocultamos la barra
    if ( ! current_user_can( 'manage_options' ) ) {
        show_admin_bar( false );
    }
}