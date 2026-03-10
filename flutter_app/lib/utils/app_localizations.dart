import 'package:flutter/material.dart';

class AppLocalizations {
  AppLocalizations(this.locale);
  final Locale locale;

  static AppLocalizations of(BuildContext context) {
    return Localizations.of<AppLocalizations>(context, AppLocalizations)!;
  }

  static const LocalizationsDelegate<AppLocalizations> delegate =
      _AppLocalizationsDelegate();

  static final Map<String, Map<String, String>> _localizedValues = {
    'pt': {
      'app_title': 'Gastos App',
      'login': 'Entrar',
      'password': 'Senha',
      'logout': 'Sair',
      'dashboard': 'Dashboard',
      'gastos': 'Gastos',
      'contas_pagar': 'A Pagar',
      'contas_receber': 'A Receber',
      'settings': 'Configurações',
      'save': 'Salvar',
      'cancel': 'Cancelar',
      'delete': 'Excluir',
      'edit': 'Editar',
      'add': 'Adicionar',
      'description': 'Descrição',
      'value': 'Valor',
      'category': 'Categoria',
      'date': 'Data',
      'observation': 'Observação',
    },
    'en': {
      'app_title': 'Expenses App',
      'login': 'Login',
      'password': 'Password',
      'logout': 'Logout',
      'dashboard': 'Dashboard',
      'gastos': 'Expenses',
      'contas_pagar': 'Payables',
      'contas_receber': 'Receivables',
      'settings': 'Settings',
      'save': 'Save',
      'cancel': 'Cancel',
      'delete': 'Delete',
      'edit': 'Edit',
      'add': 'Add',
      'description': 'Description',
      'value': 'Value',
      'category': 'Category',
      'date': 'Date',
      'observation': 'Observation',
    },
    'es': {
      'app_title': 'App de Gastos',
      'login': 'Iniciar sesión',
      'password': 'Contraseña',
      'logout': 'Cerrar sesión',
      'dashboard': 'Panel',
      'gastos': 'Gastos',
      'contas_pagar': 'Por pagar',
      'contas_receber': 'Por recibir',
      'settings': 'Configuración',
      'save': 'Guardar',
      'cancel': 'Cancelar',
      'delete': 'Eliminar',
      'edit': 'Editar',
      'add': 'Añadir',
      'description': 'Descripción',
      'value': 'Valor',
      'category': 'Categoría',
      'date': 'Fecha',
      'observation': 'Observación',
    },
    'ja': {
      'app_title': '経費アプリ',
      'login': 'ログイン',
      'password': 'パスワード',
      'logout': 'ログアウト',
      'dashboard': 'ダッシュボード',
      'gastos': '経費',
      'contas_pagar': '支払い',
      'contas_receber': '受取',
      'settings': '設定',
      'save': '保存',
      'cancel': 'キャンセル',
      'delete': '削除',
      'edit': '編集',
      'add': '追加',
      'description': '説明',
      'value': '金額',
      'category': 'カテゴリー',
      'date': '日付',
      'observation': '備考',
    },
  };

  String translate(String key) {
    return _localizedValues[locale.languageCode]?[key] ?? key;
  }

  String get appTitle => translate('app_title');
  String get login => translate('login');
  String get password => translate('password');
  String get logout => translate('logout');
  String get dashboard => translate('dashboard');
  String get gastos => translate('gastos');
  String get contasPagar => translate('contas_pagar');
  String get contasReceber => translate('contas_receber');
  String get settings => translate('settings');
  String get save => translate('save');
  String get cancel => translate('cancel');
  String get delete => translate('delete');
  String get edit => translate('edit');
  String get add => translate('add');
  String get description => translate('description');
  String get value => translate('value');
  String get category => translate('category');
  String get date => translate('date');
  String get observation => translate('observation');
}

class _AppLocalizationsDelegate
    extends LocalizationsDelegate<AppLocalizations> {
  const _AppLocalizationsDelegate();

  @override
  bool isSupported(Locale locale) {
    return ['pt', 'en', 'es', 'ja'].contains(locale.languageCode);
  }

  @override
  Future<AppLocalizations> load(Locale locale) async {
    return AppLocalizations(locale);
  }

  @override
  bool shouldReload(_AppLocalizationsDelegate old) => false;
}
