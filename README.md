# Plugin SETNAN - Plataforma de Cotações Industriais

## Descrição

O plugin SETNAN é uma plataforma inteligente para cotações e orçamentos industriais desenvolvida para WordPress. Permite que indivíduos e empresas solicitem cotações gratuitas, que empresas se registrem e listem seus serviços, e oferece um serviço especializado de cotação sob demanda pela equipe SETNAN.

## Funcionalidades Principais

### Para Usuários Finais (Clientes)
- Acesso gratuito ao site
- Formulário para solicitar cotações
- Lista de empresas registradas filtrada por categoria/serviço
- Opção de solicitar cotação diretamente da equipe SETNAN

### Para Empresas (Fornecedores)
- Registro básico gratuito (nome, contato, cidade/estado)
- Plano pago necessário para listagem completa de categorias/serviços e aparecer nos resultados de busca

### Recursos Principais
- Portal de busca
- Cadastro de empresas
- Sistema de pagamentos
- Solicitações de cotação

## Instalação

1. **Faça upload do plugin** para a pasta `/wp-content/plugins/` do seu WordPress
2. **Ative o plugin** através do menu 'Plugins' no painel administrativo do WordPress
3. **Configure as páginas** - O plugin criará automaticamente as páginas necessárias com os shortcodes apropriados

## Páginas Criadas Automaticamente

Após a ativação, o plugin criará as seguintes páginas:

- **Solicitar Cotação** - Formulário para solicitar cotações
- **Cadastrar Empresa** - Formulário para empresas se registrarem
- **Buscar Empresas** - Interface de busca de empresas
- **Planos e Preços** - Exibição dos planos disponíveis
- **Categorias Populares** - Grid de categorias populares
- **Dashboard Gerencial** - Painel administrativo para gerentes
- **Meu Dashboard** - Dashboard personalizado para clientes
- **Dashboard Empresarial** - Painel de controle para empresas

## Shortcodes Disponíveis

### `[setnan_cotacao_form]`
Exibe o formulário para solicitar cotações.

### `[setnan_cadastro_empresa]`
Exibe o formulário para cadastro de empresas.

### `[setnan_busca_empresas]`
Exibe a interface de busca de empresas.

### `[setnan_planos]`
Exibe os planos de assinatura disponíveis.

### `[setnan_categorias_populares]`
Exibe um grid com as categorias mais populares.

### `[setnan_dashboard_gerente]`
Exibe o dashboard administrativo para gerentes.

### `[setnan_dashboard_cliente]`
Exibe o dashboard personalizado para clientes.

### `[setnan_dashboard_empresa]`
Exibe o dashboard empresarial para empresas cadastradas.

## Estrutura de Dados (WordPress Nativo)

O plugin utiliza recursos nativos do WordPress:

### Custom Post Types
- **`setnan_empresa`** - Dados das empresas cadastradas
- **`setnan_cotacao`** - Solicitações de cotação
- **`setnan_plano`** - Planos de assinatura

### Taxonomies
- **`setnan_categoria`** - Categorias de serviços (hierárquica)
- **`setnan_servico`** - Serviços específicos
- **`setnan_estado`** - Estados brasileiros
- **`setnan_cidade`** - Cidades

### Meta Fields
- **Empresas**: email, telefone, cidade, estado, status, plano, data_cadastro
- **Cotações**: nome_solicitante, email_solicitante, telefone_solicitante, categoria, servico, orcamento, prazo, localizacao, status, data_solicitacao
- **Planos**: preco, periodo, recursos, ordem

## Planos Disponíveis

### Gratuito
- Registro básico da empresa
- Informações limitadas

### Básico
- Listagem completa de serviços
- Aparece nos resultados de busca
- R$ 29,90/mês

### Premium
- Destaque nos resultados de busca
- Relatórios avançados
- Suporte prioritário
- R$ 59,90/mês

## Configuração de E-mail

O plugin envia e-mails automáticos para:

- Confirmação de cadastro de empresa
- Notificação de nova solicitação de cotação
- Confirmação de contratação de plano
- Lembretes de expiração de assinatura

## Personalização

### CSS
Os estilos estão localizados em `assets/css/setnan.css` e podem ser personalizados conforme necessário.

### JavaScript
As funcionalidades frontend estão em `assets/js/setnan.js` e incluem:

- Máscaras de entrada (telefone, CEP, CPF/CNPJ)
- Validação client-side
- Submissões AJAX
- Auto-save de formulários

## Dashboards Personalizados

### Dashboard Gerencial
- **Estatísticas em tempo real** de empresas, cotações e planos
- **Gestão de cotações** com status e atendimento
- **Relatórios e gráficos** de performance
- **Ações rápidas** para aprovação e configurações
- **Acesso restrito** apenas para gerentes e administradores

### Dashboard Cliente
- **Histórico de cotações** solicitadas
- **Status de cada solicitação** em tempo real
- **Ações rápidas** para novas cotações
- **Interface intuitiva** sem aparência de WordPress

### Dashboard Empresarial
- **Cotações recebidas** filtradas por relevância
- **Estatísticas de perfil** (visualizações, contatos)
- **Gestão de serviços** e categorias
- **Informações do plano** contratado
- **Relatórios de performance**

## Vantagens da Abordagem Nativa

### Custom Post Types
- **Integração perfeita** com o WordPress
- **Interface familiar** para administradores
- **SEO otimizado** automaticamente
- **Permalinks amigáveis** configuráveis

### Taxonomies
- **Organização hierárquica** de categorias
- **Filtros nativos** do WordPress
- **URLs semânticas** para categorias/serviços
- **Facilidade de manutenção**

### Meta Fields
- **Dados estruturados** e organizados
- **Busca otimizada** com meta_query
- **Flexibilidade** para adicionar novos campos
- **Compatibilidade** com plugins de SEO

## Suporte

Para suporte técnico ou dúvidas sobre o plugin, entre em contato com a equipe SETNAN.

## Versão

Versão atual: 1.0.0

## Licença

Este plugin foi desenvolvido especificamente para a plataforma SETNAN.
