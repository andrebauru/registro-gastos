class DashboardData {

  DashboardData({
    required this.contasPagar,
    required this.contasReceber,
    required this.gastos,
    required this.saldoProjetado,
  });

  factory DashboardData.fromJson(Map<String, dynamic> json) {
    return DashboardData(
      contasPagar: ContasPagarSummary.fromJson(json['contas_pagar'] ?? {}),
      contasReceber: ContasReceberSummary.fromJson(
        json['contas_receber'] ?? {},
      ),
      gastos: GastosSummary.fromJson(json['gastos'] ?? {}),
      saldoProjetado: double.parse(json['saldo_projetado']?.toString() ?? '0'),
    );
  }
  final ContasPagarSummary contasPagar;
  final ContasReceberSummary contasReceber;
  final GastosSummary gastos;
  final double saldoProjetado;
}

class ContasPagarSummary {

  ContasPagarSummary({
    required this.totalPendente,
    required this.countPendente,
    required this.totalPago,
    required this.countPago,
  });

  factory ContasPagarSummary.fromJson(Map<String, dynamic> json) {
    return ContasPagarSummary(
      totalPendente: double.parse(json['total_pendente']?.toString() ?? '0'),
      countPendente: int.parse(json['count_pendente']?.toString() ?? '0'),
      totalPago: double.parse(json['total_pago']?.toString() ?? '0'),
      countPago: int.parse(json['count_pago']?.toString() ?? '0'),
    );
  }
  final double totalPendente;
  final int countPendente;
  final double totalPago;
  final int countPago;
}

class ContasReceberSummary {

  ContasReceberSummary({
    required this.totalPendente,
    required this.countPendente,
    required this.totalRecebido,
    required this.countRecebido,
  });

  factory ContasReceberSummary.fromJson(Map<String, dynamic> json) {
    return ContasReceberSummary(
      totalPendente: double.parse(json['total_pendente']?.toString() ?? '0'),
      countPendente: int.parse(json['count_pendente']?.toString() ?? '0'),
      totalRecebido: double.parse(json['total_recebido']?.toString() ?? '0'),
      countRecebido: int.parse(json['count_recebido']?.toString() ?? '0'),
    );
  }
  final double totalPendente;
  final int countPendente;
  final double totalRecebido;
  final int countRecebido;
}

class GastosSummary {

  GastosSummary({
    required this.totalMesAtual,
    required this.countMesAtual,
    required this.porCategoria,
  });

  factory GastosSummary.fromJson(Map<String, dynamic> json) {
    final porCategoriaRaw =
        json['por_categoria'] as Map<String, dynamic>? ?? {};
    final porCategoria = porCategoriaRaw.map(
      (key, value) => MapEntry(key, double.parse(value.toString())),
    );

    return GastosSummary(
      totalMesAtual: double.parse(json['total_mes_atual']?.toString() ?? '0'),
      countMesAtual: int.parse(json['count_mes_atual']?.toString() ?? '0'),
      porCategoria: porCategoria,
    );
  }
  final double totalMesAtual;
  final int countMesAtual;
  final Map<String, double> porCategoria;
}
