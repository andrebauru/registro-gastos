import 'package:flutter/foundation.dart';
import '../models/app_settings.dart';
import '../services/local_storage_service.dart';
import 'auth_provider.dart';

class SettingsProvider extends ChangeNotifier {
  LocalStorageService? _storage;
  AppSettings _settings = AppSettings(
    lang: 'pt',
    locale: 'pt-BR',
    currency: 'BRL',
  );
  bool _isLoading = false;

  AppSettings get settings => _settings;
  String get language => _settings.lang;
  bool get isLoading => _isLoading;

  void setAuth(AuthProvider auth) {
    _storage = auth.storage;
    fetchSettings();
  }

  Future<void> fetchSettings() async {
    if (_storage == null) return;

    _isLoading = true;
    notifyListeners();

    try {
      _settings = await _storage!.getSettings();
    } catch (e) {
      // Usa configurações padrão em caso de erro
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<bool> updateSettings(AppSettings newSettings) async {
    if (_storage == null) return false;

    try {
      await _storage!.updateSettings(newSettings);
      _settings = newSettings;
      notifyListeners();
      return true;
    } catch (e) {
      return false;
    }
  }
}
