# 💰 Gastos App - Sistema de Gestão Financeira

<div align="center">

![Flutter](https://img.shields.io/badge/Flutter-3.3+-02569B?style=for-the-badge&logo=flutter&logoColor=white)
![Dart](https://img.shields.io/badge/Dart-3.0+-0175C2?style=for-the-badge&logo=dart&logoColor=white)
![License](https://img.shields.io/badge/License-Proprietário-red?style=for-the-badge)
![Platform](https://img.shields.io/badge/Platform-Android%20%7C%20iOS-green?style=for-the-badge)

**App mobile multiplataforma para gestão completa de finanças pessoais e empresariais**

[Recursos](#-recursos) •
[Screenshots](#-screenshots) •
[Instalação](#-instalação) •
[Uso](#-como-usar) •
[API](#-api) •
[Licença](#-licença)

</div>

---

## 📱 Screenshots

<div align="center">

### Tela de Login
<img src="https://via.placeholder.com/300x600/1976D2/FFFFFF?text=Login+Screen" alt="Tela de Login" width="250"/>

*Interface de autenticação segura*

### Dashboard
<img src="https://via.placeholder.com/300x600/1976D2/FFFFFF?text=Dashboard" alt="Dashboard" width="250"/>

*Visão geral completa das finanças com gráficos interativos*

### Gestão de Gastos
<img src="https://via.placeholder.com/300x600/1976D2/FFFFFF?text=Gastos+Screen" alt="Gastos" width="250"/>

*Lista de gastos com categorização e filtros*

</div>

<div align="center">

### Contas a Pagar
<img src="https://via.placeholder.com/300x600/E53935/FFFFFF?text=Contas+a+Pagar" alt="Contas a Pagar" width="250"/>

*Controle de contas a pagar com alertas de vencimento*

### Contas a Receber
<img src="https://via.placeholder.com/300x600/43A047/FFFFFF?text=Contas+a+Receber" alt="Contas a Receber" width="250"/>

*Gerenciamento de contas a receber*

### Configurações
<img src="https://via.placeholder.com/300x600/1976D2/FFFFFF?text=Settings" alt="Configurações" width="250"/>

*Personalização de idioma, moeda e preferências*

</div>

---

## ✨ Recursos

### 💼 Gestão Financeira Completa
- ✅ **Dashboard Intuitivo** - Visão geral com gráficos de pizza e resumos financeiros
- 💰 **Gastos** - Cadastro e controle de despesas com categorização
- 📤 **Contas a Pagar** - Gerenciamento de contas com alertas de vencimento
- 📥 **Contas a Receber** - Controle de recebimentos e previsão de entrada
- 📊 **Saldo Projetado** - Cálculo automático do saldo futuro

### 🌍 Internacionalização
Suporte completo a 4 idiomas:
- 🇧🇷 Português
- 🇺🇸 English
- 🇪🇸 Español
- 🇯🇵 日本語 (Japonês)

### 🎨 Interface Moderna
- Material Design 3
- Tema responsivo e adaptativo
- Navegação intuitiva com bottom navigation
- Pull-to-refresh em todas as listas
- Formulários validados

### 💾 Funcionalidades Técnicas
- Autenticação com sessão persistente
- Sincronização em tempo real com API REST
- Cache local com SharedPreferences
- Gerenciamento de estado com Provider
- Validação de formulários
- Tratamento de erros robusto

---

## 🏗️ Arquitetura

```
flutter_app/
├── lib/
│   ├── main.dart                      # Entry point
│   ├── models/                        # Modelos de dados
│   │   ├── gasto.dart
│   │   ├── conta_pagar.dart
│   │   ├── conta_receber.dart
│   │   ├── dashboard_data.dart
│   │   └── app_settings.dart
│   ├── providers/                     # Gerenciamento de estado
│   │   ├── auth_provider.dart
│   │   ├── gastos_provider.dart
│   │   ├── contas_pagar_provider.dart
│   │   ├── contas_receber_provider.dart
│   │   └── settings_provider.dart
│   ├── screens/                       # Telas do app
│   │   ├── login_screen.dart
│   │   ├── home_screen.dart
│   │   ├── dashboard_screen.dart
│   │   ├── gastos_screen.dart
│   │   ├── gasto_form_screen.dart
│   │   ├── contas_pagar_screen.dart
│   │   ├── conta_pagar_form_screen.dart
│   │   ├── contas_receber_screen.dart
│   │   ├── conta_receber_form_screen.dart
│   │   └── settings_screen.dart
│   ├── services/                      # Serviços e API
│   │   └── api_client.dart
│   └── utils/                         # Utilitários
│       ├── format_helper.dart
│       └── app_localizations.dart
└── pubspec.yaml
```

### Padrões Utilizados
- **MVVM** (Model-View-ViewModel) com Provider
- **Repository Pattern** no backend PHP
- **Clean Architecture** na organização de pastas
- **Single Responsibility Principle**

---

## 🚀 Instalação

### Pré-requisitos

- Flutter SDK 3.3 ou superior ([Instalar Flutter](https://flutter.dev/docs/get-started/install))
- Dart SDK 3.0 ou superior
- Android Studio / Xcode (para emuladores)
- Servidor PHP com a API backend

### Passo 1: Clone o repositório

```bash
git clone <url-do-repositorio>
cd Gastos/flutter_app
```

### Passo 2: Instale as dependências

```bash
flutter pub get
```

### Passo 3: Configure a API

Edite o arquivo `lib/services/api_client.dart` e configure a URL do servidor:

```dart
static const String baseUrl = 'http://SEU_IP:8000';
```

**Configurações por plataforma:**
- **Emulador Android**: `http://10.0.2.2:8000`
- **iOS Simulator**: `http://localhost:8000`
- **Dispositivo Físico**: `http://192.168.X.X:8000` (IP da sua máquina na rede local)

### Passo 4: Inicie o servidor PHP

```bash
cd ../  # volta para a pasta raiz do projeto
php -S 0.0.0.0:8000
```

### Passo 5: Execute o app

```bash
flutter run
```

---

## 🎯 Como Usar

### 1️⃣ Login
- Abra o app
- Digite a senha: `230788`
- Clique em "Entrar"

### 2️⃣ Dashboard
Visualize:
- Saldo projetado (receitas - despesas - gastos)
- Total de contas a pagar pendentes
- Total de contas a receber pendentes
- Gastos do mês atual
- Gráfico de gastos por categoria

### 3️⃣ Registrar Gastos
1. Vá para a aba "Gastos"
2. Clique no botão `+`
3. Preencha:
   - Descrição
   - Valor
   - Categoria
   - Data
   - Observação (opcional)
4. Clique em "Criar"

### 4️⃣ Gerenciar Contas a Pagar
1. Vá para a aba "A Pagar"
2. Clique no botão `+`
3. Preencha os dados da conta
4. Marque como "Paga" quando necessário
5. Contas vencidas aparecem em vermelho

### 5️⃣ Gerenciar Contas a Receber
1. Vá para a aba "A Receber"
2. Adicione novas contas
3. Marque como "Recebida" após o pagamento

### 6️⃣ Configurações
- Acesse via ícone ⚙️ no canto superior direito
- Altere idioma, locale e moeda
- Clique em "Salvar" para aplicar

---

## 🔌 API

### Endpoints Utilizados

#### Autenticação
```
POST   /login.php
GET    /logout.php
```

#### Dashboard
```
GET    /api.php?resource=dashboard
```

#### Gastos
```
GET    /api.php?resource=gastos
GET    /api.php?resource=gastos&id={id}
POST   /api.php?resource=gastos
PUT    /api.php?resource=gastos&id={id}
DELETE /api.php?resource=gastos&id={id}
GET    /api.php?resource=gastos&action=summary
```

#### Contas a Pagar
```
GET    /api.php?resource=contas-pagar
GET    /api.php?resource=contas-pagar&id={id}
POST   /api.php?resource=contas-pagar
PUT    /api.php?resource=contas-pagar&id={id}
DELETE /api.php?resource=contas-pagar&id={id}
PUT    /api.php?resource=contas-pagar&id={id}&action=prorrogar
GET    /api.php?resource=contas-pagar&action=summary
```

#### Contas a Receber
```
GET    /api.php?resource=contas-receber
GET    /api.php?resource=contas-receber&id={id}
POST   /api.php?resource=contas-receber
PUT    /api.php?resource=contas-receber&id={id}
DELETE /api.php?resource=contas-receber&id={id}
PUT    /api.php?resource=contas-receber&id={id}&action=prorrogar
GET    /api.php?resource=contas-receber&action=summary
```

#### Configurações
```
GET    /api.php?resource=settings
PUT    /api.php?resource=settings
```

### Formato de Resposta

```json
{
  "success": true,
  "data": { ... }
}
```

### Tratamento de Erros

```json
{
  "success": false,
  "error": "Mensagem de erro"
}
```

---

## 📦 Dependências

### Principais Pacotes

| Pacote | Versão | Descrição |
|--------|--------|-----------|
| [provider](https://pub.dev/packages/provider) | ^6.1.1 | Gerenciamento de estado |
| [http](https://pub.dev/packages/http) | ^1.2.0 | Cliente HTTP |
| [shared_preferences](https://pub.dev/packages/shared_preferences) | ^2.2.2 | Armazenamento local |
| [fl_chart](https://pub.dev/packages/fl_chart) | ^0.66.0 | Gráficos interativos |
| [image_picker](https://pub.dev/packages/image_picker) | ^1.0.7 | Seleção de imagens |
| [cached_network_image](https://pub.dev/packages/cached_network_image) | ^3.3.1 | Cache de imagens |
| [intl](https://pub.dev/packages/intl) | ^0.20.2 | Internacionalização |

---

## 🛠️ Desenvolvimento

### Executar em modo debug
```bash
flutter run
```

### Executar em modo release
```bash
flutter run --release
```

### Gerar APK
```bash
flutter build apk --release
```

### Gerar App Bundle (Google Play)
```bash
flutter build appbundle --release
```

### Gerar IPA (iOS)
```bash
flutter build ios --release
```

### Análise de código
```bash
dart analyze
```

### Formatar código
```bash
dart format .
```

---

## 🐛 Troubleshooting

### Erro: "Target of URI doesn't exist"
**Solução**: Execute `flutter pub get` para instalar as dependências.

### Erro de conexão com a API
**Verificar**:
1. Servidor PHP está rodando (`php -S 0.0.0.0:8000`)
2. URL base no `api_client.dart` está correta
3. Dispositivo/emulador está na mesma rede (para dispositivos físicos)

### Senha incorreta
A senha padrão é `230788` (configurada em `config.php` do backend).

### Problemas com CORS
Os headers CORS já estão configurados na API. Se persistir, verifique o arquivo `api.php`.

---

## 🔄 Roadmap

### Versão 2.0 (Em Planejamento)
- [ ] Upload e visualização de anexos/comprovantes
- [ ] Modo offline com sincronização
- [ ] Notificações push de vencimentos
- [ ] Biometria para login
- [ ] Filtros avançados e buscas
- [ ] Exportação de relatórios em PDF
- [ ] Gráficos de evolução temporal
- [ ] Backup e restauração de dados
- [ ] Modo escuro

---

## 📄 Licença e Direitos Autorais

**Copyright © 2026 Andre Silva. Todos os direitos reservados.**

Este software é proprietário e confidencial. Não é permitido:
- Copiar, modificar ou distribuir este software
- Usar este software para fins comerciais sem autorização
- Fazer engenharia reversa ou descompilar o código

### Uso Autorizado
O uso deste software é permitido apenas para:
- Desenvolvimento e testes internos
- Uso pessoal não comercial
- Demonstrações e apresentações

Para solicitar licença comercial ou permissões especiais, entre em contato:
- **Autor**: Andre Silva
- **Email**: [seu-email@exemplo.com]

---

## 👨‍💻 Autor

<div align="center">

### Andre Silva

**Desenvolvedor Full Stack | Flutter & PHP**

[![GitHub](https://img.shields.io/badge/GitHub-100000?style=for-the-badge&logo=github&logoColor=white)](https://github.com/andresilva)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0077B5?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/andresilva)

</div>

---

## 🙏 Agradecimentos

- Flutter Team pela excelente framework
- Comunidade open source pelos pacotes utilizados
- Todos que contribuíram com feedback e testes

---

## 📞 Suporte

Para reportar bugs ou solicitar recursos:
- 🐛 Abra uma issue no GitHub
- 📧 Envie um email para [seu-email@exemplo.com]
- 💬 Entre em contato pelo LinkedIn

---

<div align="center">

**Feito com ❤️ e Flutter por Andre Silva**

⭐ Se você gostou deste projeto, deixe uma estrela!

</div>
