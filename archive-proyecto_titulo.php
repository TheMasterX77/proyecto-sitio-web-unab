<?php
/**
 * Template Name: CPT Archive - Proyectos de Título
 * Propósito: Listado dinámico de proyectos usando el diseño de tarjetas del alumno.
 * Importante: Este código reemplaza el Loop nativo del tema "Business Incubator".
 */
get_header(); // 1. Incluye el encabezado de tu tema

// 2. CONTENEDORES DEL TEMA Y TÍTULO DE ARCHIVO (Tomado de tu archivo original)
?>
<div class="box-image">
    <div class="single-page-img"></div>
      <div class="page-header">
           <h1 class="entry-title">Proyectos de Título Disponibles</h1>
           </div>
</div>

<div class="container">
    <div id="content" class="contentsecwrap">
        
        <div class="full">
            <div class="postsec-list">
                
                <div class="alumno-dashboard" style="max-width: 900px; margin: 0 auto; text-align: center;">
                    <h2>Vista del Alumno</h2>
                    <p>Revisa las propuestas subidas por los docentes.</p>
                </div>

                <div class="proyectos-lista">
                    <?php
                    // El WordPress Loop ya está listo para el CPT
                    if ( have_posts() ) :
                        while ( have_posts() ) : the_post(); 
                            // Cargar campos ACF
                            $desc_breve = get_field('descripcion_breve');
                            ?>
                            
                            <div class="proyecto-item">
                                <h3><?php the_title(); ?></h3> 
                                <p><strong>Autor:</strong> <?php the_author(); ?> (Docente)</p>
                                <p><strong>Fecha de Publicación:</strong> <?php echo get_the_date('Y'); ?></p>
                                
                                <?php if ($desc_breve) : ?>
                                    <p><strong>Resumen:</strong> <?php echo esc_html($desc_breve); ?></p>
                                <?php endif; ?>

                                <a href="<?php the_permalink(); ?>" target="_blank">Ver detalles y requisitos</a>
                            </div>
                            
                            <?php
                        endwhile;
                    else :
                        // Si no hay proyectos
                        echo '<div class="proyecto-item"><p>Aún no hay propuestas de proyectos de título publicadas por los docentes.</p></div>';
                    endif;
                    ?>
                </div>
                </div>
        </div>
        </div>
</div>

<style>
.proyectos-lista {
    display: flex;
    flex-direction: column;
    gap: 20px;
    max-width: 900px;
    margin: 20px auto;
}
.proyecto-item {
    padding: 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
    background-color: #f9f9f9;
}
.proyecto-item h3 {
    margin-top: 0;
    color: #002060; /* azul UNAB */
}
.proyecto-item a {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 15px;
    background-color: #002060;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
}
.proyecto-item a:hover {
    background-color: #0041a5;
}
</style>

<?php get_footer(); // 3. Incluye el footer ?>