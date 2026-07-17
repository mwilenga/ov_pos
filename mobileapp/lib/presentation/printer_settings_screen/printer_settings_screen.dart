import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../services/printer_service.dart';
import '../../services/printer_service_factory.dart';
import '../../services/printer_integration_service.dart';

class PrinterSettingsScreen extends ConsumerStatefulWidget {
  const PrinterSettingsScreen({super.key});

  @override
  ConsumerState<PrinterSettingsScreen> createState() => _PrinterSettingsScreenState();
}

class _PrinterSettingsScreenState extends ConsumerState<PrinterSettingsScreen> {
  PrinterDevice? _selectedDevice;
  List<PrinterDevice> _availableDevices = [];
  bool _isLoading = false;
  bool _isTestPrinting = false;
  PrinterStatus _currentStatus = PrinterStatus.unknown;

  @override
  void initState() {
    super.initState();
    _loadAvailableDevices();
    _loadSelectedDevice();
  }

  Future<void> _loadAvailableDevices() async {
    setState(() => _isLoading = true);
    
    try {
      // Simulate loading available devices
      // In a real implementation, this would scan for available printers
      final devices = [
        PrinterDevice(
          id: 'z92_builtin',
          name: 'Z92 Built-in Printer',
          type: PrinterDeviceType.z92,
          config: {'connection': 'builtin'},
        ),
        PrinterDevice(
          id: 'z91_builtin',
          name: 'Z91 Built-in Printer',
          type: PrinterDeviceType.z91,
          config: {'connection': 'builtin'},
        ),
        PrinterDevice(
          id: 'bt_epson',
          name: 'Epson Bluetooth Printer',
          type: PrinterDeviceType.bluetooth,
          config: {'address': '00:11:22:33:44:55'},
        ),
        PrinterDevice(
          id: 'net_hp',
          name: 'HP Network Printer',
          type: PrinterDeviceType.network,
          config: {'ip': '192.168.1.100', 'port': 9100},
        ),
      ];
      
      setState(() {
        _availableDevices = devices;
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error loading devices: $e')),
        );
      }
    }
  }

  Future<void> _loadSelectedDevice() async {
    // Load saved printer device from preferences
    // In a real implementation, this would use SharedPreferences
    setState(() {
      _selectedDevice = _availableDevices.isNotEmpty ? _availableDevices.first : null;
    });
  }

  Future<void> _selectDevice(PrinterDevice device) async {
    setState(() => _selectedDevice = device);
    
    // Save selected device to preferences
    // In a real implementation, this would use SharedPreferences
    await _saveSelectedDevice(device);
    
    // Test printer connection
    await _testPrinterConnection();
  }

  Future<void> _saveSelectedDevice(PrinterDevice device) async {
    // Save to SharedPreferences
    // In a real implementation:
    // final prefs = await SharedPreferences.getInstance();
    // await prefs.setString('selected_printer', jsonEncode(device.toJson()));
  }

