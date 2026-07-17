import 'package:flutter/material.dart';
import '../../services/printer_service.dart';

class TestDropdownScreen extends StatelessWidget {
  const TestDropdownScreen({super.key});

  @override
  Widget build(BuildContext context) {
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
    ];

    return Scaffold(
      appBar: AppBar(title: const Text('Dropdown Test')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: DropdownButtonFormField<PrinterDevice>(
          initialValue: devices.first,
          decoration: const InputDecoration(
            labelText: 'Select Printer',
            border: OutlineInputBorder(),
            contentPadding: EdgeInsets.symmetric(horizontal: 12, vertical: 8),
          ),
          isDense: true,
          items: devices.map((device) {
            return DropdownMenuItem(
              value: device,
              child: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Icon(Icons.print, size: 18),
                  const SizedBox(width: 8),
                  Flexible(
                    fit: FlexFit.loose,
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Text(
                          device.name,
                          style: const TextStyle(fontSize: 13, height: 1.0),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                        Text(
                          'Test Device',
                          style: const TextStyle(fontSize: 10, height: 1.0),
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
            print('Selected: ${device?.name}');
          },
        ),
      ),
    );
  }
}
