// Basic smoke test that the app boots without throwing.

import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:vendbox/main.dart';

void main() {
  testWidgets('App boots and renders a MaterialApp', (WidgetTester tester) async {
    await tester.pumpWidget(
      const ProviderScope(
        child: MyApp(),
      ),
    );

    // Allow initial async config load / first frames to settle.
    await tester.pump();

    expect(find.byType(MaterialApp), findsOneWidget);
  });
}
