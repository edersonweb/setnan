# 📋 DOCUMENTAÇÃO COMPLETA - PLUGIN SETNAN

## 🎯 **VISÃO GERAL**

O **SETNAN** é uma plataforma inteligente para cotações e orçamentos industriais desenvolvida como plugin WordPress. O sistema permite que empresas se cadastrem, clientes solicitem cotações e gerentes administrem todo o processo.

## 🆕 **ATUALIZAÇÕES RECENTES (09/11/2025)**

### ✅ **Sistema de Login Unificado**
- **Implementado**: Login único com email para todos os usuários
- **Dashboard Unificado**: `/dashboard-unico/` - painel único para clientes e empresas
- **Cadastro Simplificado**: Modal de cadastro de empresa integrado ao dashboard
- **Preenchimento Automático**: Campos pré-preenchidos com dados do usuário logado

### ✅ **Correções de Logout**
- **Problema**: Logout não funcionava e pedia confirmação desnecessária
- **Solução**: Logout imediato sem confirmação
- **Hook Otimizado**: `wp_loaded` com prioridade 1
- **Logout Robusto**: `wp_logout()` + `wp_clear_auth_cookie()`

### ✅ **Recuperação de Senha**
- **Problema**: Não havia opção de recuperar senha quando login falhava
- **Solução**: Redirecionamento automático para página de login com link de recuperação
- **URLs**: `wp-login.php?login=failed&message=...` com link para `wp_lostpassword_url()`

### ✅ **Cadastro de Empresa Otimizado**
- **Problema**: Campo senha desnecessário para usuários já logados
- **Solução**: Remoção do campo senha e preenchimento automático
- **Associação**: Empresa vinculada ao usuário atual (sem criação de novo usuário)
- **Layout**: Campo celular em linha única, sem campo senha

### ✅ **Links de Termos e Privacidade**
- **Problema**: Links apontavam para `#` (vazios)
- **Solução**: Links apontam para páginas específicas do WordPress
- **URLs**: 
  - Termos de Uso: `/termos-de-uso/`
  - Política de Privacidade: `/politica-de-privacidade/`
- **Arquivos Modificados**: `class-setnan-shortcodes.php` e `class-setnan-cadastro-unico.php`

### ✅ **Personalização do WordPress**
- **Logo**: Substituição do logo WordPress pelo logo SETNAN
- **Cores**: Personalização das cores do login
- **Redirecionamentos**: Logout personalizado para home page
- **Admin Bar**: Remoção do logo WordPress

---

## 📁 **ESTRUTURA DO PLUGIN**

```
wp-content/plugins/setnan/
├── setnan.php                          # Arquivo principal do plugin
├── includes/                           # Classes principais
│   ├── class-setnan-shortcodes.php     # Shortcodes e páginas públicas
│   ├── class-setnan-cotacoes.php       # Gestão de cotações
│   ├── class-setnan-empresas.php       # Gestão de empresas
│   ├── class-setnan-clientes.php       # Gestão de clientes
│   ├── class-setnan-dashboards.php     # Dashboards administrativos
│   ├── class-setnan-categorias.php     # Categorias de serviços
│   ├── class-setnan-admin-bar.php      # Barra administrativa
│   ├── class-setnan-ajax.php           # Funções AJAX
│   ├── class-setnan-notificacoes.php   # Sistema de notificações
│   ├── setnan-cotacoes-publicas.php    # Cotações públicas
│   ├── estados-cidades.php             # Base de dados de estados/cidades
│   ├── class-setnan-dashboard-unico.php # Dashboard unificado (NOVO)
│   ├── class-setnan-header-menu.php    # Menu header personalizado (NOVO)
│   ├── class-setnan-login-customization.php # Personalização login (NOVO)
│   ├── class-setnan-login-unico.php    # Login unificado (NOVO)
│   └── class-setnan-cadastro-unico.php # Cadastro unificado (NOVO)
├── assets/                             # Recursos estáticos
│   ├── css/                           # Estilos
│   ├── js/                            # JavaScript
│   └── images/                        # Imagens
├── templates/                         # Templates personalizados
├── DOCUMENTACAO_COMPLETA.md           # Esta documentação
└── INSTRUCOES-TERMOS-PRIVACIDADE.md   # Instruções para termos (NOVO)
```

---

## 🔧 **CONFIGURAÇÃO E ATIVAÇÃO**

### **Constantes Principais:**
```php
define('SETNAN_VERSION', '1.0.78');
define('SETNAN_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SETNAN_PLUGIN_PATH', plugin_dir_path(__FILE__));
```

