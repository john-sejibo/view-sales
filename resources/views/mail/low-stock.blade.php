<!doctype html>
<html><body style="font-family:Arial,sans-serif;color:#1b1d3a">
  <h2 style="margin:0 0 8px">Low stock alert</h2>
  <p>These products have reached their alert level and need restocking:</p>
  <table cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%;max-width:560px">
    <tr style="background:#f2f3fb;text-align:left"><th>Product</th><th>Code</th><th>Left</th><th>Alert level</th></tr>
    @foreach($products as $p)
      <tr style="border-bottom:1px solid #e3e5f4"><td>{{ $p->name }}</td><td>{{ $p->sku }}</td><td><strong>{{ $p->stock_qty }}</strong></td><td>{{ $p->reorder_level }}</td></tr>
    @endforeach
  </table>
  <p style="color:#6b7099;font-size:13px">Sent automatically by {{ setting('business_name', config('app.name')) }}.</p>
</body></html>
