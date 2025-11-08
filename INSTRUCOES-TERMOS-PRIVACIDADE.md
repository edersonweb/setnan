# 📋 INSTRUÇÕES - TERMOS DE USO E POLÍTICA DE PRIVACIDADE

## ✅ **Links Corrigidos**

Os links nos formulários de cadastro agora apontam para:
- **Termos de Uso**: `http://localhost/setnan/termos-de-uso/`
- **Política de Privacidade**: `http://localhost/setnan/politica-de-privacidade/`

## 🔧 **Como Criar as Páginas**

### **1. Acessar WordPress Admin**
1. Vá para `http://localhost/setnan/wp-admin/`
2. Faça login com suas credenciais

### **2. Criar Página "Termos de Uso"**
1. **Páginas** → **Adicionar Nova**
2. **Título**: `Termos de Uso`
3. **Slug**: `termos-de-uso` (deve ser exatamente isso)
4. **Conteúdo**: Cole seu texto de termos de uso
5. **Publicar**

### **3. Criar Página "Política de Privacidade"**
1. **Páginas** → **Adicionar Nova**
2. **Título**: `Política de Privacidade`
3. **Slug**: `politica-de-privacidade` (deve ser exatamente isso)
4. **Conteúdo**: Cole seu texto de política de privacidade
5. **Publicar**

## 📝 **Exemplo de Conteúdo**

### **Termos de Uso - Estrutura Sugerida:**
```
1. ACEITAÇÃO DOS TERMOS
2. DESCRIÇÃO DO SERVIÇO
3. CADASTRO E CONTA DO USUÁRIO
4. OBRIGAÇÕES DO USUÁRIO
5. PROIBIÇÕES
6. PROPRIEDADE INTELECTUAL
7. PRIVACIDADE E PROTEÇÃO DE DADOS
8. RESPONSABILIDADES
9. MODIFICAÇÕES
10. RESCISÃO
11. DISPOSIÇÕES GERAIS
```

### **Política de Privacidade - Estrutura Sugerida:**
```
1. INFORMAÇÕES GERAIS
2. DADOS COLETADOS
3. FINALIDADE DO TRATAMENTO
4. COMPARTILHAMENTO DE DADOS
5. SEGURANÇA DOS DADOS
6. DIREITOS DO USUÁRIO
7. RETENÇÃO DE DADOS
8. ALTERAÇÕES NA POLÍTICA
9. CONTATO
```

## 🎯 **URLs Finais**

Após criar as páginas, os links funcionarão em:
- **Termos**: `http://localhost/setnan/termos-de-uso/`
- **Privacidade**: `http://localhost/setnan/politica-de-privacidade/`

## ✅ **Verificação**

1. **Teste os links** nos formulários de cadastro
2. **Verifique se abrem** em nova aba (`target="_blank"`)
3. **Confirme o conteúdo** das páginas

## 🔧 **Arquivos Modificados**

- ✅ `wp-content/plugins/setnan/includes/class-setnan-shortcodes.php` (linha 5480)
- ✅ `wp-content/plugins/setnan/includes/class-setnan-cadastro-unico.php` (linha 68)

## 📱 **Onde Aparecem**

Os links aparecem em:
- ✅ Formulário de cadastro unificado (`/login-unico/`)
- ✅ Formulário de cadastro de cliente
- ✅ Outros formulários de registro

---

**Pronto! Agora você pode criar as páginas no WordPress Admin e os links funcionarão automaticamente.**
