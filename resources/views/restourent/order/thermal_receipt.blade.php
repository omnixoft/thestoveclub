<div id="thermal-receipt" style="display: none; width: 80mm; background: #fff; padding: 10px; color: #000; font-family: 'Courier New', Courier, monospace;">
    
    <div style="text-align: center; margin-bottom: 10px;">
        <h2 id="rec-restaurant-name" style="margin: 0; font-size: 18px; text-transform: uppercase; font-weight: 800;">RESTAURANT NAME</h2>
        <p style="margin: 2px 0; font-size: 13px; font-weight: 600;">Branch: <span id="rec-branch-name">---</span></p>
        <p style="margin: 2px 0; font-size: 12px;" id="rec-address">Branch Address, City</p>
        <p style="margin: 2px 0; font-size: 12px;">Tel: <span id="rec-phone">---</span></p>
    </div>

    <div style="border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 5px 0; margin-bottom: 10px;">
        <table style="width: 100%; font-size: 12px;">
            <tr>
                <td><b>Order ID:</b> <span id="rec-order-id">#0000</span></td>
                <td style="text-align: right;"><b>Type:</b> Takeaway</td>
            </tr>
            <tr>
                <td><b>Date:</b> <span id="rec-date"></span></td>
                <td style="text-align: right;"><b>Cashier:</b> {{ Auth::user()->name }}</td>
            </tr>
        </table>
    </div>

    <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
        <thead>
            <tr style="border-bottom: 1px solid #000;">
                <th style="text-align: left; padding: 5px 0;">Item Description</th>
                <th style="text-align: center;">Qty</th>
                <th style="text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody id="rec-items-list">
            </tbody>
    </table>

    <div style="border-top: 1px dashed #000; margin-top: 10px; padding-top: 5px; font-size: 13px;">
        <table style="width: 100%;">
            <tr>
                <td>Subtotal:</td>
                <td style="text-align: right;" id="rec-subtotal">RS 0.00</td>
            </tr>
            <tr>
                <td>Discount:</td>
                <td style="text-align: right;" id="rec-discount">RS 0.00</td>
            </tr>
            <tr style="font-weight: bold; font-size: 16px;">
                <td style="padding-top: 5px;">GRAND TOTAL:</td>
                <td style="text-align: right; padding-top: 5px;" id="rec-final-total">RS 0.00</td>
            </tr>
        </table>
    </div>

    <div style="text-align: center; margin-top: 20px; border-top: 1px dashed #000; padding-top: 10px;">
        <p style="margin: 0; font-size: 12px;">Payment Method: <b>CASH</b></p>
        <p style="margin: 5px 0; font-size: 11px;">Thank you for your visit!</p>
        <p style="margin: 0; font-size: 10px; color: #666;">Software by Teamurran</p>
        
        <div style="margin-top: 10px; font-size: 10px;">* * * * * * * * * * * * * *</div>
    </div>
</div>

<style>
/* Ye CSS sirf printing ke waqt receipt ko dikhayegi aur baqi sab chhupa degi */
@media print {
    body * { visibility: hidden; }
    #thermal-receipt, #thermal-receipt * { visibility: visible; }
    #thermal-receipt {
        position: absolute;
        left: 0;
        top: 0;
        width: 80mm;
        margin: 0;
        padding: 5px;
    }
    @page {
        size: auto;
        margin: 0mm;
    }
}
</style>