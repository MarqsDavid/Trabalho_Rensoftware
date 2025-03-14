import 'dart:convert';
import 'dart:async';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:io';
import 'package:shared_preferences/shared_preferences.dart';
class ApiConfig {
  static String baseUrl = '222.222.3.30';
  static String port = '3000';
  static String codLoja = '1';
  static String hostName = Platform.localHostname;
  static bool maquinaFaturaVenda = false;
  
  static String get fullUrl => 'http://$baseUrl:$port';

  static Future<void> saveConfig() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('baseUrl', baseUrl);
    await prefs.setString('port', port);
    await prefs.setString('codLoja', codLoja);
    await prefs.setString('hostName', hostName);
    await prefs.setBool('maquinaFaturaVenda', maquinaFaturaVenda);
  }

  static Future<void> loadConfig() async {
    final prefs = await SharedPreferences.getInstance();
    baseUrl = prefs.getString('baseUrl') ?? '222.222.3.30';
    port = prefs.getString('port') ?? '3000';
    codLoja = prefs.getString('codLoja') ?? '1';
    hostName = prefs.getString('hostName') ?? Platform.localHostname;
    maquinaFaturaVenda = prefs.getBool('maquinaFaturaVenda') ?? false;
  }
}

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await ApiConfig.loadConfig();
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Flutter Demo',
      theme: ThemeData(
        useMaterial3: true,
        colorScheme: ColorScheme.fromSeed(
          seedColor: const Color(0xFF60A5FA),
          brightness: Brightness.light,
        ).copyWith(
          secondary: const Color(0xFF93C5FD),
          tertiary: const Color(0xFF3B82F6),
        ),
        appBarTheme: const AppBarTheme(
          elevation: 0,
          centerTitle: true,
          backgroundColor: Colors.transparent,
          surfaceTintColor: Colors.transparent,
        ),
        cardTheme: CardTheme(
          elevation: 2,
          shadowColor: Colors.black12,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(20),
          ),
        ),
      ),
      home: FutureBuilder<bool>(
        future: _checkConfiguration(),
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }
          
          if (snapshot.data == true) {
            return MyHomePage(
              title: 'Vendas',
              ipMaquina: ApiConfig.hostName,
            );
          }
          
          return const ConfigScreen();
        },
      ),
    );
  }
}

Future<bool> _checkConfiguration() async {
  final prefs = await SharedPreferences.getInstance();
  final hasConfig = prefs.containsKey('baseUrl') && 
                   prefs.containsKey('port') && 
                   prefs.containsKey('codLoja') &&
                   prefs.containsKey('hostName');
                   
  if (hasConfig) {
    await ApiConfig.loadConfig();
  }
  
  return hasConfig;
}

class ConfigScreen extends StatefulWidget {
  const ConfigScreen({super.key});

  @override
  State<ConfigScreen> createState() => _ConfigScreenState();
}

class _ConfigScreenState extends State<ConfigScreen> {
  final _formKey = GlobalKey<FormState>();
  final _ipController = TextEditingController(text: ApiConfig.baseUrl);
  final _portController = TextEditingController(text: ApiConfig.port);
  final _codLojaController = TextEditingController(text: ApiConfig.codLoja);
  List<String> _ipMaquinas = [];
  String? _selectedIpMaquina;
  bool _maquinaFaturaVenda = ApiConfig.maquinaFaturaVenda;

  @override
  void initState() {
    super.initState();
    _loadSavedConfig();
    _selectedIpMaquina = ApiConfig.hostName;
    _loadIpMaquinas();
  }

  Future<void> _loadSavedConfig() async {
    await ApiConfig.loadConfig();
    setState(() {
      _ipController.text = ApiConfig.baseUrl;
      _portController.text = ApiConfig.port;
      _codLojaController.text = ApiConfig.codLoja;
      _selectedIpMaquina = ApiConfig.hostName;
      _maquinaFaturaVenda = ApiConfig.maquinaFaturaVenda;
    });
  }

