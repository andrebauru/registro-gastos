class AppSettings {

  AppSettings({
    required this.lang,
    required this.locale,
    required this.currency,
  });

  factory AppSettings.fromJson(Map<String, dynamic> json) {
    return AppSettings(
      lang: json['lang'] ?? 'pt',
      locale: json['locale'] ?? 'pt-BR',
      currency: json['currency'] ?? 'BRL',
    );
  }
  final String lang;
  final String locale;
  final String currency;

  Map<String, dynamic> toJson() {
    return {'lang': lang, 'locale': locale, 'currency': currency};
  }

  AppSettings copyWith({String? lang, String? locale, String? currency}) {
    return AppSettings(
      lang: lang ?? this.lang,
      locale: locale ?? this.locale,
      currency: currency ?? this.currency,
    );
  }
}
