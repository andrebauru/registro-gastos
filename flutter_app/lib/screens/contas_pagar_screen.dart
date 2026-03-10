import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../models/conta_pagar.dart';
import '../providers/contas_pagar_provider.dart';
import '../providers/settings_provider.dart';
import '../utils/format_helper.dart';
import 'conta_pagar_form_screen.dart';

class ContasPagarScreen extends StatefulWidget {
  const ContasPagarScreen({super.key});

  @override
  State<ContasPagarScreen> createState() => _ContasPagarScreenState();
}

class _ContasPagarScreenState extends State<ContasPagarScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<ContasPagarProvider>().fetchContas();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Consumer<ContasPagarProvider>(
        builder: (context, provider, _) {
          if (provider.isLoading) {
            return const Center(child: CircularProgressIndicator());
          }

          if (provider.error != null) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Text('Erro: ${provider.error}'),
                  const SizedBox(height: 16),
                  ElevatedButton(
                    onPressed: () => provider.fetchContas(),
                    child: const Text('Tentar novamente'),
                  ),
                ],
              ),
            );
          }

          if (provider.contas.isEmpty) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.payment, size: 64, color: Colors.grey[400]),
                  const SizedBox(height: 16),
                  Text(
                    'Nenhuma conta a pagar',
                    style: TextStyle(color: Colors.grey[600]),
                  ),
                ],
              ),
            );
          }

          return RefreshIndicator(
            onRefresh: () => provider.fetchContas(),
            child: ListView.builder(
              padding: const EdgeInsets.all(8),
              itemCount: provider.contas.length,
              itemBuilder: (context, index) {
                final conta = provider.contas[index];
                return _buildContaCard(conta);
              },
            ),
          );
        },
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () async {
          await Navigator.push(
            context,
            MaterialPageRoute(builder: (_) => const ContaPagarFormScreen()),
          );
        },
        child: const Icon(Icons.add),
      ),
    );
  }

  Widget _buildContaCard(ContaPagar conta) {
    final isPaga = conta.isPaga;
    final isVencida = !isPaga && conta.vencimento.isBefore(DateTime.now());

    return Card(
      margin: const EdgeInsets.symmetric(vertical: 4, horizontal: 8),
      child: ListTile(
        leading: CircleAvatar(
          backgroundColor: isPaga
              ? Colors.green
              : isVencida
                  ? Colors.red
                  : Colors.orange,
          child: Icon(
            isPaga ? Icons.check : Icons.payment,
            color: Colors.white,
          ),
        ),
        title: Text(conta.descricao),
        subtitle: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              isPaga
                  ? 'Paga em ${FormatHelper.formatDate(conta.dataPagamento!)}'
                  : 'Venc: ${FormatHelper.formatDate(conta.vencimento)}',
              style: TextStyle(
                fontSize: 12,
                color: isVencida ? Colors.red : Colors.grey[600],
                fontWeight: isVencida ? FontWeight.bold : FontWeight.normal,
              ),
            ),
          ],
        ),
        trailing: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          crossAxisAlignment: CrossAxisAlignment.end,
          children: [
            Consumer<SettingsProvider>(
              builder: (context, settings, _) {
                return Text(
                  FormatHelper.formatCurrency(conta.valor,
                      currency: settings.settings.currency),
                  style: const TextStyle(
                      fontWeight: FontWeight.bold, fontSize: 16),
                );
              },
            ),
            if (conta.imageCount > 0)
              Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  const Icon(Icons.image, size: 14),
                  const SizedBox(width: 2),
                  Text(
                    '${conta.imageCount}',
                    style: const TextStyle(fontSize: 12),
                  ),
                ],
              ),
          ],
        ),
        onTap: () async {
          await Navigator.push(
            context,
            MaterialPageRoute(
              builder: (_) => ContaPagarFormScreen(conta: conta),
            ),
          );
        },
      ),
    );
  }
}
