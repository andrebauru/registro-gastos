import 'package:flutter/foundation.dart';
import '../models/conta_pagar.dart';
import '../services/local_storage_service.dart';
import 'auth_provider.dart';

class ContasPagarProvider extends ChangeNotifier {
  LocalStorageService? _storage;
  List<ContaPagar> _contas = [];
  bool _isLoading = false;
  String? _error;

  List<ContaPagar> get contas => _contas;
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
      _contas = await _storage!.getContasPagar();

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

  Future<bool> createConta(ContaPagar conta) async {
    if (_storage == null) return false;

    try {
      await _storage!.createContaPagar(conta);
      await fetchContas();
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    }
  }

  Future<bool> updateConta(ContaPagar conta) async {
    if (_storage == null) return false;

    try {
      await _storage!.updateContaPagar(conta);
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
      await _storage!.deleteContaPagar(id);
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
      await _storage!.updateContaPagar(novaConta);
      await fetchContas();
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    }
  }
}