  Future<void> _testPrinterConnection() async {
    if (_selectedDevice == null) return;
    
    setState(() => _currentStatus = PrinterStatus.unknown);
    
    try {
      final printerService = PrinterServiceFactory.create(_selectedDevice!);
      final success = await printerService.initialize();
      
      if (success) {
        final status = await printerService.getStatus();
        setState(() => _currentStatus = status);
        
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('${_selectedDevice!.name} connection successful!'),
              backgroundColor: Colors.green,
            ),
          );
        }
      } else {
        setState(() => _currentStatus = PrinterStatus.error);
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('${_selectedDevice!.name} connection failed'),
              backgroundColor: Colors.red,
            ),
          );
        }
      }
      
      await printerService.dispose();
    } catch (e) {
      setState(() => _currentStatus = PrinterStatus.error);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Connection test failed: $e'),
            backgroundColor: Colors.red,
          ),
        );
      }
    }
  }

  Future<void> _testPrint() async {
    if (_selectedDevice == null) return;
    
    setState(() => _isTestPrinting = true);
    
    try {
      // Initialize printer with integration service
      final success = await PrinterIntegrationService.initializePrinter(_selectedDevice!);
      
      if (success) {
        // Print test receipt using integration service
        final printSuccess = await PrinterIntegrationService.printTestReceipt();
        
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(printSuccess ? 'Test print successful!' : 'Test print failed'),
              backgroundColor: printSuccess ? Colors.green : Colors.red,
            ),
          );
        }
      } else {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Failed to initialize printer'),
              backgroundColor: Colors.red,
            ),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Test print failed: $e'),
            backgroundColor: Colors.red,
          ),
        );
      }
    } finally {
      setState(() => _isTestPrinting = false);
    }
  }

  String _getStatusText(PrinterStatus status) {
    switch (status) {
      case PrinterStatus.ready:
        return 'Ready';
      case PrinterStatus.printing:
        return 'Printing';
      case PrinterStatus.paperOut:
        return 'Out of Paper';
      case PrinterStatus.error:
        return 'Error';
      case PrinterStatus.offline:
        return 'Offline';
      case PrinterStatus.unknown:
        return 'Unknown';
    }
  }

  Color _getStatusColor(PrinterStatus status) {
    switch (status) {
      case PrinterStatus.ready:
        return Colors.green;
      case PrinterStatus.printing:
        return Colors.blue;
      case PrinterStatus.paperOut:
        return Colors.orange;
      case PrinterStatus.error:
        return Colors.red;
      case PrinterStatus.offline:
        return Colors.grey;
      case PrinterStatus.unknown:
        return Colors.grey;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Printer Settings'),
        backgroundColor: Theme.of(context).colorScheme.inversePrimary,
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Device Selection Section
                  _buildSectionCard(
                    title: 'Device Selection',
                    child: _buildDeviceSelection(),
                  ),
                  
                  const SizedBox(height: 16),
                  
                  // Device Status Section
                  if (_selectedDevice != null)
                    _buildSectionCard(
                      title: 'Device Status',
                      child: _buildDeviceStatus(),
                    ),
                  
                  const SizedBox(height: 16),
                  
                  // Test Functions Section
                  if (_selectedDevice != null)
                    _buildSectionCard(
                      title: 'Test Functions',
                      child: _buildTestFunctions(),
                    ),
                  
                  const SizedBox(height: 16),
                  
                  // Device Configuration Section
                  if (_selectedDevice != null)
                    _buildSectionCard(
                      title: 'Device Configuration',
                      child: _buildDeviceConfiguration(),
                    ),
                ],
              ),
            ),
    );
  }

  Widget _buildSectionCard({required String title, required Widget child}) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              title,
              style: Theme.of(context).textTheme.titleMedium?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 12),
            child,
          ],
        ),
      ),
    );
  }

  Widget _buildDeviceSelection() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        DropdownButtonFormField<PrinterDevice>(
          initialValue: _selectedDevice,
          decoration: const InputDecoration(
            labelText: 'Select Printer',
            border: OutlineInputBorder(),
            contentPadding: EdgeInsets.symmetric(horizontal: 12, vertical: 8),
          ),
          isDense: true,
          items: _availableDevices.map((device) {
            return DropdownMenuItem(
              value: device,
              child: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Icon(
                    _getDeviceIcon(device.type),
                    size: 18,
                  ),
                  const SizedBox(width: 8),
                  Flexible(
                    fit: FlexFit.loose,
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Text(
                          device.name,
                          style: Theme.of(context).textTheme.bodyMedium?.copyWith(
                            fontSize: 13,
                            height: 1.0,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                        Text(
                          _getDeviceTypeText(device.type),
                          style: Theme.of(context).textTheme.bodySmall?.copyWith(
                            fontSize: 10,
                            height: 1.0,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            );
          }).toList(),
          onChanged: (device) {
            if (device != null) {
              _selectDevice(device);
            }
          },
        ),
        
        if (_selectedDevice != null) ...[
          const SizedBox(height: 12),
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: Colors.blue.shade50,
              borderRadius: BorderRadius.circular(8),
              border: Border.all(color: Colors.blue.shade200),
            ),
            child: Row(
              children: [
                Icon(Icons.info_outline, color: Colors.blue.shade700),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    'Selected: ${_selectedDevice!.name}',
                    style: TextStyle(color: Colors.blue.shade700),
                  ),
                ),
              ],
            ),
          ),
        ],
      ],
    );
  }

  Widget _buildDeviceStatus() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          children: [
            Icon(
              Icons.circle,
              color: _getStatusColor(_currentStatus),
              size: 16,
            ),
            const SizedBox(width: 8),
            Text(
              'Status: ${_getStatusText(_currentStatus)}',
              style: TextStyle(
                fontWeight: FontWeight.bold,
                color: _getStatusColor(_currentStatus),
              ),
            ),
          ],
        ),
        
        const SizedBox(height: 12),
        
        ElevatedButton.icon(
          onPressed: _testPrinterConnection,
          icon: const Icon(Icons.refresh),
          label: const Text('Test Connection'),
        ),
      ],
    );
  }

  Widget _buildTestFunctions() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        ElevatedButton.icon(
          onPressed: _isTestPrinting ? null : _testPrint,
          icon: _isTestPrinting
              ? const SizedBox(
                  width: 16,
                  height: 16,
                  child: CircularProgressIndicator(strokeWidth: 2),
                )
              : const Icon(Icons.print),
          label: Text(_isTestPrinting ? 'Printing...' : 'Test Receipt Print'),
          style: ElevatedButton.styleFrom(
            minimumSize: const Size(double.infinity, 48),
          ),
        ),
        
        const SizedBox(height: 8),
        
        Row(
          children: [
            Expanded(
              child: OutlinedButton.icon(
                onPressed: () => _testPrintFunction('text'),
                icon: const Icon(Icons.text_fields),
                label: const Text('Test Text'),
              ),
            ),
            const SizedBox(width: 8),
            Expanded(
              child: OutlinedButton.icon(
                onPressed: () => _testPrintFunction('barcode'),
                icon: const Icon(Icons.barcode_reader),
                label: const Text('Test Barcode'),
              ),
            ),
          ],
        ),
      ],
    );
  }

  Widget _buildDeviceConfiguration() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          'Device Type: ${_getDeviceTypeText(_selectedDevice!.type)}',
          style: Theme.of(context).textTheme.bodyMedium,
        ),
        const SizedBox(height: 8),
        Text(
          'Device ID: ${_selectedDevice!.id}',
          style: Theme.of(context).textTheme.bodyMedium,
        ),
        const SizedBox(height: 8),
        if (_selectedDevice!.config.isNotEmpty) ...[
          Text(
            'Configuration:',
            style: Theme.of(context).textTheme.bodyMedium?.copyWith(
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 4),
          ..._selectedDevice!.config.entries.map(
            (entry) => Padding(
              padding: const EdgeInsets.only(left: 16, top: 2),
              child: Text(
                '${entry.key}: ${entry.value}',
                style: Theme.of(context).textTheme.bodySmall,
              ),
            ),
          ),
        ],
      ],
    );
  }

  IconData _getDeviceIcon(PrinterDeviceType type) {
    switch (type) {
      case PrinterDeviceType.z92:
      case PrinterDeviceType.z91:
        return Icons.print;
      case PrinterDeviceType.bluetooth:
        return Icons.bluetooth;
      case PrinterDeviceType.network:
        return Icons.wifi;
      case PrinterDeviceType.usb:
        return Icons.usb;
    }
  }

  String _getDeviceTypeText(PrinterDeviceType type) {
    switch (type) {
      case PrinterDeviceType.z92:
        return 'Z92 POS Printer';
      case PrinterDeviceType.z91:
        return 'Z91 POS Printer';
      case PrinterDeviceType.bluetooth:
        return 'Bluetooth Printer';
      case PrinterDeviceType.network:
        return 'Network Printer';
      case PrinterDeviceType.usb:
        return 'USB Printer';
    }
  }

  Future<void> _testPrintFunction(String type) async {
    if (_selectedDevice == null) return;
    
    try {
      // Initialize printer with integration service
      final success = await PrinterIntegrationService.initializePrinter(_selectedDevice!);
      
      if (success) {
        bool printSuccess = false;
        
        switch (type) {
          case 'text':
            printSuccess = await PrinterIntegrationService.printText('Test Text Print\n${DateTime.now()}');
            break;
          case 'barcode':
            printSuccess = await PrinterIntegrationService.printBarcode('123456789');
            break;
        }
        
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(printSuccess ? 'Test print successful!' : 'Test print failed'),
              backgroundColor: printSuccess ? Colors.green : Colors.red,
            ),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Test print failed: $e'),
            backgroundColor: Colors.red,
          ),
        );
      }
    }
  }
}
