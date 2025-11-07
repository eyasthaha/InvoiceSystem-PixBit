<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Invoice</title>
  <style>
    :root{--accent:#0f62fe;--muted:#6b7280;--paper:#ffffff}
    *{box-sizing:border-box;font-family:Inter,Segoe UI,Roboto,Arial,sans-serif}
    body{background:#f3f4f6;padding:24px;color:#111827}
    .invoice{max-width:900px;margin:0 auto;background:var(--paper);padding:28px;border-radius:8px;box-shadow:0 6px 18px rgba(15,23,42,0.06)}
    header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:22px}
    .brand{display:flex;gap:16px;align-items:center}
    .logo{width:64px;height:64px;background:linear-gradient(135deg,var(--accent),#7c3aed);border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;font-weight:700}
    h1{font-size:20px;margin:0}
    .meta{font-size:14px;color:var(--muted)}
    .addresses{display:flex;gap:24px;flex-wrap:wrap;margin-bottom:18px}
    .addr{flex:1;min-width:200px}
    .items{width:100%;border-collapse:collapse;margin-top:12px}
    .items th,.items td{padding:12px 10px;border-bottom:1px solid #eef2f7;text-align:left}
    .items th{background:#fafafa;color:#374151;font-weight:600}
    .items td.right{text-align:right}
    .qty{width:80px;text-align:right}
    .price{width:120px;text-align:right}
    .totals{margin-top:16px;display:flex;justify-content:flex-end}
    .totals table{border-collapse:collapse;width:320px}
    .totals td{padding:8px 10px}
    .totals tr.total td{font-weight:700;font-size:18px;border-top:2px solid #e6eef8}
    footer{margin-top:28px;font-size:13px;color:var(--muted);display:flex;justify-content:space-between;align-items:center}
    .notes{max-width:60%}
    /* responsive */
    @media (max-width:720px){header{flex-direction:column;align-items:flex-start} .totals{justify-content:space-between} .notes{max-width:100%}}
    /* print styles */
    @media print{
      body{background:white}
      .invoice{box-shadow:none;margin:0;border-radius:0}
    }
  </style>
</head>
<body>
  <div class="invoice">
    <header>
      <div class="brand">
        <div class="logo">AB</div>
        <div>
          <h1>Acme Billing Co.</h1>
          <div class="meta">123 Business Rd · City, Country · +91 98765 43210</div>
        </div>
      </div>

      <div style="text-align:right">
        <div style="font-weight:600">INVOICE</div>
        <div class="meta">#INV-000123</div>
        <div class="meta">Date: 2025-11-06</div>
      </div>
    </header>

    <section class="addresses">
      <div class="addr">
        <div style="font-weight:600">Bill To</div>
        <div>{{$invoiceData->user['name']}}</div>
        <div>45 Customer Lane</div>
        <div>City, State, 400001</div>
        <div class="meta">{{$invoiceData->user['email']}}</div>
      </div>

      <div class="addr">
        <div style="font-weight:600">From</div>
        <div>My Invoice System</div>
        <div>123 Business Rd</div>
        <div>City, Country</div>
        <div class="meta">billing@acme.co</div>
      </div>
    </section>

    <table class="items" aria-label="Invoice items">
      <thead>
        <tr>
          <th style="width:56%">Description</th>
          <th class="price">Amount</th>
        </tr>
      </thead>
      <tbody>        
        <tr>
          <td>Subscription</td>
          <td class="right">{{'₹ '.$invoiceData->amount}}</td>
        </tr>
      </tbody>
    </table>

    <div class="totals">
      <table>
        <tr class="total">
          <td>Total</td>
          <td class="right">{{'₹ '.$invoiceData->amount}}</td>
        </tr>
      </table>
    </div>

    <footer>
      <div class="notes">
        <strong>Notes:</strong>
        <div>Please make the payment within 15 days by bank transfer to Account No: 0123456789 (Acme Billing Co.). Late payments may incur a 2% monthly charge.</div>
      </div>
      <div style="text-align:right">
        <div style="font-weight:600">Thank you!</div>
        <div class="meta">This is a computer-generated invoice.</div>
      </div>
    </footer>
  </div>
</body>
</html>