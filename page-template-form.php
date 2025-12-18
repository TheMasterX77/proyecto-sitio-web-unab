<?php
/**
 * Template Name: Formulario HU6 - Propuesta de Título
 * Template Post Type: page
 * Propósito: Bypass el bloqueo del editor de WordPress para ejecutar el formulario PHP.
 * MODIFICADO: Estilo visual premium aplicado.
 */
get_header(); // Incluye el encabezado
?>

<!-- Estilos CSS PREMIUM para el Formulario -->
<style>
    /* 1. Reset Básico y Tipografía Limpia */
    .form-container, .form-container * {
        box-sizing: border-box;
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; /* Fuente profesional */
    }

    /* 2. Contenedor Principal (Efecto de Tarjeta) */
    .form-container {
        max-width: 700px;
        margin: 50px auto;
        padding: 40px;
        background: #ffffff;
        border-radius: 12px;
        /* Sombra suave y elegante */
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); 
        border-top: 5px solid #002060; /* Toque de color institucional */
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #333;
        font-size: 2em;
        font-weight: 300; /* Fuente ligera para un look moderno */
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
    }

    /* 3. Estilo de Etiquetas */
    .form-container label {
        display: block;
        margin-top: 20px;
        margin-bottom: 8px;
        font-size: 0.95em;
        font-weight: 600;
        color: #555;
    }

    /* 4. Estilo de Inputs y Textareas */
    .form-container input[type="text"],
    .form-container textarea,
    .form-container input[type="file"] {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 1em;
        transition: border-color 0.3s, box-shadow 0.3s;
        background-color: #f9f9f9;
    }

    .form-container textarea {
        resize: vertical;
        min-height: 120px;
    }

    /* Efecto de Enfoque (Focus) Profesional */
    .form-container input[type="text"]:focus,
    .form-container textarea:focus {
        border-color: #002060; /* Color primario al enfocar */
        box-shadow: 0 0 0 3px rgba(0, 32, 96, 0.1); /* Sombra de enfoque sutil */
        outline: none;
        background-color: #fff;
    }

    /* 5. Botón de Envío */
    .submit-button {
        width: 100%;
        padding: 15px;
        margin-top: 40px;
        background-color: #002060; /* Azul oscuro profesional */
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 1.1em;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.3s, transform 0.1s;
        /* Sombra en el botón para darle profundidad */
        box-shadow: 0 4px 15px rgba(0, 32, 96, 0.3);
    }

    .submit-button:hover {
        background-color: #003399; /* Tono más claro al pasar el ratón */
        transform: translateY(-2px); /* Pequeño lift para efecto interactivo */
    }
    
    /* 6. Adaptabilidad (Responsividad simple) */
    @media (max-width: 768px) {
        .form-container {
            margin: 20px 10px;
            padding: 20px;
        }
    }
</style>

<div class="container">
    <div id="content" class="contentsecwrap">
        <div class="full">
            <section class="site-main">

                <div class="form-container">
                    <!-- Se mantiene el cambio clave de enctype -->
                    <form id="submission-form" method="POST" action="" enctype="multipart/form-data"> 
                        <h2>Ingresar Propuesta de Título</h2>

                        <label for="project_name">Nombre del Proyecto (Obligatorio)</label>
                        <input type="text" id="project_name" name="project_name" required>

                        <label for="desc_breve">Descripción Breve (Obligatorio)</label>
                        <textarea id="desc_breve" name="desc_breve" rows="10" required></textarea>

                        <label for="requirements">Requisitos (Obligatorio)</label>
                        <textarea id="requirements" name="requirements" rows="10" required></textarea>

                        <label for="info_relevante">Información Relevante (Opcional)</label>
                        <textarea id="info_relevante" name="info_relevante" rows="5"></textarea>

                        <!-- Campo de Subida de Archivo -->
                        <label for="documento_propuesta">Subir Documento de Propuesta (PDF, Word, etc.)</label>
                        <input type="file" id="documento_propuesta" name="documento_propuesta" accept=".pdf, .doc, .docx, .odt">

                        <input type="hidden" name="action" value="submit_project_proposal">
                        
                        <?php wp_nonce_field( 'project_submission_action', '_wpnonce_project' ); ?>

                        <button type="submit" name="submit_proposal" class="submit-button">INGRESAR PROYECTO</button>
                    </form>
                </div>

            </section>
        </div>
    </div>
</div>
<?php get_footer(); // Incluye el pie de página ?>
