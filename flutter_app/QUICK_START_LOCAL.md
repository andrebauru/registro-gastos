# 🚀 Quick Start - Gastos App (100% Local)

## ✅ O App Funciona COMPLETAMENTE OFFLINE

O **Gastos App** agora roda **100% local** no seu celular ou emulador, sem precisar de servidor PHP externo!

### Dados armazenados localmente com SQLite
- ✅ Sem necessidade de configurar IP/servidor
- ✅ Funciona offline
- ✅ Dados salvos no dispositivo
- ✅ Proteção por senha

---

## 📱 Como Executar

### 1. Instalar dependências
```bash
cd flutter_app
flutter pub get
```

### 2. Rodar no emulador/celular
```bash
flutter run
```

### 3. Primeiro acesso
- Na primeira vez, digite **qualquer senha**
- Essa senha será salva para proteger seus dados
- Use sempre a mesma senha para acessar

---

## 🎯 Funcionalidades Locais

### ✅ Autenticação
- Senha criada no primeiro acesso
- Dados protegidos localmente

### ✅ Gastos
- Criar, editar e deletar gastos
- Categorizar por tipo
- Adicionar observações

### ✅ Contas a Pagar
- Gerenciar contas vencidas e pendentes
- Marcar como pago
- Prorrogar vencimentos

### ✅ Contas a Receber
- Gerenciar recebimentos
- Controlar status
- Histórico completo

### ✅ Dashboard
- Gráficos de gastos por categoria
- Resumo mensal
- Visualização de tendências

### ✅ Configurações
- Idioma (PT, EN, ES, JA)
- Moeda (BRL, USD, EUR, JPY)
- Formato de data/hora

---

## 💾 Armazenamento

Os dados são salvos em um banco SQLite local:
- **Local**: Pasta de dados do app no dispositivo
- **Segurança**: Protegido pela senha do app
- **Backup**: Use as ferramentas do próprio dispositivo para backup

---

## 🔧 Estrutura de Dados

### Tabelas SQLite:
- `settings` - Configurações e senha
- `gastos` - Registro de gastos
- `contas_pagar` - Contas a pagar
- `contas_receber` - Contas a receber

---

## ❓ FAQ

### Como resetar a senha?
Desinstale e reinstale o app (isso apagará todos os dados).

### Os dados ficam salvos?
Sim! Tudo fica salvo no dispositivo mesmo após fechar o app.

### Posso usar em múltiplos dispositivos?
Cada dispositivo terá seus próprios dados. Não há sincronização automática.

### Como fazer backup?
Use as ferramentas de backup do Android/iOS para fazer backup dos dados do app.

---

## 🎉 Pronto para usar!

O app está 100% funcional offline. Basta executar `flutter run` e começar a usar!
