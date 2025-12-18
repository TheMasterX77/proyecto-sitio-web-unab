<?php
/**
 * Plantilla para Material de Estudio (single-material_estudio.php)
 * Corrección de Zoom y Sidebar
 */

get_header(); ?>

<style>
    /* 1. Ocultar la barra lateral (Sidebar) de Business Incubator */
    #secondary, .sidebar-main, .widget-area, #sidebar {
        display: none !important;
    }

    /* 2. Forzar que el contenido ocupe el espacio que dejó la sidebar */
    #primary, .content-area, .site-main {
        width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* 3. Estilos del diseño del Material */
    .material-wrapper {
        background-color: #f4f6f8;
        padding-bottom: 50px;
        min-height: 80vh; /* Para que no se vea cortado si hay poco contenido */
    }
    
    .material-hero {
        background-color: #002d56; /* Azul UNAB */
        color: white;
        padding: 40px 15px; /* Padding más controlado */
        text-align: center;
    }

    .material-hero h1 {
        color: white !important;
        font-size: 2rem; /* Bajamos de 2.5 a 2.0 para quitar efecto zoom */
        margin: 0 0 10px 0;
        line-height: 1.2;
    }

    .material-meta {
        color: #dbeaff;
        font-size: 0.9rem;
    }

    /* La "hoja" blanca donde va el contenido */
    .material-content-box {
        max-width: 900px; /* Ancho máximo fijo para lectura cómoda */
        margin: -30px auto 0;
        background: white;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        font-size: 1rem; /* Tamaño de letra estándar */
        line-height: 1.6;
        color: #333;
        position: relative;
    }

    /* Botón flotante para editar */
    .admin-edit-btn {
        display: inline-block;
        margin-top: 15px;
        background: #9e1b32;
        color: white;
        padding: 6px 15px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: bold;
    }
    .admin-edit-btn:hover {
        background: #7a1526;
        color: white;
        text-decoration: none;
    }
</style>

<div class="material-wrapper">
    
    <div class="material-hero">
        <h1><?php the_title(); ?></h1>
        <div class="material-meta">
            Publicado el <?php the_time('d/m/Y'); ?>
        </div>
        
        <?php if ( current_user_can( 'edit_posts' ) ) : ?>
            <a href="<?php echo get_edit_post_link(); ?>" class="admin-edit-btn">
                ✏️ Editar
            </a>
        <?php endif; ?>
    </div>

    <div class="material-content-box">
        <?php
        while ( have_posts() ) :
            the_post();
            the_content();
// -----------------------------------------------------------
        // LÓGICA DE DESCARGA
        // -----------------------------------------------------------
        $data_archivo = get_post_meta( get_the_ID(), 'archivo_adjunto', true );
        $link_descarga = '';

        if ( is_numeric( $data_archivo ) ) {
            $link_descarga = wp_get_attachment_url( $data_archivo );
        } else {
            $link_descarga = $data_archivo;
        }

        if ( ! empty( $link_descarga ) ) : ?>
            
            <div style="margin-top: 50px; text-align: center; border-top: 2px solid #f0f0f0; padding-top: 40px;">
                <h3 style="margin-bottom: 20px; color: #333; font-size: 1.4rem;">Material Disponible</h3>
                
                <a href="<?php echo esc_url( $link_descarga ); ?>" download class="btn-unab-descarga">
                    <span style="margin-right:8px;">📥</span> Descargar Documento
                </a>
            </div>
            
            <style>
                .btn-unab-descarga {
                    background-color: #9e1b32; /* Rojo UNAB */
                    color: #ffffff !important;
                    padding: 18px 40px;
                    border-radius: 6px;
                    text-decoration: none;
                    font-weight: bold;
                    font-size: 1.1rem;
                    display: inline-block;
                    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                    transition: all 0.3s ease;
                }
                .btn-unab-descarga:hover {
                    background-color: #7a1526;
                    transform: translateY(-2px);
                    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
                }
            </style>

        <?php endif; 
        endwhile;
        ?>
    </div>

</div>

<?php get_footer(); ?>
