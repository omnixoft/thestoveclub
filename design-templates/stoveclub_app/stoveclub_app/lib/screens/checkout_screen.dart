import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../core/config.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../providers/cart_provider.dart';
import '../providers/profile_provider.dart';
import '../services/api_service.dart';
import '../widgets/location_sheet.dart';
import 'order_success_screen.dart';

class CheckoutScreen extends StatefulWidget {
  const CheckoutScreen({super.key});

  @override
  State<CheckoutScreen> createState() => _CheckoutScreenState();
}

class _CheckoutScreenState extends State<CheckoutScreen> {
  final _formKey = GlobalKey<FormState>();
  final _nameController = TextEditingController();
  final _phoneController = TextEditingController();
  final _addressController = TextEditingController();
  final _noteController = TextEditingController();
  final _api = ApiService();

  List<Branch> _branches = [];
  bool _placing = false;
  String _paymentMethod = 'cod';

  @override
  void initState() {
    super.initState();
    final profile = context.read<ProfileProvider>();
    _nameController.text = profile.name;
    _phoneController.text = profile.phone;
    _addressController.text = profile.address;
    _loadMeta();
  }

  Future<void> _loadMeta() async {
    try {
      final home = await _api.getHome();
      if (mounted) setState(() => _branches = home.branches);
    } catch (_) {}
  }

  Future<void> _placeOrder() async {
    if (!_formKey.currentState!.validate()) return;

    final cart = context.read<CartProvider>();
    final profile = context.read<ProfileProvider>();

    if (cart.orderType == OrderType.delivery && cart.selectedArea == null) {
      _showError('Please select delivery area');
      return;
    }
    if (cart.orderType == OrderType.pickup && cart.selectedBranch == null) {
      _showError('Please select pickup branch');
      return;
    }
    if (cart.items.isEmpty) {
      _showError('Cart is empty');
      return;
    }
    if (cart.restaurantId == null || cart.restaurantId!.isEmpty) {
      _showError('Restaurant not loaded. Go back and retry.');
      return;
    }

    try {
      final home = await _api.getHome();
      if (!home.restaurant.isAcceptingOrders) {
        _showError(home.restaurant.closedMessage);
        return;
      }
    } catch (_) {}

    setState(() => _placing = true);
    try {
      await profile.save(
        name: _nameController.text,
        phone: _phoneController.text,
        address: _addressController.text,
      );

      final payload = {
        'restaurant_id': cart.restaurantId,
        'delivery_name': _nameController.text.trim(),
        'delivery_phone': _phoneController.text.trim(),
        'fulladdress': _addressController.text.trim(),
        'note': _noteController.text.trim(),
        'order_type': cart.orderType == OrderType.pickup
            ? 'pickup'
            : 'delivery',
        'order_source': 'mobile',
        'area_id': cart.selectedArea?.id,
        'branch_id': cart.selectedBranch?.id,
        'payment_method': _paymentMethod,
        'subtotal': cart.subtotal,
        'delivery_fee': cart.orderType == OrderType.pickup
            ? 0
            : cart.deliveryFee,
        'grand_total': cart.grandTotal,
        'items': cart.toOrderItems(),
      };

      final result = await _api.placeOrder(payload);
      if (!mounted) return;

      if (result['success'] == true || result['status'] == 'success') {
        final orderId = result['order_id']?.toString() ?? '';
        if (orderId.isEmpty) {
          _showError('Order placed but ID missing. Check Orders tab.');
          return;
        }
        cart.setLastOrderId(orderId);
        await profile.addOrderId(orderId);
        cart.clear();
        Navigator.pushAndRemoveUntil(
          context,
          MaterialPageRoute(
            builder: (_) => OrderSuccessScreen(orderId: orderId),
          ),
          (route) => route.isFirst,
        );
      } else {
        _showError(result['message']?.toString() ?? 'Order failed');
      }
    } catch (e) {
      final msg = e.toString().replaceFirst(RegExp(r'^Exception:\s*'), '');
      _showError(msg);
    } finally {
      if (mounted) setState(() => _placing = false);
    }
  }

