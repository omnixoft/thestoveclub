import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../core/config.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../providers/cart_provider.dart';

void showProductDetail(BuildContext context, Product product, {Restaurant? restaurant}) {
  final closed = restaurant != null && !restaurant.isAcceptingOrders;
  if (closed) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(restaurant.closedMessage),
        backgroundColor: Colors.red.shade700,
        behavior: SnackBarBehavior.floating,
      ),
    );
    return;
  }

  showModalBottomSheet(
    context: context,
    isScrollControlled: true,
    backgroundColor: Colors.transparent,
    builder: (_) => ProductDetailSheet(product: product, restaurant: restaurant),
  );
}

class ProductDetailSheet extends StatefulWidget {
  const ProductDetailSheet({super.key, required this.product, this.restaurant});

  final Product product;
  final Restaurant? restaurant;

  @override
  State<ProductDetailSheet> createState() => _ProductDetailSheetState();
}

class _ProductDetailSheetState extends State<ProductDetailSheet> {
  int quantity = 1;
  Map<String, dynamic>? selectedVariant;
  String? selectedOption;
  final Set<int> selectedAddonIds = {};

  @override
  void initState() {
    super.initState();
    if (widget.product.variants.isNotEmpty) {
      final first = widget.product.variants.first;
      if (first is Map) {
        selectedVariant = asMap(first);
      }
    }
    if (widget.product.options.isNotEmpty) {
      selectedOption = widget.product.options.first.toString();
    }
  }

  double get unitPrice {
    double price = widget.product.price;
    if (selectedVariant != null && selectedVariant!['price'] != null) {
      price = asDouble(selectedVariant!['price'], widget.product.price);
    }
    for (final addon in widget.product.addons) {
      if (selectedAddonIds.contains(addon.id)) price += addon.price;
    }
    return price;
  }

  bool get canAdd {
    if (widget.product.variants.isNotEmpty && selectedVariant == null) return false;
    if (widget.restaurant != null && !widget.restaurant!.isAcceptingOrders) return false;
    return true;
  }

