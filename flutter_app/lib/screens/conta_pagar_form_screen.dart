import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:provider/provider.dart';
import '../models/conta_pagar.dart';
import '../providers/contas_pagar_provider.dart';

class ContaPagarFormScreen extends StatefulWidget {
  const ContaPagarFormScreen({super.key, this.conta});
  final ContaPagar? conta;

  @override
  State<ContaPagarFormScreen> createState() => _ContaPagarFormScreenState();
}

class _ContaPagarFormScreenState extends State<ContaPagarFormScreen> {
  final _formKey = GlobalKey<FormState>();
  late TextEditingController _descricaoController;
  late TextEditingController _valorController;
  late TextEditingController _observacaoController;
  String _status = 'pendente';
  DateTime _vencimento = DateTime.now();
  DateTime? _dataPagamento;

  @override
  void initState() {
    super.initState();
    _descricaoController = TextEditingController(
      text: widget.conta?.descricao ?? '',
    );
    _valorController = TextEditingController(
      text: widget.conta?.valor.toStringAsFixed(2) ?? '',
    );
    _observacaoController = TextEditingController(
      text: widget.conta?.observacao ?? '',
    );
    _status = widget.conta?.status ?? 'pendente';
    _vencimento = widget.conta?.vencimento ?? DateTime.now();
    _dataPagamento = widget.conta?.dataPagamento;
  }

  @override
  void dispose() {
    _descricaoController.dispose();
    _valorController.dispose();
    _observacaoController.dispose();
    super.dispose();
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;

    final valor =
        double.tryParse(_valorController.text.replaceAll(',', '.')) ?? 0;

    final conta = ContaPagar(
      id: widget.conta?.id ?? 0,
      descricao: _descricaoController.text,
      valor: valor,
      vencimento: _vencimento,
      status: _status,
      dataPagamento: _dataPagamento,
      observacao: _observacaoController.text.isEmpty
          ? null
          : _observacaoController.text,
    );

    final provider = context.read<ContasPagarProvider>();
    bool success;

    if (widget.conta == null) {
      success = await provider.createConta(conta);
    } else {
      success = await provider.updateConta(conta);
    }

    if (success && mounted) {
      Navigator.pop(context);
    } else if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(provider.error ?? 'Erro ao salvar')),
      );
    }
  }

  Future<void> _delete() async {
    if (widget.conta == null) return;

    final confirm = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Excluir'),
        content: const Text('Deseja realmente excluir esta conta?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context, false),
            child: const Text('Cancelar'),
          ),
          TextButton(
            onPressed: () => Navigator.pop(context, true),
            child: const Text('Excluir', style: TextStyle(color: Colors.red)),
          ),
        ],
      ),
    );

    if (confirm == true && mounted) {
      final provider = context.read<ContasPagarProvider>();
      final success = await provider.deleteConta(widget.conta!.id);

      if (success && mounted) {
        Navigator.pop(context);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(
          widget.conta == null ? 'Nova Conta a Pagar' : 'Editar Conta',
        ),
        actions: widget.conta != null
            ? [IconButton(icon: const Icon(Icons.delete), onPressed: _delete)]
            : null,
      ),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            TextFormField(
              controller: _descricaoController,
              decoration: const InputDecoration(
                labelText: 'Descrição',
                border: OutlineInputBorder(),
              ),
              validator: (value) {
                if (value == null || value.isEmpty) {
                  return 'Campo obrigatório';
                }
                return null;
              },
            ),
            const SizedBox(height: 16),
            TextFormField(
              controller: _valorController,
              decoration: const InputDecoration(
                labelText: 'Valor',
                border: OutlineInputBorder(),
                prefixText: 'R\$ ',
              ),
              keyboardType: const TextInputType.numberWithOptions(
                decimal: true,
              ),
              inputFormatters: [
                FilteringTextInputFormatter.allow(RegExp(r'^\d+\.?\d{0,2}')),
              ],
              validator: (value) {
                if (value == null || value.isEmpty) {
                  return 'Campo obrigatório';
                }
                final valor = double.tryParse(value.replaceAll(',', '.'));
                if (valor == null || valor <= 0) {
                  return 'Valor inválido';
                }
                return null;
              },
            ),
            const SizedBox(height: 16),
            DropdownButtonFormField<String>(
              initialValue: _status,
              decoration: const InputDecoration(
                labelText: 'Status',
                border: OutlineInputBorder(),
              ),
              items: const [
                DropdownMenuItem(value: 'pendente', child: Text('Pendente')),
                DropdownMenuItem(value: 'paga', child: Text('Paga')),
              ],
              onChanged: (value) {
                setState(() {
                  _status = value!;
                  if (_status == 'paga' && _dataPagamento == null) {
                    _dataPagamento = DateTime.now();
                  }
                });
              },
            ),
            const SizedBox(height: 16),
            ListTile(
              contentPadding: EdgeInsets.zero,
              title: const Text('Vencimento'),
              subtitle: Text(
                '${_vencimento.day.toString().padLeft(2, '0')}/${_vencimento.month.toString().padLeft(2, '0')}/${_vencimento.year}',
              ),
              trailing: const Icon(Icons.calendar_today),
              onTap: () async {
                final date = await showDatePicker(
                  context: context,
                  initialDate: _vencimento,
                  firstDate: DateTime(2000),
                  lastDate: DateTime(2100),
                );
                if (date != null) {
                  setState(() => _vencimento = date);
                }
              },
            ),
            if (_status == 'paga') ...[
              const SizedBox(height: 16),
              ListTile(
                contentPadding: EdgeInsets.zero,
                title: const Text('Data de Pagamento'),
                subtitle: Text(
                  _dataPagamento != null
                      ? '${_dataPagamento!.day.toString().padLeft(2, '0')}/${_dataPagamento!.month.toString().padLeft(2, '0')}/${_dataPagamento!.year}'
                      : 'Não definida',
                ),
                trailing: const Icon(Icons.calendar_today),
                onTap: () async {
                  final date = await showDatePicker(
                    context: context,
                    initialDate: _dataPagamento ?? DateTime.now(),
                    firstDate: DateTime(2000),
                    lastDate: DateTime(2100),
                  );
                  if (date != null) {
                    setState(() => _dataPagamento = date);
                  }
                },
              ),
            ],
            const SizedBox(height: 16),
            TextFormField(
              controller: _observacaoController,
              decoration: const InputDecoration(
                labelText: 'Observação (opcional)',
                border: OutlineInputBorder(),
              ),
              maxLines: 3,
            ),
            const SizedBox(height: 24),
            ElevatedButton(
              onPressed: _save,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Text(widget.conta == null ? 'Criar' : 'Salvar'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
