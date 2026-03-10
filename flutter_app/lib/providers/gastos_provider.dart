import 'package:flutter/foundation.dart';
import '../models/gasto.dart';
import '../services/local_storage_service.dart';
import 'auth_provider.dart';

class GastosProvider extends ChangeNotifier {
  LocalStorageService? _storage;
  List<Gasto> _gastos = [];
  bool _isLoading = false;
  String? _error;

  List<Gasto> get gastos => _gastos;
  bool get isLoading => _isLoading;
  String? get error => _error;

  void setAuth(AuthProvider auth) {
    _storage = auth.storage;
    fetchGastos();
  }

  Future<void> fetchGastos({Map<String, String>? filters}) async {
    if (_storage == null) return;

    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      _gastos = await _storage!.getGastos();

      // Aplicar filtros se fornecidos
      if (filters != null) {
        if (filters.containsKey('categoria')) {
          _gastos = _gastos
              .where((g) => g.categoria == filters['categoria'])
              .toList();
        }
        if (filters.containsKey('data_inicio')) {
          final dataInicio = DateTime.parse(filters['data_inicio']!);
          _gastos = _gastos
              .where((g) =>
                  g.data.isAfter(dataInicio) ||
                  g.data.isAtSameMomentAs(dataInicio))
              .toList();
        }
        if (filters.containsKey('data_fim')) {
          final dataFim = DateTime.parse(filters['data_fim']!);
          _gastos = _gastos
              .where((g) =>
                  g.data.isBefore(dataFim) || g.data.isAtSameMomentAs(dataFim))
              .toList();
        }
      }
    } catch (e) {
      _error = e.toString();
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<bool> createGasto(Gasto gasto) async {
    if (_storage == null) return false;

    try {
      await _storage!.createGasto(gasto);
      await fetchGastos();
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    }
  }

  Future<bool> updateGasto(Gasto gasto) async {
    if (_storage == null) return false;

    try {
      await _storage!.updateGasto(gasto);
      await fetchGastos();
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    }
  }

  Future<bool> deleteGasto(int id) async {
    if (_storage == null) return false;

    try {
      await _storage!.deleteGasto(id);
      await fetchGastos();
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    }
  }
}
