@component('mail::message')

Hello, {{$invoice->user['name']}}

Please find attached your invoice **#{{ $invoice->invoice_number }}**
for an amount of **₹{{ number_format($invoice->amount, 2) }}**.

@component('mail::button', ['url' => 'https://test.com'])
Go to site
@endcomponent

Thank you,  
**Your Company Name**

@endcomponent