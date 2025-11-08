SETNAN — Documentação para Desenvolvedores

Este documento resume a arquitetura do sistema, fluxos principais, pontos de extensão e guia de uso (como exibir cada página). É complementar ao `README.md` (foco usuário).

Visão Geral
- Sistema de cotações industriais.
- Principais módulos: Empresas, Cotações, Planos, Dashboards, Shortcodes, AJAX, Home pública, Catálogo de Empresas, Chat de cotação e Preferências de notificação.

Estrutura (arquivos principais)
- `setnan.php`: bootstrap. Registra tipos de conteúdo e taxonomias, cria páginas, assets, menus e dados iniciais (planos + seed opcional). Também carrega templates de `empresa` e `cotação`.
- `includes/`
  - `class-setnan-empresas.php`: cadastro, busca (privado e público), metaboxes (detalhes, plano/status/destaque), salvamento de celular/whatsapp.
  - `class-setnan-cotacoes.php`: solicitar cotação, atender (admin), busca pública, chat (listar/enviar), numeração única.
  - `class-setnan-categorias.php`: taxonomias, endpoints de estados/cidades (IBGE fallback), serviços por categoria, populares.
  - `class-setnan-planos.php`: CRUD de planos (CPT), contratação, verificação de expiração, estatísticas.
  - `class-setnan-shortcodes.php`: shortcodes (formulários, home, catálogos, dashboards básicos).
  - `class-setnan-dashboards.php`: dashboards de gerente, cliente e empresa; ações AJAX; preferências de notificação; auto‑abrir resposta via `?cotacao=ID&acao=responder`.
- `templates/`
  - `single-setnan_empresa.php`: perfil público da empresa (respeita permissões do plano).
  - `single-setnan_cotacao.php`: detalhe público da cotação com CTA “Responder Cotação”.
- `assets/`
  - `css/setnan.css`: UI pública (forms, cards, home, badges, grid).
  - `js/setnan.js`: lógica pública (formularios, home/catálogos, filtros, AJAX, máscaras resilientes, paginação).
  - `css/dashboard.css` e `js/dashboard.js`: UI/UX dos dashboards (modais, notificações, métricas, chat no modal, preferências de e‑mail, envio de proposta).

Dados (CPTs/Taxonomias/Metas)
- `setnan_empresa`: meta `email`, `telefone`, `celular`, `celular_whatsapp` (1|0), `cidade`, `estado`, `status` (ativo|inativo|pendente), `plano` (gratuito|basico|premium), `destaque` (1|0), `logo_id`.
- `setnan_cotacao`: meta `numero` (COT-YYYY-######), `cliente_user_id`, `nome_solicitante`, `email_solicitante`, `telefone_solicitante`, `categoria`, `servico` (deixado para retrocompat.), `orcamento`, `prazo`, `localizacao`, `status` (em_andamento|pausada|fechada).
- `setnan_plano`: meta `preco`, `periodo`, `recursos` (array), `ordem`.
- Taxonomias: `setnan_categoria` (hierárquica), `setnan_servico` (não hierárquica, UI oculta), `setnan_estado`, `setnan_cidade`.

Shortcodes (como exibir cada página)
- Formulários e catálogos:
  - Cadastro de empresa: `[setnan_cadastro_empresa]`
  - Solicitar cotação: `[setnan_cotacao_form]`
  - Buscar empresas (privada): `[setnan_busca_empresas]`
  - Planos: `[setnan_planos]`
  - Categorias populares: `[setnan_categorias_populares]`
- Páginas públicas “prontas”:
  - Home pública (filtros + cards): `[setnan_home]` (a ativação cria a página `home` e define como inicial)
  - Catálogo de cotações: `[setnan_cotacoes]`
  - Catálogo de empresas: `[setnan_empresas]`
- Dashboards:
  - Gerente: `[setnan_dashboard_gerente]`
  - Cliente: `[setnan_dashboard_cliente]`
  - Empresa: `[setnan_dashboard_empresa]` — aceita `?cotacao=ID&acao=responder` para abrir a modal de proposta.

URLs úteis (criados automaticamente)
- `/{home}` → Página Inicial (shortcode `[setnan_home]`).
- `/solicitar-cotacao`, `/cadastrar-empresa`, `/buscar-empresas`, `/planos-precos`.
- Detalhe de cotação: `/cotacao/{slug-da-cotacao}` (template próprio).
- Detalhe de empresa: `/empresas/{slug-da-empresa}` (template próprio).
- Dashboards: `/dashboard-gerente`, `/dashboard-cliente`, `/dashboard-empresa`.

AJAX (frontend)
- Cotações: `setnan_solicitar_cotacao`, `setnan_buscar_cotacoes_publica`.
- Empresas: `setnan_cadastrar_empresa`, `setnan_buscar_empresas`, `setnan_buscar_empresas_publica`.
- Categorias/Localização: `setnan_get_cidades_por_estado`, `setnan_buscar_servicos`.
- Chat: `setnan_chat_listar`, `setnan_chat_enviar`.

Dashboards (AJAX administrativo)
- `setnan_dashboard_action` com `action_type`:
  - Gerente: `listar_empresas_pendentes`, `aprovar_empresa`, `listar_cotacoes_pendentes`, `atualizar_status_cotacao`, `relatorio_resumo`, `get_settings`, `save_settings`.
  - Cliente/Empresa: `ver_cotacao`, `responder_cotacao` (empresa), `get_notify_prefs`, `save_notify_prefs`.
- Preferências de e‑mail em `user_meta:setnan_notify_email` (default ligado).

Numeração de cotações
- Em `solicitar_cotacao()`: incrementa `option setnan_seq_YYYY` e salva `meta numero = COT-YYYY-######`.
- Exibido na Home, modal dos dashboards e na página pública.

Chat e Propostas
- Persistido como comentários em `setnan_cotacao`.
- `comment_meta:tipo=proposta`, `empresa_id`, `proposta_valor` quando enviado pela empresa.
- E‑mails respeitam `setnan_notify_email` do destinatário.

Pós-instalação (passos rápidos)
1. Vá em “Configurações → Links Permanentes” e clique “Salvar alterações” para atualizar regras de URL.
2. No menu SETNAN → “Ferramentas”, clique “Popular dados de exemplo” se quiser seed.
3. Verifique as páginas criadas automaticamente em “Páginas”.
4. Acesse `/home` para ver a home; `/cotacao/{slug}` e `/empresas/{slug}` para os detalhes.

Permissões e Acesso
- O sistema evita redirecionar usuários que têm permissão de editar posts/páginas; administradores seguem com acesso total.
- Gerentes recebem redirecionamento para o dashboard gerencial quando tentam abrir `/wp-admin/`.

Backlog mínimo
1) Melhorar chat/propostas (CPT próprio opcional). 2) Templates de e‑mail com identidade. 3) Regras por plano/região aperfeiçoadas. 4) Tela de configurações (branding). 5) i18n e a11y. 6) Logs/relatórios.

Padrões e estilo
- PHP (APIs do core, `wp_send_json_*`, `check_ajax_referer`). JS (jQuery, FormData). CSS (`setnan-*`, responsivo simples).

Dicas
- Para recriar seed: em “Ferramentas” use o botão de popular dados. Para forçar, apague `option setnan_seeded` e reative.


