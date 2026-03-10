class ContaReceber {
  final int id;
  final String descricao;
  final double valor;
  final DateTime vencimento;
  final String status;
  final DateTime? dataRecebimento;
  final String? observacao;
  final int imageCount;

  ContaReceber({
    required this.id,
    required this.descricao,
    required this.valor,
    required this.vencimento,
    required this.status,
    this.dataRecebimento,
    this.observacao,
    this.imageCount = 0,
  });

  factory ContaReceber.fromJson(Map<String, dynamic> json) {
    return ContaReceber(
      id: int.parse(json['id'].toString()),
      descricao: json['descricao'] ?? '',
      valor: double.parse(json['valor'].toString()),
      vencimento: DateTime.parse(json['vencimento']),
      status: json['status'] ?? 'pendente',
      dataRecebimento: json['data_recebimento'] != null
          ? DateTime.parse(json['data_recebimento'])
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
      'data_recebimento': dataRecebimento?.toIso8601String().split('T')[0],
      'observacao': observacao,
    };
  }

  bool get isRecebida => status == 'recebida';
  bool get isPendente => status == 'pendente';

  ContaReceber copyWith({
    int? id,
    String? descricao,
    double? valor,
    DateTime? vencimento,
    String? status,
    DateTime? dataRecebimento,
    String? observacao,
    int? imageCount,
  }) {
    return ContaReceber(
      id: id ?? this.id,
      descricao: descricao ?? this.descricao,
      valor: valor ?? this.valor,
      vencimento: vencimento ?? this.vencimento,
      status: status ?? this.status,
      dataRecebimento: dataRecebimento ?? this.dataRecebimento,
      observacao: observacao ?? this.observacao,
      imageCount: imageCount ?? this.imageCount,
    );
  }
}
