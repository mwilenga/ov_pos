import 'package:flutter/material.dart';
import '../services/printer_service_factory.dart';
import '../services/printer_service.dart';

/// Z92 Printer Test Screen - Shows detailed error messages as toast notifications
class Z92PrinterTestScreen extends StatefulWidget {
  const Z92PrinterTestScreen({Key? key}) : super(key: key);

  @override
  State<Z92PrinterTestScreen> createState() => _Z92PrinterTestScreenState();
}

class _Z92PrinterTestScreenState extends State<Z92PrinterTestScreen> {
  bool _isTesting = false;
  String _testResult = '';

  Future<void> _testZ92Printer() async {
    setState(() {
      _isTesting = true;
      _testResult = 'Testing Z92 printer connection...';
    });

    try {
      // Create Z92 printer device
      final z92Device = PrinterDevice(
        id: 'z92_builtin',
        name: 'Z92 Built-in Printer',
        type: PrinterDeviceType.z92,
        config: {'connection': 'builtin'},
      );

      // Create printer service
      final printerService = PrinterServiceFactory.create(z92Device);

      // Test initialization - this will show toast messages with detailed errors
      final bool initialized = await printerService.initialize();

      setState(() {
        _testResult = initialized 
          ? '✅ Z92 Printer initialized successfully!' 
          : '❌ Z92 Printer initialization failed - check toast messages for details';
      });

      // Get status
      final status = await printerService.getStatus();
      print('Printer status: $status');

    } catch (e) {
      setState(() {
        _testResult = '❌ Exception: $e';
      });
    } finally {
      setState(() {
        _isTesting = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Z92 Printer Test'),
        backgroundColor: Colors.blue.shade800,
      ),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Z92 Printer Connection Test',
                      style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 8),
                    const Text(
                      'This test will attempt to initialize the Z92 built-in printer and show detailed error messages as toast notifications.',
                      style: TextStyle(color: Colors.grey),
                    ),
                    const SizedBox(height: 16),
                    ElevatedButton(
                      onPressed: _isTesting ? null : _testZ92Printer,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.blue.shade800,
                        foregroundColor: Colors.white,
                        padding: const EdgeInsets.symmetric(vertical: 12),
                      ),
                      child: _isTesting
                        ? const Row(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              SizedBox(
                                width: 20,
                                height: 20,
                                child: CircularProgressIndicator(
                                  strokeWidth: 2,
                                  valueColor: AlwaysStoppedAnimation<Color>(Colors.white),
                                ),
                              ),
                              SizedBox(width: 8),
                              Text('Testing...'),
                            ],
                          )
                        : const Text('Test Z92 Printer Connection'),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),
            if (_testResult.isNotEmpty)
              Card(
                color: _testResult.contains('✅') ? Colors.green.shade50 : Colors.red.shade50,
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Text(
                    _testResult,
                    style: TextStyle(
                      fontSize: 16,
                      color: _testResult.contains('✅') ? Colors.green.shade800 : Colors.red.shade800,
                      fontWeight: FontWeight.w500,
                    ),
                  ),
                ),
              ),
            const SizedBox(height: 16),
            const Card(
              child: Padding(
                padding: EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'What to look for:',
                      style: TextStyle(fontWeight: FontWeight.bold),
                    ),
                    SizedBox(height: 8),
                    Text('• Toast messages will appear at the bottom of the screen'),
                    Text('• Look for messages like "Flutter: Starting Z92 initialization..."'),
                    Text('• Check for error messages like "Z92 SDK NOT FOUND"'),
                    Text('• All errors will be displayed as toast notifications'),
                    SizedBox(height: 8),
                    Text(
                      'Expected results:',
                      style: TextStyle(fontWeight: FontWeight.bold),
                    ),
                    SizedBox(height: 4),
                    Text('• Method channel communication should work'),
                    Text('• SDK classes should NOT be found (expected)'),
                    Text('• You should see specific error messages'),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
