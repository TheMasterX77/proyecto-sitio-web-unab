<?php
/**
 * Template Name: Single Proyecto Título (Diseño Robusto Institucional)
 * Description: Diseño con peso visual, fondos sutiles y tipografía destacada.
 */

get_header(); ?>

<style>
    /* 1. EL FONDO DE LA PÁGINA */
    .project-wrapper {
        background-color: #eaeff2;
        background-image: linear-gradient(to bottom, #eaeff2 0%, #f2f4f6 100%);
        padding: 60px 0;
        min-height: 80vh;
    }

    /* 2. LA TARJETA PRINCIPAL */
    .project-robust-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden; 
        box-shadow: 0 15px 35px rgba(0, 32, 96, 0.1); 
        border-top: 8px solid #002060;
        border-bottom: 8px solid #e00f47;
        max-width: 1000px;
        margin: 0 auto;
    }

    /* 3. ENCABEZADO */
    .card-header-section {
        background-color: #f8f9fa;
        border-bottom: 1px solid #e1e4e8;
        padding: 40px 50px; 
    }

    /* 4. TÍTULO */
    .robust-title {
        color: #002060;
        font-size: 2.8rem; 
        font-weight: 800; 
        line-height: 1.1;
        margin-bottom: 20px;
        letter-spacing: -0.5px;
        text-transform: uppercase;
    }

    /* 5. METADATOS */
    .meta-row { display: flex; gap: 20px; flex-wrap: wrap; }
    .meta-tag {
        background-color: #fff;
        border: 1px solid #d1d9e6;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 600;
        color: #555;
        font-size: 0.95rem;
        display: inline-flex; align-items: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    }
    .meta-tag i { color: #e00f47; margin-right: 10px; font-size: 1.1em; }

    /* 6. CONTENIDO */
    .card-body-section { padding: 50px; }
    .robust-content h2 {
        color: #002060; font-size: 1.8rem; font-weight: 700; margin-top: 10px; margin-bottom: 20px;
        padding-bottom: 10px; border-bottom: 2px solid #eee; display: inline-block; padding-right: 20px;
    }
    .robust-content p, .robust-content li {
        font-size: 1.1rem; line-height: 1.8; color: #333; margin-bottom: 20px;
    }

    /* 7. BARRA DE ACCIÓN */
    .action-bar {
        background-color: #002060; padding: 25px 40px; margin-top: 40px; border-radius: 10px;
        display: flex; justify-content: space-between; align-items: center;
        box-shadow: 0 10px 20px rgba(0, 32, 96, 0.2);
    }
    .action-text h4 { color: #fff !important; margin: 0; font-size: 1.3rem; font-weight: 700; }
    .action-text p { color: rgba(255,255,255,0.7); margin: 5px 0 0 0; font-size: 0.95rem; }
    .btn-robust-download {
        background-color: #e00f47; color: white !important; padding: 15px 35px; border-radius: 5px; 
        text-decoration: none; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; 
        transition: all 0.3s; border: 2px solid #e00f47;
    }
    .btn-robust-download:hover { background-color: transparent; color: #e00f47 !important; border-color: #e00f47; }

    .alert-pending {
        margin-top: 30px; padding: 20px; background-color: #fff3cd; border-left: 6px solid #ffc107;
        color: #856404; font-weight: 500; border-radius: 4px;
    }
    
    /* BOTÓN POSTULAR */
    .postular-section {
        margin-top: 40px; 
        padding-top: 30px; 
        border-top: 2px dashed #e1e4e8; 
        text-align: center;
    }
    .btn-postular {
        background-color: #28a745; 
        color: white;
        padding: 15px 40px;
        border: none;
        border-radius: 50px;
        font-weight: 800;
        cursor: pointer;
        font-size: 1.1rem;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
        text-decoration: none;
        display: inline-block;
        transition: transform 0.2s;
    }
    .btn-postular:hover {
        background-color: #218838;
        transform: translateY(-2px);
        color: white;
    }

    @media (max-width: 768px) {
        .card-header-section, .card-body-section { padding: 30px 20px; }
        .robust-title { font-size: 2rem; }
        .action-bar { flex-direction: column; text-align: center; gap: 20px; }
    }
</style>

<div class="box-image">
    <div class="single-page-img"></div>
    <div class="page-header">
        <h2>Detalle del Proyecto</h2> 
        <span><?php if(function_exists('business_incubator_the_breadcrumb')) { business_incubator_the_breadcrumb(); } ?></span>
    </div> 
</div>

<div class="project-wrapper">
    <div class="container">
        
        <?php while ( have_posts() ) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" class="project-robust-card">
                
                <div class="card-header-section">
                    <h1 class="robust-title"><?php the_title(); ?></h1>
                    
                    <div class="meta-row">
                        <div class="meta-tag">
                            <i class="fa fa-user-tie"></i> 
                            <span>Prof. Guía: <?php the_author(); ?></span>
                        </div>
                        <div class="meta-tag">
                            <i class="fa fa-calendar-alt"></i> 
                            <span>Publicado: <?php echo get_the_date('d/m/Y'); ?></span>
                        </div>
                    </div>
                </div>

                <div class="card-body-section">
                    
                    <div class="robust-content">
                        <?php the_content(); ?>
                    </div>

                    <?php 
                    $url_descarga = '';
                    if ( get_post_type() == 'proyecto_titulo' && function_exists('get_field') ) {
                        $campo_archivo = get_field('documento_propuesta');
                        if ( $campo_archivo ) {
                             if ( is_numeric($campo_archivo) ) { $url_descarga = wp_get_attachment_url($campo_archivo); } 
                             elseif ( is_array($campo_archivo) && isset($campo_archivo['url']) ) { $url_descarga = $campo_archivo['url']; } 
                             elseif ( is_string($campo_archivo) ) { $url_descarga = $campo_archivo; }
                        }
                    } 
                    ?>

                    <?php if ( !empty($url_descarga) ) { ?>
                        <div class="action-bar">
                            <div class="action-text">
                                <h4><i class="fa fa-file-pdf" style="margin-right:8px;"></i> Documento Oficial Disponible</h4>
                                <p>Revisa la propuesta formal detallada.</p>
                            </div>
                            <a href="<?php echo esc_url($url_descarga); ?>" target="_blank" class="btn-robust-download">
                                DESCARGAR AHORA <i class="fa fa-arrow-right" style="margin-left:8px;"></i>
                            </a>
                        </div>
                    <?php } else { ?>
                        <div class="alert-pending">
                            <i class="fa fa-info-circle" style="margin-right: 10px; font-size: 1.2em;"></i>
                            Documento oficial pendiente de carga.
                        </div>
                    <?php } ?>

                    <?php 
                    $user = wp_get_current_user();
                    $roles = (array) $user->roles;
                    // Mostramos si está logueado Y NO es profesor (ni normal ni UM)
                    if ( is_user_logged_in() && !in_array('profesor', $roles) && !in_array('um_profesor', $roles) ): 
                    ?>
                        <div class="postular-section">
                            <h4 style="color:#002060; margin-bottom:15px;">¿Te interesa este proyecto?</h4>
                            <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                                <input type="hidden" name="action" value="procesar_postulacion_alumno">
                                <input type="hidden" name="id_proyecto" value="<?php the_ID(); ?>">
                                <button type="submit" class="btn-postular">
                                    ✅ QUIERO POSTULAR A ESTE PROYECTO
                                </button>
                            </form>
                            <p style="font-size:0.9rem; color:#666; margin-top:10px;">Al hacer clic, se enviará una solicitud al profesor guía.</p>
                        </div>
                    <?php endif; ?>

                </div></article>

        <?php endwhile; ?>

    </div>
</div>

<?php get_footer(); ?>