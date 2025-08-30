<?php

/****
 * Acumec Child Theme Functions and Definitions
 * Author: Romain Fourel / Web-byrom
 * Version: 1.0.1
 * 
 * 
 * 
 * 
 * 
 */
defined( 'ABSPATH' ) || exit;

// Enqueue parent theme styles
if ( ! function_exists( 'acumec_child_enqueue_styles' ) ) :
    function acumec_child_enqueue_styles() {
        wp_enqueue_style( 'acumec-style', get_template_directory_uri() . '/style.css' );
        wp_enqueue_style( 'acumec-child-style', get_stylesheet_directory_uri() . '/style.css', array( 'acumec-style' ), wp_get_theme()->get('Version') );
    }
endif;
add_action( 'wp_enqueue_scripts', 'acumec_child_enqueue_styles' );

/***
 * Assurez-vous que le thème parent est chargé avant d'exécuter les fonctions du thème enfant.
 * Cela est généralement géré par WordPress, mais c'est une bonne pratique de le vérifier.
 */
// S'assurer que le fichier functions.php du thème parent est chargé
// (Ceci est une bonne pratique, même si WordPress le gère souvent)
//if ( file_exists( get_template_directory() . '/functions.php' ) ) {. <---- erreur fatal, double chargement ( parent -enfant)
//    require_once get_template_directory() . '/functions.php';
//}

/**
 * Désactiver le module breadcrumb-navxt de EF4-Framework
 * en modifiant l'option dans la base de données.
 */
function my_child_theme_disable_ef4_breadcrumb() {
    // Cette action doit être appelée plus tôt pour s'assurer que le module n'est pas chargé.
    // Utiliser 'init' avec une priorité élevée.
    $options = get_option('ef4_frames_use', []);

    // Si 'breadcrumb-navxt' est activé ('old' ou 'new'), on le désactive.
    if ( isset( $options['breadcrumb-navxt'] ) && !empty($options['breadcrumb-navxt']) ) {
        $options['breadcrumb-navxt'] = ''; // Désactiver en mettant une valeur vide
        update_option('ef4_frames_use', $options);
        // Pour débugger, tu peux ajouter error_log('EF4 Breadcrumb désactivé.');
    }
}
// Utiliser 'after_setup_theme' pour s'assurer que le thème et le framework sont un minimum chargés,
// mais avant que le framework ne charge tous ses modules.
add_action('after_setup_theme', 'my_child_theme_disable_ef4_breadcrumb', 5); // Priorité 5 pour s'exécuter tôt


/**
 * Surcharger la fonction acumec_page_title() pour utiliser le fil d'Ariane de Yoast SEO.
 * Cette fonction est généralement définie par le thème parent et appelée dans les modèles.
 * Si la fonction n'est pas "pluggable" (c'est-à-dire non enveloppée dans if (!function_exists())),
 * la seule façon de la surcharger est de la copier entièrement dans le thème enfant
 * SI et seulement SI le thème parent charge ses includes avec if (!function_exists()).
 * Sinon, il faut modifier directement les templates comme header.php.
 *
 * La trace d'erreur indique que acumec_page_title() est appelée directement.
 * Donc, la méthode la plus fiable est de modifier header.php dans le thème enfant.
 * C'est ce que nous allons faire.
 */

// Le code suivant est celui qui devrait être dans header.php de ton thème enfant :
/*Au lieu de: <?php acumec_page_title(); ?>*/
// Utilise:
// <?php
// if ( function_exists('yoast_breadcrumb') ) {
//    yoast_breadcrumb( '<div id="breadcrumbs">', '</div>' );
// }

/***
 * Modification de la fonction acumec_page_title 
 * 
 * 
 */
/**
 * Surcharger l'affichage du titre de page du thème parent pour intégrer Yoast SEO.
 * Cette fonction reproduit le comportement de acumec_page_title() du thème parent,
 * mais remplace l'appel à acumec_get_bread_crumb() par yoast_breadcrumb().
 */
