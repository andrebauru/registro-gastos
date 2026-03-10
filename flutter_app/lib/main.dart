import 'package:flutter/material.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import 'providers/auth_provider.dart';
import 'providers/gastos_provider.dart';
import 'providers/contas_pagar_provider.dart';
import 'providers/contas_receber_provider.dart';
import 'providers/settings_provider.dart';
import 'screens/login_screen.dart';
import 'screens/home_screen.dart';
import 'utils/app_localizations.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  final prefs = await SharedPreferences.getInstance();

  runApp(
    MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => AuthProvider(prefs)),
        ChangeNotifierProxyProvider<AuthProvider, SettingsProvider>(
          create: (_) => SettingsProvider(),
          update: (_, auth, previous) => previous ?? SettingsProvider()
            ..setAuth(auth),
        ),
        ChangeNotifierProxyProvider<AuthProvider, GastosProvider>(
          create: (_) => GastosProvider(),
          update: (_, auth, previous) => previous ?? GastosProvider()
            ..setAuth(auth),
        ),
        ChangeNotifierProxyProvider<AuthProvider, ContasPagarProvider>(
          create: (_) => ContasPagarProvider(),
          update: (_, auth, previous) => previous ?? ContasPagarProvider()
            ..setAuth(auth),
        ),
        ChangeNotifierProxyProvider<AuthProvider, ContasReceberProvider>(
          create: (_) => ContasReceberProvider(),
          update: (_, auth, previous) => previous ?? ContasReceberProvider()
            ..setAuth(auth),
        ),
      ],
      child: const MyApp(),
    ),
  );
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return Consumer2<AuthProvider, SettingsProvider>(
      builder: (context, auth, settings, _) {
        return MaterialApp(
          title: 'Gastos App',
          debugShowCheckedModeBanner: false,
          theme: ThemeData(
            colorScheme: ColorScheme.fromSeed(seedColor: Colors.blue),
            useMaterial3: true,
          ),
          locale: Locale(settings.language),
          localizationsDelegates: const [
            AppLocalizations.delegate,
            GlobalMaterialLocalizations.delegate,
            GlobalWidgetsLocalizations.delegate,
            GlobalCupertinoLocalizations.delegate,
          ],
          supportedLocales: const [
            Locale('pt'),
            Locale('en'),
            Locale('es'),
            Locale('ja'),
          ],
          home: auth.isAuthenticated ? const HomeScreen() : const LoginScreen(),
        );
      },
    );
  }
}
