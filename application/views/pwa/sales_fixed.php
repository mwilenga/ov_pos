// ... [Previous code remains the same until the updateCart function]
        // Calculate totals
        const subtotal = cart.reduce((sum, item) => sum + ((parseFloat(item.price) || 0) * (parseInt(item.quantity) || 0)), 0);
        const tax = calculateTaxAmount(subtotal);
        const displaySubtotal = calculateDisplaySubtotal(subtotal);
        const discountAmount = calculateDiscountAmount(displaySubtotal);
        const total = TAX_INCLUDED_BOOL ? subtotal - discountAmount : displaySubtotal + tax - discountAmount;
// ... [Rest of the file remains the same]
