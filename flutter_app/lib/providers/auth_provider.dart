import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../services/local_storage_service.dart';

class AuthProvider extends ChangeNotifier {
  AuthProvider(this._prefs) {
    _initialize();
  }

  final SharedPreferences _prefs;
  final LocalStorageService _storage = LocalStorageService();

  bool _isAuthenticated = false;
  String? _error;
  bool _hasPassword = false;

  bool get isAuthenticated => _isAuthenticated;
  String? get error => _error;
  bool get hasPassword => _hasPassword;
  LocalStorageService get storage => _storage;

  Future<void> _initialize() async {
    // Verifica se já está autenticado
    final isAuth = _prefs.getBool('is_authenticated') ?? false;
    _isAuthenticated = isAuth;

    // Verifica se tem senha configurada
    final savedPassword = await _storage.getPassword();
    _hasPassword = savedPassword != null && savedPassword.isNotEmpty;

    notifyListeners();
  }

  Future<bool> login(String password) async {
    try {
      _error = null;

      final savedPassword = await _storage.getPassword();

      // Se não tem senha configurada, aceita qualquer senha e configura
      if (savedPassword == null || savedPassword.isEmpty) {
        await _storage.setPassword(password);
        _hasPassword = true;
        _isAuthenticated = true;
        await _prefs.setBool('is_authenticated', true);
        notifyListeners();
        return true;
      }

      // Verifica se a senha está correta
      if (password == savedPassword) {
        _isAuthenticated = true;
        await _prefs.setBool('is_authenticated', true);
        notifyListeners();
        return true;
      } else {
        _error = 'Senha incorreta';
        notifyListeners();
        return false;
      }
    } catch (e) {
      _error = 'Erro ao fazer login: $e';
      notifyListeners();
      return false;
    }
  }

  Future<void> logout() async {
    _isAuthenticated = false;
    await _prefs.setBool('is_authenticated', false);
    notifyListeners();
  }

  Future<bool> changePassword(String oldPassword, String newPassword) async {
    try {
      final savedPassword = await _storage.getPassword();

      if (savedPassword != oldPassword) {
        _error = 'Senha atual incorreta';
        notifyListeners();
        return false;
      }

      await _storage.setPassword(newPassword);
      notifyListeners();
      return true;
    } catch (e) {
      _error = 'Erro ao alterar senha: $e';
      notifyListeners();
      return false;
    }
  }
}
