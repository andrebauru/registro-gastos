# Guia Rápido - Gastos App Flutter

## 🚀 Início Rápido

### 1. Preparar o Servidor PHP

Abra um terminal na pasta raiz do projeto PHP:

```bash
cd d:\Programacao\Gastos
php -S 0.0.0.0:8000
```

O servidor estará disponível em: `http://localhost:8000`

### 2. Configurar URL da API no App

Edite `flutter_app/lib/services/api_client.dart` linha 7:

**Para emulador Android:**
```dart
static const String baseUrl = 'http://10.0.2.2:8000';
```

**Para iOS Simulator:**
```dart
static const String baseUrl = 'http://localhost:8000';
```

**Para dispositivo físico (mesma rede WiFi):**
```dart
static const String baseUrl = 'http://SEU_IP:8000';  // Ex: http://192.168.1.100:8000
```

Para descobrir seu IP:
- Windows: `ipconfig` no CMD
- Mac/Linux: `ifconfig` ou `ip addr`

### 3. Instalar Dependências Flutter

```bash
cd flutter_app
flutter pub get
```

### 4. Executar o App

```bash
flutter run
```

Ou, se tiver múltiplos dispositivos:
```bash
flutter devices  # Lista dispositivos disponíveis
flutter run -d <device-id>
```

### 5. Fazer Login

Use a senha padrão: **230788**

(Configurada em `config.php`)

## 📱 Comandos Úteis

### Verificar dispositivos conectados
```bash
flutter devices
```

### Executar em dispositivo específico
```bash
flutter run -d chrome          # Web
flutter run -d windows         # Windows Desktop
flutter run -d <android-id>    # Android
flutter run -d <ios-id>        # iOS
```

### Hot Reload durante desenvolvimento
Pressione `r` no terminal onde o app está rodando

### Hot Restart
Pressione `R` no terminal

### Limpar build cache
```bash
flutter clean
flutter pub get
```

### Ver logs
```bash
flutter logs
```

## 🔧 Troubleshooting

### Erro "Unable to connect"
1. Verifique se o servidor PHP está rodando
2. Teste a URL no navegador: `http://SEU_IP:8000`
3. Verifique firewall (pode estar bloqueando)
4. Certifique-se de estar na mesma rede WiFi

### Erro de autenticação
1. Verifique a senha em `config.php`
2. Tente limpar os dados do app e fazer login novamente

### Problemas com dependências
```bash
flutter clean
flutter pub get
flutter pub upgrade
```

### App não compila
```bash
flutter doctor -v
```
Resolva todos os problemas indicados.

## 📊 Estrutura de Pastas

```
flutter_app/
├── lib/
│   ├── main.dart              # Ponto de entrada
│   ├── models/                # Modelos de dados
│   │   ├── gasto.dart
│   │   ├── conta_pagar.dart
│   │   ├── conta_receber.dart
│   │   ├── dashboard_data.dart
│   │   └── app_settings.dart
│   ├── providers/             # Gerenciadores de estado
│   │   ├── auth_provider.dart
│   │   ├── gastos_provider.dart
│   │   ├── contas_pagar_provider.dart
│   │   ├── contas_receber_provider.dart
│   │   └── settings_provider.dart
│   ├── screens/               # Telas do app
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
│   ├── services/              # Serviços e API
│   │   └── api_client.dart
│   └── utils/                 # Utilitários
│       ├── app_localizations.dart
│       └── format_helper.dart
├── pubspec.yaml               # Dependências
├── analysis_options.yaml      # Regras de lint
├── README.md                  # Documentação completa
└── QUICK_START.md            # Este arquivo
```

## 🌍 Idiomas Suportados

- 🇧🇷 Português (pt)
- 🇺🇸 English (en)
- 🇪🇸 Español (es)
- 🇯🇵 日本語 (ja)

Altere nas Configurações do app.

## 💡 Dicas

1. **Hot Reload**: Durante o desenvolvimento, use `r` para recarregar rapidamente
2. **DevTools**: Execute `flutter pub global activate devtools` para ferramentas de debug
3. **Performance**: Use `flutter run --profile` para testar performance
4. **Release**: `flutter build apk` (Android) ou `flutter build ios` (iOS)

## 📞 Suporte

Em caso de problemas:
1. Verifique a documentação completa em `README.md`
2. Execute `flutter doctor` para verificar a instalação
3. Verifique os logs com `flutter logs`