if ( ! function_exists( 'acumec_child_custom_page_title' ) ) :
    function acumec_child_custom_page_title() {
        global $opt_theme_options, $opt_meta_options;
        $has_image = '';

        /* default. */
        $layout = '2';
        $bg_color = $image1 = $align = '';
        /* get theme options */
        if(is_page() && isset($opt_meta_options['page_title_enable']) && $opt_meta_options['page_title_enable']=='0') { 
            return; // Ne rien afficher si le titre de page est désactivé
        }

        if(isset($opt_theme_options['page_title_layout']))
            $layout = $opt_theme_options['page_title_layout'];

        if(isset($opt_theme_options['page_title_align']))
            $align = $opt_theme_options['page_title_align'];

         /* custom layout from page. */
        if(is_page() && !empty($opt_meta_options['page_title_enable']) && $opt_meta_options['page_title_enable']=='1' && !empty($opt_meta_options['page_title_layout']) && $opt_meta_options['page_title_layout'] > 1 ){
            $layout = $opt_meta_options['page_title_layout'];
            if (!empty($opt_meta_options['page_title_background_color'])) {
                $bg_color ='background-color: '. $opt_meta_options['page_title_background_color']['rgba'].';';
            }
            if(!empty($opt_meta_options['page_title_background_image'])){
                $image1 = "background-image: url(".esc_attr($opt_meta_options['page_title_background_image']['background-image']).");background-repeat:".$opt_meta_options['page_title_background_image']['background-repeat'].";background-size:".$opt_meta_options['page_title_background_image']['background-size'].";background-attachment:".$opt_meta_options['page_title_background_image']['background-attachment'].";background-position:".$opt_meta_options['page_title_background_image']['background-position']."; ";
            }           
        }

        /* custom layout from single */
        if(!is_page() && !empty($opt_theme_options['single_page_title_layout']) && $opt_theme_options['single_page_title_layout'] > 1){
            $layout = $opt_theme_options['single_page_title_layout'];
            if (!empty($opt_theme_options['single_page_title_background_color'])) {
                $bg_color = 'background-color: '.$opt_theme_options['single_page_title_background_color']['rgba'].';';
            }
            if (!empty($opt_theme_options['single_page_title_background_image']) ){
                $image1 = "background-image: url(".esc_attr($opt_theme_options['single_page_title_background_image']['background-image']).");background-repeat:".$opt_theme_options['single_page_title_background_image']['background-repeat'].";background-size:".$opt_theme_options['single_page_title_background_image']['background-size'].";background-attachment:".$opt_theme_options['single_page_title_background_image']['background-attachment'].";background-position:".$opt_theme_options['single_page_title_background_image']['background-position']."; ";
            }
        }

        ?>
        <div id="page-title" class="page-title <?php echo 'layout-'.esc_attr($layout);?>" style="<?php echo esc_attr($image1); ?>">
                <div class="bg-overlay" style="<?php echo esc_attr($bg_color); ?>"></div>
                <div class="page-title-content <?php  echo esc_html($has_image); ?>">
                    <div class="container">
                        <div class="row">
                        <?php switch ($layout){
                            case '2':?>                        
                                    <div class=" col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                        <div class="page-title-wrap <?php echo esc_attr($align);?>">
                                            <div class="page-title-text">
                                                <h1><?php acumec_get_page_title(); ?></h1>
                                            </div> 
                                            <div class="breadcrumb-text">
                                                <?php
                                                // NOUVEL APPEL : FIL D'ARIANE YOAST SEO
                                                if ( function_exists('yoast_breadcrumb') ) {
                                                    yoast_breadcrumb( '<div id="breadcrumbs">', '</div>' );
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                        <?php break;
                            case '3':?>
                                        <div class=" col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                            <div class="page-title-wrap <?php echo esc_attr($align); ?> ">
                                                <div class="breadcrumb-text">
                                                    <?php
                                                    // NOUVEL APPEL : FIL D'ARIANE YOAST SEO
                                                    if ( function_exists('yoast_breadcrumb') ) {
                                                        yoast_breadcrumb( '<div id="breadcrumbs">', '</div>' );
                                                    }
                                                    ?>
                                                </div>
                                                <div class="page-title-text">
                                                    <h1><?php acumec_get_page_title(); ?></h1>
                                                </div> 
                                            </div>
                                        </div>
                        <?php break;
                             case '4':?>
                                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                            <div class="page-title-wrap <?php echo esc_attr($align);?> ">
                                                <div class="row">
                                                    <div id="page-title-text" class="page-title-text col-xs-12 col-sm-12 col-md-6 col-lg-6"><h1><?php acumec_get_page_title(); ?></h1></div>
                                                    <div id="breadcrumb-text" class="breadcrumb-text col-xs-12 col-sm-12 col-md-6 col-lg-6">
                                                        <div class="breadcrumb-wrap">
                                                            <?php
                                                            // NOUVEL APPEL : FIL D'ARIANE YOAST SEO
                                                            if ( function_exists('yoast_breadcrumb') ) {
                                                                yoast_breadcrumb( '<div id="breadcrumbs">', '</div>' );
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>         
                                            </div>
                                        </div>               
                        <?php break;
                            case '5':?>
                                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                            <div class="page-title-wrap <?php echo esc_attr($align);?> ">
                                                <div class="row">
                                                    <div id="breadcrumb-text" class="breadcrumb-text col-xs-12 col-sm-12 col-md-6 col-lg-6">
                                                        <div class="breadcrumb-wrap">
                                                            <?php
                                                            // NOUVEL APPEL : FIL D'ARIANE YOAST SEO
                                                            if ( function_exists('yoast_breadcrumb') ) {
                                                                yoast_breadcrumb( '<div id="breadcrumbs">', '</div>' );
                                                            }
                                                            ?>
                                                        </div></div>
                                                    <div id="page-title-text" class="page-title-text col-xs-12 col-sm-12 col-md-6 col-lg-6"><h1><?php acumec_get_page_title(); ?></h1></div>
                                                </div>         
                                            </div>
                                        </div>               
                        <?php break;
                            case '6':?>
                                        <div class=" col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                            <div class="page-title-wrap <?php echo esc_attr($align); ?> ">
                                                <div class="page-title-text">
                                                    <h1><?php acumec_get_page_title(); ?></h1>
                                                </div> 
                                            </div>
                                        </div>
                         <?php break;
                            case '7':?>
                                        <div class=" col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                            <div class="page-title-wrap <?php echo esc_attr($align); ?> ">
                                                <div class="breadcrumb-text">
                                                    <?php
                                                    // NOUVEL APPEL : FIL D'ARIANE YOAST SEO
                                                    if ( function_exists('yoast_breadcrumb') ) {
                                                        yoast_breadcrumb( '<div id="breadcrumbs">', '</div>' );
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                       <?php break;
                            default:
                                ?>
                                <div class=" col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                        <div class="page-title-wrap <?php echo esc_attr($align); ?>">
                                            <div class="breadcrumb-text">
                                                <?php
                                                // NOUVEL APPEL : FIL D'ARIANE YOAST SEO
                                                if ( function_exists('yoast_breadcrumb') ) {
                                                    yoast_breadcrumb( '<div id="breadcrumbs">', '</div>' );
                                                }
                                                ?>
                                            </div>
                                            <div class="page-title-text">
                                                <h1><?php acumec_get_page_title(); ?></h1>
                                            </div> 
                                        </div>
                                    </div>
                                <?php
                            break;
                        } ?>
                        </div>
                    </div>
                </div>

        </div><?php
    }
    ?>
<?php endif; // Fin de la fonction acumec_child_custom_page_title ?>