### **Hooks de Ativação:**
- `register_activation_hook()` - Cria páginas e configurações
- `register_deactivation_hook()` - Limpeza ao desativar

---

## 📄 **PÁGINAS CRIADAS AUTOMATICAMENTE**

| Slug | Título | Shortcode | Descrição |
|------|--------|-----------|-----------|
| `/` | Home | `[setnan_home]` | Página inicial com busca |
| `/solicitar-cotacao/` | Solicitar Cotação | `[setnan_cotacao_form]` | Formulário de cotação |
| `/cadastrar-empresa/` | Cadastrar como Empresa | `[setnan_cadastro_empresa]` | Cadastro de empresas |
| `/buscar-empresas/` | Buscar Empresas | `[setnan_busca_empresas]` | Lista de empresas |
| `/planos-precos/` | Planos e Preços | `[setnan_planos]` | Planos de assinatura |
| `/categorias-populares/` | Categorias Populares | `[setnan_categorias_populares]` | Categorias de serviços |
| `/dashboard-gerente/` | Dashboard Gerencial | `[setnan_dashboard_gerente]` | Painel administrativo |
| `/dashboard-cliente/` | Dashboard Cliente | `[setnan_dashboard_cliente]` | Painel do cliente |
| `/dashboard-empresa/` | Dashboard Empresa | `[setnan_dashboard_empresa]` | Painel da empresa |
| `/login-empresa/` | Login Empresa | `[setnan_login_empresa]` | Login para empresas |
| `/login-cliente/` | Login Cliente | `[setnan_login_cliente]` | Login para clientes |
| `/minhas-cotacoes/` | Minhas Cotações | `[setnan_minhas_cotacoes]` | Cotações do cliente |
| `/fale-conosco/` | Fale Conosco | `[setnan_fale_conosco]` | Formulário de contato |
| `/dashboard-unico/` | Dashboard Único | `[setnan_dashboard_unico]` | **NOVO** - Painel unificado |
| `/login-unico/` | Login Único | `[setnan_login_unico]` | **NOVO** - Login unificado |
| `/termos-de-uso/` | Termos de Uso | - | **CRIAR** - Página de termos |
| `/politica-de-privacidade/` | Política de Privacidade | - | **CRIAR** - Página de privacidade |

---

## 🎨 **SHORTCODES DISPONÍVEIS**

### **📋 Formulários e Cadastros:**
```php
[setnan_cotacao_form]           # Formulário de solicitação de cotação
[setnan_cadastro_empresa]       # Cadastro de empresa
[setnan_cadastrar_empresa]      # Cadastro de empresa (alternativo)
[setnan_cadastro_cliente]       # Cadastro de cliente
[setnan_login_empresa]          # Login para empresas
[setnan_login_cliente]          # Login para clientes
[setnan_login_unico]            # NOVO - Login unificado com email
[setnan_fale_conosco]           # Formulário de contato
```

### **🏠 Páginas Principais:**
```php
[setnan_home]                   # Página inicial com busca
[setnan_empresas]               # Página de empresas
[setnan_busca_empresas]         # Busca de empresas
[setnan_planos]                 # Planos e preços
[setnan_categorias_populares]   # Categorias de serviços
```

### **📊 Dashboards:**
```php
[setnan_dashboard_gerente]      # Dashboard administrativo
[setnan_dashboard_empresa]      # Dashboard da empresa
[setnan_dashboard_cliente]      # Dashboard do cliente
[setnan_dashboard_unico]        # NOVO - Dashboard unificado
[setnan_minhas_cotacoes]        # Cotações do cliente
```

### **🔐 Widgets de Login:**
```php
[setnan_login_widget]           # Widget completo de login/logout
[setnan_login_compact]          # Widget compacto
[setnan_login_mini]             # Widget minimalista
```

### **📝 Funcionalidades Especiais:**
```php
[setnan_responder_cotacao]      # Responder cotação específica
```

---

## 🗄️ **CUSTOM POST TYPES**

### **1. Cotações (`setnan_cotacao`)**
```php
// Campos principais:
- numero: Número da cotação (ex: COT-2025-000001)
- titulo: Título da cotação
- descricao: Descrição detalhada
- estado: Estado (ex: SP)
- cidade: Cidade (ex: São Paulo)
- localizacao: Localização completa (ex: SP - São Paulo)
- status: Status (pendente, andamento, fechada)
- cliente_id: ID do cliente
- empresa_id: ID da empresa (quando respondida)
- data_limite: Data limite para resposta
- valor_estimado: Valor estimado
- arquivos: Anexos
```

