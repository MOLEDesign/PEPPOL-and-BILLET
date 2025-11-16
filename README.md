Billit PEPPOL Integration Package
=================================

This package contains:
- generate_invoice.php
- send_to_billit.php
- invoice_template.xml
- example_invoice_data.json

Usage:
1. Edit example_invoice_data.json with your invoice details.
2. Run generate_invoice.php to produce invoice_ubl.xml.
3. Run send_to_billit.php to send the invoice to Billit.

Hook into your event purchase / membership purchase
Generate UBL XML
Save it under /invoices/ubl/YYYY/MM/INV-xxxx.xml
Send to Billit API
Store the Billit document ID
Optionally attach PDF to the invoice
