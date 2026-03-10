class Gasto {
  final int id;
  final String descricao;
  final double valor;
  final String categoria;
  final DateTime data;
  final String? observacao;
  final int imageCount;

  Gasto({
    required this.id,
    required this.descricao,
    required this.valor,
    required this.categoria,
    required this.data,
    this.observacao,
    this.imageCount = 0,
  });

  factory Gasto.fromJson(Map<String, dynamic> json) {
    return Gasto(
      id: int.parse(json['id'].toString()),
      descricao: json['descricao'] ?? '',
      valor: double.parse(json['valor'].toString()),
      categoria: json['categoria'] ?? '',
      data: DateTime.parse(json['data']),
      observacao: json['observacao'],
      imageCount: int.parse(json['image_count']?.toString() ?? '0'),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'descricao': descricao,
      'valor': valor,
      'categoria': categoria,
      'data': data.toIso8601String().split('T')[0],
      'observacao': observacao,
    };
  }

  Gasto copyWith({
    int? id,
    String? descricao,
    double? valor,
    String? categoria,
    DateTime? data,
    String? observacao,
    int? imageCount,
  }) {
    return Gasto(
      id: id ?? this.id,
      descricao: descricao ?? this.descricao,
      valor: valor ?? this.valor,
      categoria: categoria ?? this.categoria,
      data: data ?? this.data,
      observacao: observacao ?? this.observacao,
      imageCount: imageCount ?? this.imageCount,
    );
  }
}