  void _showError(String msg) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(msg),
        backgroundColor: Colors.red.shade700,
        behavior: SnackBarBehavior.floating,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: AppBar(title: const Text('Checkout')),
      body: Consumer<CartProvider>(
        builder: (context, cart, _) => Form(
          key: _formKey,
          child: ListView(
            padding: const EdgeInsets.all(16),
            children: [
              _card(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    _sectionTitle('Contact Details'),
                    TextFormField(
                      controller: _nameController,
                      decoration: const InputDecoration(
                        labelText: 'Full Name *',
                      ),
                      validator: (v) =>
                          (v == null || v.trim().isEmpty) ? 'Required' : null,
                    ),
                    const SizedBox(height: 12),
                    TextFormField(
                      controller: _phoneController,
                      keyboardType: TextInputType.phone,
                      decoration: const InputDecoration(
                        labelText: 'Phone Number *',
                      ),
                      validator: (v) {
                        if (v == null || v.trim().isEmpty) return 'Required';
                        final digits = v.replaceAll(RegExp(r'\D'), '');
                        return RegExp(r'^(0092|92|0)?3\d{9}$').hasMatch(digits)
                            ? null
                            : 'Enter a mobile number, e.g. 0300 1234567';
                      },
                    ),
                    if (cart.orderType == OrderType.delivery) ...[
                      const SizedBox(height: 12),
                      TextFormField(
                        controller: _addressController,
                        maxLines: 2,
                        decoration: const InputDecoration(
                          labelText: 'Full Address *',
                        ),
                        validator: (v) =>
                            (v == null || v.trim().isEmpty) ? 'Required' : null,
                      ),
                    ],
                  ],
                ),
              ),
              const SizedBox(height: 12),
              _card(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    _sectionTitle(
                      cart.orderType == OrderType.delivery
                          ? 'Delivery Location'
                          : 'Pickup Branch',
                    ),
                    if (cart.orderType == OrderType.delivery)
                      ListTile(
                        contentPadding: EdgeInsets.zero,
                        leading: const Icon(
                          Icons.location_on,
                          color: AppTheme.primary,
                        ),
                        title: Text(
                          cart.selectedArea?.name ?? 'Select area',
                          style: const TextStyle(fontWeight: FontWeight.w700),
                        ),
                        subtitle: Text(
                          cart.selectedCity == null
                              ? 'Tap to choose city & area'
                              : '${cart.selectedCity!.name} • Rs. ${cart.deliveryFee.toStringAsFixed(0)} delivery',
                        ),
                        trailing: const Icon(Icons.edit_outlined),
                        onTap: () async {
                          try {
                            final home = await _api.getHome();
                            if (!context.mounted) return;
                            await showLocationPicker(
                              context: context,
                              cities: home.cities,
                              branches: home.branches,
                              logoUrl: home.restaurant.logo,
                            );
                            setState(() {});
                          } catch (_) {}
                        },
                      )
                    else
                      DropdownButtonFormField<Branch>(
                        isExpanded: true,
                        value: cart.selectedBranch,
                        decoration: const InputDecoration(
                          labelText: 'Select Branch *',
                        ),
                        items: _branches
                            .map(
                              (b) => DropdownMenuItem(
                                value: b,
                                child: Text(b.name, overflow: TextOverflow.ellipsis),
                              ),
                            )
                            .toList(),
                        onChanged: cart.setBranch,
                        validator: (v) => v == null ? 'Select branch' : null,
                      ),
                    const SizedBox(height: 8),
                    TextField(
                      controller: _noteController,
                      decoration: const InputDecoration(
                        labelText: 'Order Note (optional)',
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 12),
              _card(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    _sectionTitle('Payment'),
                    _paymentTile(
                      'Cash on Delivery',
                      'cod',
                      Icons.payments_outlined,
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 12),
              _card(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    _sectionTitle('Order Summary'),
                    _summaryRow('Items (${cart.itemCount})', cart.subtotal),
                    if (cart.orderType == OrderType.delivery)
                      _summaryRow('Delivery Fee', cart.deliveryFee),
                    const Divider(height: 24),
                    _summaryRow('Total', cart.grandTotal, bold: true),
                  ],
                ),
              ),
              const SizedBox(height: 20),
              SizedBox(
                width: double.infinity,
                height: 52,
                child: ElevatedButton(
                  onPressed: _placing ? null : _placeOrder,
                  child: _placing
                      ? const SizedBox(
                          height: 22,
                          width: 22,
                          child: CircularProgressIndicator(
                            color: Colors.white,
                            strokeWidth: 2.4,
                          ),
                        )
                      : Text(
                          'Place Order • ${AppConfig.currency} ${cart.grandTotal.toStringAsFixed(0)}',
                        ),
                ),
              ),
              const SizedBox(height: 28),
            ],
          ),
        ),
      ),
    );
  }

  Widget _card({required Widget child}) => Container(
    width: double.infinity,
    padding: const EdgeInsets.all(16),
    decoration: BoxDecoration(
      color: Colors.white,
      borderRadius: BorderRadius.circular(18),
      boxShadow: [
        BoxShadow(
          color: Colors.black.withValues(alpha: 0.04),
          blurRadius: 10,
          offset: const Offset(0, 3),
        ),
      ],
    ),
    child: child,
  );

  Widget _sectionTitle(String title) => Padding(
    padding: const EdgeInsets.only(bottom: 12),
    child: Text(
      title,
      style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w800),
    ),
  );

  Widget _paymentTile(String label, String value, IconData icon) {
    final selected = _paymentMethod == value;
    return ListTile(
      contentPadding: EdgeInsets.zero,
      leading: Icon(
        icon,
        color: selected ? AppTheme.primary : AppTheme.textSecondary,
      ),
      title: Text(
        label,
        style: TextStyle(
          fontWeight: selected ? FontWeight.w700 : FontWeight.w500,
        ),
      ),
      trailing: Icon(
        selected ? Icons.radio_button_checked : Icons.radio_button_off,
        color: selected ? AppTheme.primary : AppTheme.textSecondary,
      ),
      onTap: () => setState(() => _paymentMethod = value),
    );
  }

  Widget _summaryRow(String label, double amount, {bool bold = false}) =>
      Padding(
        padding: const EdgeInsets.symmetric(vertical: 4),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Text(
              label,
              style: TextStyle(
                fontWeight: bold ? FontWeight.w800 : FontWeight.w500,
                fontSize: bold ? 16 : 14,
              ),
            ),
            Text(
              '${AppConfig.currency} ${amount.toStringAsFixed(0)}',
              style: TextStyle(
                fontWeight: FontWeight.w800,
                color: bold ? AppTheme.primary : AppTheme.textPrimary,
                fontSize: bold ? 18 : 14,
              ),
            ),
          ],
        ),
      );

  @override
  void dispose() {
    _nameController.dispose();
    _phoneController.dispose();
    _addressController.dispose();
    _noteController.dispose();
    super.dispose();
  }
}
