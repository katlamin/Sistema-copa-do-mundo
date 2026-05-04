# 🚀 ROADMAP - Sistema Seleções Copa do Mundo 2026
**Status Geral:** 65% Concluído | **Próxima Release:** 20/04/2026


## 🔄 EM PROGRESSO (Fase 2 - Edição)
| # | Tarefa | Responsável | Prazo | Progresso |
|---|--------|-------------|-------|-----------|
| 5 | Links Editar/Deletar na lista | Você | 15/04/2026 | 80% |
| 6 | Formulário editar.php funcional | Você | 16/04/2026 | 50% |

## ⏳ PRÓXIMAS IMPLEMENTAÇÕES (Fase 3 - Melhorias)
### **Sprint 1 (17-23/04)**
- [ ] **Autenticação/Login** - Usuários admin
- [ ] **Validações frontend** - JavaScript + Bootstrap
- [ ] **Upload bandeira** - Imagem por seleção
- [ ] **Filtros na lista** - Grupo/Títulos

### **Sprint 2 (24-30/04)**
- [ ] **Dashboard estatístico** - Gráficos Títulos/Grupos
- [ ] **Export CSV/PDF** - Relatórios
- [ ] **API REST** - Integração mobile
- [ ] **Paginação** - Lista grandes volumes

### **Sprint 3 (01-07/05)**
- [ ] **Sistema Jogos** - Previsões/Resultados
- [ ] **Busca avançada** - Ajax
- [ ] **Responsivo mobile** - Bootstrap 5
- [ ] **Deploy Heroku/Vercel**

## 📋 CHECKLIST DETALHADO DO ESCOPO

### **Fase 1 - MVC (CONCLUÍDA)**

[x] Criar o banco de dados "copa_db" no MySQL Workbench 
[x] Criar as pastas MVC (Model, View e Controller), além da pasta config
[x] Conexão com o banco de dados pelo config/ Database.php 
[x] Controller SelecaoController.php (index/salvar/novo/atualizar dados/criar seleções/editar/deletar)
[x] Model Selecao.php (CRUD básico)
[x] View lista.php + create.php + editar.php
[x] Banco selecoes (id/nome/grupo/titulos/criado_em)
[x] Roteamento index.php
[x] Adicionar ID automaticamente na tabela
[x] Vincular o link do arquivo editar.php na página inicial, lista.php
[x] Criar a página editar.php para editar dados das seleções
[x] Deletar dados 

### **Fase 2 - Edição (EM ANDAMENTO)**
[100%] Links editar/deletar na tabela
[100%] editar.php com dados carregados
[30%] atualizarDados() funcional
[10%] Confirmar deleção JS
[ ] Upload foto bandeira

## **Fase 3 - A Realizar**
[ ] Validações JS no form
[ ] Bootstrap para design bonito
[ ] Upload foto bandeira


### **Fase 3 - Melhorias (PLANEJADAS)**