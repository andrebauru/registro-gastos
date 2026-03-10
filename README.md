# 💸 Registro de Gastos

Sistema de gestão financeira pessoal com **app web em PHP** e **app mobile em Flutter**. Controla três entidades financeiras: Gastos, Contas a Pagar e Contas a Receber.

---

## 🗂️ Funcionalidades

- **Dashboard** — Resumo financeiro com gráficos (Chart.js / fl_chart)
- **Gastos** — Registro de despesas com categorias e recibos em foto
- **Contas a Pagar** — Controle de vencimentos, pagamentos e prorrogações
- **Contas a Receber** — Acompanhamento de recebimentos esperados e confirmados
- **Relatórios** — Visão consolidada por período
- **Configurações** — Idioma (🇧🇷 PT · 🇺🇸 EN · 🇪🇸 ES · 🇯🇵 JA), moeda e locale
- **Autenticação** — Login com senha protegida por bcrypt

---

## 🏗️ Arquitetura

### Web (PHP)

```
api.php → Services/ → Repositories/ → JsonDatabase → database/*.json
```

| Camada | Responsabilidade |
|---|---|
| `api.php` | Entrada REST única, roteamento por `?resource=` |
| `src/Services/` | Regras de negócio, validação de campos (`ALLOWED_FIELDS`) |
| `src/Repositories/` | CRUD, filtros por `status`, `mes`, `ano`, `busca` |
| `src/JsonDatabase.php` | Persistência em JSON com `flock()` para segurança em escrita |
| `src/Response.php` | Respostas padronizadas `{success, data\|error}` |

**Sem banco de dados SQL** — toda persistência é em arquivos JSON em `database/`.

### Mobile (Flutter)

- **Local-first**: dados em SQLite local via `sqflite`
- **State management**: Provider (um provider por entidade)
- **Gráficos**: `fl_chart`
- **Autenticação**: senha armazenada localmente via `SharedPreferences`

```
lib/
├── main.dart
├── models/          # Modelos de dados
├── providers/       # Estado global (AuthProvider, GastosProvider, …)
├── screens/         # Telas (Dashboard, Gastos, ContasPagar, ContasReceber, …)
├── services/        # LocalDatabase (SQLite)
└── utils/           # Helpers de formatação
```

---

## 🚀 Como rodar

### Pré-requisitos

- PHP >= 8.1
- Composer
- Flutter SDK >= 3.3

### Web

```bash
# 1. Instalar dependências PHP
composer install

# 2. Copiar e configurar (definir senha em auth.password)
cp config.example.php config.php

# 3. Inicializar os arquivos JSON do banco (seguro re-executar)
php setup.php

# 4. Iniciar servidor de desenvolvimento
php -S 0.0.0.0:8000
```

Acesse: [http://localhost:8000](http://localhost:8000)

### Flutter (Mobile)

```bash
cd flutter_app
flutter pub get
flutter run          # conectar dispositivo ou emulador
flutter build apk    # Android
flutter build ios    # iOS (requer macOS)
```

---

## 🔑 Autenticação

- **Web**: sessão PHP + senha armazenada como hash bcrypt em `config.php`
- **Mobile**: senha local em SQLite

A senha padrão é definida durante o `setup.php`. Para alterá-la, use a tela de **Configurações** da aplicação.

> ⚠️ **Nunca commite `config.php`** — ele contém o hash da sua senha.

---

## 🌍 Internacionalização

Arquivos de tradução em `lang/{pt,en,es,ja}.php`. Para adicionar uma string nova, adicione em **todos os quatro** arquivos.

---

## 📁 Estrutura de pastas

```
.
├── api.php                 # API REST (entrada única)
├── index.php               # Dashboard web
├── login.php / logout.php
├── relatorio.php
├── configuracoes.php
├── setup.php               # Inicialização do banco JSON
├── config.php              # ⚠️ Não commitar (senha)
├── config.example.php      # Template de configuração
├── composer.json
├── src/
│   ├── JsonDatabase.php
│   ├── Response.php
│   ├── Services/
│   └── Repositories/
├── assets/
│   ├── css/app.css
│   └── js/app.js
├── lang/                   # pt, en, es, ja
├── database/               # ⚠️ Não commitar (dados pessoais)
│   ├── gastos.json
│   ├── contas_pagar.json
│   ├── contas_receber.json
│   ├── settings.json
│   └── uploads/
└── flutter_app/            # App mobile Flutter
```

---

## 🛠️ Stack

| Componente | Tecnologia |
|---|---|
| Backend | PHP 8.1+, sem framework |
| Persistência | JSON files (`flock` safe) |
| Frontend web | Bootstrap 5, Chart.js 4, JS vanilla |
| Mobile | Flutter 3, Dart |
| Estado mobile | Provider |
| DB mobile | SQLite (`sqflite`) |
| Gráficos mobile | fl_chart |

---

## 📜 Licença

Uso pessoal. Sinta-se livre para adaptar.
