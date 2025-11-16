<?php
// Simple PEPPOL invoice generator (example)

$data = json_decode(file_get_contents(__DIR__ . "/example_invoice_data.json"), true);

$xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Invoice xmlns="urn:oasis:names:specification:ubl:schema:xsd:Invoice-2"
         xmlns:cac="urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2"
         xmlns:cbc="urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2">
    <cbc:ID>{$data['id']}</cbc:ID>
    <cbc:IssueDate>{$data['date']}</cbc:IssueDate>
    <cbc:InvoiceTypeCode>380</cbc:InvoiceTypeCode>
    <cbc:DocumentCurrencyCode>{$data['currency']}</cbc:DocumentCurrencyCode>

    <cac:AccountingSupplierParty>
        <cac:Party>
            <cac:PartyName><cbc:Name>{$data['supplier']['name']}</cbc:Name></cac:PartyName>
        </cac:Party>
    </cac:AccountingSupplierParty>

    <cac:AccountingCustomerParty>
        <cac:Party>
            <cac:PartyName><cbc:Name>{$data['customer']['name']}</cbc:Name></cac:PartyName>
        </cac:Party>
    </cac:AccountingCustomerParty>

    <cac:InvoiceLine>
        <cbc:ID>1</cbc:ID>
        <cbc:InvoicedQuantity unitCode="EA">{$data['qty']}</cbc:InvoicedQuantity>
        <cbc:LineExtensionAmount currencyID="{$data['currency']}">{$data['amount']}</cbc:LineExtensionAmount>
        <cac:Item><cbc:Description>{$data['description']}</cbc:Description></cac:Item>
    </cac:InvoiceLine>

    <cac:LegalMonetaryTotal>
        <cbc:PayableAmount currencyID="{$data['currency']}">{$data['amount']}</cbc:PayableAmount>
    </cac:LegalMonetaryTotal>
</Invoice>
XML;

file_put_contents(__DIR__ . "/invoice_ubl.xml", $xml);
echo "invoice_ubl.xml generated successfully";
