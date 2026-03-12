<?php


namespace App\Services;


use Xendit\Configuration;
use Xendit\Invoice\InvoiceApi;


class XenditService
{
    private InvoiceApi $invoiceApi;


    public function __construct()
    {
        Configuration::setXenditKey(config('services.xendit.secret_key'));
        $this->invoiceApi = new InvoiceApi();
    }


    public function createInvoice(array $data): array
    {
        $params = new \Xendit\Invoice\CreateInvoiceRequest([
            'external_id'      => $data['external_id'],
            'amount'           => $data['amount'],
            'description'      => $data['description'],
            'payer_email'      => $data['payer_email'],
            'success_redirect_url' => config('app.url') . '/payment/success',
            'failure_redirect_url' => config('app.url') . '/payment/failed',
        ]);

        $response = $this->invoiceApi->createInvoice($params);
        
        // Convert Xendit response object to array with proper field mapping
        return [
            'id' => $response->getId(),
            'invoice_url' => $response->getInvoiceUrl(),
            'external_id' => $response->getExternalId(),
            'amount' => $response->getAmount(),
            'status' => $response->getStatus(),
        ];
    }
}
