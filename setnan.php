<?php

/**

 * Plugin Name: SETNAN - Plataforma de Cotações Industriais

 * Plugin URI: https://setnan.com

 * Description: Plataforma inteligente para cotações e orçamentos industriais

 * Version: 1.0.0

 * Author: SETNAN Team

 * License: GPL v2 or later

 */



// Prevenir acesso direto

if (!defined('ABSPATH')) {

    exit;

}



// Iniciar output buffering para evitar problemas de headers
if (!ob_get_level()) {
    ob_start();
}

// Definir constantes

define('SETNAN_VERSION', '1.0.78');

define('SETNAN_PLUGIN_URL', plugin_dir_url(__FILE__));

define('SETNAN_PLUGIN_PATH', plugin_dir_path(__FILE__));

define('SETNAN_PLUGIN_BASENAME', plugin_basename(__FILE__));



/**

 * Classe principal do plugin SETNAN

 */

class SETNAN_Plugin {
    
    // Propriedades da classe
    public $cotacoes;
    public $empresas;
    public $categorias;
    public $shortcodes;
    public $dashboards;
    public $notificacoes;
    public $clientes;
    
    public function __construct() {

        // Hooks de ativação/desativação

        register_activation_hook(__FILE__, array($this, 'activate'));

        register_deactivation_hook(__FILE__, array($this, 'deactivate'));

        

        // Hooks de scripts e estilos

        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_scripts'), 999);

        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));

        // Hook para adicionar widget de login no header (desabilitado para usar integração com Porto)
        // add_action('wp_head', array($this, 'add_header_login_widget'));
        
        // Hook específico para o tema Porto (desabilitado temporariamente)
        // add_action('porto_header_right', array($this, 'add_porto_header_login'));

        

        // Hooks de admin

        add_action('admin_menu', array($this, 'add_admin_menu'));

        add_action('wp_ajax_setnan_seed_demo', array($this, 'handle_seed_demo'));

        

        // Hooks de inicialização

        add_action('init', array($this, 'init'));

        add_action('init', array($this, 'init_shortcodes'));

        // Configurar remetente padrão dos emails
        add_filter('wp_mail_from', array($this, 'set_mail_from'));
        add_filter('wp_mail_from_name', array($this, 'set_mail_from_name'));

        

        // Hooks de templates

        add_filter('single_template', array($this, 'single_template_loader'));

        add_filter('template_include', array($this, 'template_include_loader'), 999);

        

        // Hook para forçar recarregamento do CSS

        add_action('wp_head', array($this, 'force_css_reload'), 1);

        add_action('wp_footer', array($this, 'force_css_footer'), 999);
        


    }

    

    /**
     * Forçar recarregamento do CSS
     */
    public function force_css_reload() {
        // Adicionar parâmetro de versão para forçar recarregamento
        $version = time();
        
        // CSS do dashboard
        wp_enqueue_style('setnan-dashboard', SETNAN_PLUGIN_URL . 'assets/css/dashboard.css', array(), $version);
        
        // CSS principal
        wp_enqueue_style('setnan-style', SETNAN_PLUGIN_URL . 'assets/css/setnan.css', array(), $version);
    }
    
    public function force_css_footer() {
        // CSS adicional no footer para garantir aplicação
        echo '<style id="setnan-footer-css" type="text/css">
        /* CSS crítico no footer para garantir aplicação */
        body .setnan-home {
            background: linear-gradient(135deg, #1d77b6 0%, #4aabdc 100%) !important;
            min-height: 100vh !important;
            padding: 40px 0 !important;
            position: relative !important;
        }
        
        /* CORREÇÃO: Logo sobrepondo o menu */
        #header .logo {
            position: relative !important;
            z-index: 1 !important;
            margin-right: 20px !important;
        }
        
        #header .header-main {
            position: relative !important;
            z-index: 2 !important;
        }
        
        #header .main-menu {
            position: relative !important;
            z-index: 10 !important;
        }
        
        /* Garantir que o menu fique acima do logo */
        #header .header-main .container {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
        }
        
        #header .header-main .header-left {
            flex: 0 0 auto !important;
        }
        
        #header .header-main .header-center {
            flex: 1 1 auto !important;
            display: flex !important;
            justify-content: center !important;
        }
        
        #header .header-main .header-right {
            flex: 0 0 auto !important;
        }
        
        /* CORREÇÃO ESPECÍFICA: Evitar sobreposição do logo */
        #header .logo img {
            max-width: 100% !important;
            height: auto !important;
            display: block !important;
        }
        
        /* Garantir alinhamento vertical */
        #header .header-main .container > * {
            display: flex !important;
            align-items: center !important;
        }
        
        body .setnan-home::before {
            content: "" !important;
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            background: url("data:image/svg+xml,<svg xmlns=\\"http://www.w3.org/2000/svg\\" viewBox=\\"0 0 100 100\\"><defs><pattern id=\\"grain\\" width=\\"100\\" height=\\"100\\" patternUnits=\\"userSpaceOnUse\\"><circle cx=\\"25\\" cy=\\"25\\" r=\\"1\\" fill=\\"rgba(255,255,255,0.1)\\"/><circle cx=\\"75\\" cy=\\"75\\" r=\\"1\\" fill=\\"rgba(255,255,255,0.1)\\"/><circle cx=\\"50\\" cy=\\"10\\" r=\\"0.5\\" fill=\\"rgba(255,255,255,0.1)\\"/><circle cx=\\"10\\" cy=\\"60\\" r=\\"0.5\\" fill=\\"rgba(255,255,255,0.1)\\"/><circle cx=\\"90\\" cy=\\"40\\" r=\\"0.5\\" fill=\\"rgba(255,255,255,0.1)\\"/></pattern></defs><rect width=\\"100\\" height=\\"100\\" fill=\\"url(%23grain)\\"/></svg>") !important;
            opacity: 0.3 !important;
        }
        
        body .setnan-home-filters {
            background: #ffffff !important;
            border-radius: 20px !important;
            padding: 30px !important;
            margin-bottom: 40px !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1), 0 10px 20px rgba(0, 0, 0, 0.05) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
        }
        
        body .setnan-home-filters h3 {
            color: #1e293b !important;
            font-size: 24px !important;
            font-weight: 600 !important;
            margin-bottom: 25px !important;
            text-align: center !important;
        }
        
        body .setnan-cotacao-card {
            background: #ffffff !important;
            border-radius: 16px !important;
            padding: 25px !important;
            margin-bottom: 25px !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08) !important;
            border: 1px solid #e2e8f0 !important;
            transition: all 0.3s ease !important;
            position: relative !important;
            overflow: hidden !important;
        }
        
        body .setnan-cotacao-card::before {
            content: "" !important;
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            height: 3px !important;
            background: linear-gradient(135deg, #1d77b6 0%, #4aabdc 100%) !important;
        }
        
        body .setnan-cotacao-card:hover {
            transform: translateY(-5px) !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15), 0 4px 10px rgba(0, 0, 0, 0.1) !important;
        }
        
        body .setnan-cotacao-card h4 {
            color: #1e293b !important;
            font-size: 18px !important;
            font-weight: 600 !important;
            margin-bottom: 15px !important;
            line-height: 1.4 !important;
        }
        
        body .setnan-cotacao-meta {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 15px !important;
            margin-bottom: 20px !important;
        }
        
        body .setnan-cotacao-meta span {
            background: linear-gradient(135deg, #1d77b6 0%, #4aabdc 100%) !important;
            color: #ffffff !important;
            padding: 6px 12px !important;
            border-radius: 20px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
        }
        </style>';
    }
    
    /**
     * Inicializar shortcodes
     */
    public function init_shortcodes() {
        // Carregar classes primeiro
        $this->load_classes();
        
        // Registrar shortcodes
        $this->register_shortcodes();
        
        // Garantir página inicial com shortcode [setnan_home]
        $this->ensure_home_page();
        
        // Flush de rewrite rules uma única vez após instalação/atualização
        if (get_option('setnan_rewrite_flushed') !== 'yes') {
            flush_rewrite_rules();
            update_option('setnan_rewrite_flushed', 'yes');
        }
    }
    
    /**
     * Inicialização do plugin
     */
    public function init() {
        // REMOVER BARRA ADMINISTRATIVA DO WORDPRESS GLOBALMENTE
        $this->remove_admin_bar_globally();
        
        // Ocultar menu para usuários não logados
        // Menu e header funcionam normalmente
        // add_action('template_redirect', array($this, 'redirect_guests_to_home'));
        
        
        // Registrar Custom Post Types
        $this->register_post_types();
        
        // Registrar Taxonomies
        $this->register_taxonomies();
        
        // Carregar classes
        $this->load_classes();
        
        // Criar páginas padrão se não existirem
        if (get_option('setnan_pages_created') !== 'yes') {
            $this->create_default_pages();
            update_option('setnan_pages_created', 'yes');
        }
        
        // Forçar criação das páginas unificadas sempre
        $this->create_unified_pages();
        
        // Registrar shortcodes imediatamente nesta requisição
        $this->register_shortcodes();
        
        // Garantir página inicial com shortcode [setnan_home]
        $this->ensure_home_page();
        
        // Flush de rewrite rules uma única vez após instalação/atualização
        if (get_option('setnan_rewrite_flushed') !== 'yes') {
            flush_rewrite_rules();
            update_option('setnan_rewrite_flushed', 'yes');
        }
    }

    /**
     * Remover barra administrativa do WordPress globalmente
     */
    private function remove_admin_bar_globally() {
        // Remover a barra administrativa para todos os usuários no frontend
        // Exceto para administradores se estiverem em páginas administrativas
        add_filter('show_admin_bar', function($show) {
            // Se não estiver no admin e for uma página pública, esconder a barra
            if (!is_admin() && !current_user_can('manage_options')) {
                return false;
            }
            return $show;
        });
        
        // Remover ações relacionadas à admin bar
        remove_action('wp_head', '_admin_bar_bump_cb');
        remove_action('wp_head', 'wp_admin_bar_header');
        
        // Adicionar CSS para garantir que a barra seja escondida
        add_action('wp_head', function() {
            echo '<style id="setnan-hide-admin-bar">
                #wpadminbar { 
                    display: none !important; 
                    visibility: hidden !important;
                    height: 0 !important;
                    overflow: hidden !important;
                }
                .admin-bar {
                    margin-top: 0 !important;
                    padding-top: 0 !important;
                }
                html {
                    margin-top: 0 !important;
                }
                body {
                    margin-top: 0 !important;
                    padding-top: 0 !important;
                }
                /* Remover qualquer espaço que a admin bar possa deixar */
                .admin-bar #wpbody,
                .admin-bar #wpfooter {
                    margin-top: 0 !important;
                }
            </style>';
        }, 999);
        
        // Adicionar JavaScript para remover elementos da admin bar se ainda aparecerem
        add_action('wp_footer', function() {
            echo '<script>
                document.addEventListener("DOMContentLoaded", function() {
                    // Remover admin bar
                    const adminBar = document.getElementById("wpadminbar");
                    if (adminBar) {
                        adminBar.style.display = "none";
                        adminBar.remove();
                    }
                    
                    // Remover classe admin-bar do body
                    document.body.classList.remove("admin-bar");
                    document.documentElement.classList.remove("admin-bar");
                    
                    // Ajustar margens e padding
                    document.body.style.marginTop = "0";
                    document.body.style.paddingTop = "0";
                    document.documentElement.style.marginTop = "0";
                    document.documentElement.style.paddingTop = "0";
                    
                    // Remover qualquer elemento relacionado ao WordPress admin
                    const wpElements = document.querySelectorAll("[class*=\'wp-\'], [id*=\'wp-\']");
                    wpElements.forEach(function(element) {
                        if (element.classList.contains("wp-header") || 
                            element.classList.contains("wp-header-end") || 
                            element.classList.contains("wp-header-start") ||
                            element.id === "wpadminbar") {
                            element.style.display = "none";
                            element.remove();
                        }
                    });
                });
                
                // Executar também quando a página estiver totalmente carregada
                window.addEventListener("load", function() {
                    const adminBar = document.getElementById("wpadminbar");
                    if (adminBar) {
                        adminBar.style.display = "none";
                        adminBar.remove();
                    }
                    document.body.classList.remove("admin-bar");
                    document.documentElement.classList.remove("admin-bar");
                });
            </script>';
        }, 999);
    }
    
    /**
     * Ocultar menu para usuários não logados
     */
    public function hide_menu_for_guests() {
        if (!is_user_logged_in()) {
            ?>
            <style>
            /* Ocultar completamente o header na página inicial */
            .header-wrapper,
            .header-main,
            .header-top {
                display: none !important;
            }
            
            .page-wrapper {
                padding-top: 0 !important;
            }
            
            .main-content {
                margin-top: 0 !important;
            }
            </style>
            <?php
        }
    }
    
    /**
     * Redirecionar usuários não logados para página inicial
     */
    public function redirect_guests_to_home() {
        // Páginas que podem ser acessadas sem login
        $allowed_pages = array(
            'home',
            'fale-conosco',
            'login-unico'
        );
        
        $current_page = get_post_field('post_name', get_the_ID());
        
        // Se não está logado e não está em uma página permitida
        if (!is_user_logged_in() && !in_array($current_page, $allowed_pages) && !is_front_page()) {
            wp_redirect(home_url('/'));
            exit;
        }
    }
    

    

    /**

     * Registrar shortcodes manualmente

     */

    public function register_shortcodes() {

        if (class_exists('SETNAN_Dashboards')) {

            if (!isset($this->dashboards)) {
                $this->dashboards = new SETNAN_Dashboards();
            }

            add_shortcode('setnan_dashboard_gerente', array($this->dashboards, 'dashboard_gerente'));

        }

    }

    

    /**

     * Registrar Custom Post Types

     */

    private function register_post_types() {

        // Post Type: Empresas

        register_post_type('setnan_empresa', array(

            'labels' => array(

                'name' => 'Empresas',

                'singular_name' => 'Empresa',

                'add_new' => 'Adicionar Nova',

                'add_new_item' => 'Adicionar Nova Empresa',

                'edit_item' => 'Editar Empresa',

                'new_item' => 'Nova Empresa',

                'view_item' => 'Ver Empresa',

                'search_items' => 'Buscar Empresas',

                'not_found' => 'Nenhuma empresa encontrada',

                'not_found_in_trash' => 'Nenhuma empresa encontrada na lixeira'

            ),

            'public' => true,

            'has_archive' => true,

            'supports' => array('title', 'editor', 'thumbnail'),

            'menu_icon' => 'dashicons-building',

            'rewrite' => array('slug' => 'empresas'),

            'show_in_rest' => true

        ));

        

        // Post Type: Cotações

        register_post_type('setnan_cotacao', array(

            'labels' => array(

                'name' => 'Cotações',

                'singular_name' => 'Cotação',

                'add_new' => 'Adicionar Nova',

                'add_new_item' => 'Adicionar Nova Cotação',

                'edit_item' => 'Editar Cotação',

                'new_item' => 'Nova Cotação',

                'view_item' => 'Ver Cotação',

                'search_items' => 'Buscar Cotações',

                'not_found' => 'Nenhuma cotação encontrada',

                'not_found_in_trash' => 'Nenhuma cotação encontrada na lixeira'

            ),

            'public' => true,

            'publicly_queryable' => true,

            'exclude_from_search' => true,

            'show_ui' => true,

            'supports' => array('title', 'editor'),

            'menu_icon' => 'dashicons-clipboard',

            'show_in_rest' => true,

            'has_archive' => false,

            'rewrite' => array('slug' => 'cotacao')

        ));

        

        // Post Type: Planos

        register_post_type('setnan_plano', array(

            'labels' => array(

                'name' => 'Planos',

                'singular_name' => 'Plano',

                'add_new' => 'Adicionar Novo',

                'add_new_item' => 'Adicionar Novo Plano',

                'edit_item' => 'Editar Plano',

                'new_item' => 'Novo Plano',

                'view_item' => 'Ver Plano',

                'search_items' => 'Buscar Planos',

                'not_found' => 'Nenhum plano encontrado',

                'not_found_in_trash' => 'Nenhum plano encontrado na lixeira'

            ),

            'public' => false,

            'show_ui' => true,

            'supports' => array('title', 'editor'),

            'menu_icon' => 'dashicons-tickets-alt',

            'show_in_rest' => true

        ));

        // Post Type: Propostas
        register_post_type('setnan_proposta', array(
            'labels' => array(
                'name' => 'Propostas',
                'singular_name' => 'Proposta',
                'add_new' => 'Adicionar Nova',
                'add_new_item' => 'Adicionar Nova Proposta',
                'edit_item' => 'Editar Proposta',
                'new_item' => 'Nova Proposta',
                'view_item' => 'Ver Proposta',
                'search_items' => 'Buscar Propostas',
                'not_found' => 'Nenhuma proposta encontrada',
                'not_found_in_trash' => 'Nenhuma proposta encontrada na lixeira'
            ),
            'public' => false,
            'show_ui' => true,
            'supports' => array('title', 'editor'),
            'menu_icon' => 'dashicons-format-chat',
            'show_in_rest' => true
        ));

    }

    

    /**

     * Registrar Taxonomies

     */

    private function register_taxonomies() {

        // Taxonomy: Categorias de Serviços

        register_taxonomy('setnan_categoria', array('setnan_empresa', 'setnan_cotacao'), array(

            'labels' => array(

                'name' => 'Categorias',

                'singular_name' => 'Categoria',

                'search_items' => 'Buscar Categorias',

                'all_items' => 'Todas as Categorias',

                'parent_item' => 'Categoria Pai',

                'parent_item_colon' => 'Categoria Pai:',

                'edit_item' => 'Editar Categoria',

                'update_item' => 'Atualizar Categoria',

                'add_new_item' => 'Adicionar Nova Categoria',

                'new_item_name' => 'Nome da Nova Categoria',

                'menu_name' => 'Categorias'

            ),

            'hierarchical' => true,

            'show_ui' => true,

            'show_admin_column' => true,

            'query_var' => true,

            'rewrite' => array('slug' => 'categoria'),

            'show_in_rest' => true

        ));

        

        // Taxonomy: Serviços (desativada na interface; mantida para retrocompatibilidade)
        register_taxonomy('setnan_servico', array('setnan_empresa'), array(
            'labels' => array('name' => 'Serviços'),
            'hierarchical' => false,
            'show_ui' => false,
            'show_admin_column' => false,
            'query_var' => false,
            'rewrite' => false,
            'show_in_rest' => false
        ));

        

        // Taxonomy: Estados

        register_taxonomy('setnan_estado', array('setnan_empresa'), array(

            'labels' => array(

                'name' => 'Estados',

                'singular_name' => 'Estado',

                'search_items' => 'Buscar Estados',

                'all_items' => 'Todos os Estados',

                'edit_item' => 'Editar Estado',

                'update_item' => 'Atualizar Estado',

                'add_new_item' => 'Adicionar Novo Estado',

                'new_item_name' => 'Nome do Novo Estado',

                'menu_name' => 'Estados'

            ),

            'hierarchical' => false,

            'show_ui' => true,

            'show_admin_column' => true,

            'query_var' => true,

            'rewrite' => array('slug' => 'estado'),

            'show_in_rest' => true

        ));

        

        // Taxonomy: Cidades

        register_taxonomy('setnan_cidade', array('setnan_empresa'), array(

            'labels' => array(

                'name' => 'Cidades',

                'singular_name' => 'Cidade',

                'search_items' => 'Buscar Cidades',

                'all_items' => 'Todas as Cidades',

                'edit_item' => 'Editar Cidade',

                'update_item' => 'Atualizar Cidade',

                'add_new_item' => 'Adicionar Nova Cidade',

                'new_item_name' => 'Nome da Nova Cidade',

                'menu_name' => 'Cidades'

            ),

            'hierarchical' => false,

            'show_ui' => true,

            'show_admin_column' => true,

            'query_var' => true,

            'rewrite' => array('slug' => 'cidade'),

            'show_in_rest' => true

        ));

    }

    

    /**

     * Carregar classes do plugin

     */

    private function load_classes() {

        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-admin-bar.php';
        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-cotacoes.php';

        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-empresas.php';

        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-categorias.php';

        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-planos.php';

        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-shortcodes.php';

        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-ajax.php';

        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-dashboards.php';
        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-notificacoes.php';
        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-clientes.php';
        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-login-unico.php';
        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-dashboard-unico.php';
        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-header-menu.php';
        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-cadastro-unico.php';
        require_once SETNAN_PLUGIN_PATH . 'includes/class-setnan-login-customization.php';
        require_once SETNAN_PLUGIN_PATH . 'includes/estados-cidades.php';
        // require_once SETNAN_PLUGIN_PATH . 'includes/setnan-cotacoes-publicas.php'; // Removido - causava conflitos

        

        // Inicializar classes

        $this->cotacoes = new SETNAN_Cotacoes();
        $this->empresas = new SETNAN_Empresas();
        $this->categorias = new SETNAN_Categorias();
        $this->shortcodes = new SETNAN_Shortcodes();
        $this->dashboards = new SETNAN_Dashboards();
        $this->notificacoes = new SETNAN_Notificacoes();
        $this->clientes = new SETNAN_Clientes();
        
        // Inicializar classe de customização de login
        new SETNAN_Login_Customization();

    }

    

    /**

     * Criar páginas padrão

     */

    private function create_default_pages() {

        $pages = array(

            'solicitar-cotacao' => array(

                'title' => 'Solicitar Cotação',

                'content' => '[setnan_cotacao_form]'

            ),

            'cadastrar-empresa' => array(

                'title' => 'Cadastrar como Empresa',

                'content' => '[setnan_cadastro_empresa]'

            ),

            'buscar-empresas' => array(

                'title' => 'Buscar Empresas',

                'content' => '[setnan_busca_empresas]'

            ),

            'planos-precos' => array(

                'title' => 'Planos e Preços',

                'content' => '[setnan_planos]'

            ),

            'categorias-populares' => array(

                'title' => 'Categorias Populares',

                'content' => '[setnan_categorias_populares]'

            ),

            'dashboard-gerente' => array(

                'title' => 'Dashboard Gerencial',

                'content' => '[setnan_dashboard_gerente]'

            ),

            'dashboard-cliente' => array(

                'title' => 'Meu Dashboard',

                'content' => '[setnan_dashboard_cliente]'

            ),

            'dashboard-empresa' => array(

                'title' => 'Dashboard Empresarial',

                'content' => '[setnan_dashboard_empresa]'

            ),

            'login-unico' => array(

                'title' => 'Login Único',

                'content' => '[setnan_login_unico]'

            ),

            'dashboard-unico' => array(

                'title' => 'Dashboard Cliente',

                'content' => '[setnan_dashboard_unico]'

            ),

            'login-empresa' => array(

                'title' => 'Login Empresarial',

                'content' => '[setnan_login_empresa]'

            ),

            'cotacoes' => array(

                'title' => 'Cotações',

                'content' => '[setnan_cotacoes_publicas]'

            ),

            'responder-cotacao' => array(

                'title' => 'Responder Cotação',

                'content' => '[setnan_responder_cotacao]'

            )

        );

        

        foreach ($pages as $slug => $page_data) {

            if (!get_page_by_path($slug)) {

                wp_insert_post(array(

                    'post_title' => $page_data['title'],

                    'post_content' => $page_data['content'],

                    'post_status' => 'publish',

                    'post_type' => 'page',

                    'post_name' => $slug

                ));

            }

        }

        

        update_option('setnan_pages_created', 'yes');

    }
    
    /**
     * Criar páginas unificadas
     */
    private function create_unified_pages() {
        $unified_pages = array(
            'login-unico' => array(
                'title' => 'Login Único',
                'content' => '[setnan_login_unico]'
            ),
            'dashboard-unico' => array(
                'title' => 'Dashboard Único',
                'content' => '[setnan_dashboard_unico]'
            )
        );
        
        foreach ($unified_pages as $slug => $page_data) {
            $existing_page = get_page_by_path($slug);
            
            if (!$existing_page) {
                $page_id = wp_insert_post(array(
                    'post_title' => $page_data['title'],
                    'post_content' => $page_data['content'],
                    'post_status' => 'publish',
                    'post_type' => 'page',
                    'post_name' => $slug
                ));
                
                if ($page_id) {
                    error_log("SETNAN: Página criada - $slug (ID: $page_id)");
                } else {
                    error_log("SETNAN: Erro ao criar página - $slug");
                }
            } else {
                // Atualizar página existente para garantir que tem o shortcode correto
                wp_update_post(array(
                    'ID' => $existing_page->ID,
                    'post_content' => $page_data['content']
                ));
                error_log("SETNAN: Página atualizada - $slug (ID: " . $existing_page->ID . ")");
            }
        }
    }

    

    /**
     * Garante que exista uma página inicial com o shortcode [setnan_home]
     * e configura o WordPress para usá-la como página inicial.
     */
    private function ensure_home_page() {
        // Verificar se já existe a página com slug 'home'
        $home_page = get_page_by_path('home');

        if (!$home_page) {
            $page_id = wp_insert_post(array(
                'post_title'   => 'Página Inicial',
                'post_content' => '[setnan_home]',
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_name'    => 'home',
            ));
        } else {
            $page_id = $home_page->ID;
        }

        if (!empty($page_id)) {
            // Definir como página inicial
            update_option('show_on_front', 'page');
            update_option('page_on_front', $page_id);
        }
    }

    /**

     * Enqueue scripts e styles do frontend

     */

    public function enqueue_frontend_scripts() {

        wp_enqueue_style('setnan-style', SETNAN_PLUGIN_URL . 'assets/css/setnan.css', array(), SETNAN_VERSION, 'all');

        // Carregar jQuery Mask Plugin
        wp_enqueue_script('jquery-mask', 'https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js', array('jquery'), '1.14.16', true);

        wp_enqueue_script('setnan-script', SETNAN_PLUGIN_URL . 'assets/js/setnan.js', array('jquery', 'jquery-mask'), SETNAN_VERSION, true);

        

        // Localizar script para AJAX
        wp_localize_script('setnan-script', 'setnan_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('setnan_nonce'),
            'dashboard_nonce' => wp_create_nonce('setnan_dashboard_nonce'),
            'site_url' => site_url(),
            'dashboard_url' => site_url('/dashboard-empresa/'),
            'dashboard_cliente_url' => site_url('/dashboard-cliente/'),
            'is_logged_in' => is_user_logged_in(),
            'user_id' => get_current_user_id(),
            'user_role' => $this->get_user_role()
        ));
        
        // Carregar script do dashboard apenas na página do gerente
        if (is_page('dashboard-gerente')) {
            wp_enqueue_script('setnan-dashboard', SETNAN_PLUGIN_URL . 'assets/js/dashboard-gerente.js', array('jquery'), SETNAN_VERSION, true);
            wp_enqueue_script('setnan-empresas-pendentes', SETNAN_PLUGIN_URL . 'assets/js/empresas-pendentes.js', array('jquery'), SETNAN_VERSION, true);
            
            // Localizar script do dashboard com nonce específico
            wp_localize_script('setnan-dashboard', 'setnan_ajax', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('setnan_dashboard_nonce'),
                'site_url' => site_url()
            ));
        }
        
        // Carregar script para páginas do dashboard empresarial e cliente
        if (is_page('dashboard-empresarial') || is_page('dashboard-empresa') || is_page('dashboard-cliente')) {
            // Não carregar script do dashboard gerente para empresas/clientes
            // O JavaScript está embutido no shortcode
        }

    }

    

    /**

     * Enqueue scripts e styles do admin

     */

    public function enqueue_admin_scripts($hook) {

        if (strpos($hook, 'setnan') !== false) {

            wp_enqueue_style('setnan-admin-style', SETNAN_PLUGIN_URL . 'assets/css/setnan-admin.css', array(), SETNAN_VERSION);

            wp_enqueue_script('setnan-admin-script', SETNAN_PLUGIN_URL . 'assets/js/setnan-admin.js', array('jquery'), SETNAN_VERSION, true);

        }

    }

    

    /**

     * Adicionar menu admin

     */

    public function add_admin_menu() {

        add_menu_page(

            'SETNAN',

            'SETNAN',

            'manage_options',

            'setnan',

            array($this, 'admin_dashboard'),

            'dashicons-building',

            30

        );

        

        add_submenu_page(

            'setnan',

            'Dashboard',

            'Dashboard',

            'manage_options',

            'setnan',

            array($this, 'admin_dashboard')

        );

        

        // Submenus desnecessários removidos para centralizar no Dashboard

        // Ferramentas
        add_submenu_page(
            'setnan',
            'Ferramentas',
            'Ferramentas',
            'manage_options',
            'setnan_tools',
            array($this, 'admin_tools_page')
        );
    }

    

    /**

     * Dashboard admin

     */

    public function admin_dashboard() {

        include SETNAN_PLUGIN_PATH . 'admin/dashboard.php';

    }

    public function admin_tools_page() {
        if (!current_user_can('manage_options')) {
            echo '<div class="wrap"><h1>Ferramentas</h1><p>Acesso negado.</p></div>';
            return;
        }
        $seeded = get_option('setnan_seeded') === 'yes';
        $nonce = wp_create_nonce('setnan_seed_demo');
        echo '<div class="wrap">';
        echo '<h1>Ferramentas SETNAN</h1>';
        echo '<p>Use este utilitário para popular dados de exemplo (empresas e cotações) para testes.</p>';
        echo '<p>Status atual: '.($seeded ? '<strong>Seed executado</strong>' : '<strong>Pendente</strong>').'</p>';
        echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'">';
        echo '<input type="hidden" name="action" value="setnan_seed_demo" />';
        echo '<input type="hidden" name="_wpnonce" value="'.$nonce.'" />';
        echo '<button class="button button-primary" type="submit">Popular dados de exemplo</button>';
        echo '</form>';
        echo '</div>';
    }

    public function single_template_loader($single) {
        global $post;
        if (!$post) { return $single; }
        if ($post->post_type === 'setnan_empresa') {
            $tpl = SETNAN_PLUGIN_PATH . 'templates/single-setnan_empresa.php';
            if (file_exists($tpl)) { return $tpl; }
        }
        if ($post->post_type === 'setnan_cotacao') {
            $tpl2 = SETNAN_PLUGIN_PATH . 'templates/single-setnan_cotacao.php';
            if (file_exists($tpl2)) { return $tpl2; }
        }
        return $single;
    }

    public function template_include_loader($template) {
        // Quando for singular de nossos CPTs, garantir template do plugin
        if (function_exists('is_singular')) {
            if (is_singular('setnan_cotacao')) {
                $tpl = SETNAN_PLUGIN_PATH . 'templates/single-setnan_cotacao.php';
                if (file_exists($tpl)) { return $tpl; }
            }
            if (is_singular('setnan_empresa')) {
                $tpl = SETNAN_PLUGIN_PATH . 'templates/single-setnan_empresa.php';
                if (file_exists($tpl)) { return $tpl; }
            }
        }
        return $template;
    }

    public function handle_seed_demo() {
        if (!current_user_can('manage_options')) { wp_die('Sem permissão'); }
        check_admin_referer('setnan_seed_demo');
        // Força criar dados de exemplo novamente
        update_option('setnan_seeded', '');
        $this->create_default_data();
        wp_safe_redirect( admin_url('admin.php?page=setnan_tools&seed=ok') );
        exit;
    }

    

    /**

     * Ativação do plugin

     */

    public function activate() {

        // Criar dados padrão

        $this->create_default_data();

        

        // Flush rewrite rules

        flush_rewrite_rules();

    }

    

    /**

     * Desativação do plugin

     */

    public function deactivate() {

        flush_rewrite_rules();

    }

    

    /**

     * Criar dados padrão

     */

    private function create_default_data() {

        // Criar role personalizado para gerentes

        $this->create_gerente_role();

        

        // Criar categorias padrão

        $categorias = array('Mecânica', 'Elétrica', 'Hidráulica', 'Pneumática', 'Automação', 'Soldagem');

        foreach ($categorias as $categoria) {

            if (!term_exists($categoria, 'setnan_categoria')) {

                wp_insert_term($categoria, 'setnan_categoria');

            }

        }

        

        // Criar/atualizar planos padrão (idempotente) - APENAS se não existirem
        $planos = array(
            array('title' => 'Gratuito', 'slug' => 'gratuito', 'preco' => '0', 'descricao' => 'Registro básico da empresa', 'recursos' => array('Cadastro básico','Sem destaque'), 'permissoes' => array('chat_interno', 'mensagens_cotacao', 'comunicacao_basica')),
            array('title' => 'Básico',    'slug' => 'basico',   'preco' => '29.90', 'descricao' => 'Listagem completa de serviços', 'recursos' => array('Aparece nas buscas','Listagem completa', 'Upload de arquivos no chat', 'Informações de contato adicionais'), 'permissoes' => array('chat_interno', 'mensagens_cotacao', 'comunicacao_basica', 'upload_arquivos_chat', 'contato_adicional')),
            array('title' => 'Premium',   'slug' => 'premium',  'preco' => '59.90', 'descricao' => 'Destaque nos resultados de busca', 'recursos' => array('Destaque nas listagens','Prioridade nas cotações', 'Upload de arquivos no chat', 'Informações de contato adicionais'), 'permissoes' => array('chat_interno', 'mensagens_cotacao', 'comunicacao_basica', 'upload_arquivos_chat', 'contato_adicional')),
        );

        // Verificar se já existem planos - se existirem, não criar novos
        $planos_existentes = get_posts(array(
            'post_type' => 'setnan_plano',
            'posts_per_page' => 1,
            'post_status' => 'publish'
        ));
        
        // Só criar planos se não existirem nenhum
        if (empty($planos_existentes)) {
            foreach ($planos as $plano) {
                $plano_id = wp_insert_post(array(
                    'post_title' => $plano['title'],
                    'post_content' => $plano['descricao'],
                    'post_status' => 'publish',
                    'post_type' => 'setnan_plano',
                    'post_name' => $plano['slug']
                ));
                
                if ($plano_id) {
                    update_post_meta($plano_id, 'preco', $plano['preco']);
                    update_post_meta($plano_id, 'periodo', 'mensal');
                    update_post_meta($plano_id, 'recursos', $plano['recursos']);
                    update_post_meta($plano_id, 'permissoes', $plano['permissoes']);
                }
            }
        }

        // Dados de exemplo iniciais (uma única vez)
        if (!get_option('setnan_seeded')) {
            // Empresas de exemplo expandidas
            $exEmpresas = array(
                // Mecânica
                array('nome' => 'Metalúrgica Alfa Ltda', 'cidade' => 'São Paulo', 'estado' => 'sp', 'plano' => 'premium', 'destaque' => '1', 'categoria' => 'Mecânica'),
                array('nome' => 'Usinagem Precisão', 'cidade' => 'Campinas', 'estado' => 'sp', 'plano' => 'basico', 'destaque' => '1', 'categoria' => 'Mecânica'),
                array('nome' => 'Torno e Fresagem Silva', 'cidade' => 'Santo André', 'estado' => 'sp', 'plano' => 'gratuito', 'destaque' => '0', 'categoria' => 'Mecânica'),
                array('nome' => 'Mecânica Industrial Porto', 'cidade' => 'Porto Alegre', 'estado' => 'rs', 'plano' => 'basico', 'destaque' => '0', 'categoria' => 'Mecânica'),
                
                // Elétrica
                array('nome' => 'Elétrica Beta Ltda', 'cidade' => 'Rio de Janeiro', 'estado' => 'rj', 'plano' => 'basico', 'destaque' => '1', 'categoria' => 'Elétrica'),
                array('nome' => 'Automação Elétrica Pro', 'cidade' => 'Curitiba', 'estado' => 'pr', 'plano' => 'premium', 'destaque' => '1', 'categoria' => 'Elétrica'),
                array('nome' => 'Painéis Elétricos Santos', 'cidade' => 'Santos', 'estado' => 'sp', 'plano' => 'basico', 'destaque' => '0', 'categoria' => 'Elétrica'),
                array('nome' => 'Instalações Elétricas Norte', 'cidade' => 'Manaus', 'estado' => 'am', 'plano' => 'gratuito', 'destaque' => '0', 'categoria' => 'Elétrica'),
                
                // Hidráulica
                array('nome' => 'Hidráulica Gama Ltda', 'cidade' => 'Belo Horizonte', 'estado' => 'mg', 'plano' => 'gratuito', 'destaque' => '0', 'categoria' => 'Hidráulica'),
                array('nome' => 'Sistemas Hidráulicos Brasília', 'cidade' => 'Brasília', 'estado' => 'df', 'plano' => 'premium', 'destaque' => '1', 'categoria' => 'Hidráulica'),
                array('nome' => 'Bombas e Válvulas Sul', 'cidade' => 'Florianópolis', 'estado' => 'sc', 'plano' => 'basico', 'destaque' => '0', 'categoria' => 'Hidráulica'),
                
                // Pneumática
                array('nome' => 'Pneumática Industrial', 'cidade' => 'São José dos Campos', 'estado' => 'sp', 'plano' => 'basico', 'destaque' => '0', 'categoria' => 'Pneumática'),
                array('nome' => 'Automação Pneumática', 'cidade' => 'Joinville', 'estado' => 'sc', 'plano' => 'premium', 'destaque' => '1', 'categoria' => 'Pneumática'),
                
                // Automação
                array('nome' => 'Automação Industrial Pro', 'cidade' => 'São Paulo', 'estado' => 'sp', 'plano' => 'premium', 'destaque' => '1', 'categoria' => 'Automação'),
                array('nome' => 'Sistemas Automatizados', 'cidade' => 'Recife', 'estado' => 'pe', 'plano' => 'basico', 'destaque' => '0', 'categoria' => 'Automação'),
                
                // Soldagem
                array('nome' => 'Soldagem Especializada', 'cidade' => 'Salvador', 'estado' => 'ba', 'plano' => 'basico', 'destaque' => '0', 'categoria' => 'Soldagem'),
                array('nome' => 'Soldagem Industrial Norte', 'cidade' => 'Fortaleza', 'estado' => 'ce', 'plano' => 'gratuito', 'destaque' => '0', 'categoria' => 'Soldagem'),
                array('nome' => 'Soldagem TIG Especializada', 'cidade' => 'Goiânia', 'estado' => 'go', 'plano' => 'premium', 'destaque' => '1', 'categoria' => 'Soldagem'),
                
                // Empresas adicionais para mais variedade
                array('nome' => 'Mecânica Industrial Sul', 'cidade' => 'Pelotas', 'estado' => 'rs', 'plano' => 'basico', 'destaque' => '0', 'categoria' => 'Mecânica'),
                array('nome' => 'Elétrica Residencial Pro', 'cidade' => 'Vitória', 'estado' => 'es', 'plano' => 'basico', 'destaque' => '0', 'categoria' => 'Elétrica'),
                array('nome' => 'Hidráulica Industrial Centro', 'cidade' => 'Uberlândia', 'estado' => 'mg', 'plano' => 'premium', 'destaque' => '1', 'categoria' => 'Hidráulica'),
                array('nome' => 'Pneumática Automotiva', 'cidade' => 'Caxias do Sul', 'estado' => 'rs', 'plano' => 'basico', 'destaque' => '0', 'categoria' => 'Pneumática'),
                array('nome' => 'Automação Robótica', 'cidade' => 'São Carlos', 'estado' => 'sp', 'plano' => 'premium', 'destaque' => '1', 'categoria' => 'Automação'),
            );
            
            foreach ($exEmpresas as $e) {
                $id = wp_insert_post(array(
                    'post_title' => $e['nome'],
                    'post_content' => 'Empresa especializada em ' . $e['categoria'] . '. Serviços de qualidade com anos de experiência no mercado.',
                    'post_status' => 'publish',
                    'post_type' => 'setnan_empresa'
                ));
                if ($id) {
                    update_post_meta($id, 'email', sanitize_email(sanitize_title($e['nome']).'@exemplo.com'));
                    update_post_meta($id, 'telefone', '(11) 99999-0000');
                    update_post_meta($id, 'celular', '(11) 98888-0000');
                    update_post_meta($id, 'celular_whatsapp', '1');
                    update_post_meta($id, 'cidade', $e['cidade']);
                    update_post_meta($id, 'estado', $e['estado']);
                    update_post_meta($id, 'status', 'ativo');
                    update_post_meta($id, 'plano_contratado', $e['plano']);
                    update_post_meta($id, 'destaque', $e['destaque']);
                    
                    // Associar categoria
                    $categoria_term = get_term_by('name', $e['categoria'], 'setnan_categoria');
                    if ($categoria_term) {
                        wp_set_object_terms($id, $categoria_term->term_id, 'setnan_categoria');
                    }
                }
            }

            // Cotações de exemplo expandidas
            $exCot = array(
                // Mecânica
                array('titulo' => 'Manutenção de torno CNC', 'categoria' => 'mecanica', 'servico' => 'manutencao', 'local' => 'São Paulo - SP', 'status' => 'pendente', 'orcamento' => 'R$ 5.000,00'),
                array('titulo' => 'Fabricação de peças especiais', 'categoria' => 'mecanica', 'servico' => 'fabricacao', 'local' => 'Campinas - SP', 'status' => 'em_analise', 'orcamento' => 'R$ 12.000,00'),
                array('titulo' => 'Retífica de eixos industriais', 'categoria' => 'mecanica', 'servico' => 'retifica', 'local' => 'Santo André - SP', 'status' => 'orcamento_enviado', 'orcamento' => 'R$ 3.500,00'),
                array('titulo' => 'Usinagem de componentes', 'categoria' => 'mecanica', 'servico' => 'usinagem', 'local' => 'Porto Alegre - RS', 'status' => 'finalizada', 'orcamento' => 'R$ 8.000,00'),
                
                // Elétrica
                array('titulo' => 'Painel elétrico industrial', 'categoria' => 'eletrica', 'servico' => 'projeto', 'local' => 'Rio de Janeiro - RJ', 'status' => 'em_analise', 'orcamento' => 'R$ 15.000,00'),
                array('titulo' => 'Instalação de subestação', 'categoria' => 'eletrica', 'servico' => 'instalacao', 'local' => 'Curitiba - PR', 'status' => 'pendente', 'orcamento' => 'R$ 25.000,00'),
                array('titulo' => 'Automação de painéis', 'categoria' => 'eletrica', 'servico' => 'automacao', 'local' => 'Santos - SP', 'status' => 'orcamento_enviado', 'orcamento' => 'R$ 18.000,00'),
                array('titulo' => 'Manutenção elétrica preventiva', 'categoria' => 'eletrica', 'servico' => 'manutencao', 'local' => 'Manaus - AM', 'status' => 'pendente', 'orcamento' => 'R$ 6.500,00'),
                
                // Hidráulica
                array('titulo' => 'Sistema hidráulico para prensa', 'categoria' => 'hidraulica', 'servico' => 'instalacao', 'local' => 'Belo Horizonte - MG', 'status' => 'orcamento_enviado', 'orcamento' => 'R$ 22.000,00'),
                array('titulo' => 'Manutenção de bombas hidráulicas', 'categoria' => 'hidraulica', 'servico' => 'manutencao', 'local' => 'Brasília - DF', 'status' => 'em_analise', 'orcamento' => 'R$ 9.000,00'),
                array('titulo' => 'Projeto de sistema de irrigação', 'categoria' => 'hidraulica', 'servico' => 'projeto', 'local' => 'Florianópolis - SC', 'status' => 'pendente', 'orcamento' => 'R$ 35.000,00'),
                
                // Pneumática
                array('titulo' => 'Automação pneumática industrial', 'categoria' => 'pneumatica', 'servico' => 'automacao', 'local' => 'São José dos Campos - SP', 'status' => 'orcamento_enviado', 'orcamento' => 'R$ 28.000,00'),
                array('titulo' => 'Manutenção de cilindros pneumáticos', 'categoria' => 'pneumatica', 'servico' => 'manutencao', 'local' => 'Joinville - SC', 'status' => 'pendente', 'orcamento' => 'R$ 4.500,00'),
                
                // Automação
                array('titulo' => 'Sistema de controle industrial', 'categoria' => 'automacao', 'servico' => 'projeto', 'local' => 'São Paulo - SP', 'status' => 'em_analise', 'orcamento' => 'R$ 45.000,00'),
                array('titulo' => 'Integração de sistemas', 'categoria' => 'automacao', 'servico' => 'integracao', 'local' => 'Recife - PE', 'status' => 'pendente', 'orcamento' => 'R$ 32.000,00'),
                
                // Soldagem
                array('titulo' => 'Soldagem de estruturas metálicas', 'categoria' => 'soldagem', 'servico' => 'soldagem', 'local' => 'Salvador - BA', 'status' => 'orcamento_enviado', 'orcamento' => 'R$ 16.000,00'),
                array('titulo' => 'Reparo de equipamentos', 'categoria' => 'soldagem', 'servico' => 'reparo', 'local' => 'Fortaleza - CE', 'status' => 'pendente', 'orcamento' => 'R$ 7.500,00'),
            );
            
            foreach ($exCot as $c) {
                $cid = wp_insert_post(array(
                    'post_title' => $c['titulo'],
                    'post_content' => 'Detalhes da demanda: ' . $c['titulo'] . '. Cliente solicita orçamento para execução do serviço conforme especificações técnicas.',
                    'post_status' => 'publish',
                    'post_type' => 'setnan_cotacao'
                ));
                if ($cid) {
                    update_post_meta($cid, 'nome_solicitante', 'Cliente Exemplo');
                    update_post_meta($cid, 'email_solicitante', 'cliente@exemplo.com');
                    update_post_meta($cid, 'telefone_solicitante', '(11) 99999-9999');
                    update_post_meta($cid, 'categoria', $c['categoria']);
                    update_post_meta($cid, 'servico', $c['servico']);
                    update_post_meta($cid, 'localizacao', $c['local']);
                    update_post_meta($cid, 'status', $c['status']);
                    update_post_meta($cid, 'orcamento', $c['orcamento']);
                    update_post_meta($cid, 'prazo', '30 dias');
                    
                    // Gerar número único
                    $ano = date('Y');
                    $seq_key = 'setnan_seq_' . $ano;
                    $seq = intval(get_option($seq_key, 0)) + 1;
                    update_option($seq_key, $seq);
                    $numero = 'COT-' . $ano . '-' . str_pad((string)$seq, 6, '0', STR_PAD_LEFT);
                    update_post_meta($cid, 'numero', $numero);
                }
            }

            update_option('setnan_seeded', 'yes');
        }

    }
    


    /**

     * Criar role personalizado para gerentes

     */

    private function create_gerente_role() {

        // Verificar se a role já existe

        if (!get_role('setnan_gerente')) {

            add_role('setnan_gerente', 'Gerente SETNAN', array(

                'read' => true,

                'edit_posts' => false,

                'delete_posts' => false,

                'publish_posts' => false,

                'upload_files' => false,

                'manage_options' => false,

                'setnan_gerente' => true

            ));

        }

    }

    /**
     * Obter role do usuário atual
     */
    private function get_user_role() {
        if (!is_user_logged_in()) {
            return 'guest';
        }
        
        $user = wp_get_current_user();
        
        // Verificar se é empresa
        $empresas = get_posts(array(
            'post_type' => 'setnan_empresa',
            'post_status' => 'publish',
            'meta_query' => array(
                array(
                    'key' => 'user_id',
                    'value' => $user->ID,
                    'compare' => '='
                )
            ),
            'posts_per_page' => 1
        ));
        
        if (!empty($empresas)) {
            return 'empresa';
        }
        
        // Verificar se é cliente
        $clientes = get_posts(array(
            'post_type' => 'setnan_cliente',
            'post_status' => 'publish',
            'meta_query' => array(
                array(
                    'key' => 'user_id',
                    'value' => $user->ID,
                    'compare' => '='
                )
            ),
            'posts_per_page' => 1
        ));
        
        if (!empty($clientes)) {
            return 'cliente';
        }
        
        // Verificar se é gerente
        if (in_array('setnan_gerente', $user->roles)) {
            return 'gerente';
        }
        
        // Verificar se é administrador
        if (in_array('administrator', $user->roles)) {
            return 'admin';
        }
        
        return 'user';
    }

    /**
     * Adiciona widget de login compacto no header
     */
    public function add_header_login_widget() {
        // Só adicionar em páginas do frontend, não no admin
        if (is_admin()) {
            return;
        }
        
        // Verificar se a classe SETNAN_Shortcodes existe
        if (class_exists('SETNAN_Shortcodes')) {
            $setnan_shortcodes = new SETNAN_Shortcodes();
            $login_widget = $setnan_shortcodes->login_logout_mini();
            
            // Adicionar CSS para posicionar o widget no header
            echo '<style>
            .setnan-header-login {
                position: absolute;
                top: 50%;
                right: 20px;
                transform: translateY(-50%);
                z-index: 9999;
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                padding: 4px 8px;
                border-radius: 6px;
                box-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(29, 119, 182, 0.2);
            }
            
            .setnan-header-login .setnan-login-mini {
                margin: 0;
            }
            
            /* Integração com o tema Porto */
            .header .setnan-header-login {
                position: relative;
                top: auto;
                right: auto;
                transform: none;
                margin-left: auto;
                margin-right: 10px;
            }
            
            /* Para header fixo do Porto */
            .header-sticky .setnan-header-login {
                position: relative;
                top: auto;
                right: auto;
                transform: none;
            }
            
            @media (max-width: 768px) {
                .setnan-header-login {
                    position: fixed;
                    top: 5px;
                    right: 8px;
                    transform: none;
                    padding: 3px 6px;
                }
                
                .header .setnan-header-login {
                    position: fixed;
                    top: 5px;
                    right: 8px;
                    margin: 0;
                }
            }
            </style>';
            
            // Adicionar o widget
            echo '<div class="setnan-header-login">' . $login_widget . '</div>';
        }
    }

    /**
     * Adiciona widget de login no header do tema Porto
     */
    public function add_porto_header_login() {
        // Só adicionar em páginas do frontend, não no admin
        if (is_admin()) {
            return;
        }
        
        // Verificar se a classe SETNAN_Shortcodes existe
        if (class_exists('SETNAN_Shortcodes')) {
            $setnan_shortcodes = new SETNAN_Shortcodes();
            $login_widget = $setnan_shortcodes->login_logout_mini();
            
            // CSS específico para integração com Porto
            echo '<style>
            .porto-header-login {
                display: inline-flex;
                align-items: center;
                margin-left: 15px;
            }
            
            .porto-header-login .setnan-login-mini {
                background: rgba(255, 255, 255, 0.1);
                padding: 6px 10px;
                border-radius: 20px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                backdrop-filter: blur(5px);
            }
            
            .porto-header-login .setnan-login-mini .login-link {
                color: rgba(255, 255, 255, 0.9);
                padding: 4px 6px;
                border-radius: 15px;
                transition: all 0.2s ease;
            }
            
            .porto-header-login .setnan-login-mini .login-link:hover {
                background: rgba(255, 255, 255, 0.2);
                color: white;
            }
            
            .porto-header-login .setnan-login-mini .user-info {
                color: rgba(255, 255, 255, 0.9);
            }
            
            .porto-header-login .setnan-login-mini .user-avatar {
                background: rgba(255, 255, 255, 0.2);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }
            
            .porto-header-login .setnan-login-mini .logout-link {
                color: rgba(255, 255, 255, 0.8);
                background: rgba(220, 53, 69, 0.2);
                border: 1px solid rgba(220, 53, 69, 0.3);
            }
            
            .porto-header-login .setnan-login-mini .logout-link:hover {
                background: rgba(220, 53, 69, 0.4);
                color: white;
            }
            
            .porto-header-login .setnan-login-mini .separator {
                color: rgba(255, 255, 255, 0.5);
            }
            
            @media (max-width: 768px) {
                .porto-header-login {
                    margin-left: 5px;
                }
                
                .porto-header-login .setnan-login-mini {
                    padding: 4px 6px;
                }
            }
            </style>';
            
            // Adicionar o widget
            echo '<div class="porto-header-login">' . $login_widget . '</div>';
        }
    }
    
    /**
     * Configurar email remetente padrão
     */
    public function set_mail_from($from_email) {
        return 'noreply@setnanorcamentos.com.br';
    }
    
    /**
     * Configurar nome do remetente padrão
     */
    public function set_mail_from_name($from_name) {
        return 'Setnan Orçamentos';
    }

}