### **2. Empresas (`setnan_empresa`)**
```php
// Campos principais:
- nome_empresa: Nome da empresa
- email: Email de contato
- telefone: Telefone
- celular: Celular
- estado: Estado
- cidade: Cidade
- endereco: Endereço completo
- cnpj: CNPJ
- categoria: Categoria principal
- servicos: Serviços oferecidos
- descricao: Descrição da empresa
- logo: Logo da empresa
- status: Status (ativo, inativo, pendente)
```

---

## 🏷️ **TAXONOMIAS**

### **Categorias (`setnan_categoria`)**
```php
// Categorias de serviços:
- Construção Civil
- Elétrica
- Hidráulica
- Mecânica
- Tecnologia
- Consultoria
- E outras...
```

---

## 🔄 **FUNÇÕES AJAX PRINCIPAIS**

### **Cotações:**
```php
// Ações AJAX:
setnan_solicitar_cotacao              # Solicitar nova cotação
setnan_buscar_cotacoes_publica        # Buscar cotações públicas
setnan_responder_cotacao              # Responder cotação
setnan_editar_cotacao                 # Editar cotação
setnan_excluir_cotacao                # Excluir cotação
setnan_aceitar_cotacao                # Aceitar cotação
setnan_rejeitar_cotacao               # Rejeitar cotação
```

### **Empresas:**
```php
// Ações AJAX:
setnan_cadastrar_empresa              # Cadastrar empresa
setnan_editar_empresa                 # Editar empresa
setnan_buscar_empresas                # Buscar empresas
setnan_carregar_cidades               # Carregar cidades por estado
setnan_get_cidades_por_estado         # Obter cidades (compatibilidade)
setnan_solicitar_codigo_login_empresa # Solicitar código de login
setnan_login_via_codigo_empresa       # Login via código
setnan_solicitar_recuperacao_senha_empresa # Recuperar senha
setnan_verificar_codigo_recuperacao_empresa # Verificar código
```

### **Clientes:**
```php
// Ações AJAX:
setnan_cadastrar_cliente              # Cadastrar cliente
setnan_editar_cliente                 # Editar cliente
setnan_solicitar_codigo_login         # Solicitar código de login
setnan_login_via_codigo               # Login via código
setnan_solicitar_recuperacao_senha    # Recuperar senha
setnan_verificar_codigo_recuperacao   # Verificar código
```

### **Sistema:**
```php
// Ações AJAX:
setnan_seed_demo                      # Dados de demonstração
setnan_upload_arquivo                 # Upload de arquivos
setnan_enviar_contato                 # Enviar mensagem de contato
```

---

## 🎨 **SISTEMA DE ESTILOS**

### **CSS Principal:**
```css
/* Arquivo: assets/css/setnan.css */
- Estilos gerais do plugin
- Formulários personalizados
- Cards e layouts
- Responsividade
```

### **CSS Dashboard:**
```css
/* Arquivo: assets/css/dashboard.css */
- Estilos dos dashboards
- Tabelas e listas
- Botões e ações
- Modais e popups
```

### **Classes CSS Principais:**
```css
.setnan-home              # Container da página inicial
.setnan-form              # Formulários
.setnan-btn               # Botões
.setnan-card              # Cards
.setnan-message           # Mensagens
.setnan-modal             # Modais
.setnan-dashboard         # Dashboards
.setnan-filters           # Filtros de busca
```

---

## 📱 **JAVASCRIPT PRINCIPAL**

### **Arquivo: `assets/js/setnan.js`**
```javascript
// Funcionalidades principais:
- Sistema de estados e cidades
- Busca de cotações
- Busca de empresas
- Formulários dinâmicos
- Upload de arquivos
- Validações
- AJAX calls
```

### **Arquivo: `assets/js/dashboard.js`**
```javascript
// Funcionalidades do dashboard:
- Gestão de cotações
- Gestão de empresas
- Gestão de clientes
- Relatórios
- Filtros avançados
```

---

## 🔐 **SISTEMA DE AUTENTICAÇÃO**

### **Nonces de Segurança:**
```php
'setnan_dashboard_nonce'  # Nonce principal para AJAX
'setnan_cadastro_empresa' # Nonce para cadastro
'setnan_cadastro_cliente' # Nonce para cadastro cliente
```