  Future<void> _loadIpMaquinas() async {
    try {
      final response = await http.get(
        Uri.parse('${ApiConfig.fullUrl}/ipmaquina'),
        headers: {
          'Accept': 'application/json',
        },
      ).timeout(
        const Duration(seconds: 10),
      );

      if (response.statusCode == 200) {
        final List<dynamic> data = json.decode(response.body);
        setState(() {
          _ipMaquinas = data.map((e) => e['IP_MAQUINA'].toString()).toSet().toList()..sort();
          if (!_ipMaquinas.contains(_selectedIpMaquina)) {
            _ipMaquinas.add(_selectedIpMaquina!);
          }
        });
      }
    } catch (e) {
      setState(() {
        _ipMaquinas = [Platform.localHostname];
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Theme.of(context).colorScheme.surface,
      extendBodyBehindAppBar: true,
      appBar: AppBar(
        title: Text(
          'Configuração da API',
          style: TextStyle(
            color: Theme.of(context).colorScheme.primary,
            fontWeight: FontWeight.bold,
          ),
        ),
      ),
      body: Form(
        key: _formKey,
        child: CustomScrollView(
          slivers: [
            SliverToBoxAdapter(
              child: Column(
                children: [
                  const SizedBox(height: 100),
                  Container(
                    margin: const EdgeInsets.all(16),
                    padding: const EdgeInsets.all(20),
                    decoration: BoxDecoration(
                      gradient: LinearGradient(
                        colors: [
                          Theme.of(context).colorScheme.primary,
                          Theme.of(context).colorScheme.secondary,
                        ],
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                      ),
                      borderRadius: BorderRadius.circular(20),
                      boxShadow: [
                        BoxShadow(
                          color: Theme.of(context).colorScheme.primary.withOpacity(0.2),
                          blurRadius: 10,
                          offset: const Offset(0, 4),
                        ),
                      ],
                    ),
                    child: Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(12),
                          decoration: BoxDecoration(
                            color: Colors.white.withOpacity(0.2),
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: const Icon(
                            Icons.settings_ethernet,
                            color: Colors.white,
                            size: 28,
                          ),
                        ),
                        const SizedBox(width: 16),
                        const Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                'Conexão',
                                style: TextStyle(
                                  color: Colors.white70,
                                  fontSize: 14,
                                ),
                              ),
                              Text(
                                'Configurar Servidor',
                                style: TextStyle(
                                  color: Colors.white,
                                  fontSize: 20,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                  Padding(
                    padding: const EdgeInsets.all(16.0),
                    child: Card(
                      child: Padding(
                        padding: const EdgeInsets.all(20.0),
                        child: Column(
                          children: [
                            TextFormField(
                              controller: _ipController,
                              decoration: InputDecoration(
                                labelText: 'Endereço IP',
                                hintText: 'Ex: 192.168.1.100',
                                prefixIcon: Icon(
                                  Icons.dns_rounded,
                                  color: Theme.of(context).colorScheme.primary,
                                ),
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                enabledBorder: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                  borderSide: BorderSide(
                                    color: Theme.of(context).colorScheme.outline.withOpacity(0.3),
                                  ),
                                ),
                                focusedBorder: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                  borderSide: BorderSide(
                                    color: Theme.of(context).colorScheme.primary,
                                    width: 2,
                                  ),
                                ),
                              ),
                              validator: (value) {
                                if (value == null || value.isEmpty) {
                                  return 'Por favor, insira o endereço IP';
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 20),
                            TextFormField(
                              controller: _portController,
                              decoration: InputDecoration(
                                labelText: 'Porta',
                                hintText: 'Ex: 3000',
                                prefixIcon: Icon(
                                  Icons.numbers_rounded,
                                  color: Theme.of(context).colorScheme.primary,
                                ),
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                enabledBorder: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                  borderSide: BorderSide(
                                    color: Theme.of(context).colorScheme.outline.withOpacity(0.3),
                                  ),
                                ),
                                focusedBorder: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                  borderSide: BorderSide(
                                    color: Theme.of(context).colorScheme.primary,
                                    width: 2,
                                  ),
                                ),
                              ),
                              keyboardType: TextInputType.number,
                              validator: (value) {
                                if (value == null || value.isEmpty) {
                                  return 'Por favor, insira a porta';
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 20),
                            TextFormField(
                              controller: _codLojaController,
                              decoration: InputDecoration(
                                labelText: 'Código da Loja',
                                hintText: 'Ex: 1',
                                prefixIcon: Icon(
                                  Icons.store_rounded,
                                  color: Theme.of(context).colorScheme.primary,
                                ),
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                enabledBorder: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                  borderSide: BorderSide(
                                    color: Theme.of(context).colorScheme.outline.withOpacity(0.3),
                                  ),
                                ),
                                focusedBorder: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                  borderSide: BorderSide(
                                    color: Theme.of(context).colorScheme.primary,
                                    width: 2,
                                  ),
                                ),
                              ),
                              keyboardType: TextInputType.number,
                              validator: (value) {
                                if (value == null || value.isEmpty) {
                                  return 'Por favor, insira o código da loja';
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 20),
                            DropdownButtonFormField<String>(
                              value: _selectedIpMaquina,
                              decoration: InputDecoration(
                                labelText: 'IP da Máquina',
                                prefixIcon: Icon(
                                  Icons.computer_rounded,
                                  color: Theme.of(context).colorScheme.primary,
                                ),
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                enabledBorder: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                  borderSide: BorderSide(
                                    color: Theme.of(context).colorScheme.outline.withOpacity(0.3),
                                  ),
                                ),
                                focusedBorder: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                  borderSide: BorderSide(
                                    color: Theme.of(context).colorScheme.primary,
                                    width: 2,
                                  ),
                                ),
                              ),
                              items: _ipMaquinas.map((String ipMaquina) {
                                return DropdownMenuItem<String>(
                                  value: ipMaquina,
                                  child: Text(ipMaquina),
                                );
                              }).toList(),
                              onChanged: (String? newValue) {
                                if (newValue != null) {
                                  setState(() {
                                    _selectedIpMaquina = newValue;
                                    ApiConfig.hostName = newValue;
                                  });
                                }
                              },
                              validator: (value) {
                                if (value == null || value.isEmpty) {
                                  return 'Por favor, selecione um IP de máquina';
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 20),
                            Container(
                              decoration: BoxDecoration(
                                border: Border.all(
                                  color: Theme.of(context).colorScheme.outline.withOpacity(0.3),
                                ),
                                borderRadius: BorderRadius.circular(12),
                              ),
                              child: Padding(
                                padding: const EdgeInsets.symmetric(horizontal: 12.0),
                                child: Row(
                                  children: [
                                    Icon(
                                      Icons.point_of_sale,
                                      color: Theme.of(context).colorScheme.primary,
                                    ),
                                    const SizedBox(width: 12),
                                    Expanded(
                                      child: Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          const Text(
                                            'Máquina Fatura Venda',
                                            style: TextStyle(fontSize: 16),
                                          ),
                                          Text(
                                            'Permite que esta máquina fature vendas',
                                            style: TextStyle(
                                              fontSize: 12,
                                              color: Theme.of(context).colorScheme.onSurface.withOpacity(0.7),
                                            ),
                                          ),
                                        ],
                                      ),
                                    ),
                                    Switch(
                                      value: _maquinaFaturaVenda,
                                      onChanged: (bool value) {
                                        setState(() {
                                          _maquinaFaturaVenda = value;
                                        });
                                      },
                                    ),
                                  ],
                                ),
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                  ),
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 16.0),
                    child: ElevatedButton(
                      onPressed: () async {
                        if (_formKey.currentState!.validate()) {
                          ApiConfig.baseUrl = _ipController.text;
                          ApiConfig.port = _portController.text;
                          ApiConfig.codLoja = _codLojaController.text;
                          ApiConfig.hostName = _selectedIpMaquina ?? '';
                          ApiConfig.maquinaFaturaVenda = _maquinaFaturaVenda;
                          
                          await ApiConfig.saveConfig();
                          
                          Navigator.pushReplacement(
                            context,
                            MaterialPageRoute(
                              builder: (context) => MyHomePage(title: 'Vendas', ipMaquina: _selectedIpMaquina ?? ''),
                            ),
                          );
                        }
                      },
                      style: ElevatedButton.styleFrom(
                        padding: const EdgeInsets.all(16),
                        backgroundColor: Theme.of(context).colorScheme.primary,
                        foregroundColor: Colors.white,
                        elevation: 2,
                        shadowColor: Theme.of(context).colorScheme.primary.withOpacity(0.3),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(16),
                        ),
                      ),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          const Icon(Icons.link_rounded),
                          const SizedBox(width: 8),
                          Text(
                            'Conectar',
                            style: TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.bold,
                              color: Theme.of(context).colorScheme.onPrimary,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  @override
  void dispose() {
    _ipController.dispose();
    _portController.dispose();
    _codLojaController.dispose();
    super.dispose();
  }
}

class MyHomePage extends StatefulWidget {
  const MyHomePage({super.key, required this.title, required this.ipMaquina});

  final String title;
  final String ipMaquina;

  @override
  State<MyHomePage> createState() => _MyHomePageState();
}

class _MyHomePageState extends State<MyHomePage> {
  final _streamController = StreamController<List>.broadcast();
  Timer? _timer;
  Set<String> _processedVendas = {};
  Map<String, bool> _activeModals = {};
  Set<String> _completedVendas = {};
  String _currentClientName = '';

  @override
  void initState() {
    super.initState();
    _loadVendas();
    _timer = Timer.periodic(const Duration(seconds: 2), (timer) {
      _loadVendas();
      _checkNotificacoes();
    });
  }

  void _showVendaModal(BuildContext context, Map<String, dynamic> venda, bool isFaturamento) {
    String vendaId = venda['NUMVENDA'].toString();
    
    if (isFaturamento && _activeModals['orcamento_$vendaId'] == true) {
      Navigator.of(context, rootNavigator: true).pop();
      _activeModals.remove('orcamento_$vendaId');
    }

    String modalKey = isFaturamento ? 'faturado_$vendaId' : 'orcamento_$vendaId';
    _activeModals[modalKey] = true;

    showDialog(
      context: context,
      barrierDismissible: !isFaturamento,
      builder: (BuildContext context) {
        if (isFaturamento) {
          Future.delayed(const Duration(seconds: 5), () {
            if (context.mounted && _activeModals[modalKey] == true) {
              Navigator.of(context).pop();
              _activeModals.remove(modalKey);
              _completedVendas.add(vendaId);
            }
          });
        } else if (!ApiConfig.maquinaFaturaVenda) {
          Future.delayed(const Duration(seconds: 5), () {
            if (context.mounted && _activeModals[modalKey] == true) {
              Navigator.of(context).pop();
              _activeModals.remove(modalKey);
              _completedVendas.add(vendaId);
              _showThankYouModal(context);
            }
          });
        }

        return AlertDialog(
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(20),
          ),
          title: Row(
            children: [
              Icon(
                isFaturamento ? Icons.sentiment_very_satisfied : Icons.shopping_cart,
                color: Theme.of(context).colorScheme.primary,
                size: isFaturamento ? 32 : 24,
              ),
              const SizedBox(width: 8),
              Expanded(
                child: Text(
                  isFaturamento ? 'Venda Faturada com Sucesso!' : 'Orçamento Criado!',
                  style: TextStyle(
                    color: Theme.of(context).colorScheme.primary,
                    fontWeight: FontWeight.bold,
                    fontSize: isFaturamento ? 20 : 18,
                  ),
                ),
              ),
            ],
          ),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                'Venda Nº ${venda['NUMVENDA']}',
                style: const TextStyle(fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              Text(
                'Valor Total: R\$ ${double.parse(venda['TOTALVENDA'].toString()).toStringAsFixed(2)}',
                style: const TextStyle(fontSize: 18),
              ),
              if (isFaturamento) ...[
                const SizedBox(height: 16),
                Container(
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: Theme.of(context).colorScheme.primaryContainer,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Row(
                    children: [
                      Icon(
                        Icons.check_circle,
                        color: Theme.of(context).colorScheme.primary,
                      ),
                      const SizedBox(width: 8),
                      Expanded(
                        child: Text(
                          'Faturamento concluído com sucesso!',
                          style: TextStyle(
                            color: Theme.of(context).colorScheme.primary,
                            fontWeight: FontWeight.w500,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ],
          ),
          actions: [
            if (!isFaturamento)
              TextButton(
                onPressed: () {
                  Navigator.of(context).pop();
                  _activeModals.remove('orcamento_$vendaId');
                  _completedVendas.add(vendaId);
                  
                  _showThankYouModal(context);
                },
                style: TextButton.styleFrom(
                  foregroundColor: Theme.of(context).colorScheme.primary,
                  padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
                ),
                child: const Text('OK'),
              ),
          ],
        );
      },
    );
  }

  void _showThankYouModal(BuildContext context) {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        Future.delayed(const Duration(seconds: 3), () {
          if (context.mounted) {
            Navigator.of(context).pop();
          }
        });

        return AlertDialog(
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(20),
          ),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(
                Icons.sentiment_very_satisfied,
                size: 48,
                color: Colors.amber,
              ),
              const SizedBox(height: 16),
              Text(
                'Muito obrigado!',
                style: TextStyle(
                  fontSize: 24,
                  fontWeight: FontWeight.bold,
                  color: Theme.of(context).colorScheme.primary,
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Future<void> _loadVendas() async {
    try {
      final List dados = await getVendas(widget.ipMaquina);
      
      final List vendasFiltradas = dados.where((venda) => 
        !_completedVendas.contains(venda['NUMVENDA'].toString())
      ).toList();
      
      if (vendasFiltradas.isNotEmpty && vendasFiltradas[0]['Nome'] != null) {
        String newClientName = vendasFiltradas[0]['Nome'].toString();
        
        if (_currentClientName != newClientName) {
          _currentClientName = newClientName;
          
          // if (mounted) {
          //   ScaffoldMessenger.of(context).showSnackBar(
          //     SnackBar(
          //       content: Row(
          //         children: [
          //           const Icon(Icons.person, color: Colors.white),
          //           const SizedBox(width: 8),
          //           Expanded(
          //             child: Text(
          //               'Cliente atualizado: $_currentClientName',
          //               style: const TextStyle(fontSize: 16),
          //             ),
          //           ),
          //         ],
          //       ),
          //       backgroundColor: Theme.of(context).colorScheme.primary,
          //       duration: const Duration(seconds: 3),
          //       behavior: SnackBarBehavior.floating,
          //       shape: RoundedRectangleBorder(
          //         borderRadius: BorderRadius.circular(10),
          //       ),
          //     ),
          //   );
          // }
        }
      }

      for (var venda in vendasFiltradas) {
        String vendaId = venda['NUMVENDA'].toString();
        
        if (venda['BAIXADO'] != null && 
            !_processedVendas.contains('faturado_$vendaId') &&
            ApiConfig.maquinaFaturaVenda) {
          
          _processedVendas.add('faturado_$vendaId');
          _completedVendas.add(vendaId);
          
          if (mounted) {
            _showVendaModal(context, venda, true);
          }
        }
        else if (venda['TOTALVENDA'] != null && 
                 venda['BAIXADO'] == null &&
                 !_processedVendas.contains('orcamento_$vendaId') &&
                 !_processedVendas.contains('faturado_$vendaId')) {
          
          _processedVendas.add('orcamento_$vendaId');
          
          if (mounted) {
            _showVendaModal(context, venda, false);
          }
        }
      }

      if (!_streamController.isClosed) {
        _streamController.add(vendasFiltradas);
      }
    } catch (e) {
      print('Erro ao carregar vendas: $e');
      if (!_streamController.isClosed) {
        _streamController.addError(e);
      }
    }
  }

  Future<void> _checkNotificacoes() async {
    try {
      final response = await http.get(
        Uri.parse('${ApiConfig.fullUrl}/notificacoes?codLoja=${ApiConfig.codLoja}&ipmaquina=${widget.ipMaquina}'),
        headers: {
          'Accept': 'application/json',
        },
      ).timeout(
        const Duration(seconds: 10),
      );

      if (response.statusCode == 200) {
        final List dados = json.decode(response.body);
        if (dados.isNotEmpty) {
          final venda = dados[0];
          String vendaId = venda['NUMVENDA'].toString();
          
          if (venda['BAIXADO'] != null && 
              !_processedVendas.contains('faturado_$vendaId') &&
              ApiConfig.maquinaFaturaVenda) {
            
            _processedVendas.add('faturado_$vendaId');
            _completedVendas.add(vendaId);
            
            if (mounted) {
              _showVendaModal(context, venda, true);
            }
          }
          else if (venda['TOTALVENDA'] != null && 
                   venda['BAIXADO'] == null &&
                   !_processedVendas.contains('orcamento_$vendaId') &&
                   !_processedVendas.contains('faturado_$vendaId')) {
            
            _processedVendas.add('orcamento_$vendaId');
            
            if (mounted) {
              _showVendaModal(context, venda, false);
            }
          }
        }
      }
    } catch (e) {
      print('Erro ao verificar notificações: $e');
    }
  }

  @override
  void dispose() {
    _timer?.cancel();
    _streamController.close();
    super.dispose();
  }

  Future<List> getVendas(String ipMaquina) async {
    try {
      final response = await http.get(
        Uri.parse('${ApiConfig.fullUrl}/venda?codLoja=${ApiConfig.codLoja}&ipmaquina=$ipMaquina'),
        headers: {
          'Accept': 'application/json',
        },
      ).timeout(
        const Duration(seconds: 10),
      );

      if (response.statusCode == 200) {
        final List dados = json.decode(response.body);
        print('Dados recebidos da API:');
        for (var venda in dados) {
          print('NUMVENDA: ${venda['NUMVENDA']}, DATA_FATURAMENTO: ${venda['DATA_FATURAMENTO']}, TOTALVENDA: ${venda['TOTALVENDA']}');
        }
        return dados;
      } else {
        throw Exception('Erro ao carregar os dados da venda: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Erro de conexão: $e');
    }
  }

  @override
  Widget build(BuildContext context) {
    return WillPopScope(
      onWillPop: () async => false,
      child: Scaffold(
        backgroundColor: Theme.of(context).colorScheme.surface,
        extendBodyBehindAppBar: true,
        appBar: AppBar(
          title: Text(
            widget.title,
            style: TextStyle(
              color: Theme.of(context).colorScheme.primary,
              fontWeight: FontWeight.bold,
            ),
          ),
          actions: [
            IconButton(
              icon: const Icon(Icons.settings),
              onPressed: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(
                    builder: (context) => const ConfigScreen(),
                  ),
                );
              },
            ),
          ],
        ),
        body: StreamBuilder<List>(
          stream: _streamController.stream,
          builder: (context, snapshot) {
            if (snapshot.connectionState == ConnectionState.waiting && !snapshot.hasData) {
              return const Center(
                child: CircularProgressIndicator.adaptive(),
              );
            } else if (snapshot.hasError) {
              return Center(
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Icon(
                      Icons.error_outline,
                      size: 48,
                      color: Theme.of(context).colorScheme.error,
                    ),
                    const SizedBox(height: 16),
                    Text(
                      'Erro: ${snapshot.error}',
                      textAlign: TextAlign.center,
                      style: TextStyle(
                        color: Theme.of(context).colorScheme.error,
                      ),
                    ),
                  ],
                ),
              );
            } else if (!snapshot.hasData || snapshot.data!.isEmpty) {
              return Center(
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Icon(
                      Icons.shopping_bag_outlined,
                      size: 48,
                      color: Theme.of(context).colorScheme.primary.withOpacity(0.5),
                    ),
                    const SizedBox(height: 16),
                    Text(
                      'Nenhuma venda encontrada',
                      style: TextStyle(
                        color: Theme.of(context).colorScheme.primary.withOpacity(0.5),
                        fontSize: 16,
                      ),
                    ),
                  ],
                ),
              );
            } else {
              var vendasList = snapshot.data!;
              double valorTotalVenda = 0;
              for (var venda in vendasList) {
                valorTotalVenda += double.parse(venda['Valor total'].toString());
              }
              
              return CustomScrollView(
                slivers: [
                  SliverToBoxAdapter(
                    child: Column(
                      children: [
                        const SizedBox(height: 100), // Espaço para AppBar
                        if (vendasList.isNotEmpty)
                          Container(
                            margin: const EdgeInsets.all(16),
                            padding: const EdgeInsets.all(20),
                            decoration: BoxDecoration(
                              gradient: LinearGradient(
                                colors: [
                                  Theme.of(context).colorScheme.primary,
                                  Theme.of(context).colorScheme.secondary,
                                ],
                                begin: Alignment.topLeft,
                                end: Alignment.bottomRight,
                              ),
                              borderRadius: BorderRadius.circular(20),
                              boxShadow: [
                                BoxShadow(
                                  color: Theme.of(context).colorScheme.primary.withOpacity(0.2),
                                  blurRadius: 10,
                                  offset: const Offset(0, 4),
                                ),
                              ],
                            ),
                            child: Row(
                              children: [
                                Container(
                                  padding: const EdgeInsets.all(12),
                                  decoration: BoxDecoration(
                                    color: Colors.white.withOpacity(0.2),
                                    borderRadius: BorderRadius.circular(12),
                                  ),
                                  child: const Icon(
                                    Icons.person_outline,
                                    color: Colors.white,
                                    size: 24,
                                  ),
                                ),
                                const SizedBox(width: 16),
                                Expanded(
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      const Text(
                                        'Atendente',
                                        style: TextStyle(
                                          color: Colors.white70,
                                          fontSize: 14,
                                        ),
                                      ),
                                      Text(
                                        '${vendasList[0]['Atendente']}',
                                        style: const TextStyle(
                                          color: Colors.white,
                                          fontSize: 18,
                                          fontWeight: FontWeight.bold,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                          ),
                        if (vendasList.isNotEmpty && vendasList[0]['Nome'] != null)
                          Container(
                            margin: const EdgeInsets.all(16),
                            padding: const EdgeInsets.all(20),
                            decoration: BoxDecoration(
                              gradient: LinearGradient(
                                colors: [
                                  Theme.of(context).colorScheme.primary,
                                  Theme.of(context).colorScheme.secondary,
                                ],
                                begin: Alignment.topLeft,
                                end: Alignment.bottomRight,
                              ),
                              borderRadius: BorderRadius.circular(20),
                              boxShadow: [
                                BoxShadow(
                                  color: Theme.of(context).colorScheme.primary.withOpacity(0.2),
                                  blurRadius: 10,
                                  offset: const Offset(0, 4),
                                ),
                              ],
                            ),
                            child: Row(
                              children: [
                                Container(
                                  padding: const EdgeInsets.all(12),
                                  decoration: BoxDecoration(
                                    color: Colors.white.withOpacity(0.2),
                                    borderRadius: BorderRadius.circular(12),
                                  ),
                                  child: const Icon(
                                    Icons.person,
                                    color: Colors.white,
                                  ),
                                ),
                                const SizedBox(width: 16),
                                Expanded(
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      const Text(
                                        'Cliente',
                                        style: TextStyle(
                                          color: Colors.white70,
                                          fontSize: 14,
                                        ),
                                      ),
                                      Text(
                                        '${vendasList[0]['Nome']}',
                                        style: const TextStyle(
                                          color: Colors.white,
                                          fontSize: 18,
                                          fontWeight: FontWeight.bold,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                          ),
                        Container(
                          margin: const EdgeInsets.symmetric(horizontal: 16),
                          padding: const EdgeInsets.all(20),
                          decoration: BoxDecoration(
                            color: Theme.of(context).colorScheme.secondaryContainer,
                            borderRadius: BorderRadius.circular(20),
                            boxShadow: [
                              BoxShadow(
                                color: Colors.black.withOpacity(0.05),
                                blurRadius: 10,
                                offset: const Offset(0, 4),
                              ),
                            ],
                          ),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    'Total da Venda',
                                    style: TextStyle(
                                      fontSize: 14,
                                      color: Theme.of(context).colorScheme.onSecondaryContainer.withOpacity(0.7),
                                    ),
                                  ),
                                  const SizedBox(height: 4),
                                  Text(
                                    'R\$ ${valorTotalVenda.toStringAsFixed(2)}',
                                    style: TextStyle(
                                      fontSize: 24,
                                      fontWeight: FontWeight.bold,
                                      color: Theme.of(context).colorScheme.onSecondaryContainer,
                                    ),
                                  ),
                                ],
                              ),
                              Container(
                                padding: const EdgeInsets.all(12),
                                decoration: BoxDecoration(
                                  color: Theme.of(context).colorScheme.primary.withOpacity(0.1),
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                child: Icon(
                                  Icons.shopping_cart_checkout,
                                  color: Theme.of(context).colorScheme.primary,
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                  SliverPadding(
                    padding: const EdgeInsets.all(16),
                    sliver: SliverList(
                      delegate: SliverChildBuilderDelegate(
                        (context, index) {
                          return Container(
                            margin: const EdgeInsets.only(bottom: 12),
                            child: Card(
                              child: Padding(
                                padding: const EdgeInsets.all(16),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Row(
                                      crossAxisAlignment: CrossAxisAlignment.start,
                                      children: [
                                        Container(
                                          padding: const EdgeInsets.all(12),
                                          decoration: BoxDecoration(
                                            color: Theme.of(context).colorScheme.primary.withOpacity(0.1),
                                            borderRadius: BorderRadius.circular(12),
                                          ),
                                          child: Icon(
                                            Icons.shopping_bag,
                                            color: Theme.of(context).colorScheme.primary,
                                          ),
                                        ),
                                        const SizedBox(width: 16),
                                        Expanded(
                                          child: Column(
                                            crossAxisAlignment: CrossAxisAlignment.start,
                                            children: [
                                              Text(
                                                '${vendasList[index]['DESCRICAO']}',
                                                style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight: FontWeight.w600,
                                                ),
                                              ),
                                              const SizedBox(height: 4),
                                              Text(
                                                'Atendente: ${vendasList[index]['Atendente']}',
                                                style: TextStyle(
                                                  fontSize: 14,
                                                  color: Theme.of(context).colorScheme.onSurface.withOpacity(0.7),
                                                ),
                                              ),
                                              const SizedBox(height: 8),
                                              Row(
                                                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                                children: [
                                                  Container(
                                                    padding: const EdgeInsets.symmetric(
                                                      horizontal: 8,
                                                      vertical: 4,
                                                    ),
                                                    decoration: BoxDecoration(
                                                      color: Theme.of(context).colorScheme.primary.withOpacity(0.1),
                                                      borderRadius: BorderRadius.circular(8),
                                                    ),
                                                    child: Text(
                                                      'Qtd: ${vendasList[index]['QUANTIDADE']}',
                                                      style: TextStyle(
                                                        color: Theme.of(context).colorScheme.primary,
                                                        fontWeight: FontWeight.w500,
                                                      ),
                                                    ),
                                                  ),
                                                  Column(
                                                    crossAxisAlignment: CrossAxisAlignment.end,
                                                    children: [
                                                      Text(
                                                        'Valor un.: R\$ ${double.parse(vendasList[index]['Valor unitario'].toString()).toStringAsFixed(2)}',
                                                        style: TextStyle(
                                                          fontSize: 14,
                                                          color: Theme.of(context).colorScheme.onSurface.withOpacity(0.7),
                                                        ),
                                                      ),
                                                      Text(
                                                        'Total: R\$ ${double.parse(vendasList[index]['Valor total'].toString()).toStringAsFixed(2)}',
                                                        style: TextStyle(
                                                          fontSize: 16,
                                                          fontWeight: FontWeight.bold,
                                                          color: Theme.of(context).colorScheme.primary,
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                ],
                                              ),
                                            ],
                                          ),
                                        ),
                                      ],
                                    ),
                                  ],
                                ),
                              ),
                            ),
                          );
                        },
                        childCount: vendasList.length,
                      ),
                    ),
                  ),
                ],
              );
            }
          },
        ),
      ),
    );
  }
}