// Inicializar plugin

new SETNAN_Plugin();

// Remover barra admin para usuários empresariais
add_action('after_setup_theme', function() {
    if (is_user_logged_in()) {
        $user = wp_get_current_user();
        $empresas = get_posts(array(
            'post_type' => 'setnan_empresa',
            'post_status' => 'publish',
            'meta_query' => array(
                array(
                    'key' => 'user_id',
                    'value' => $user->ID,
                    'compare' => '='
                )
            ),
            'posts_per_page' => 1
        ));
        
        if (!empty($empresas)) {
            show_admin_bar(false);
        }
    }
});


// Funções globais para acesso às classes
function SETNAN_Empresas() {
    global $setnan_empresas;
    if (!$setnan_empresas) {
        $setnan_empresas = new SETNAN_Empresas();
    }
    return $setnan_empresas;
}

function SETNAN_Cotacoes() {
    global $setnan_cotacoes;
    if (!$setnan_cotacoes) {
        $setnan_cotacoes = new SETNAN_Cotacoes();
    }
    return $setnan_cotacoes;
}

function SETNAN_Categorias() {
    global $setnan_categorias;
    if (!$setnan_categorias) {
        $setnan_categorias = new SETNAN_Categorias();
    }
    return $setnan_categorias;
}

function SETNAN_Planos() {
    global $setnan_planos;
    if (!$setnan_planos) {
        $setnan_planos = new SETNAN_Planos();
    }
    return $setnan_planos;
}

function SETNAN_Shortcodes() {
    global $setnan_shortcodes;
    if (!$setnan_shortcodes) {
        $setnan_shortcodes = new SETNAN_Shortcodes();
    }
    return $setnan_shortcodes;
}

function SETNAN_Ajax() {
    global $setnan_ajax;
    if (!$setnan_ajax) {
        $setnan_ajax = new SETNAN_Ajax();
    }
    return $setnan_ajax;
}

// Função removida para evitar múltiplas instanciações
