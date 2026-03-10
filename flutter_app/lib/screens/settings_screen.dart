import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../models/app_settings.dart';
import '../providers/settings_provider.dart';

class SettingsScreen extends StatefulWidget {
  const SettingsScreen({super.key});

  @override
  State<SettingsScreen> createState() => _SettingsScreenState();
}

class _SettingsScreenState extends State<SettingsScreen> {
  String _selectedLang = 'pt';
  String _selectedLocale = 'pt-BR';
  String _selectedCurrency = 'BRL';

  @override
  void initState() {
    super.initState();
    final settings = context.read<SettingsProvider>().settings;
    _selectedLang = settings.lang;
    _selectedLocale = settings.locale;
    _selectedCurrency = settings.currency;
  }

  Future<void> _save() async {
    final newSettings = AppSettings(
      lang: _selectedLang,
      locale: _selectedLocale,
      currency: _selectedCurrency,
    );

    final provider = context.read<SettingsProvider>();
    final success = await provider.updateSettings(newSettings);

    if (success && mounted) {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(const SnackBar(content: Text('Configurações salvas!')));
      Navigator.pop(context);
    } else if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Erro ao salvar configurações')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Configurações')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          const Text(
            'Idioma',
            style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
          ),
          const SizedBox(height: 8),
          DropdownButtonFormField<String>(
            initialValue: _selectedLang,
            decoration: const InputDecoration(border: OutlineInputBorder()),
            items: const [
              DropdownMenuItem(value: 'pt', child: Text('Português')),
              DropdownMenuItem(value: 'en', child: Text('English')),
              DropdownMenuItem(value: 'es', child: Text('Español')),
              DropdownMenuItem(value: 'ja', child: Text('日本語')),
            ],
            onChanged: (value) {
              setState(() {
                _selectedLang = value!;
                // Ajusta o locale automaticamente
                switch (value) {
                  case 'pt':
                    _selectedLocale = 'pt-BR';
                    _selectedCurrency = 'BRL';
                    break;
                  case 'en':
                    _selectedLocale = 'en-US';
                    _selectedCurrency = 'USD';
                    break;
                  case 'es':
                    _selectedLocale = 'es-ES';
                    _selectedCurrency = 'EUR';
                    break;
                  case 'ja':
                    _selectedLocale = 'ja-JP';
                    _selectedCurrency = 'JPY';
                    break;
                }
              });
            },
          ),
          const SizedBox(height: 24),
          const Text(
            'Locale',
            style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
          ),
          const SizedBox(height: 8),
          TextFormField(
            initialValue: _selectedLocale,
            decoration: const InputDecoration(border: OutlineInputBorder()),
            onChanged: (value) => _selectedLocale = value,
          ),
          const SizedBox(height: 24),
          const Text(
            'Moeda',
            style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
          ),
          const SizedBox(height: 8),
          DropdownButtonFormField<String>(
            initialValue: _selectedCurrency,
            decoration: const InputDecoration(border: OutlineInputBorder()),
            items: const [
              DropdownMenuItem(
                value: 'BRL',
                child: Text('BRL - Real Brasileiro'),
              ),
              DropdownMenuItem(
                value: 'USD',
                child: Text('USD - Dólar Americano'),
              ),
              DropdownMenuItem(value: 'EUR', child: Text('EUR - Euro')),
              DropdownMenuItem(value: 'JPY', child: Text('JPY - Iene Japonês')),
            ],
            onChanged: (value) {
              setState(() => _selectedCurrency = value!);
            },
          ),
          const SizedBox(height: 32),
          ElevatedButton(
            onPressed: _save,
            child: const Padding(
              padding: EdgeInsets.all(16),
              child: Text('Salvar'),
            ),
          ),
        ],
      ),
    );
  }
}
