import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:fl_chart/fl_chart.dart';
import '../models/dashboard_data.dart';
import '../providers/auth_provider.dart';
import '../providers/settings_provider.dart';
import '../utils/format_helper.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  DashboardData? _dashboardData;
  bool _isLoading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });

    try {
      final storage = context.read<AuthProvider>().storage;
      final data = await storage.getDashboardData();
      setState(() {
        _dashboardData = DashboardData.fromJson(data);
        _isLoading = false;
      });
    } catch (e) {
      setState(() {
        _error = e.toString();
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    if (_error != null) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Text('Erro: $_error'),
            const SizedBox(height: 16),
            ElevatedButton(
              onPressed: _loadData,
              child: const Text('Tentar novamente'),
            ),
          ],
        ),
      );
    }

    if (_dashboardData == null) {
      return const Center(child: Text('Sem dados'));
    }

    return RefreshIndicator(
      onRefresh: _loadData,
      child: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          _buildSaldoCard(),
          const SizedBox(height: 16),
          _buildResumoCards(),
          const SizedBox(height: 16),
          _buildGastosChart(),
        ],
      ),
    );
  }

  Widget _buildSaldoCard() {
    final saldo = _dashboardData!.saldoProjetado;
    final isPositive = saldo >= 0;

    return Card(
      color: isPositive ? Colors.green[50] : Colors.red[50],
      child: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          children: [
            Text(
              'Saldo Projetado',
              style: Theme.of(context).textTheme.titleMedium,
            ),
            const SizedBox(height: 8),
            Consumer<SettingsProvider>(
              builder: (context, settings, _) {
                return Text(
                  FormatHelper.formatCurrency(saldo,
                      currency: settings.settings.currency),
                  style: Theme.of(context).textTheme.headlineMedium?.copyWith(
                        color: isPositive ? Colors.green[700] : Colors.red[700],
                        fontWeight: FontWeight.bold,
                      ),
                );
              },
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildResumoCards() {
    return Row(
      children: [
        Expanded(
          child: _buildResumoItem(
            'A Pagar',
            _dashboardData!.contasPagar.totalPendente,
            _dashboardData!.contasPagar.countPendente,
            Colors.red,
          ),
        ),
        const SizedBox(width: 8),
        Expanded(
          child: _buildResumoItem(
            'A Receber',
            _dashboardData!.contasReceber.totalPendente,
            _dashboardData!.contasReceber.countPendente,
            Colors.green,
          ),
        ),
        const SizedBox(width: 8),
        Expanded(
          child: _buildResumoItem(
            'Gastos',
            _dashboardData!.gastos.totalMesAtual,
            _dashboardData!.gastos.countMesAtual,
            Colors.orange,
          ),
        ),
      ],
    );
  }

  Widget _buildResumoItem(String title, double valor, int count, Color color) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(title, style: Theme.of(context).textTheme.bodySmall),
            const SizedBox(height: 8),
            Consumer<SettingsProvider>(
              builder: (context, settings, _) {
                return Text(
                  FormatHelper.formatCurrency(valor,
                      currency: settings.settings.currency),
                  style: Theme.of(context).textTheme.titleMedium?.copyWith(
                        color: color,
                        fontWeight: FontWeight.bold,
                      ),
                );
              },
            ),
            const SizedBox(height: 4),
            Text(
              '$count ${count == 1 ? 'item' : 'itens'}',
              style: Theme.of(context).textTheme.bodySmall,
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildGastosChart() {
    final porCategoria = _dashboardData!.gastos.porCategoria;

    if (porCategoria.isEmpty) {
      return const Card(
        child: Padding(
          padding: EdgeInsets.all(20),
          child: Center(child: Text('Sem gastos no mês atual')),
        ),
      );
    }

    return Card(
      child: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Gastos por Categoria',
              style: Theme.of(context).textTheme.titleMedium,
            ),
            const SizedBox(height: 20),
            SizedBox(
              height: 200,
              child: PieChart(
                PieChartData(
                  sections: _buildPieChartSections(porCategoria),
                  sectionsSpace: 2,
                  centerSpaceRadius: 40,
                ),
              ),
            ),
            const SizedBox(height: 16),
            ..._buildLegenda(porCategoria),
          ],
        ),
      ),
    );
  }

  List<PieChartSectionData> _buildPieChartSections(Map<String, double> data) {
    final colors = [
      Colors.blue,
      Colors.red,
      Colors.green,
      Colors.orange,
      Colors.purple,
      Colors.teal,
      Colors.pink,
      Colors.amber,
    ];

    final total = data.values.fold<double>(0, (sum, value) => sum + value);

    return data.entries.toList().asMap().entries.map((entry) {
      final index = entry.key;
      final categoria = entry.value;
      final percentage = (categoria.value / total * 100);

      return PieChartSectionData(
        value: categoria.value,
        title: '${percentage.toStringAsFixed(1)}%',
        color: colors[index % colors.length],
        radius: 50,
        titleStyle: const TextStyle(
          fontSize: 12,
          fontWeight: FontWeight.bold,
          color: Colors.white,
        ),
      );
    }).toList();
  }

  List<Widget> _buildLegenda(Map<String, double> data) {
    final colors = [
      Colors.blue,
      Colors.red,
      Colors.green,
      Colors.orange,
      Colors.purple,
      Colors.teal,
      Colors.pink,
      Colors.amber,
    ];

    return data.entries.toList().asMap().entries.map((entry) {
      final index = entry.key;
      final categoria = entry.value;

      return Padding(
        padding: const EdgeInsets.only(bottom: 8),
        child: Row(
          children: [
            Container(
              width: 16,
              height: 16,
              decoration: BoxDecoration(
                color: colors[index % colors.length],
                shape: BoxShape.circle,
              ),
            ),
            const SizedBox(width: 8),
            Expanded(child: Text(categoria.key)),
            Consumer<SettingsProvider>(
              builder: (context, settings, _) {
                return Text(
                  FormatHelper.formatCurrency(categoria.value,
                      currency: settings.settings.currency),
                  style: const TextStyle(fontWeight: FontWeight.bold),
                );
              },
            ),
          ],
        ),
      );
    }).toList();
  }
}