  @override
  Widget build(BuildContext context) {
    final product = widget.product;
    final branch = context.watch<CartProvider>().selectedBranch;
    final soldOut = branch != null && product.soldOutBranches.contains(branch.id);
    final bottom = MediaQuery.of(context).viewInsets.bottom;

    return DraggableScrollableSheet(
      initialChildSize: 0.88,
      minChildSize: 0.55,
      maxChildSize: 0.96,
      builder: (context, scrollController) {
        return Container(
          decoration: const BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.vertical(top: Radius.circular(28)),
          ),
          child: Column(
            children: [
              Container(
                margin: const EdgeInsets.only(top: 12, bottom: 8),
                width: 42,
                height: 4,
                decoration: BoxDecoration(color: Colors.grey.shade300, borderRadius: BorderRadius.circular(2)),
              ),
              Expanded(
                child: ListView(
                  controller: scrollController,
                  padding: EdgeInsets.fromLTRB(20, 8, 20, bottom + 8),
                  children: [
                    if (product.image != null)
                      ClipRRect(
                        borderRadius: BorderRadius.circular(18),
                        child: AspectRatio(
                          aspectRatio: 16 / 10,
                          child: Image.network(
                            product.image!,
                            fit: BoxFit.cover,
                            errorBuilder: (_, __, ___) => Container(color: AppTheme.primarySoft),
                          ),
                        ),
                      ),
                    const SizedBox(height: 16),
                    Text(product.name, style: const TextStyle(fontSize: 22, fontWeight: FontWeight.w800)),
                    if (product.description.isNotEmpty) ...[
                      const SizedBox(height: 8),
                      Text(product.description, style: const TextStyle(color: AppTheme.textSecondary, height: 1.4)),
                    ],
                    if (product.variants.isNotEmpty) ...[
                      const SizedBox(height: 20),
                      const Text('Choose Size', style: TextStyle(fontWeight: FontWeight.w800, fontSize: 15)),
                      const SizedBox(height: 8),
                      ...product.variants.whereType<Map>().map((v) {
                        final variant = asMap(v);
                        final selected = selectedVariant?['name']?.toString() == variant['name']?.toString();
                        return _optionTile(
                          title: asString(variant['name']),
                          trailing: 'Rs. ${formatPrice(variant['price'])}',
                          selected: selected,
                          onTap: () => setState(() => selectedVariant = variant),
                        );
                      }),
                    ],
                    if (product.options.isNotEmpty) ...[
                      const SizedBox(height: 16),
                      const Text('Choose Option', style: TextStyle(fontWeight: FontWeight.w800, fontSize: 15)),
                      const SizedBox(height: 8),
                      ...product.options.map((o) {
                        final name = o.toString();
                        final selected = selectedOption == name;
                        return _optionTile(
                          title: name,
                          selected: selected,
                          onTap: () => setState(() => selectedOption = name),
                        );
                      }),
                    ],
                    if (product.addons.isNotEmpty) ...[
                      const SizedBox(height: 16),
                      const Text('Add-ons', style: TextStyle(fontWeight: FontWeight.w800, fontSize: 15)),
                      ...product.addons.map((addon) {
                        final selected = selectedAddonIds.contains(addon.id);
                        return CheckboxListTile(
                          contentPadding: EdgeInsets.zero,
                          title: Text(addon.name, style: const TextStyle(fontWeight: FontWeight.w600)),
                          subtitle: Text('+ Rs. ${addon.price.toStringAsFixed(0)}'),
                          value: selected,
                          activeColor: AppTheme.primary,
                          onChanged: (val) {
                            setState(() {
                              if (val == true) {
                                selectedAddonIds.add(addon.id);
                              } else {
                                selectedAddonIds.remove(addon.id);
                              }
                            });
                          },
                        );
                      }),
                    ],
                    const SizedBox(height: 8),
                  ],
                ),
              ),
              Container(
                padding: const EdgeInsets.fromLTRB(20, 12, 20, 20),
                decoration: BoxDecoration(
                  color: Colors.white,
                  boxShadow: [
                    BoxShadow(color: Colors.black.withValues(alpha: 0.06), blurRadius: 16, offset: const Offset(0, -4)),
                  ],
                ),
                child: SafeArea(
                  top: false,
                  child: Row(
                    children: [
                      Container(
                        decoration: BoxDecoration(
                          border: Border.all(color: AppTheme.border),
                          borderRadius: BorderRadius.circular(14),
                        ),
                        child: Row(
                          children: [
                            IconButton(
                              onPressed: quantity > 1 ? () => setState(() => quantity--) : null,
                              icon: const Icon(Icons.remove),
                            ),
                            Text('$quantity', style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 16)),
                            IconButton(
                              onPressed: quantity < 50 ? () => setState(() => quantity++) : null,
                              icon: const Icon(Icons.add),
                            ),
                          ],
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: ElevatedButton(
                          onPressed: !canAdd || soldOut
                              ? null
                              : () {
                                  final addons = product.addons
                                      .where((a) => selectedAddonIds.contains(a.id))
                                      .toList();
                                  context.read<CartProvider>().addItem(
                                        CartItem(
                                          product: product,
                                          quantity: quantity,
                                          variant: selectedVariant,
                                          option: selectedOption,
                                          selectedAddons: addons,
                                        ),
                                      );
                                  Navigator.pop(context);
                                  ScaffoldMessenger.of(context).showSnackBar(
                                    SnackBar(
                                      content: Text('${product.name} added to cart'),
                                      behavior: SnackBarBehavior.floating,
                                      backgroundColor: AppTheme.textPrimary,
                                    ),
                                  );
                                },
                          child: Text(
                            soldOut
                                ? 'Sold out at ${branch.name}'
                                : 'Add • ${AppConfig.currency} ${(unitPrice * quantity).toStringAsFixed(0)}',
                            textAlign: TextAlign.center,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _optionTile({
    required String title,
    String? trailing,
    required bool selected,
    required VoidCallback onTap,
  }) {
    return Container(
      margin: const EdgeInsets.only(bottom: 8),
      child: ListTile(
        onTap: onTap,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(14),
          side: BorderSide(color: selected ? AppTheme.primary : AppTheme.border, width: selected ? 1.5 : 1),
        ),
        tileColor: selected ? AppTheme.primarySoft : Colors.white,
        leading: Icon(
          selected ? Icons.radio_button_checked : Icons.radio_button_off,
          color: selected ? AppTheme.primary : AppTheme.textSecondary,
        ),
        title: Text(title, style: const TextStyle(fontWeight: FontWeight.w700)),
        trailing: trailing == null ? null : Text(trailing, style: const TextStyle(fontWeight: FontWeight.w700)),
      ),
    );
  }
}
