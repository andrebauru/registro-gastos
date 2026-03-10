class ContaPagar {
  final int id;
  final String descricao;
  final double valor;
  final DateTime vencimento;
  final String status;
  final DateTime? dataPagamento;
  final String? observacao;
  final int imageCount;

  ContaPagar({
    required this.id,
    required this.descricao,
    required this.valor,
    required this.vencimento,
    required this.status,
    this.dataPagamento,
    this.observacao,
    this.imageCount = 0,
  });

  factory ContaPagar.fromJson(Map<String, dynamic> json) {
    return ContaPagar(
      id: int.parse(json['id'].toString()),
      descricao: json['descricao'] ?? '',
      valor: double.parse(json['valor'].toString()),
      vencimento: DateTime.parse(json['vencimento']),
      status: json['status'] ?? 'pendente',
      dataPagamento: json['data_pagamento'] != null
          ? DateTime.parse(json['data_pagamento'])
          : null,
      observacao: json['observacao'],
      imageCount: int.parse(json['image_count']?.toString() ?? '0'),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'descricao': descricao,
      'valor': valor,
      'vencimento': vencimento.toIso8601String().split('T')[0],
      'status': status,
      'data_pagamento': dataPagamento?.toIso8601String().split('T')[0],
      'observacao': observacao,
    };
  }

  bool get isPaga => status == 'paga';
  bool get isPendente => status == 'pendente';

  ContaPagar copyWith({
    int? id,
    String? descricao,
    double? valor,
    DateTime? vencimento,
    String? status,
    DateTime? dataPagamento,
    String? observacao,
    int? imageCount,
  }) {
    return ContaPagar(
      id: id ?? this.id,
      descricao: descricao ?? this.descricao,
      valor: valor ?? this.valor,
      vencimento: vencimento ?? this.vencimento,
      status: status ?? this.status,
      dataPagamento: dataPagamento ?? this.dataPagamento,
      observacao: observacao ?? this.observacao,
      imageCount: imageCount ?? this.imageCount,
    );
  }
}
