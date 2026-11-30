<?php

namespace App\Services;

use App\Models\Invoice;
use Carbon\Carbon;
use DOMDocument;
use DOMElement;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Sends invoices to the Jordanian e-invoicing system (JoFotara / ISTD).
 *
 * The XML structure mirrors the integration that is already accepted in
 * production on the "samer" clinic system (UBL 2.1, profile reporting:1.0,
 * local cash invoice type 388/011, VAT 0%). Credentials and the tax number
 * are read from config/services.php -> .env (JOFOTARA_*).
 */
class JoFotaraService
{
    private const CURRENCY = 'JOD';

    // Medical services are submitted at 0% (same as the working samer setup).
    private const VAT_RATE = 0;

    /**
     * @return array{success: bool, message: string}
     */
    public function submit(Invoice $invoice): array
    {
        $config = config('services.jofotara');

        $missing = collect([
            'JOFOTARA_CLIENT_ID' => $config['client_id'] ?? null,
            'JOFOTARA_SECRET_KEY' => $config['secret_key'] ?? null,
            'JOFOTARA_TAX_NUMBER' => $config['tax_number'] ?? null,
            'JOFOTARA_INCOME_SOURCE_SEQUENCE' => $config['income_source_sequence'] ?? null,
        ])->filter(fn ($value) => blank($value))->keys();

        if ($missing->isNotEmpty()) {
            return [
                'success' => false,
                'message' => 'JoFotara is not configured. Missing in .env: ' . $missing->implode(', '),
            ];
        }

        // Keep the same UUID on retries so JoFotara can detect duplicates.
        if (!$invoice->jofotara_uuid) {
            $invoice->jofotara_uuid = (string) Str::uuid();
            $invoice->save();
        }

        try {
            $xml = $this->buildXml($invoice, $config);

            $response = Http::timeout(30)
                ->withHeaders([
                    'Client-Id' => $config['client_id'],
                    'Secret-Key' => $config['secret_key'],
                    'Content-Type' => 'application/json',
                ])
                ->post($config['api_url'], [
                    'invoice' => base64_encode($xml),
                ]);

            $data = $response->json() ?? [];

            if ($response->status() === 200) {
                $alreadySubmitted = ($data['EINV_STATUS'] ?? null) === 'ALREADY_SUBMITTED';

                $invoice->update([
                    'jofotara_status' => 'submitted',
                    'jofotara_qr' => $data['EINV_QR'] ?? $invoice->jofotara_qr,
                    'jofotara_error' => null,
                    'jofotara_submitted_at' => $invoice->jofotara_submitted_at ?? now(),
                ]);

                return [
                    'success' => true,
                    'message' => $alreadySubmitted
                        ? 'Invoice was already submitted to the Jordan tax system.'
                        : 'Invoice submitted to the Jordan tax system successfully.',
                ];
            }

            $error = $this->extractErrors($data) ?: ('HTTP ' . $response->status());

            Log::error('JoFotara submission failed', [
                'invoice_id' => $invoice->id,
                'status_code' => $response->status(),
                'response' => $data,
                'xml' => $xml,
            ]);

            $invoice->update([
                'jofotara_status' => 'failed',
                'jofotara_error' => $error,
            ]);

            return [
                'success' => false,
                'message' => 'Tax submission failed: ' . $error,
            ];
        } catch (\Throwable $e) {
            Log::error('JoFotara submission exception', [
                'invoice_id' => $invoice->id,
                'exception' => $e->getMessage(),
            ]);

            $invoice->update([
                'jofotara_status' => 'failed',
                'jofotara_error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Tax submission error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Collect readable error messages from a JoFotara response.
     */
    private function extractErrors(array $data): string
    {
        $errors = $data['EINV_RESULTS']['ERRORS'] ?? [];

        return collect(is_array($errors) ? $errors : [])
            ->map(fn ($error) => is_array($error)
                ? ($error['EINV_MESSAGE'] ?? $error['EINV_CODE'] ?? json_encode($error, JSON_UNESCAPED_UNICODE))
                : (string) $error)
            ->filter()
            ->implode(' | ');
    }

    /**
     * Build the UBL 2.1 invoice XML.
     *
     * This system stores one subtotal per invoice (no line items), so the
     * invoice is sent as a single "dental services" line and the discount is
     * applied at document level, exactly like the samer integration.
     */
    public function buildXml(Invoice $invoice, array $config): string
    {
        $invoice->loadMissing('patient');

        $patient = $invoice->patient;

        $subtotal = (float) $invoice->subtotal;
        $discount = (float) $invoice->discount;
        $taxAmount = round($subtotal * (self::VAT_RATE / 100), 3);
        $payable = $subtotal + $taxAmount - $discount;

        if ($subtotal <= 0) {
            throw new RuntimeException('Invoice subtotal must be greater than zero.');
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $root = $dom->createElementNS('urn:oasis:names:specification:ubl:schema:xsd:Invoice-2', 'Invoice');
        $root->setAttribute('xmlns:cac', 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2');
        $root->setAttribute('xmlns:cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2');
        $root->setAttribute('xmlns:ext', 'urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2');
        $dom->appendChild($root);

        $this->add($dom, $root, 'cbc:ProfileID', 'reporting:1.0');
        $this->add($dom, $root, 'cbc:ID', $invoice->invoice_number);
        $this->add($dom, $root, 'cbc:UUID', $invoice->jofotara_uuid);
        $this->add($dom, $root, 'cbc:IssueDate', Carbon::parse($invoice->issue_date)->format('Y-m-d'));
        $this->add($dom, $root, 'cbc:InvoiceTypeCode', '388', ['name' => '011']);
        $this->add($dom, $root, 'cbc:Note', $invoice->notes ?: 'Dental services');
        $this->add($dom, $root, 'cbc:DocumentCurrencyCode', self::CURRENCY);
        $this->add($dom, $root, 'cbc:TaxCurrencyCode', self::CURRENCY);

        // Invoice counter value
        $icv = $this->add($dom, $root, 'cac:AdditionalDocumentReference');
        $this->add($dom, $icv, 'cbc:ID', 'ICV');
        $this->add($dom, $icv, 'cbc:UUID', (string) $invoice->id);

        // ---------- Seller ----------
        $supplier = $this->add($dom, $root, 'cac:AccountingSupplierParty');
        $supplierParty = $this->add($dom, $supplier, 'cac:Party');

        $supplierAddress = $this->add($dom, $supplierParty, 'cac:PostalAddress');
        $supplierCountry = $this->add($dom, $supplierAddress, 'cac:Country');
        // "JOD" here matches the payload JoFotara accepts on the samer system.
        $this->add($dom, $supplierCountry, 'cbc:IdentificationCode', 'JOD');

        $supplierTax = $this->add($dom, $supplierParty, 'cac:PartyTaxScheme');
        $this->add($dom, $supplierTax, 'cbc:CompanyID', $config['tax_number']);
        $supplierTaxScheme = $this->add($dom, $supplierTax, 'cac:TaxScheme');
        $this->add($dom, $supplierTaxScheme, 'cbc:ID', 'VAT');

        $supplierLegal = $this->add($dom, $supplierParty, 'cac:PartyLegalEntity');
        $this->add($dom, $supplierLegal, 'cbc:RegistrationName', $config['seller_name'] ?: 'Clinic');

        // ---------- Buyer (patient) ----------
        $customer = $this->add($dom, $root, 'cac:AccountingCustomerParty');
        $customerParty = $this->add($dom, $customer, 'cac:Party');

        $customerIdentification = $this->add($dom, $customerParty, 'cac:PartyIdentification');
        $this->add($dom, $customerIdentification, 'cbc:ID', (string) ($patient?->id ?? $invoice->patient_id), ['schemeID' => 'NIN']);

        $customerAddress = $this->add($dom, $customerParty, 'cac:PostalAddress');
        $this->add($dom, $customerAddress, 'cbc:PostalZone', '0000');
        $this->add($dom, $customerAddress, 'cbc:CountrySubentityCode', 'JO-AM');
        $customerCountry = $this->add($dom, $customerAddress, 'cac:Country');
        $this->add($dom, $customerCountry, 'cbc:IdentificationCode', 'JOD');

        $customerTax = $this->add($dom, $customerParty, 'cac:PartyTaxScheme');
        $this->add($dom, $customerTax, 'cbc:CompanyID', $config['income_source_sequence']);
        $customerTaxScheme = $this->add($dom, $customerTax, 'cac:TaxScheme');
        $this->add($dom, $customerTaxScheme, 'cbc:ID', 'VAT');

        $customerLegal = $this->add($dom, $customerParty, 'cac:PartyLegalEntity');
        $this->add($dom, $customerLegal, 'cbc:RegistrationName', trim($patient?->full_name ?? '') ?: 'Patient');

        $contact = $this->add($dom, $customer, 'cac:AccountingContact');
        $this->add($dom, $contact, 'cbc:Telephone', $patient?->phone ?: '0000000');

        // ---------- Income source sequence ----------
        $sellerSupplier = $this->add($dom, $root, 'cac:SellerSupplierParty');
        $sellerParty = $this->add($dom, $sellerSupplier, 'cac:Party');
        $sellerIdentification = $this->add($dom, $sellerParty, 'cac:PartyIdentification');
        $this->add($dom, $sellerIdentification, 'cbc:ID', $config['income_source_sequence']);

        // ---------- Document discount ----------
        $allowance = $this->add($dom, $root, 'cac:AllowanceCharge');
        $this->add($dom, $allowance, 'cbc:ChargeIndicator', 'false');
        $this->add($dom, $allowance, 'cbc:AllowanceChargeReason', 'discount');
        $this->amount($dom, $allowance, 'cbc:Amount', $discount);

        // ---------- Tax totals ----------
        $taxTotal = $this->add($dom, $root, 'cac:TaxTotal');
        $this->amount($dom, $taxTotal, 'cbc:TaxAmount', $taxAmount);
        $taxSubtotal = $this->add($dom, $taxTotal, 'cac:TaxSubtotal');
        $this->amount($dom, $taxSubtotal, 'cbc:TaxableAmount', $subtotal);
        $this->amount($dom, $taxSubtotal, 'cbc:TaxAmount', $taxAmount);
        $taxCategory = $this->add($dom, $taxSubtotal, 'cac:TaxCategory');
        $this->add($dom, $taxCategory, 'cbc:ID', 'S');
        $this->add($dom, $taxCategory, 'cbc:Percent', (string) self::VAT_RATE);
        $taxCategoryScheme = $this->add($dom, $taxCategory, 'cac:TaxScheme');
        $this->add($dom, $taxCategoryScheme, 'cbc:ID', 'VAT');

        $specialTaxTotal = $this->add($dom, $root, 'cac:TaxTotal');
        $this->amount($dom, $specialTaxTotal, 'cbc:TaxAmount', $taxAmount);

        // ---------- Monetary totals ----------
        $totals = $this->add($dom, $root, 'cac:LegalMonetaryTotal');
        $this->amount($dom, $totals, 'cbc:LineExtensionAmount', $subtotal);
        $this->amount($dom, $totals, 'cbc:TaxExclusiveAmount', $subtotal);
        $this->amount($dom, $totals, 'cbc:TaxInclusiveAmount', $subtotal + $taxAmount);
        $this->amount($dom, $totals, 'cbc:AllowanceTotalAmount', $discount);
        $this->amount($dom, $totals, 'cbc:PayableAmount', $payable);

        // ---------- Single invoice line ----------
        $line = $this->add($dom, $root, 'cac:InvoiceLine');
        $this->add($dom, $line, 'cbc:ID', '1');
        $this->add($dom, $line, 'cbc:InvoicedQuantity', number_format(1, 3, '.', ''), ['unitCode' => 'PCE']);
        $this->amount($dom, $line, 'cbc:LineExtensionAmount', $subtotal);

        $lineTaxTotal = $this->add($dom, $line, 'cac:TaxTotal');
        $this->amount($dom, $lineTaxTotal, 'cbc:TaxAmount', $taxAmount);
        $this->amount($dom, $lineTaxTotal, 'cbc:RoundingAmount', $subtotal + $taxAmount);
        $lineTaxSubtotal = $this->add($dom, $lineTaxTotal, 'cac:TaxSubtotal');
        $this->amount($dom, $lineTaxSubtotal, 'cbc:TaxAmount', $taxAmount);
        $lineTaxCategory = $this->add($dom, $lineTaxSubtotal, 'cac:TaxCategory');
        $this->add($dom, $lineTaxCategory, 'cbc:ID', 'S', ['schemeAgencyID' => '6', 'schemeID' => 'UN/ECE 5305']);
        $this->add($dom, $lineTaxCategory, 'cbc:Percent', (string) self::VAT_RATE);
        $lineTaxScheme = $this->add($dom, $lineTaxCategory, 'cac:TaxScheme');
        $this->add($dom, $lineTaxScheme, 'cbc:ID', 'VAT', ['schemeAgencyID' => '6', 'schemeID' => 'UN/ECE 5153']);

        $item = $this->add($dom, $line, 'cac:Item');
        $this->add($dom, $item, 'cbc:Name', 'خدمات علاج أسنان');

        $price = $this->add($dom, $line, 'cac:Price');
        $this->amount($dom, $price, 'cbc:PriceAmount', $subtotal);
        $priceAllowance = $this->add($dom, $price, 'cac:AllowanceCharge');
        $this->add($dom, $priceAllowance, 'cbc:ChargeIndicator', 'false');
        $this->add($dom, $priceAllowance, 'cbc:AllowanceChargeReason', 'DISCOUNT');
        $this->amount($dom, $priceAllowance, 'cbc:Amount', 0);

        return $dom->saveXML();
    }

    /**
     * Append a child element. Text goes through a text node so special
     * characters (&, <, Arabic) are escaped correctly.
     */
    private function add(DOMDocument $dom, DOMElement $parent, string $name, ?string $text = null, array $attributes = []): DOMElement
    {
        $element = $dom->createElement($name);

        if ($text !== null) {
            $element->appendChild($dom->createTextNode($text));
        }

        foreach ($attributes as $key => $value) {
            $element->setAttribute($key, $value);
        }

        $parent->appendChild($element);

        return $element;
    }

    private function amount(DOMDocument $dom, DOMElement $parent, string $name, float $value): DOMElement
    {
        return $this->add($dom, $parent, $name, number_format($value, 9, '.', ''), [
            'currencyID' => self::CURRENCY,
        ]);
    }
}
