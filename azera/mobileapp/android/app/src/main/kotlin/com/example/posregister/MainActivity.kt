package com.example.posregister

import android.app.Activity
import android.util.Log
import android.widget.Toast
import androidx.annotation.NonNull
import io.flutter.embedding.android.FlutterActivity
import io.flutter.embedding.engine.FlutterEngine
import io.flutter.plugin.common.MethodChannel
import com.zcs.sdk.DriverManager
import com.zcs.sdk.Printer
import com.zcs.sdk.SdkResult
import com.google.zxing.BarcodeFormat

class MainActivity : FlutterActivity() {
    private val CHANNEL = "z92_printer"
    private val TAG = "Z92Printer"

    override fun configureFlutterEngine(@NonNull flutterEngine: FlutterEngine) {
        super.configureFlutterEngine(flutterEngine)
        MethodChannel(flutterEngine.dartExecutor.binaryMessenger, CHANNEL).setMethodCallHandler { call, result ->
            when (call.method) {
                "initializePrinter" -> {
                    try {
                        Log.d("=== Z92 NATIVE INIT START ===", "Starting Z92 printer initialization")
                        Log.d(TAG, "Z92 SDK initialization attempt")
                        Log.d(TAG, "Checking Z92 SDK availability...")
                        
                        // Show toast that initialization started
                        Toast.makeText(this@MainActivity, "Z92: Starting initialization...", Toast.LENGTH_SHORT).show()
                        
                        // Check if Z92 SDK classes are available
                        try {
                            val driverManagerClass = Class.forName("com.zcs.sdk.DriverManager")
                            Log.d(TAG, "✅ DriverManager class found: ${driverManagerClass.name}")
                            Toast.makeText(this@MainActivity, "Z92: SDK classes found", Toast.LENGTH_SHORT).show()
                            
                            val printerClass = Class.forName("com.zcs.sdk.Printer")
                            Log.d(TAG, "✅ Printer class found: ${printerClass.name}")
                            
                            val sdkResultClass = Class.forName("com.zcs.sdk.SdkResult")
                            Log.d(TAG, "✅ SdkResult class found: ${sdkResultClass.name}")
                            
                        } catch (e: ClassNotFoundException) {
                            Log.e(TAG, "❌ Z92 SDK classes not found")
                            Log.e(TAG, "Missing DriverManager: ${e.message}")
                            val errorMsg = "Z92 SDK NOT FOUND: ${e.message}"
                            Toast.makeText(this@MainActivity, errorMsg, Toast.LENGTH_LONG).show()
                            result.error("SDK_NOT_FOUND", "Z92 SDK classes not available", mapOf("error" to e.message))
                            return@setMethodCallHandler
                        }
                        
                        // Try to initialize the actual SDK
                        try {
                            Log.d(TAG, "Attempting to get DriverManager instance...")
                            
                            // Initialize Z92 SDK
                            val driverManager = DriverManager.getInstance()
                            val printer = driverManager.printer
                            
                            Log.d(TAG, "✅ DriverManager instance obtained")
                            Log.d(TAG, "✅ Printer instance obtained")
                            
                            // Test printer status
                            val status = printer.printerStatus
                            Log.d(TAG, "Printer status: $status")
                            
                            Toast.makeText(this@MainActivity, "Z92: SDK initialized successfully! Status: $status", Toast.LENGTH_SHORT).show()
                            result.success(true)
                        } catch (e: Exception) {
                            Log.e(TAG, "❌ SDK initialization failed")
                            Log.e(TAG, "Error type: ${e::class.java.simpleName}")
                            Log.e(TAG, "Error message: ${e.message}")
                            Log.e(TAG, "Stack trace: ${e.stackTraceToString()}")
                            val errorMsg = "Z92 SDK Error: ${e.message}"
                            Toast.makeText(this@MainActivity, errorMsg, Toast.LENGTH_LONG).show()
                            result.error("SDK_INIT_ERROR", e.message, mapOf(
                                "type" to e::class.java.simpleName,
                                "stackTrace" to e.stackTraceToString()
                            ))
                        }
                        
                        Log.d("=== Z92 NATIVE INIT END ===", "Z92 initialization completed")
                        
                    } catch (e: Exception) {
                        Log.e(TAG, "❌ Critical error in initializePrinter")
                        Log.e(TAG, "Exception: ${e::class.java.simpleName}")
                        Log.e(TAG, "Message: ${e.message}")
                        Log.e(TAG, "Stack: ${e.stackTraceToString()}")
                        val errorMsg = "Z92 Critical Error: ${e.message}"
                        Toast.makeText(this@MainActivity, errorMsg, Toast.LENGTH_LONG).show()
                        result.error("CRITICAL_ERROR", e.message, mapOf(
                            "type" to e::class.java.simpleName,
                            "stackTrace" to e.stackTraceToString()
                        ))
                    }
                }
                "printReceipt" -> {
                    try {
                        Log.d("=== Z92 NATIVE RECEIPT PRINT START ===", "Starting Z92 receipt printing")
                        Log.d(TAG, "Z92 SDK printing receipt...")
                        
                        val receiptData = call.argument<Map<String, Any>>("receipt")
                        if (receiptData == null) {
                            Log.e(TAG, "❌ Receipt data is null")
                            Toast.makeText(this@MainActivity, "Z92: Receipt data is null", Toast.LENGTH_LONG).show()
                            result.error("INVALID_ARGUMENT", "Receipt data is required", null)
                            return@setMethodCallHandler
                        }
                        
                        Log.d(TAG, "✅ Receipt data received with ${receiptData.keys.size} fields")
                        Log.d(TAG, "Store name: ${receiptData["storeName"]}")
                        Log.d(TAG, "Transaction ID: ${receiptData["transactionId"]}")
                        Log.d(TAG, "Items count: ${(receiptData["items"] as List<*>).size}")
                        Log.d(TAG, "Total: ${receiptData["total"]}")
                        
                        Toast.makeText(this@MainActivity, "Z92: Processing receipt data...", Toast.LENGTH_SHORT).show()
                        
                        val driverManager = DriverManager.getInstance()
                        val printer = driverManager.printer
                        
                        // Create header format
                        val headerFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 30
                            setAli(android.text.Layout.Alignment.ALIGN_CENTER)
                            style = com.zcs.sdk.print.PrnTextStyle.BOLD
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        
                        // Create normal format
                        val normalFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 25
                            setAli(android.text.Layout.Alignment.ALIGN_NORMAL)
                            style = com.zcs.sdk.print.PrnTextStyle.NORMAL
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }

                        // Create normal format centered
                        val normalCenteredFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 25
                            setAli(android.text.Layout.Alignment.ALIGN_CENTER)
                            style = com.zcs.sdk.print.PrnTextStyle.NORMAL
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        
                        
                        // Print store header (name bold, others regular)
                        printer.setPrintAppendString(receiptData["storeName"] as String, headerFormat)
                        printer.setPrintAppendString(receiptData["storeAddress"] as String, normalCenteredFormat)
                        printer.setPrintAppendString("Tel: ${receiptData["storePhone"]}", normalCenteredFormat)
                        
                        // Add email and website if available
                        val storeEmail = receiptData["storeEmail"] as String? ?: ""
                        val storeWebsite = receiptData["storeWebsite"] as String? ?: ""
                        
                        if (storeEmail.isNotEmpty()) {
                            printer.setPrintAppendString("Email: $storeEmail", normalCenteredFormat)
                        }
                        if (storeWebsite.isNotEmpty()) {
                            printer.setPrintAppendString("Web: $storeWebsite", normalCenteredFormat)
                        }
                        
                        printer.setPrintAppendString("", headerFormat)
                        
                        // Add Receipt/Bill title
                        val titleFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 32
                            setAli(android.text.Layout.Alignment.ALIGN_CENTER)
                            style = com.zcs.sdk.print.PrnTextStyle.BOLD
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        val receiptTitle = receiptData["receiptTitle"] as? String ?: "SALES RECEIPT"
                        printer.setPrintAppendString(receiptTitle, titleFormat)
                        printer.setPrintAppendString("", normalFormat)
                        
                        // Create separate formats for left and right alignment
                        val leftAlignFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 24
                            setAli(android.text.Layout.Alignment.ALIGN_NORMAL)
                            style = com.zcs.sdk.print.PrnTextStyle.NORMAL
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        
                        val rightAlignFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 24
                            setAli(android.text.Layout.Alignment.ALIGN_OPPOSITE)
                            style = com.zcs.sdk.print.PrnTextStyle.NORMAL
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        
                        // Print transaction details with left-aligned labels and right-aligned values on same line
                        val dateFormat = java.text.SimpleDateFormat("dd/MM/yyyy HH:mm", java.util.Locale.getDefault())
                        val isoFormat = java.text.SimpleDateFormat("yyyy-MM-dd'T'HH:mm:ss.SSS", java.util.Locale.getDefault())
                        
                        val transactionDateString = receiptData["transactionDate"] as String
                        val transactionDate = try {
                            // Try parsing ISO format first
                            isoFormat.parse(transactionDateString)
                        } catch (e: Exception) {
                            // Fallback to current time if parsing fails
                            java.util.Date()
                        }
                        
                        val formattedDate = dateFormat.format(transactionDate)
                        val dateOnly = formattedDate.split(" ")[0]
                        val timeOnly = formattedDate.split(" ")[1]
                        
                        // Print each line with left-aligned label and right-aligned value on same line
                        val transactionId = receiptData["transactionId"] as String
                        val cashierName = receiptData["cashierName"] as String
                        
                        // Helper function to create aligned line with padding for better alignment
                        val maxLabelLength = listOf("Sales ID:", "Date:", "Time:", "Cashier:", "Register:")
                            .maxOf { it.length }
                        
                        fun createAlignedLine(label: String, value: String): String {
                            val paddedLabel = label.padEnd(maxLabelLength + 2) // +2 for extra spacing
                            return paddedLabel + value
                        }
                        
                        printer.setPrintAppendString(createAlignedLine("Sales ID:", transactionId), normalFormat)
                        printer.setPrintAppendString(createAlignedLine("Date:", dateOnly), normalFormat)
                        printer.setPrintAppendString(createAlignedLine("Time:", timeOnly), normalFormat)
                        printer.setPrintAppendString(createAlignedLine("Cashier:", cashierName), normalFormat)
                        printer.setPrintAppendString(createAlignedLine("Register:", "Mobile Terminal"), normalFormat)
                        printer.setPrintAppendString("------------------------------------------------------------------", normalFormat)  // Full width for 58mm
                        printer.setPrintAppendString("ITEM          QTY   PRICE   TOTAL", normalFormat)  // Match preview exactly
                        printer.setPrintAppendString("------------------------------------------------------------------", normalFormat)
                        
                        // Print items (optimized for 58mm paper)
                        val items = receiptData["items"] as List<Map<String, Any>>
                        for (item in items) {
                            val name = item["name"] as String
                            val quantity = (item["quantity"] as Number).toInt()
                            val unitPrice = (item["unitPrice"] as Number).toDouble()
                            val totalPrice = (item["totalPrice"] as Number).toDouble()
                            
                            // Truncate long item names for 58mm paper
                            val truncatedName = if (name.length > 12) name.substring(0, 12) else name
                            val formattedName = truncatedName.padEnd(12)
                            val formattedQty = quantity.toString().padStart(3)
                            val formattedPrice = formatCurrency(unitPrice).padStart(7)
                            val formattedTotal = formatCurrency(totalPrice).padStart(8)
                            
                            printer.setPrintAppendString("$formattedName $formattedQty $formattedPrice $formattedTotal", normalFormat)
                        }
                        
                        // Print totals (right-aligned)
                        printer.setPrintAppendString("------------------------------------------------------------------", normalFormat)  // Full width for 58mm
                        
                        // Create right-aligned format for amounts
                        val amountAlignFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 25
                            setAli(android.text.Layout.Alignment.ALIGN_NORMAL)
                            style = com.zcs.sdk.print.PrnTextStyle.NORMAL
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        
                        val subtotalAmount = formatCurrency((receiptData["subtotal"] as Number).toDouble())
                        val taxAmount = formatCurrency((receiptData["tax"] as Number).toDouble())
                        
                        // Apply fixed positioning for consistent vertical alignment
                        printer.setPrintAppendString(createAlignedLine("Subtotal:", subtotalAmount), amountAlignFormat)
                        printer.setPrintAppendString(createAlignedLine("Tax:", taxAmount), amountAlignFormat)

                         printer.setPrintAppendString("------------------------------------------------------------------", normalFormat) 
                        // Bold format for total (right-aligned)
                        val boldRightAlignFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 25
                            setAli(android.text.Layout.Alignment.ALIGN_NORMAL)
                            style = com.zcs.sdk.print.PrnTextStyle.BOLD
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        
                        val totalAmount = formatCurrency((receiptData["total"] as Number).toDouble())
                        printer.setPrintAppendString(createAlignedLine("Total:", totalAmount), boldRightAlignFormat)
                        printer.setPrintAppendString("", normalFormat)
                        
                        // Add payment section header
                        printer.setPrintAppendString("------------------------------------------------------------------", normalFormat)
                        printer.setPrintAppendString("PAYMENTS", normalFormat)
                        
                        
                        // Print payments with fixed positioning for consistent vertical alignment
                        val payments = receiptData["payments"] as List<Map<String, Any>>
                        for (payment in payments) {
                            val paymentMethod = payment["method"] as String
                            val paymentAmount = formatCurrency((payment["amount"] as Number).toDouble())
                            printer.setPrintAppendString(createAlignedLine("$paymentMethod:", paymentAmount), normalFormat)
                        }
                        
                        // Print change with fixed positioning
                        val change = (receiptData["change"] as Number).toDouble()
                        if (change > 0) {
                            printer.setPrintAppendString(createAlignedLine("Change:", formatCurrency(change)), normalFormat)
                        }
                        
                        // Print footer with barcode and return policy
                        printer.setPrintAppendString("", normalFormat)
                        
                        // Add actual barcode using Z92 SDK
                        val barcodeFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 20
                            setAli(android.text.Layout.Alignment.ALIGN_CENTER)
                            style = com.zcs.sdk.print.PrnTextStyle.NORMAL
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        
                        printer.setPrintAppendString("Barcode:", barcodeFormat)
                        
                        // Create proper Z92 SDK barcode
                        val barcodeTransactionId = receiptData["transactionId"] as String
                        Log.d(TAG, "Creating Z92 SDK barcode for: $barcodeTransactionId")
                        
                        try {
                            // Use Z92 SDK's built-in barcode printing method
                            // setPrintAppendBarCode(context, data, width, height, showText, alignment, format)
                            val activity = this as? Activity
                            if (activity != null) {
                                printer.setPrintAppendBarCode(
                                    activity, 
                                    barcodeTransactionId, 
                                    360,  // width in dots
                                    120,  // height in dots (increased for better visibility)
                                    true, // show text below barcode
                                    android.text.Layout.Alignment.ALIGN_CENTER,
                                    com.google.zxing.BarcodeFormat.CODE_128
                                )
                                Log.d(TAG, "Z92 SDK barcode printed successfully")
                            } else {
                                Log.e(TAG, "Activity context is null for barcode printing")
                                throw Exception("Activity context is null")
                            }
                            
                        } catch (e: Exception) {
                            Log.e(TAG, "Error creating Z92 SDK barcode: $e")
                            // Fallback to text if barcode generation fails
                            val fallbackFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                                textSize = 24
                                setAli(android.text.Layout.Alignment.ALIGN_CENTER)
                                style = com.zcs.sdk.print.PrnTextStyle.BOLD
                                font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                            }
                            printer.setPrintAppendString("Barcode:", barcodeFormat)
                            printer.setPrintAppendString(transactionId, fallbackFormat)
                        }
                        
                        printer.setPrintAppendString("", barcodeFormat)
                        
                        // Add return policy (formatted for 58mm paper)
                        val returnPolicyFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 18
                            setAli(android.text.Layout.Alignment.ALIGN_CENTER)
                            style = com.zcs.sdk.print.PrnTextStyle.NORMAL
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        
                        printer.setPrintAppendString("RETURN POLICY:", returnPolicyFormat)
                        printer.setPrintAppendString("Items can be returned within", returnPolicyFormat)
                        printer.setPrintAppendString("7 days with original receipt", returnPolicyFormat)
                        printer.setPrintAppendString("", returnPolicyFormat)
                        
                        val footerFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 22
                            setAli(android.text.Layout.Alignment.ALIGN_CENTER)
                            style = com.zcs.sdk.print.PrnTextStyle.NORMAL
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        printer.setPrintAppendString("Thank you for your purchase!", footerFormat)
                        
                        // Add Vendbox branding to match preview
                        val brandingFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 20
                            setAli(android.text.Layout.Alignment.ALIGN_CENTER)
                            style = com.zcs.sdk.print.PrnTextStyle.NORMAL
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        printer.setPrintAppendString("Vendbox - Powered by Truebits Technologies", brandingFormat)
                        printer.setPrintAppendString("", normalFormat)
                        printer.setPrintAppendString("", normalFormat)  // Extra spacing to prevent cut-off
                        printer.setPrintAppendString("", normalFormat)  // Extra spacing to prevent cut-off
                        
                        // Start printing
                        Log.d(TAG, "Starting Z92 printer hardware...")
                        Toast.makeText(this@MainActivity, "Z92: Sending to printer...", Toast.LENGTH_SHORT).show()
                        
                        val printResult = printer.setPrintStart()
                        Log.d(TAG, "Receipt print result: $printResult")
                        
                        if (printResult == SdkResult.SDK_OK) {
                            Log.d(TAG, "✅ Receipt printed successfully!")
                            Toast.makeText(this@MainActivity, "✅ Z92: Receipt printed successfully!", Toast.LENGTH_SHORT).show()
                            result.success(null)
                        } else {
                            Log.e(TAG, "❌ Receipt print failed with code: $printResult")
                            Toast.makeText(this@MainActivity, "❌ Z92: Print failed with code: $printResult", Toast.LENGTH_LONG).show()
                            result.error("PRINT_FAILED", "Receipt print failed with code: $printResult", null)
                        }
                        
                        Log.d("=== Z92 NATIVE RECEIPT PRINT END ===", "Z92 receipt printing completed")
                        
                    } catch (e: Exception) {
                        Log.e(TAG, "❌ Error printing receipt", e)
                        Log.e(TAG, "Exception type: ${e::class.java.simpleName}")
                        Log.e(TAG, "Exception message: ${e.message}")
                        Log.e(TAG, "Stack trace: ${e.stackTraceToString()}")
                        Toast.makeText(this@MainActivity, "❌ Z92 Receipt Error: ${e.message}", Toast.LENGTH_LONG).show()
                        result.error("PRINTER_ERROR", e.message, null)
                    }
                }
                "printText" -> {
                    try {
                        Log.d(TAG, "Z92 SDK printing test text...")
                        val driverManager = DriverManager.getInstance()
                        val printer = driverManager.printer
                        
                        // Create a simple text format
                        val format = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 25
                            setAli(android.text.Layout.Alignment.ALIGN_CENTER)
                            style = com.zcs.sdk.print.PrnTextStyle.NORMAL
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        
                        // Add test text
                        printer.setPrintAppendString("Z92 PRINTER TEST", format)
                        printer.setPrintAppendString("SDK Integration Working!", format)
                        printer.setPrintAppendString("", format) // Empty line
                        
                        // Start printing
                        val printResult = printer.setPrintStart()
                        Log.d(TAG, "Print result: $printResult")
                        
                        if (printResult == SdkResult.SDK_OK) {
                            Toast.makeText(this@MainActivity, "Z92: Test print sent successfully!", Toast.LENGTH_SHORT).show()
                            result.success(null)
                        } else {
                            Toast.makeText(this@MainActivity, "Z92: Print failed with code: $printResult", Toast.LENGTH_LONG).show()
                            result.error("PRINT_FAILED", "Print failed with code: $printResult", null)
                        }
                    } catch (e: Exception) {
                        Log.e(TAG, "Error printing text", e)
                        Toast.makeText(this@MainActivity, "Z92 Print Error: ${e.message}", Toast.LENGTH_LONG).show()
                        result.error("PRINTER_ERROR", e.message, null)
                    }
                }
                "printImage" -> {
                    try {
                        Log.d(TAG, "Z92 SDK print image placeholder")
                        result.success(null) // Placeholder for now
                    } catch (e: Exception) {
                        Log.e(TAG, "Error printing image", e)
                        result.error("PRINTER_ERROR", e.message, null)
                    }
                }
                "printBarcode" -> {
                    try {
                        Log.d(TAG, "Z92 SDK printing barcode...")
                        
                        val barcodeData = call.argument<String>("data")
                        if (barcodeData == null) {
                            result.error("INVALID_ARGUMENT", "Barcode data is required", null)
                            return@setMethodCallHandler
                        }
                        
                        Log.d(TAG, "Barcode data: $barcodeData")
                        
                        val driverManager = DriverManager.getInstance()
                        val printer = driverManager.printer
                        
                        // Create barcode format
                        val barcodeFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 25
                            setAli(android.text.Layout.Alignment.ALIGN_CENTER)
                            style = com.zcs.sdk.print.PrnTextStyle.NORMAL
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        
                        // Add barcode label
                        printer.setPrintAppendString("Barcode:", barcodeFormat)
                        
                        // Add barcode using Z92 SDK text format (simplified approach)
                        // For now, we'll print the barcode data as text with proper formatting
                        val barcodeTextFormat = com.zcs.sdk.print.PrnStrFormat().apply {
                            textSize = 30
                            setAli(android.text.Layout.Alignment.ALIGN_CENTER)
                            style = com.zcs.sdk.print.PrnTextStyle.BOLD
                            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
                        }
                        
                        printer.setPrintAppendString(barcodeData, barcodeTextFormat)
                        
                        Log.d(TAG, "Barcode data added successfully")
                        
                        // Add empty line after barcode
                        printer.setPrintAppendString("", barcodeFormat)
                        
                        // Start printing
                        val printResult = printer.setPrintStart()
                        Log.d(TAG, "Barcode print result: $printResult")
                        
                        if (printResult == SdkResult.SDK_OK) {
                            Toast.makeText(this@MainActivity, "Z92: Barcode printed successfully!", Toast.LENGTH_SHORT).show()
                            result.success(null)
                        } else {
                            Toast.makeText(this@MainActivity, "Z92: Barcode print failed with code: $printResult", Toast.LENGTH_LONG).show()
                            result.error("PRINT_FAILED", "Barcode print failed with code: $printResult", null)
                        }
                        
                    } catch (e: Exception) {
                        Log.e(TAG, "Error printing barcode", e)
                        Toast.makeText(this@MainActivity, "Z92 Barcode Error: ${e.message}", Toast.LENGTH_LONG).show()
                        result.error("PRINTER_ERROR", e.message, null)
                    }
                }
                "printQRCode" -> {
                    try {
                        Log.d(TAG, "Z92 SDK print QR code placeholder")
                        result.success(null) // Placeholder for now
                    } catch (e: Exception) {
                        Log.e(TAG, "Error printing QR code", e)
                        result.error("PRINTER_ERROR", e.message, null)
                    }
                }
                "cutPaper" -> {
                    try {
                        Log.d(TAG, "Z92 SDK cut paper placeholder")
                        result.success(null) // Placeholder for now
                    } catch (e: Exception) {
                        Log.e(TAG, "Error cutting paper", e)
                        result.error("PRINTER_ERROR", e.message, null)
                    }
                }
                "supportsCutter" -> {
                    try {
                        Log.d(TAG, "Z92 SDK cutter support placeholder")
                        result.success(false) // Placeholder for now
                    } catch (e: Exception) {
                        Log.e(TAG, "Error checking cutter support", e)
                        result.error("PRINTER_ERROR", e.message, null)
                    }
                }
                "getPrinterStatus" -> {
                    try {
                        Log.d(TAG, "Getting Z92 printer status...")
                        val driverManager = DriverManager.getInstance()
                        val printer = driverManager.printer
                        val status = printer.printerStatus
                        Log.d(TAG, "Printer status: $status")
                        result.success(status)
                    } catch (e: Exception) {
                        Log.e(TAG, "Error getting printer status", e)
                        result.error("PRINTER_ERROR", e.message, null)
                    }
                }
                "testConnection" -> {
                    try {
                        Log.d(TAG, "Z92 SDK connection test")
                        result.success("Method channel working") // Test method channel
                    } catch (e: Exception) {
                        Log.e(TAG, "Error testing connection", e)
                        result.error("PRINTER_ERROR", e.message, null)
                    }
                }
                "checkSdkAvailability" -> {
                    try {
                        Log.d(TAG, "Checking Z92 SDK availability...")
                        val available = try {
                            Class.forName("com.zcs.sdk.DriverManager")
                            true
                        } catch (e: ClassNotFoundException) {
                            false
                        }
                        Log.d(TAG, "SDK availability: $available")
                        result.success(available)
                    } catch (e: Exception) {
                        Log.e(TAG, "Error checking SDK availability", e)
                        result.error("PRINTER_ERROR", e.message, null)
                    }
                }
                "checkHardwareDetection" -> {
                    try {
                        Log.d(TAG, "Checking Z92 hardware detection...")
                        // This would require actual SDK implementation
                        result.success(false) // Placeholder
                    } catch (e: Exception) {
                        Log.e(TAG, "Error checking hardware detection", e)
                        result.error("PRINTER_ERROR", e.message, null)
                    }
                }
                "disposePrinter" -> {
                    try {
                        Log.d(TAG, "Z92 SDK dispose placeholder")
                        result.success(null) // Placeholder for now
                    } catch (e: Exception) {
                        Log.e(TAG, "Error disposing printer", e)
                        result.error("PRINTER_ERROR", e.message, null)
                    }
                }
                else -> {
                    result.notImplemented()
                }
            }
        }
    }
    
    private fun formatCurrency(amount: Double): String {
        return "TZS ${String.format("%,.2f", amount)}"
    }
    
    private fun printTextLogo(printer: com.zcs.sdk.DriverManager, format: com.zcs.sdk.print.PrnStrFormat) {
        val logoFormat = com.zcs.sdk.print.PrnStrFormat().apply {
            textSize = 28
            setAli(android.text.Layout.Alignment.ALIGN_CENTER)
            style = com.zcs.sdk.print.PrnTextStyle.BOLD
            font = com.zcs.sdk.print.PrnTextFont.SANS_SERIF
        }
        printer.printer.setPrintAppendString("* VENDBOX *", logoFormat)
        printer.printer.setPrintAppendString("", format)
    }
}
