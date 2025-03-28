import 'dart:convert';
import 'dart:async';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:io';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:flutter/services.dart';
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
    baseUrl = prefs.getString('baseUrl') ?? '';
    port = prefs.getString('port') ?? '3000';
    codLoja = prefs.getString('codLoja') ?? '1';
    hostName = prefs.getString('hostName') ?? Platform.localHostname;
    maquinaFaturaVenda = prefs.getBool('maquinaFaturaVenda') ?? false;
  }
}

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  
  // Força orientação paisagem
  await SystemChrome.setPreferredOrientations([
    DeviceOrientation.landscapeLeft,
    DeviceOrientation.landscapeRight,
  ]);
  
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
          
          return const LoginScreen();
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

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _formKey = GlobalKey<FormState>();
  final _senhaController = TextEditingController();
  bool _mostrarSenha = false;
  bool _erroSenha = false;

  void _verificarSenha() {
    if (_senhaController.text == 'SUP100@REN') {
      Navigator.pushReplacement(
        context,
        MaterialPageRoute(builder: (context) => const ConfigScreen()),
      );
    } else {
      setState(() {
        _erroSenha = true;
      });
      _senhaController.clear();
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Theme.of(context).colorScheme.surface,
      extendBodyBehindAppBar: true,
      appBar: AppBar(
        automaticallyImplyLeading: false,
        title: Text(
          'Acesso Restrito',
          style: TextStyle(
            color: Theme.of(context).colorScheme.primary,
            fontWeight: FontWeight.bold,
          ),
        ),
      ),
      body: SingleChildScrollView(
        child: ConstrainedBox(
          constraints: BoxConstraints(
            minHeight: MediaQuery.of(context).size.height - AppBar().preferredSize.height,
          ),
          child: Center(
            child: Container(
              constraints: const BoxConstraints(maxWidth: 400),
              padding: EdgeInsets.fromLTRB(
                24,
                24,
                24,
                24 + MediaQuery.of(context).viewInsets.bottom,
              ),
              child: Form(
                key: _formKey,
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Icon(
                      Icons.security,
                      size: 64,
                      color: Theme.of(context).colorScheme.primary,
                    ),
                    const SizedBox(height: 24),
                    Text(
                      'Digite a senha para acessar as configurações',
                      style: TextStyle(
                        fontSize: 16,
                        color: Theme.of(context).colorScheme.onSurface.withOpacity(0.7),
                      ),
                      textAlign: TextAlign.center,
                    ),
                    const SizedBox(height: 24),
                    TextFormField(
                      controller: _senhaController,
                      obscureText: !_mostrarSenha,
                      decoration: InputDecoration(
                        labelText: 'Senha',
                        errorText: _erroSenha ? 'Senha incorreta' : null,
                        prefixIcon: Icon(
                          Icons.lock_rounded,
                          color: Theme.of(context).colorScheme.primary,
                        ),
                        suffixIcon: IconButton(
                          icon: Icon(
                            _mostrarSenha ? Icons.visibility_off : Icons.visibility,
                            color: Theme.of(context).colorScheme.primary,
                          ),
                          onPressed: () {
                            setState(() {
                              _mostrarSenha = !_mostrarSenha;
                            });
                          },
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
                      onFieldSubmitted: (_) => _verificarSenha(),
                    ),
                    const SizedBox(height: 24),
                    ElevatedButton(
                      onPressed: _verificarSenha,
                      style: ElevatedButton.styleFrom(
                        padding: const EdgeInsets.all(16),
                        backgroundColor: Theme.of(context).colorScheme.primary,
                        foregroundColor: Colors.white,
                        minimumSize: const Size(double.infinity, 50),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                      ),
                      child: const Text(
                        'Acessar',
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }

  @override
  void dispose() {
    _senhaController.dispose();
    super.dispose();
  }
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
        automaticallyImplyLeading: false,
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

class _MyHomePageState extends State<MyHomePage> with TickerProviderStateMixin {
  final _streamController = StreamController<List>.broadcast();
  Timer? _timer;
  final Set<String> _processedVendas = {};
  final Map<String, bool> _activeModals = {};
  final Set<String> _completedVendas = {};
  String _currentClientName = '';
  List<Map<String, dynamic>> _previousVendas = [];
  final GlobalKey<AnimatedListState> _listKey = GlobalKey<AnimatedListState>();
  bool _avaliacaoRealizada = false;
  String _ultimaVendaAvaliada = '';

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
    String faturamentoStatus = venda['Faturamento_Status'] ?? 'Não Faturado';
    bool isVendaFaturada = faturamentoStatus == 'Faturado';
    
    if (isFaturamento && _activeModals['orcamento_$vendaId'] == true) {
      Navigator.of(context, rootNavigator: true).pop();
      _activeModals.remove('orcamento_$vendaId');
    }

    String modalKey = isVendaFaturada ? 'faturado_$vendaId' : 'orcamento_$vendaId';
    _activeModals[modalKey] = true;

    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => VendaDetailsScreen(
          venda: venda,
          isFaturamento: isVendaFaturada,
          onClose: () {
            _activeModals.remove(modalKey);
            _completedVendas.add(vendaId);
            
            if (!isVendaFaturada && !ApiConfig.maquinaFaturaVenda) {
              _showThankYouModal(context);
            }
          },
        ),
      ),
    );

    if (isVendaFaturada) {
      Future.delayed(const Duration(seconds: 5), () {
        if (_activeModals[modalKey] == true) {
          Navigator.of(context).pop();
          _activeModals.remove(modalKey);
          _completedVendas.add(vendaId);
        }
      });
    } else if (!ApiConfig.maquinaFaturaVenda) {
      Future.delayed(const Duration(seconds: 5), () {
        if (_activeModals[modalKey] == true) {
          Navigator.of(context).pop();
          _activeModals.remove(modalKey);
          _completedVendas.add(vendaId);
          _showThankYouModal(context);
        }
      });
    }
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
        String faturamentoStatus = venda['Faturamento_Status'] ?? 'Não Faturado';
        bool isVendaFaturada = faturamentoStatus == 'Faturado';
        
        if (isVendaFaturada && 
            !_processedVendas.contains('faturado_$vendaId') &&
            ApiConfig.maquinaFaturaVenda) {
          
          _processedVendas.add('faturado_$vendaId');
          _completedVendas.add(vendaId);
          
          if (mounted) {
            _showVendaModal(context, venda, true);
          }
        }
        else if (venda['Valor pago'] != null && 
                 !isVendaFaturada &&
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
          String faturamentoStatus = venda['Faturamento_Status'] ?? 'Não Faturado';
          bool isVendaFaturada = faturamentoStatus == 'Faturado';
          
          if (isVendaFaturada && 
              !_processedVendas.contains('faturado_$vendaId') &&
              ApiConfig.maquinaFaturaVenda) {
            
            _processedVendas.add('faturado_$vendaId');
            _completedVendas.add(vendaId);
            
            if (mounted) {
              _showVendaModal(context, venda, true);
            }
          }
          else if (venda['Valor pago'] != null && 
                   !isVendaFaturada &&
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
          print('NUMVENDA: ${venda['NUMVENDA']}, DATA_FATURAMENTO: ${venda['DATA_FATURAMENTO']}, Valor pago: ${venda['Valor pago']}');
        }
        return dados;
      } else {
        throw Exception('Erro ao carregar os dados da venda: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Erro de conexão: $e');
    }
  }

  void _updateList(List<dynamic> newVendas) {
    if (_previousVendas.isEmpty) {
      _previousVendas = List<Map<String, dynamic>>.from(newVendas);
      return;
    }

    final currentVendas = List<Map<String, dynamic>>.from(newVendas);
    
    // Verifica itens removidos
    for (var i = _previousVendas.length - 1; i >= 0; i--) {
      final previousVenda = _previousVendas[i];
      final isRemoved = !currentVendas.any(
        (venda) => venda['NUMVENDA'] == previousVenda['NUMVENDA']
      );
      
      if (isRemoved) {
        final removedItem = _previousVendas[i];
        _listKey.currentState?.removeItem(
          i,
          (context, animation) => _buildItemCard(
            context: context,
            venda: removedItem,
            animation: animation,
          ),
          duration: const Duration(milliseconds: 300),
        );
      }
    }

    // Verifica novos itens
    for (var i = 0; i < currentVendas.length; i++) {
      final newVenda = currentVendas[i];
      final isNew = i >= _previousVendas.length ||
          newVenda['NUMVENDA'] != _previousVendas[i]['NUMVENDA'];

      if (isNew) {
        _listKey.currentState?.insertItem(
          i,
          duration: const Duration(milliseconds: 300),
        );
      }
    }

    // Atualiza a lista anterior
    _previousVendas = currentVendas;
  }

  Widget _buildItemCard({
    required BuildContext context,
    required Map<String, dynamic> venda,
    required Animation<double> animation,
  }) {
    final bool temPromocao = venda['PCO_PROMOCAO'] != null && 
                            venda['PCO_PROMOCAO'] != 0;
    final double? valorAnterior = venda['PCO_REMAR_ANTERIOR'] != null ? 
                                 double.tryParse(venda['PCO_REMAR_ANTERIOR'].toString()) : null;

    return SizeTransition(
      sizeFactor: animation,
      child: SlideTransition(
        position: animation.drive(
          Tween<Offset>(
            begin: const Offset(1, 0),
            end: Offset.zero,
          ).chain(CurveTween(curve: Curves.easeOut))
        ),
        child: FadeTransition(
          opacity: animation,
          child: Card(
            elevation: 0,
            margin: const EdgeInsets.only(bottom: 8),
            child: Container(
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(12),
                border: Border.all(
                  color: Theme.of(context).colorScheme.primary.withOpacity(0.15),
                ),
              ),
              padding: const EdgeInsets.all(12),
              child: Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(8),
                    decoration: BoxDecoration(
                      color: Theme.of(context).colorScheme.primary.withOpacity(0.1),
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: Icon(
                      Icons.shopping_bag_outlined,
                      color: Theme.of(context).colorScheme.primary,
                      size: 20,
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          '${venda['DESCRICAO']}',
                          style: const TextStyle(
                            fontSize: 14,
                            fontWeight: FontWeight.bold,
                          ),
                          maxLines: 2,
                          overflow: TextOverflow.ellipsis,
                        ),
                        const SizedBox(height: 4),
                        Row(
                          children: [
                            Container(
                              padding: const EdgeInsets.symmetric(
                                horizontal: 8,
                                vertical: 4,
                              ),
                              decoration: BoxDecoration(
                                color: Theme.of(context).colorScheme.primary.withOpacity(0.1),
                                borderRadius: BorderRadius.circular(6),
                              ),
                              child: Text(
                                'Qtd: ${venda['QUANTIDADE']}',
                                style: TextStyle(
                                  color: Theme.of(context).colorScheme.primary,
                                  fontWeight: FontWeight.w500,
                                  fontSize: 12,
                                ),
                              ),
                            ),
                            if (temPromocao) ...[
                              const SizedBox(width: 8),
                              Container(
                                padding: const EdgeInsets.symmetric(
                                  horizontal: 8,
                                  vertical: 4,
                                ),
                                decoration: BoxDecoration(
                                  color: Colors.red.shade50,
                                  borderRadius: BorderRadius.circular(6),
                                ),
                                child: Row(
                                  children: [
                                    Icon(
                                      Icons.local_offer,
                                      size: 12,
                                      color: Colors.red.shade700,
                                    ),
                                    const SizedBox(width: 4),
                                    Text(
                                      'PROMOÇÃO',
                                      style: TextStyle(
                                        color: Colors.red.shade700,
                                        fontWeight: FontWeight.w500,
                                        fontSize: 12,
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                            ],
                          ],
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 12),
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.end,
                    children: [
                      if (temPromocao && valorAnterior != null) ...[
                        Text(
                          'De: R\$ ${valorAnterior.toStringAsFixed(2)}',
                          style: TextStyle(
                            fontSize: 12,
                            decoration: TextDecoration.lineThrough,
                            color: Theme.of(context).colorScheme.onSurface.withOpacity(0.5),
                          ),
                        ),
                        Text(
                          'Por: R\$ ${double.parse(venda['Valor unitario'].toString()).toStringAsFixed(2)}',
                          style: TextStyle(
                            fontSize: 14,
                            fontWeight: FontWeight.bold,
                            color: Colors.red.shade700,
                          ),
                        ),
                      ] else ...[
                        Text(
                          'Valor un.: R\$ ${double.parse(venda['Valor unitario'].toString()).toStringAsFixed(2)}',
                          style: TextStyle(
                            fontSize: 14,
                            color: Theme.of(context).colorScheme.onSurface.withOpacity(0.7),
                          ),
                        ),
                      ],
                      if (venda['Desconto no item'] != null && venda['Desconto no item'] != 0) ...[
                        Text(
                          () {
                            final descontoPercentual = double.parse(venda['Desconto no item'].toString());
                            final valorUnitario = double.parse(venda['Valor Total Unitario'].toString());
                            final descontoValor = (valorUnitario * descontoPercentual / 100);
                            
                            return 'Desconto: ${descontoPercentual.toStringAsFixed(2)}% (R\$ ${descontoValor.toStringAsFixed(2)})';
                          }(),
                          style: const TextStyle(
                            fontSize: 14,
                            color: Colors.red,
                          ),
                        ),
                      ],
                      if (venda['Acrecimo no item'] != null && venda['Acrecimo no item'] != 0) ...[
                        Text(
                          () {
                            final acrescimoPercentual = double.parse(venda['Acrecimo no item'].toString());
                            final valorUnitario = double.parse(venda['Valor Total Unitario'].toString());
                            final acrescimoValor = (valorUnitario * acrescimoPercentual / 100);
                            
                            return 'Acréscimo: ${acrescimoPercentual.toStringAsFixed(2)}% (R\$ ${acrescimoValor.toStringAsFixed(2)})';
                          }(),
                          style: const TextStyle(
                            fontSize: 14,
                            color: Colors.green,
                          ),
                        ),
                      ],
                      Text(
                        'Total: R\$ ${double.parse(venda['Valor total'].toString()).toStringAsFixed(2)}',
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
            ),
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return WillPopScope(
      onWillPop: () async {
        Navigator.push(
          context,
          MaterialPageRoute(
            builder: (context) => const LoginScreen(),
          ),
        );
        return false;
      },
      child: Scaffold(
        backgroundColor: Colors.grey[50],
        extendBodyBehindAppBar: true,
        appBar: AppBar(
          automaticallyImplyLeading: false,
          title: Text(
            widget.title,
            style: TextStyle(
              color: Theme.of(context).colorScheme.primary,
              fontWeight: FontWeight.bold,
            ),
          ),
        ),
        body: StreamBuilder<List>(
          stream: _streamController.stream,
          builder: (context, snapshot) {
            if (snapshot.connectionState == ConnectionState.waiting && !snapshot.hasData) {
              return const Center(child: CircularProgressIndicator());
            } else if (snapshot.hasError) {
              return _buildErrorState(context, snapshot.error);
            } else if (!snapshot.hasData || snapshot.data!.isEmpty) {
              _previousVendas = [];
              return _buildEmptyState(context);
            }

            var vendasList = snapshot.data!;
            _updateList(vendasList);

            double valorTotalVenda = vendasList.fold(0.0, (sum, venda) => 
              sum + double.parse(venda['Valor total'].toString()));

            return SafeArea(
              child: Row(
                children: [
                  // Painel Lateral Esquerdo
                  Expanded(
                    flex: 3,
                    child: SingleChildScrollView(
                      child: Padding(
                        padding: const EdgeInsets.all(16),
                        child: Column(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            _buildInfoCard(
                              context: context,
                              title: 'Usuário',
                              content: '${vendasList[0]['usuario']}',
                              icon: Icons.person_outline,
                            ),
                            const SizedBox(height: 16),
                            _buildInfoCard(
                              context: context,
                              title: 'Vendedor',
                              content: '${vendasList[0]['Vendedor'] ?? 'Não informado'}',
                              icon: Icons.badge_outlined,
                            ),
                            const SizedBox(height: 16),
                            if (vendasList[0]['Nome'] != null)
                              _buildInfoCard(
                                context: context,
                                title: 'Cliente',
                                content: '${vendasList[0]['Nome']}',
                                icon: Icons.person,
                              ),
                            const SizedBox(height: 16),
                            _buildTotalCard(
                              context: context,
                              valorTotal: valorTotalVenda,
                              venda: vendasList[0],
                            ),
                          ],
                        ),
                      ),
                    ),
                  ),
                  // Divisor vertical
                  Container(
                    width: 1,
                    color: Theme.of(context).colorScheme.primary.withOpacity(0.1),
                  ),
                  // Lista de Itens e Avaliação
                  Expanded(
                    flex: 5,
                    child: Padding(
                      padding: const EdgeInsets.all(16),
                      child: Column(
                        children: [
                          // Lista de Itens
                          Expanded(
                            child: AnimatedList(
                              key: _listKey,
                              initialItemCount: vendasList.length,
                              itemBuilder: (context, index, animation) {
                                if (index >= vendasList.length) {
                                  return const SizedBox.shrink();
                                }
                                return _buildItemCard(
                                  context: context,
                                  venda: vendasList[index],
                                  animation: animation,
                                );
                              },
                            ),
                          ),
                          // Sistema de Avaliação
                          if (vendasList[0]['usuario'] != null) ...[
                            const SizedBox(height: 16),
                            Card(
                              elevation: 0,
                              margin: EdgeInsets.zero,
                              child: Container(
                                decoration: BoxDecoration(
                                  color: Colors.white,
                                  borderRadius: BorderRadius.circular(12),
                                  border: Border.all(
                                    color: Theme.of(context).colorScheme.primary.withOpacity(0.15),
                                  ),
                                ),
                                child: _buildAvaliacaoWidget(
                                  context, 
                                  vendasList[0]['usuario'].toString(),
                                ),
                              ),
                            ),
                          ],
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            );
          },
        ),
      ),
    );
  }

  Widget _buildInfoCard({
    required BuildContext context,
    required String title,
    required String content,
    required IconData icon,
  }) {
    return Card(
      elevation: 0,
      child: Container(
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(12),
          border: Border.all(
            color: Theme.of(context).colorScheme.primary.withOpacity(0.15),
          ),
        ),
        padding: const EdgeInsets.all(16),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                color: Theme.of(context).colorScheme.primary.withOpacity(0.1),
                borderRadius: BorderRadius.circular(8),
              ),
              child: Icon(
                icon,
                color: Theme.of(context).colorScheme.primary,
                size: 20,
              ),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    title,
                    style: TextStyle(
                      color: Theme.of(context).colorScheme.primary.withOpacity(0.7),
                      fontSize: 12,
                    ),
                  ),
                  const SizedBox(height: 2),
                  Text(
                    content,
                    style: const TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.bold,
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

  Widget _buildTotalCard({
    required BuildContext context,
    required double valorTotal,
    required Map<String, dynamic> venda,
  }) {
    // Tratamento seguro para valores nulos ou inválidos
    final desconto = venda['DESCONTO'] != null ? 
      double.tryParse(venda['DESCONTO'].toString()) ?? 0.0 : 0.0;
    final acrescimo = venda['ACRESCIMO'] != null ? 
      double.tryParse(venda['ACRESCIMO'].toString()) ?? 0.0 : 0.0;

    // Calcula o valor original (antes de desconto/acréscimo)
    final valorOriginal = valorTotal + desconto - acrescimo;
    
    final hasDesconto = desconto > 0;
    final hasAcrescimo = acrescimo > 0;
    
    return Card(
      elevation: 0,
      child: Container(
        decoration: BoxDecoration(
          color: Theme.of(context).colorScheme.primary.withOpacity(0.1),
          borderRadius: BorderRadius.circular(12),
          border: Border.all(
            color: Theme.of(context).colorScheme.primary.withOpacity(0.15),
          ),
        ),
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(8),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Icon(
                    Icons.shopping_cart_checkout,
                    color: Theme.of(context).colorScheme.primary,
                    size: 20,
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'Total',
                        style: TextStyle(
                          color: Theme.of(context).colorScheme.primary.withOpacity(0.7),
                          fontSize: 12,
                        ),
                      ),
                      if (hasDesconto || hasAcrescimo) ...[
                        Text(
                          'R\$ ${valorOriginal.toStringAsFixed(2)}',
                          style: TextStyle(
                            fontSize: 16,
                            decoration: TextDecoration.lineThrough,
                            color: Theme.of(context).colorScheme.primary.withOpacity(0.5),
                          ),
                        ),
                      ],
                      Text(
                        'R\$ ${valorTotal.toStringAsFixed(2)}',
                        style: TextStyle(
                          fontSize: 24,
                          fontWeight: FontWeight.bold,
                          color: Theme.of(context).colorScheme.primary,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            if (hasDesconto || hasAcrescimo) ...[
              const SizedBox(height: 12),
              const Divider(height: 1),
              const SizedBox(height: 12),
              if (hasDesconto)
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      'Desconto:',
                      style: TextStyle(
                        color: Colors.red[700],
                        fontSize: 14,
                      ),
                    ),
                    Text(
                      '- R\$ ${desconto.toStringAsFixed(2)}',
                      style: TextStyle(
                        color: Colors.red[700],
                        fontWeight: FontWeight.bold,
                        fontSize: 14,
                      ),
                    ),
                  ],
                ),
              if (hasAcrescimo) ...[
                if (hasDesconto) const SizedBox(height: 8),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      'Acréscimo:',
                      style: TextStyle(
                        color: Colors.green[700],
                        fontSize: 14,
                      ),
                    ),
                    Text(
                      '+ R\$ ${acrescimo.toStringAsFixed(2)}',
                      style: TextStyle(
                        color: Colors.green[700],
                        fontWeight: FontWeight.bold,
                        fontSize: 14,
                      ),
                    ),
                  ],
                ),
              ],
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildAvaliacaoButton({
    required BuildContext context,
    required String emoji,
    required int valor,
    required String texto,
    required String usuario,
  }) {
    return InkWell(
      onTap: () async {
        try {
          await _salvarAvaliacao(valor, usuario);
          setState(() {
            _avaliacaoRealizada = true;
            _ultimaVendaAvaliada = _previousVendas.isNotEmpty 
                ? _previousVendas[0]['NUMVENDA'].toString() 
                : '';
          });
        } catch (e) {
          if (context.mounted) {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(
                content: Text('Erro ao salvar avaliação: ${e.toString()}'),
                backgroundColor: Colors.red,
                behavior: SnackBarBehavior.floating,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(10),
                ),
              ),
            );
          }
        }
      },
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Text(
            emoji,
            style: const TextStyle(fontSize: 32),
          ),
          const SizedBox(height: 4),
          Text(
            texto,
            style: TextStyle(
              fontSize: 12,
              color: Theme.of(context).colorScheme.onSurface.withOpacity(0.7),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildAvaliacaoWidget(BuildContext context, String usuario) {
    // Verifica se já existe uma avaliação para esta venda
    String numVendaAtual = _previousVendas.isNotEmpty ? _previousVendas[0]['NUMVENDA'].toString() : '';
    
    // Reset da avaliação quando mudar o número da venda
    if (numVendaAtual != '' && numVendaAtual != _ultimaVendaAvaliada) {
      _avaliacaoRealizada = false;
    }

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(
          color: Theme.of(context).colorScheme.primary.withOpacity(0.15),
        ),
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Row(
            children: [
              Container(
                padding: const EdgeInsets.all(8),
                decoration: BoxDecoration(
                  color: Theme.of(context).colorScheme.primary.withOpacity(0.1),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Icon(
                  _avaliacaoRealizada ? Icons.check_circle : Icons.star_rounded,
                  color: Theme.of(context).colorScheme.primary,
                  size: 20,
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      _avaliacaoRealizada 
                          ? 'Obrigado pela sua avaliação!'
                          : 'Como foi seu atendimento?',
                      style: TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.bold,
                        color: Theme.of(context).colorScheme.primary,
                      ),
                    ),
                    if (!_avaliacaoRealizada)
                      Text(
                        'Sua opinião é muito importante para nós',
                        style: TextStyle(
                          fontSize: 12,
                          color: Theme.of(context).colorScheme.onSurface.withOpacity(0.7),
                        ),
                      ),
                  ],
                ),
              ),
            ],
          ),
          if (!_avaliacaoRealizada) ...[
            const SizedBox(height: 16),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceEvenly,
              children: [
                _buildAvaliacaoButton(
                  context: context,
                  emoji: '😞',
                  valor: 1,
                  texto: 'Ruim',
                  usuario: usuario,
                ),
                _buildAvaliacaoButton(
                  context: context,
                  emoji: '😐',
                  valor: 2,
                  texto: 'Regular',
                  usuario: usuario,
                ),
                _buildAvaliacaoButton(
                  context: context,
                  emoji: '🙂',
                  valor: 3,
                  texto: 'Bom',
                  usuario: usuario,
                ),
                _buildAvaliacaoButton(
                  context: context,
                  emoji: '😊',
                  valor: 4,
                  texto: 'Muito Bom',
                  usuario: usuario,
                ),
                _buildAvaliacaoButton(
                  context: context,
                  emoji: '😄',
                  valor: 5,
                  texto: 'Excelente',
                  usuario: usuario,
                ),
              ],
            ),
          ],
        ],
      ),
    );
  }

  Widget _buildErrorState(BuildContext context, dynamic error) {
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
            'Erro: $error',
            textAlign: TextAlign.center,
            style: TextStyle(
              color: Theme.of(context).colorScheme.error,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildEmptyState(BuildContext context) {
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
  }

  Future<void> _salvarAvaliacao(int valor, String usuario) async {
    try {
      print('Enviando avaliação: valor=$valor, usuario=$usuario'); // Debug print

      final response = await http.post(
        Uri.parse('${ApiConfig.fullUrl}/avaliacao'),
        headers: {
          'Content-Type': 'application/json',
        },
        body: json.encode({
          'avaliacao': valor, // Mudei de 'valor' para 'avaliacao' para corresponder à API
          'usuario': usuario,
          'codLoja': ApiConfig.codLoja, // Adicionando o código da loja se necessário
        }),
      );

      print('Status code: ${response.statusCode}'); // Debug print
      print('Resposta: ${response.body}'); // Debug print

      if (response.statusCode != 200) {
        throw Exception('Erro ao salvar avaliação: ${response.statusCode}');
      }
    } catch (e) {
      print('Erro ao enviar avaliação: $e');
      rethrow;
    }
  }
}

class VendaDetailsScreen extends StatelessWidget {
  final Map<String, dynamic> venda;
  final bool isFaturamento;
  final VoidCallback onClose;

  const VendaDetailsScreen({
    super.key,
    required this.venda,
    required this.isFaturamento,
    required this.onClose,
  });

  @override
  Widget build(BuildContext context) {
    // Verificar se os dados do cliente e vendedor existem
    final String nomeCliente = venda['Nome'] != null ? venda['Nome'].toString() : 'Cliente não informado';
    final String nomeVendedor = venda['Vendedor'] != null ? venda['Vendedor'].toString() : 'Vendedor não informado';
    
    return Scaffold(
      backgroundColor: Theme.of(context).colorScheme.surface,
      body: SafeArea(
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 12.0, vertical: 8.0),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              // Cabeçalho ainda mais compacto
              Container(
                height: 50,
                alignment: Alignment.center,
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Container(
                      padding: const EdgeInsets.all(6),
                      decoration: BoxDecoration(
                        color: isFaturamento ? Colors.green : Theme.of(context).colorScheme.primary,
                        shape: BoxShape.circle,
                      ),
                      child: Icon(
                        isFaturamento ? Icons.check_circle : Icons.receipt_rounded,
                        size: 18,
                        color: Colors.white,
                      ),
                    ),
                    const SizedBox(width: 8),
                    Text(
                      isFaturamento ? 'Venda Faturada!' : 'Orçamento Criado!',
                      style: const TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ],
                ),
              ),

              // Conteúdo principal
              Expanded(
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                  children: [
                    // Card de Valor Total
                    Container(
                      padding: const EdgeInsets.symmetric(vertical: 10, horizontal: 12),
                      decoration: BoxDecoration(
                        gradient: LinearGradient(
                          colors: [
                            isFaturamento ? Colors.green : Theme.of(context).colorScheme.primary,
                            isFaturamento ? Colors.green.shade300 : Theme.of(context).colorScheme.secondary,
                          ],
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                        ),
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Column(
                        children: [
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Text(
                                'Valor Total',
                                style: TextStyle(
                                  color: Colors.white.withOpacity(0.8),
                                  fontSize: 13,
                                ),
                              ),
                              Container(
                                padding: const EdgeInsets.symmetric(
                                  horizontal: 6,
                                  vertical: 3,
                                ),
                                decoration: BoxDecoration(
                                  color: Colors.white.withOpacity(0.2),
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                child: Text(
                                  'Nº ${venda['NUMVENDA']}',
                                  style: const TextStyle(
                                    color: Colors.white,
                                    fontWeight: FontWeight.bold,
                                    fontSize: 11,
                                  ),
                                ),
                              ),
                            ],
                          ),
                          const SizedBox(height: 2),
                          Text(
                            'R\$ ${double.parse(venda['TOTALVENDA'].toString()).toStringAsFixed(2)}',
                            style: const TextStyle(
                              color: Colors.white,
                              fontSize: 22,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ],
                      ),
                    ),

                    // Informações, Detalhes e Pagamento em um layout mais compacto
                    Column(
                      children: [
                        // Seção de Cliente e Vendedor
                        Container(
                          padding: const EdgeInsets.all(10),
                          margin: const EdgeInsets.only(bottom: 8),
                          decoration: BoxDecoration(
                            color: Colors.white,
                            borderRadius: BorderRadius.circular(10),
                            boxShadow: [
                              BoxShadow(
                                color: Colors.black.withOpacity(0.05),
                                blurRadius: 3,
                                offset: const Offset(0, 1),
                              ),
                            ],
                          ),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              const Text(
                                'Informações',
                                style: TextStyle(
                                  fontSize: 13,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              const SizedBox(height: 2),
                              _buildDetailRow(
                                context,
                                Icons.person,
                                'Cliente',
                                nomeCliente,
                                Theme.of(context).colorScheme.primary,
                              ),
                              _buildDetailRow(
                                context,
                                Icons.badge,
                                'Vendedor',
                                nomeVendedor,
                                Theme.of(context).colorScheme.primary,
                              ),
                            ],
                          ),
                        ),

                        // Seção de Detalhes e Pagamento em uma Row
                        Row(
                          children: [
                            // Seção de Detalhes
                            if (venda['DESCONTO'] != null || venda['ACRESCIMO'] != null)
                              Expanded(
                                child: Container(
                                  padding: const EdgeInsets.all(10),
                                  margin: const EdgeInsets.only(right: 4),
                                  decoration: BoxDecoration(
                                    color: Colors.white,
                                    borderRadius: BorderRadius.circular(10),
                                    boxShadow: [
                                      BoxShadow(
                                        color: Colors.black.withOpacity(0.05),
                                        blurRadius: 3,
                                        offset: const Offset(0, 1),
                                      ),
                                    ],
                                  ),
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    mainAxisSize: MainAxisSize.min,
                                    children: [
                                      const Text(
                                        'Detalhes',
                                        style: TextStyle(
                                          fontSize: 13,
                                          fontWeight: FontWeight.bold,
                                        ),
                                      ),
                                      const SizedBox(height: 2),
                                      if (venda['DESCONTO'] != null && venda['DESCONTO'] != 0)
                                        _buildDetailRow(
                                          context,
                                          Icons.remove_circle_outline,
                                          'Desconto',
                                          'R\$ ${double.parse(venda['DESCONTO'].toString()).toStringAsFixed(2)}',
                                          Colors.red,
                                        ),
                                      if (venda['ACRESCIMO'] != null && venda['ACRESCIMO'] != 0)
                                        _buildDetailRow(
                                          context,
                                          Icons.add_circle_outline,
                                          'Acréscimo',
                                          'R\$ ${double.parse(venda['ACRESCIMO'].toString()).toStringAsFixed(2)}',
                                          Colors.green,
                                        ),
                                    ],
                                  ),
                                ),
                              ),

                            // Seção de Pagamento
                            if (venda['Forma de pagamento'] != null)
                              Expanded(
                                child: Container(
                                  padding: const EdgeInsets.all(10),
                                  margin: const EdgeInsets.only(left: 4),
                                  decoration: BoxDecoration(
                                    color: Colors.white,
                                    borderRadius: BorderRadius.circular(10),
                                    boxShadow: [
                                      BoxShadow(
                                        color: Colors.black.withOpacity(0.05),
                                        blurRadius: 3,
                                        offset: const Offset(0, 1),
                                      ),
                                    ],
                                  ),
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    mainAxisSize: MainAxisSize.min,
                                    children: [
                                      // const Text(
                                      //   'Pagamento',
                                      //   style: TextStyle(
                                      //     fontSize: 13,
                                      //     fontWeight: FontWeight.bold,
                                      //   ),
                                      // ),
                                      // const SizedBox(height: 2),
                                      // _buildDetailRow(
                                      //   context,
                                      //   Icons.payment,
                                      //   'Forma',
                                      //   venda['Forma de pagamento'],
                                      //   Theme.of(context).colorScheme.primary,
                                      // ),
                                      if (venda['parcela'] != null)
                                        FutureBuilder<List<Map<String, dynamic>>>(
                                          future: _getFormasPagamento(venda['NUMVENDA']),
                                          builder: (context, snapshot) {
                                            if (snapshot.connectionState == ConnectionState.waiting) {
                                              return const SizedBox(
                                                height: 20,
                                                child: Center(
                                                  child: SizedBox(
                                                    width: 12,
                                                    height: 12,
                                                    child: CircularProgressIndicator(strokeWidth: 2),
                                                  ),
                                                ),
                                              );
                                            }
                                            
                                            if (!snapshot.hasData || snapshot.data!.isEmpty) {
                                              return _buildDetailRow(
                                                context,
                                                Icons.payment_outlined,
                                                'Pagamento',
                                                '${venda['Forma de pagamento']} - R\$ ${double.parse(venda['Valor pago'].toString()).toStringAsFixed(2)}',
                                                Theme.of(context).colorScheme.primary,
                                              );
                                            }
                                            
                                            double totalPago = 0;
                                            for (var pagamento in snapshot.data!) {
                                              if (pagamento['Valor pago'] != null) {
                                                totalPago += double.parse(pagamento['Valor pago'].toString());
                                              }
                                            }

                                            return Column(
                                              crossAxisAlignment: CrossAxisAlignment.start,
                                              children: [
                                                const Text(
                                                  'Formas de Pagamento',
                                                  style: TextStyle(
                                                    fontSize: 11,
                                                    fontWeight: FontWeight.w500,
                                                  ),
                                                ),
                                                const SizedBox(height: 4),
                                                ...snapshot.data!.map((pagamento) {
                                                  if (pagamento['Valor pago'] == null || 
                                                      pagamento['Forma de pagamento'] == null) {
                                                    return const SizedBox.shrink();
                                                  }
                                                  
                                                  return _buildDetailRow(
                                                    context,
                                                    Icons.payment_outlined,
                                                    '',  // Label vazio pois já temos o título acima
                                                    '${pagamento['Forma de pagamento']} - R\$ ${double.parse(pagamento['Valor pago'].toString()).toStringAsFixed(2)}',
                                                    Theme.of(context).colorScheme.primary,
                                                  );
                                                }).toList(),
                                                if (snapshot.data!.length > 1) ...[
                                                  const Divider(height: 8),
                                                  _buildDetailRow(
                                                    context,
                                                    Icons.summarize_outlined,
                                                    'Total',
                                                    'R\$ ${totalPago.toStringAsFixed(2)}',
                                                    Theme.of(context).colorScheme.secondary,
                                                  ),
                                                ],
                                              ],
                                            );
                                          },
                                        ),
                                    ],
                                  ),
                                ),
                              ),
                          ],
                        ),
                      ],
                    ),
                    
                    // Botão de fechar
                    TextButton.icon(
                      onPressed: () {
                        Navigator.pop(context);
                        onClose();
                      },
                      icon: const Icon(Icons.close, size: 16),
                      label: const Text('Fechar'),
                      style: TextButton.styleFrom(
                        foregroundColor: Theme.of(context).colorScheme.primary,
                        padding: const EdgeInsets.symmetric(vertical: 8, horizontal: 16),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(8),
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildDetailRow(
    BuildContext context,
    IconData icon,
    String label,
    String value,
    Color color,
  ) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 2),
      child: Row(
        children: [
          Icon(
            icon,
            color: color,
            size: 12,
          ),
          const SizedBox(width: 4),
          Expanded(
            flex: 1,
            child: Text(
              label,
              style: TextStyle(
                fontSize: 11,
                color: Theme.of(context).colorScheme.onSurface.withOpacity(0.7),
              ),
            ),
          ),
          Expanded(
            flex: 2,
            child: Text(
              value,
              style: TextStyle(
                fontSize: 11,
                fontWeight: FontWeight.w600,
                color: color,
              ),
              overflow: TextOverflow.ellipsis,
              textAlign: TextAlign.right,
            ),
          ),
        ],
      ),
    );
  }

  Future<List<Map<String, dynamic>>> _getFormasPagamento(dynamic numVenda) async {
    try {
      final response = await http.get(
        Uri.parse('${ApiConfig.fullUrl}/formaspagamento?numvenda=$numVenda&codLoja=${ApiConfig.codLoja}'),
        headers: {
          'Accept': 'application/json',
        },
      ).timeout(
        const Duration(seconds: 5),
      );

      if (response.statusCode == 200) {
        final List<dynamic> data = json.decode(response.body);
        return List<Map<String, dynamic>>.from(data);
      } else {
        return [];
      }
    } catch (e) {
      print('Erro ao buscar formas de pagamento: $e');
      return [];
    }
  }
}