### **Roles de Usuário:**
```php
'setnan_empresa'          # Role para empresas
'setnan_cliente'          # Role para clientes
'setnan_gerente'          # Role para gerentes
```

---

## 🌍 **SISTEMA DE ESTADOS E CIDADES**

### **Arquivo: `includes/estados-cidades.php`**
```php
// Classe: SETNAN_Estados_Cidades
- get_estados()           # Obter lista de estados
- get_cidades($estado)    # Obter cidades por estado
- cidade_existe()         # Verificar se cidade existe
```

### **Estados Suportados:**
- Todos os 26 estados + DF
- Mais de 5.500 cidades
- Busca por sigla ou nome completo

---

## 📊 **SISTEMA DE NOTIFICAÇÕES**

### **Tipos de Notificação:**
```php
'cotacao_nova'            # Nova cotação recebida
'cotacao_respondida'      # Cotação respondida
'cotacao_aceita'          # Cotação aceita
'cotacao_rejeitada'       # Cotação rejeitada
'empresa_cadastrada'      # Empresa cadastrada
'cliente_cadastrado'      # Cliente cadastrado
```

---

## 🔍 **SISTEMA DE BUSCA**

### **Filtros Disponíveis:**
```php
// Cotações:
- Número da cotação
- Estado
- Cidade
- Categoria
- Status
- Data
- Cliente
- Empresa

// Empresas:
- Nome
- Estado
- Cidade
- Categoria
- Serviços
- Status
```

### **Busca Inteligente:**
- Busca por texto livre
- Filtros combinados
- Busca por localização
- Ordenação personalizada

---

## 📈 **DASHBOARDS**

### **Dashboard Gerencial:**
- Visão geral do sistema
- Estatísticas de cotações
- Gestão de empresas
- Gestão de clientes
- Relatórios
- Configurações

### **Dashboard Empresa:**
- Cotações recebidas
- Histórico de respostas
- Perfil da empresa
- Estatísticas
- Configurações

### **Dashboard Cliente:**
- Minhas cotações
- Status das solicitações
- Histórico
- Perfil
- Configurações

---

## 🛠️ **FUNCIONALIDADES ESPECIAIS**

### **Sistema de Códigos de Acesso:**
- Login sem senha
- Códigos temporários
- Recuperação de senha
- Validação por email

### **Upload de Arquivos:**
- Anexos em cotações
- Logos de empresas
- Documentos
- Validação de tipos
- Limite de tamanho

### **Sistema de Planos:**
- Planos gratuitos
- Planos premium
- Recursos diferenciados
- Controle de acesso

---

## 🔧 **CONFIGURAÇÕES AVANÇADAS**

### **Hooks Personalizados:**
```php
// Filtros:
'setnan_cotacao_args'     # Argumentos de cotações
'setnan_empresa_args'     # Argumentos de empresas
'setnan_busca_args'       # Argumentos de busca

// Ações:
'setnan_cotacao_criada'   # Após criar cotação
'setnan_empresa_cadastrada' # Após cadastrar empresa
'setnan_cliente_cadastrado' # Após cadastrar cliente
```

### **Configurações do Banco:**
```php
// Tabelas utilizadas:
wpjq_posts                # Posts (cotações, empresas)
wpjq_postmeta             # Metadados
wpjq_users                # Usuários
wpjq_usermeta             # Metadados de usuários
wpjq_term_taxonomy        # Taxonomias
wpjq_terms                # Termos
```

---

## 🚀 **OTIMIZAÇÕES**

### **Performance:**
- Cache de consultas
- Lazy loading
- Compressão de assets
- Minificação de CSS/JS

### **SEO:**
- URLs amigáveis
- Meta tags
- Schema markup
- Sitemap automático

### **Segurança:**
- Sanitização de dados
- Validação de entrada
- Nonces de segurança
- Escape de output

---

## 📞 **SUPORTE E MANUTENÇÃO**

### **Logs de Debug:**
```php
// Arquivo: wp-content/debug.log
// Logs do plugin com prefixo: SETNAN DEBUG
```

### **Backup:**
- Backup automático de dados
- Exportação de cotações
- Backup de configurações

### **Atualizações:**
- Sistema de versionamento
- Migração automática
- Compatibilidade com WordPress

---

## 🎯 **CASOS DE USO**

### **1. Cliente Solicita Cotação:**
1. Acessa `/solicitar-cotacao/`
2. Preenche formulário
3. Sistema envia notificação para empresas
4. Empresas respondem
5. Cliente escolhe melhor proposta

