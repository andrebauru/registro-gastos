import 'package:flutter/foundation.dart';
import '../models/conta_receber.dart';
import '../services/local_storage_service.dart';
import 'auth_provider.dart';

class ContasReceberProvider extends ChangeNotifier {
  LocalStorageService? _storage;
  List<ContaReceber> _contas = [];
  bool _isLoading = false;
  String? _error;

  List<ContaReceber> get contas => _contas;
  bool get isLoading => _isLoading;
  String? get error => _error;

  void setAuth(AuthProvider auth) {
    _storage = auth.storage;
    fetchContas();
  }

  Future<void> fetchContas({Map<String, String>? filters}) async {
    if (_storage == null) return;

    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      _contas = await _storage!.getContasReceber();

      // Aplicar filtros se fornecidos
      if (filters != null) {
        if (filters.containsKey('status')) {
          _contas =
              _contas.where((c) => c.status == filters['status']).toList();
        }
      }
    } catch (e) {
      _error = e.toString();
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<bool> createConta(ContaReceber conta) async {
    if (_storage == null) return false;

    try {
      await _storage!.createContaReceber(conta);
      await fetchContas();
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    }
  }

  Future<bool> updateConta(ContaReceber conta) async {
    if (_storage == null) return false;

    try {
      await _storage!.updateContaReceber(conta);
      await fetchContas();
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    }
  }

  Future<bool> deleteConta(int id) async {
    if (_storage == null) return false;

    try {
      await _storage!.deleteContaReceber(id);
      await fetchContas();
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    }
  }

  Future<bool> prorrogarConta(int id) async {
    if (_storage == null) return false;

    try {
      final conta = _contas.firstWhere((c) => c.id == id);
      final novaConta = conta.copyWith(
        vencimento: conta.vencimento.add(const Duration(days: 30)),
      );
      await _storage!.updateContaReceber(novaConta);
      await fetchContas();
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    }
  }
}
