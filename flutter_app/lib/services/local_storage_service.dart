import 'local_database.dart';
import '../models/gasto.dart';
import '../models/conta_pagar.dart';
import '../models/conta_receber.dart';
import '../models/app_settings.dart';

class LocalStorageService {
  final _db = LocalDatabase.instance;

  // ============ SETTINGS ============

  Future<AppSettings> getSettings() async {
    final db = await _db.database;
    final maps = await db.query('settings', limit: 1);

    if (maps.isEmpty) {
      return AppSettings(lang: 'pt', locale: 'pt-BR', currency: 'BRL');
    }

    return AppSettings(
      lang: maps[0]['lang'] as String,
      locale: maps[0]['locale'] as String,
      currency: maps[0]['currency'] as String,
    );
  }

  Future<void> updateSettings(AppSettings settings) async {
    final db = await _db.database;
    await db.update(
      'settings',
      {
        'lang': settings.lang,
        'locale': settings.locale,
        'currency': settings.currency,
      },
      where: 'id = 1',
    );
  }

  Future<String?> getPassword() async {
    final db = await _db.database;
    final maps = await db.query('settings', limit: 1);
    if (maps.isEmpty) return null;
    return maps[0]['password'] as String?;
  }

  Future<void> setPassword(String? password) async {
    final db = await _db.database;
    await db.update(
      'settings',
      {'password': password},
      where: 'id = 1',
    );
  }

  // ============ GASTOS ============

  Future<List<Gasto>> getGastos() async {
    final db = await _db.database;
    final maps = await db.query('gastos', orderBy: 'data DESC');
    return maps.map((map) => Gasto.fromJson(map)).toList();
  }

  Future<Gasto> createGasto(Gasto gasto) async {
    final db = await _db.database;
    final now = DateTime.now().toIso8601String();
    final id = await db.insert('gastos', {
      ...gasto.toJson(),
      'created_at': now,
      'updated_at': now,
    });
    return gasto.copyWith(id: id);
  }

  Future<void> updateGasto(Gasto gasto) async {
    final db = await _db.database;
    await db.update(
      'gastos',
      {
        ...gasto.toJson(),
        'updated_at': DateTime.now().toIso8601String(),
      },
      where: 'id = ?',
      whereArgs: [gasto.id],
    );
  }

  Future<void> deleteGasto(int id) async {
    final db = await _db.database;
    await db.delete('gastos', where: 'id = ?', whereArgs: [id]);
  }

  // ============ CONTAS A PAGAR ============

  Future<List<ContaPagar>> getContasPagar() async {
    final db = await _db.database;
    final maps =
        await db.query('contas_pagar', orderBy: 'data_vencimento DESC');
    return maps.map((map) => ContaPagar.fromJson(map)).toList();
  }

  Future<ContaPagar> createContaPagar(ContaPagar conta) async {
    final db = await _db.database;
    final now = DateTime.now().toIso8601String();
    final id = await db.insert('contas_pagar', {
      ...conta.toJson(),
      'created_at': now,
      'updated_at': now,
    });
    return conta.copyWith(id: id);
  }

  Future<void> updateContaPagar(ContaPagar conta) async {
    final db = await _db.database;
    await db.update(
      'contas_pagar',
      {
        ...conta.toJson(),
        'updated_at': DateTime.now().toIso8601String(),
      },
      where: 'id = ?',
      whereArgs: [conta.id],
    );
  }

  Future<void> deleteContaPagar(int id) async {
    final db = await _db.database;
    await db.delete('contas_pagar', where: 'id = ?', whereArgs: [id]);
  }

  // ============ CONTAS A RECEBER ============

  Future<List<ContaReceber>> getContasReceber() async {
    final db = await _db.database;
    final maps =
        await db.query('contas_receber', orderBy: 'data_vencimento DESC');
    return maps.map((map) => ContaReceber.fromJson(map)).toList();
  }

  Future<ContaReceber> createContaReceber(ContaReceber conta) async {
    final db = await _db.database;
    final now = DateTime.now().toIso8601String();
    final id = await db.insert('contas_receber', {
      ...conta.toJson(),
      'created_at': now,
      'updated_at': now,
    });
    return conta.copyWith(id: id);
  }

  Future<void> updateContaReceber(ContaReceber conta) async {
    final db = await _db.database;
    await db.update(
      'contas_receber',
      {
        ...conta.toJson(),
        'updated_at': DateTime.now().toIso8601String(),
      },
      where: 'id = ?',
      whereArgs: [conta.id],
    );
  }

  Future<void> deleteContaReceber(int id) async {
    final db = await _db.database;
    await db.delete('contas_receber', where: 'id = ?', whereArgs: [id]);
  }

  // ============ DASHBOARD ============

  Future<Map<String, dynamic>> getDashboardData() async {
    final gastos = await getGastos();
    final contasPagar = await getContasPagar();
    final contasReceber = await getContasReceber();

    // Filtrar gastos do mês atual
    final now = DateTime.now();
    final gastosDoMes = gastos
        .where((g) => g.data.year == now.year && g.data.month == now.month)
        .toList();

    // Calcular totais de gastos por categoria
    final porCategoria = <String, double>{};
    for (var gasto in gastosDoMes) {
      porCategoria[gasto.categoria] =
          (porCategoria[gasto.categoria] ?? 0) + gasto.valor;
    }

    // Calcular totais de contas a pagar
    final contasPagarPendentes =
        contasPagar.where((c) => c.status == 'pendente').toList();
    final contasPagarPagas =
        contasPagar.where((c) => c.status == 'paga').toList();

    // Calcular totais de contas a receber
    final contasReceberPendentes =
        contasReceber.where((c) => c.status == 'pendente').toList();
    final contasReceberRecebidas =
        contasReceber.where((c) => c.status == 'recebida').toList();

    // Calcular saldo projetado
    final totalReceber =
        contasReceberPendentes.fold<double>(0, (sum, c) => sum + c.valor);
    final totalPagar =
        contasPagarPendentes.fold<double>(0, (sum, c) => sum + c.valor);
    final saldoProjetado = totalReceber - totalPagar;

    return {
      'contas_pagar': {
        'total_pendente':
            contasPagarPendentes.fold<double>(0, (sum, c) => sum + c.valor),
        'count_pendente': contasPagarPendentes.length,
        'total_pago':
            contasPagarPagas.fold<double>(0, (sum, c) => sum + c.valor),
        'count_pago': contasPagarPagas.length,
      },
      'contas_receber': {
        'total_pendente':
            contasReceberPendentes.fold<double>(0, (sum, c) => sum + c.valor),
        'count_pendente': contasReceberPendentes.length,
        'total_recebido':
            contasReceberRecebidas.fold<double>(0, (sum, c) => sum + c.valor),
        'count_recebido': contasReceberRecebidas.length,
      },
      'gastos': {
        'total_mes_atual':
            gastosDoMes.fold<double>(0, (sum, g) => sum + g.valor),
        'count_mes_atual': gastosDoMes.length,
        'por_categoria': porCategoria,
      },
      'saldo_projetado': saldoProjetado,
    };
  }
}