### **2. Empresa se Cadastra:**
1. Acessa `/cadastrar-empresa/`
2. Preenche dados
3. Sistema aprova cadastro
4. Empresa recebe notificações de cotações
5. Pode responder e ganhar clientes

### **3. Gerente Administra:**
1. Acessa `/dashboard-gerente/`
2. Visualiza estatísticas
3. Gerencia empresas e clientes
4. Monitora cotações
5. Gera relatórios

---

## 📋 **CHECKLIST DE IMPLEMENTAÇÃO**

### **Instalação:**
- [ ] Plugin ativado
- [ ] Páginas criadas
- [ ] Permalinks atualizados
- [ ] Tema compatível

### **Configuração:**
- [ ] Estados e cidades configurados
- [ ] Categorias criadas
- [ ] Planos definidos
- [ ] Emails configurados

### **Testes:**
- [ ] Cadastro de empresa
- [ ] Cadastro de cliente
- [ ] Solicitação de cotação
- [ ] Sistema de busca
- [ ] Dashboards funcionando

---

## 🔗 **INTEGRAÇÃO COM TEMAS**

### **Tema Porto (Recomendado):**
```php
// Hook específico:
add_action('porto_header_right', array($this, 'add_porto_header_login'));
```

### **Outros Temas:**
```php
// Hook genérico:
add_action('wp_head', array($this, 'add_header_login_widget'));
```

---

## 📊 **MÉTRICAS E ANALYTICS**

### **Dados Coletados:**
- Cotações por período
- Empresas ativas
- Clientes cadastrados
- Taxa de conversão
- Tempo médio de resposta

### **Relatórios Disponíveis:**
- Relatório mensal
- Relatório por categoria
- Relatório por região
- Relatório de performance

---

## 🆕 **FUNCIONALIDADES IMPLEMENTADAS (09/11/2025)**

### **🔐 Sistema de Login Unificado**

#### **Arquivo**: `class-setnan-login-unico.php`
```php
// Login único com email para todos os usuários
add_action('wp_ajax_setnan_login_unico', array($this, 'login_unico'));
add_action('wp_ajax_nopriv_setnan_login_unico', array($this, 'login_unico'));
```

#### **Funcionalidades:**
- ✅ Login com email (não mais CPF/CNPJ)
- ✅ Validação de credenciais
- ✅ Redirecionamento automático para dashboard unificado
- ✅ Suporte a usuários clientes e empresas

### **📊 Dashboard Unificado**

#### **Arquivo**: `class-setnan-dashboard-unico.php`
```php
// Shortcode: [setnan_dashboard_unico]
add_shortcode('setnan_dashboard_unico', array($this, 'dashboard_unico_form'));
```

#### **Funcionalidades:**
- ✅ Informações pessoais editáveis
- ✅ Alteração de senha (seção discreta)
- ✅ Cadastro de empresa via modal
- ✅ Preenchimento automático de campos
- ✅ Estados e cidades dinâmicos
- ✅ Upload de logo da empresa

### **🎨 Header Menu Personalizado**

#### **Arquivo**: `class-setnan-header-menu.php`
```php
// Menu header dinâmico baseado no status de login
add_action('wp_head', array($this, 'add_header_menu'));
```

#### **Funcionalidades:**
- ✅ Login rápido no header (sem redirecionamento)
- ✅ Logout imediato sem confirmação
- ✅ Design responsivo para mobile
- ✅ Botão "Criar Conta" estilizado
- ✅ Redirecionamento automático em caso de erro

### **🔧 Personalização do WordPress**

#### **Arquivo**: `class-setnan-login-customization.php`
```php
// Substituição completa do branding WordPress
add_action('login_head', array($this, 'custom_login_styles'));
add_filter('login_headertext', array($this, 'custom_login_logo_title'));
```

#### **Funcionalidades:**
- ✅ Logo SETNAN no login
- ✅ Cores personalizadas
- ✅ Mensagens de erro customizadas
- ✅ Link de recuperação de senha
- ✅ Logout personalizado
- ✅ Remoção do logo WordPress do admin

### **📋 Cadastro de Empresa Otimizado**

#### **Modificações em**: `class-setnan-empresas.php`
```php
// Validação inteligente baseada no status de login
if ($is_logged_in) {
    $nome_empresa = $current_user->display_name;
    $email = $current_user->user_email;
    // Não exige senha para usuários logados
}
```

#### **Funcionalidades:**
- ✅ Campo senha removido para usuários logados
- ✅ Preenchimento automático de dados
- ✅ Associação ao usuário atual (sem novo usuário)
- ✅ Layout otimizado (celular em linha única)

