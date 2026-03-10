import 'package:intl/intl.dart';

class FormatHelper {
  static final _currencyFormats = {
    'BRL': NumberFormat.currency(
      locale: 'pt_BR',
      symbol: 'R\$',
      decimalDigits: 2,
    ),
    'USD': NumberFormat.currency(
      locale: 'en_US',
      symbol: '\$',
      decimalDigits: 2,
    ),
    'EUR': NumberFormat.currency(
      locale: 'pt_BR',
      symbol: '€',
      decimalDigits: 2,
    ),
    'JPY': NumberFormat.currency(
      locale: 'ja_JP',
      symbol: '¥',
      decimalDigits: 0,
    ),
  };

  static final _dateFormat = DateFormat('dd/MM/yyyy');

  static String formatCurrency(double value, {String currency = 'BRL'}) {
    final format = _currencyFormats[currency] ?? _currencyFormats['BRL']!;
    return format.format(value);
  }

  static String formatDate(DateTime date) {
    return _dateFormat.format(date);
  }

  static String formatDateTime(DateTime dateTime) {
    return DateFormat('dd/MM/yyyy HH:mm').format(dateTime);
  }
}
