import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../core/config.dart';
import '../core/theme.dart';
import '../providers/cart_provider.dart';
import '../services/api_service.dart';
import '../widgets/app_widgets.dart';
import '../widgets/location_sheet.dart';
import 'checkout_screen.dart';

class CartScreen extends StatelessWidget {
  const CartScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: AppBar(title: const Text('Your Cart')),
      body: Consumer<CartProvider>(
        builder: (context, cart, _) {
          if (cart.items.isEmpty) {
            return AppEmptyState(
              icon: Icons.shopping_bag_outlined,
              title: 'Cart is empty',
              subtitle: 'Add delicious items from the menu',
              actionLabel: 'Browse Menu',
              onAction: () => Navigator.pop(context),
            );
          }

          return Column(
            children: [
              Expanded(
                child: ListView.separated(
                  padding: const EdgeInsets.all(16),
                  itemCount: cart.items.length,
                  separatorBuilder: (_, __) => const SizedBox(height: 12),
                  itemBuilder: (_, i) {
                    final item = cart.items[i];
                    final key = item.cartKey;
                    final extras = <String>[];
                    if (item.variant?['name'] != null) extras.add('${item.variant!['name']}');
                    if (item.option != null && item.option!.isNotEmpty) extras.add(item.option!);
                    if (item.selectedAddons.isNotEmpty) {
                      extras.add(item.selectedAddons.map((a) => a.name).join(', '));
                    }

                    return Dismissible(
                      key: ValueKey(key),
                      direction: DismissDirection.endToStart,
                      background: Container(
                        alignment: Alignment.centerRight,
                        padding: const EdgeInsets.only(right: 20),
                        decoration: BoxDecoration(
                          color: Colors.red.shade400,
                          borderRadius: BorderRadius.circular(16),
                        ),
                        child: const Icon(Icons.delete_outline, color: Colors.white),
                      ),
                      onDismissed: (_) => cart.removeItem(key),
                      child: Container(
                        padding: const EdgeInsets.all(12),
                        decoration: BoxDecoration(
                          color: Colors.white,
                          borderRadius: BorderRadius.circular(16),
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black.withValues(alpha: 0.04),
                              blurRadius: 8,
                              offset: const Offset(0, 2),
                            ),
                          ],
                        ),
                        child: Row(
                          children: [
                            ClipRRect(
                              borderRadius: BorderRadius.circular(12),
                              child: item.product.image != null
                                  ? Image.network(item.product.image!, width: 72, height: 72, fit: BoxFit.cover)
                                  : Container(
                                      width: 72,
                                      height: 72,
                                      color: AppTheme.primarySoft,
                                      child: const Icon(Icons.restaurant),
                                    ),
                            ),
                            const SizedBox(width: 12),
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(item.product.name, style: const TextStyle(fontWeight: FontWeight.w800)),
                                  if (extras.isNotEmpty)
                                    Text(
                                      extras.join(' • '),
                                      maxLines: 1,
                                      overflow: TextOverflow.ellipsis,
                                      style: const TextStyle(fontSize: 11, color: AppTheme.textSecondary),
                                    ),
                                  const SizedBox(height: 4),
                                  Text(
                                    '${AppConfig.currency} ${item.unitPrice.toStringAsFixed(0)}',
                                    style: const TextStyle(color: AppTheme.primary, fontWeight: FontWeight.w700),
                                  ),
                                ],
                              ),
                            ),
                            Column(
                              children: [
                                Row(
                                  children: [
                                    _qtyBtn(Icons.remove, () => cart.updateQuantity(key, item.quantity - 1)),
                                    Padding(
                                      padding: const EdgeInsets.symmetric(horizontal: 10),
                                      child: Text('${item.quantity}', style: const TextStyle(fontWeight: FontWeight.w800)),
                                    ),
                                    _qtyBtn(Icons.add, () => cart.updateQuantity(key, item.quantity + 1)),
                                  ],
                                ),
                                const SizedBox(height: 6),
                                Text(
                                  '${AppConfig.currency} ${item.totalPrice.toStringAsFixed(0)}',
                                  style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 13),
                                ),
                              ],
                            ),
                          ],
                        ),
                      ),
                    );
                  },
                ),
              ),
              _buildSummary(context, cart),
            ],
          );
        },
      ),
    );
  }

  Widget _qtyBtn(IconData icon, VoidCallback onTap) => InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(8),
        child: Container(
          padding: const EdgeInsets.all(6),
          decoration: BoxDecoration(
            border: Border.all(color: AppTheme.border),
            borderRadius: BorderRadius.circular(8),
            color: Colors.white,
          ),
          child: Icon(icon, size: 16),
        ),
      );

  Widget _buildSummary(BuildContext context, CartProvider cart) => Container(
        padding: const EdgeInsets.all(20),
        decoration: BoxDecoration(
          color: Colors.white,
          boxShadow: [
            BoxShadow(color: Colors.black.withValues(alpha: 0.08), blurRadius: 20, offset: const Offset(0, -4)),
          ],
          borderRadius: const BorderRadius.vertical(top: Radius.circular(24)),
        ),
        child: SafeArea(
          child: Column(
            children: [
              if (!cart.hasLocation)
                Padding(
                  padding: const EdgeInsets.only(bottom: 12),
                  child: ListTile(
                    contentPadding: EdgeInsets.zero,
                    leading: const Icon(Icons.location_on, color: AppTheme.primary),
                    title: const Text('Select delivery location', style: TextStyle(fontWeight: FontWeight.w700)),
                    trailing: const Icon(Icons.chevron_right),
                    onTap: () async {
                      try {
                        final home = await ApiService().getHome();
                        if (!context.mounted) return;
                        await showLocationPicker(
                          context: context,
                          cities: home.cities,
                          branches: home.branches,
                          logoUrl: home.restaurant.logo,
                        );
                      } catch (_) {}
                    },
                  ),
                ),
              _row('Subtotal', cart.subtotal),
              if (cart.orderType == OrderType.delivery) ...[
                const SizedBox(height: 8),
                _row('Delivery', cart.deliveryFee),
              ],
              const Divider(height: 24),
              _row('Total', cart.grandTotal, bold: true),
              const SizedBox(height: 16),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: () {
                    if (!cart.hasLocation) {
                      ScaffoldMessenger.of(context).showSnackBar(
                        const SnackBar(
                          content: Text('Please select your location first'),
                          behavior: SnackBarBehavior.floating,
                        ),
                      );
                      return;
                    }
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const CheckoutScreen()));
                  },
                  child: Text('Checkout • ${AppConfig.currency} ${cart.grandTotal.toStringAsFixed(0)}'),
                ),
              ),
            ],
          ),
        ),
      );

  Widget _row(String label, double amount, {bool bold = false}) => Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(
            label,
            style: TextStyle(
              color: bold ? AppTheme.textPrimary : AppTheme.textSecondary,
              fontWeight: bold ? FontWeight.w800 : FontWeight.w500,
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
      );
}
