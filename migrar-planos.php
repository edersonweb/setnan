<?php
/**
 * Script de migração para transferir dados do campo 'plano' para 'plano_contratado'
 * Execute este script uma vez para migrar os dados existentes
 */

// Verificar se estamos no WordPress
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Verificar se o usuário tem permissão
if (!current_user_can('manage_options')) {
    wp_die('Acesso negado');
}

echo "<h1>Migração de Planos SETNAN</h1>";

// Buscar todas as empresas
$empresas = get_posts(array(
    'post_type' => 'setnan_empresa',
    'post_status' => 'publish',
    'posts_per_page' => -1
));

$migradas = 0;
$erros = 0;

echo "<p>Encontradas " . count($empresas) . " empresas para migrar.</p>";

foreach ($empresas as $empresa) {
    $plano_antigo = get_post_meta($empresa->ID, 'plano', true);
    $plano_novo = get_post_meta($empresa->ID, 'plano_contratado', true);
    
    // Se não tem plano_contratado mas tem plano, migrar
    if (empty($plano_novo) && !empty($plano_antigo)) {
        $resultado = update_post_meta($empresa->ID, 'plano_contratado', $plano_antigo);
        
        if ($resultado !== false) {
            echo "<p>✅ Empresa '{$empresa->post_title}' migrada: {$plano_antigo} → plano_contratado</p>";
            $migradas++;
        } else {
            echo "<p>❌ Erro ao migrar empresa '{$empresa->post_title}'</p>";
            $erros++;
        }
    } elseif (!empty($plano_novo)) {
        echo "<p>ℹ️ Empresa '{$empresa->post_title}' já tem plano_contratado: {$plano_novo}</p>";
    } else {
        echo "<p>ℹ️ Empresa '{$empresa->post_title}' sem plano definido</p>";
    }
}

echo "<h2>Resumo da Migração</h2>";
echo "<p><strong>Empresas migradas:</strong> {$migradas}</p>";
echo "<p><strong>Erros:</strong> {$erros}</p>";

if ($migradas > 0) {
    echo "<p><strong>✅ Migração concluída com sucesso!</strong></p>";
    echo "<p>Agora você pode remover o campo antigo 'plano' se desejar.</p>";
} else {
    echo "<p><strong>ℹ️ Nenhuma empresa precisou ser migrada.</strong></p>";
}

echo "<hr>";
echo "<p><a href='" . admin_url() . "'>← Voltar ao Painel</a></p>";
?>
