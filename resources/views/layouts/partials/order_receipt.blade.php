{{-- printOrderReceipt(order): prints the bill from the server's order data. Needs window.esc. --}}
@include('layouts.partials.thermal_print')
<script>
window.printOrderReceipt = function(d){
  const row = (label, value) => `<div class="d-flex-between"><span>${label}</span><span>${esc(value)}</span></div>`;
  const items = (d.items || []).map(it => {
    let size = '', addons = [];
    try { size = JSON.parse(it.variant || 'null')?.name || ''; } catch (e) { size = it.variant; }
    try { addons = typeof it.addons === 'string' ? JSON.parse(it.addons || '[]') : (it.addons || []); } catch (e) {}
    const extra = [size, it.option, ...addons.map(a => '+ ' + a.name), it.instructions].filter(Boolean).join(', ');
    return `<tr><td>${esc(it.quantity)} x ${esc(it.item_name_snapshot)}${extra ? '<br><small>' + esc(extra) + '</small>' : ''}</td><td align="right">${esc(it.total_price)}</td></tr>`;
  }).join('');
  printThermalReceipt(`<div class="text-center"><p class="receipt-brand">${esc(d.restaurant_name)}</p>
    <p class="receipt-branch">${esc(d.branch_name)}</p><small>${esc(d.address)} ${esc(d.phone)}</small></div>
    <div class="divider"></div>
    ${row('Order', d.order_id)}${row('Date', d.order_date)}${row('Type', String(d.order_type).replace('_', ' '))}
    ${d.table_name ? row('Table', d.table_name) : ''}${d.delivery_name ? row('Customer', d.delivery_name) : ''}${d.delivery_phone ? row('Phone', d.delivery_phone) : ''}
    ${d.order_type === 'delivery' ? '<div>' + esc(d.delivery_address) + '</div>' : ''}${d.order_note ? '<div>Note: ' + esc(d.order_note) + '</div>' : ''}
    <div class="divider"></div><table class="receipt-table">${items}</table>
    <div class="receipt-totals">${row('Subtotal', d.subtotal)}${Number(d.delivery_fee) ? row('Delivery', d.delivery_fee) : ''}
    <div class="d-flex-between grand-total"><span>TOTAL</span><span>Rs. ${esc(d.total_amount)}</span></div>
    ${row(d.payment_status === 'paid' ? 'Paid by' : 'To pay', d.payment_method)}</div><p class="text-center thanks">Thank you!</p>`);
};
</script>