### **🔗 Links de Termos e Privacidade**

#### **Modificações em**: `class-setnan-shortcodes.php` e `class-setnan-cadastro-unico.php`
```php
// Links funcionais para páginas do WordPress
<a href="<?php echo home_url('/termos-de-uso/'); ?>" target="_blank">termos de uso</a>
<a href="<?php echo home_url('/politica-de-privacidade/'); ?>" target="_blank">política de privacidade</a>
```

#### **Funcionalidades:**
- ✅ Links apontam para páginas específicas
- ✅ Abrem em nova aba
- ✅ Fácil edição via WordPress Admin
- ✅ URLs amigáveis

### **🔄 AJAX Actions Adicionadas**

```php
// Novas ações AJAX implementadas
setnan_login_unico              # Login unificado
setnan_editar_informacoes_pessoais  # Edição de dados pessoais
setnan_alterar_senha            # Alteração de senha
setnan_cadastrar_empresa_modal  # Cadastro de empresa via modal
setnan_logout                   # Logout personalizado
```

---

## 🎨 **PERSONALIZAÇÃO**

### **CSS Customizado:**
```css
/* Adicionar ao tema ou CSS customizado */
.setnan-custom {
    /* Estilos personalizados */
}
```

### **JavaScript Customizado:**
```javascript
// Hooks para JavaScript customizado
jQuery(document).ready(function($) {
    // Código personalizado
});
```

---

## 📝 **NOTAS IMPORTANTES**

1. **Compatibilidade:** WordPress 5.0+
2. **PHP:** Versão 7.4+
3. **MySQL:** Versão 5.6+
4. **Tema:** Compatível com a maioria dos temas
5. **Plugins:** Pode conflitar com plugins de cache

---

## 🆘 **SOLUÇÃO DE PROBLEMAS**

### **Problemas Comuns:**
1. **Cidades não carregam:** Verificar nonce e AJAX
2. **Busca não funciona:** Verificar permissões
3. **Emails não enviam:** Configurar SMTP
4. **CSS não aplica:** Limpar cache

### **Problemas Resolvidos (09/11/2025):**
5. **Logout não funciona:** ✅ Corrigido - Logout imediato sem confirmação
6. **Campo senha no cadastro empresa:** ✅ Corrigido - Removido para usuários logados
7. **Links termos/privacidade vazios:** ✅ Corrigido - Apontam para páginas WordPress
8. **Login não redireciona em erro:** ✅ Corrigido - Redireciona para recuperação de senha
9. **Confirmação desnecessária logout:** ✅ Corrigido - Removida confirmação
10. **Preenchimento manual campos empresa:** ✅ Corrigido - Preenchimento automático

### **Debug:**
```php
// Ativar debug no wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

---

## 📞 **CONTATO E SUPORTE**

- **Website:** https://setnan.com
- **Email:** suporte@setnan.com
- **Documentação:** Este arquivo
- **Versão:** 1.0.78

---

## 📋 **INSTRUÇÕES PARA PÁGINAS LEGAIS**

### **🔗 Criar Páginas de Termos e Privacidade**

#### **1. Acessar WordPress Admin:**
- URL: `http://localhost/setnan/wp-admin/`
- Fazer login com credenciais de administrador

#### **2. Criar Página "Termos de Uso":**
1. **Páginas** → **Adicionar Nova**
2. **Título**: `Termos de Uso`
3. **Slug**: `termos-de-uso` (exatamente assim)
4. **Conteúdo**: Cole seu texto de termos de uso
5. **Status**: Publicado
6. **Publicar**

#### **3. Criar Página "Política de Privacidade":**
1. **Páginas** → **Adicionar Nova**
2. **Título**: `Política de Privacidade`
3. **Slug**: `politica-de-privacidade` (exatamente assim)
4. **Conteúdo**: Cole seu texto de política de privacidade
5. **Status**: Publicado
6. **Publicar**

#### **4. URLs Finais:**
- **Termos de Uso**: `http://localhost/setnan/termos-de-uso/`
- **Política de Privacidade**: `http://localhost/setnan/politica-de-privacidade/`

#### **5. Verificação:**
- ✅ Links nos formulários de cadastro funcionam
- ✅ Abrem em nova aba (`target="_blank"`)
- ✅ Conteúdo das páginas está correto

---

*Documentação atualizada em: 09/11/2025*
*Plugin SETNAN - Plataforma de Cotações Industriais*
