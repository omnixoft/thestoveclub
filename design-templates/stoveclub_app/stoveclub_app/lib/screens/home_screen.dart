import 'package:cached_network_image/cached_network_image.dart';
import 'package:carousel_slider/carousel_slider.dart';
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../providers/cart_provider.dart';
import '../services/api_service.dart';
import '../widgets/app_widgets.dart';
import '../widgets/location_sheet.dart';
import '../widgets/product_card.dart';
import 'cart_screen.dart';
import 'category_products_screen.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  final _api = ApiService();
  HomeData? _home;
  bool _loading = true;
  String? _error;
  bool _askedLocation = false;

  @override
  void initState() {
    super.initState();
    _loadHome();
  }

  Future<void> _loadHome() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final data = await _api.getHome();
      if (!mounted) return;
      setState(() => _home = data);
      context.read<CartProvider>().restaurantId = data.restaurant.id;
      _maybeAskLocation();
    } catch (e) {
      if (mounted) setState(() => _error = e.toString());
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _maybeAskLocation() async {
    if (_askedLocation || _home == null || !mounted) return;
    final cart = context.read<CartProvider>();
    if (cart.hasLocation) return;
    _askedLocation = true;
    await Future<void>.delayed(const Duration(milliseconds: 350));
    if (!mounted) return;
    await _openLocation(dismissible: false);
  }

  Future<void> _openLocation({bool dismissible = true}) async {
    if (_home == null) return;
    await showLocationPicker(
      context: context,
      cities: _home!.cities,
      branches: _home!.branches,
      logoUrl: _home!.restaurant.logo,
      dismissible: dismissible,
    );
    if (mounted) setState(() {});
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Scaffold(body: Center(child: CircularProgressIndicator(color: AppTheme.primary)));
    }
    if (_error != null) {
      return Scaffold(
        body: AppEmptyState(
          icon: Icons.wifi_off_rounded,
          title: 'Connection issue',
          subtitle: 'Could not connect to the server. Check your internet or Server Settings.\n\nDetails: $_error',
          actionLabel: 'Retry',
          onAction: _loadHome,
        ),
      );
    }

    final home = _home!;
    final cart = context.watch<CartProvider>();

    return Scaffold(
      backgroundColor: AppTheme.background,
      body: RefreshIndicator(
        color: AppTheme.primary,
        onRefresh: _loadHome,
        child: CustomScrollView(
          slivers: [
            SliverToBoxAdapter(child: _header(cart, home)),
            SliverToBoxAdapter(child: _hoursBanner(home.restaurant)),
            SliverToBoxAdapter(child: _orderTypeToggle(cart)),
            if (home.banners.isNotEmpty) SliverToBoxAdapter(child: _banners(home.banners)),
            if (home.popularProducts.isNotEmpty) ...[
              const SliverToBoxAdapter(child: SectionHeader(title: 'Popular 🔥')),
              SliverToBoxAdapter(
                child: SizedBox(
                  // Photo and spacing, plus two lines of text at the phone's text size.
                  height: 144 + MediaQuery.textScalerOf(context).scale(40),
                  child: ListView.separated(
                    scrollDirection: Axis.horizontal,
                    padding: const EdgeInsets.symmetric(horizontal: 16),
                    itemCount: home.popularProducts.length,
                    separatorBuilder: (_, __) => const SizedBox(width: 12),
                    itemBuilder: (_, i) => ProductCard(
                      product: home.popularProducts[i],
                      compact: true,
                      restaurant: home.restaurant,
                    ),
                  ),
                ),
              ),
            ],
            SliverToBoxAdapter(
              child: SectionHeader(
                title: 'Explore Menu',
                action: 'VIEW ALL',
                onAction: () => Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => CategoryProductsScreen(home: home)),
                ),
              ),
            ),
            SliverPadding(
              padding: EdgeInsets.fromLTRB(16, 0, 16, cart.itemCount > 0 ? 110 : 24),
              sliver: home.categories.isEmpty
                  ? const SliverToBoxAdapter(child: Text('No categories found'))
                  : SliverGrid(
                      gridDelegate: SliverGridDelegateWithMaxCrossAxisExtent(
                        maxCrossAxisExtent: 150,
                        mainAxisSpacing: 12,
                        crossAxisSpacing: 12,
                        mainAxisExtent: 112 + MediaQuery.textScalerOf(context).scale(32),
                      ),
                      delegate: SliverChildBuilderDelegate(
                        (_, i) => _categoryCard(home.categories[i], home),
                        childCount: home.categories.length,
                      ),
                    ),
            ),
          ],
        ),
      ),
      bottomNavigationBar: cart.itemCount > 0
          ? FloatingCartBar(
              itemCount: cart.itemCount,
              total: cart.grandTotal,
              onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const CartScreen())),
            )
          : null,
    );
  }

  Widget _header(CartProvider cart, HomeData home) {
    return SafeArea(
      bottom: false,
      child: Padding(
        padding: const EdgeInsets.fromLTRB(16, 10, 16, 8),
        child: Row(
          children: [
            Container(
              width: 44,
              height: 44,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                border: Border.all(color: AppTheme.primary, width: 2),
              ),
              child: ClipOval(
                child: home.restaurant.logo != null
                    ? CachedNetworkImage(imageUrl: home.restaurant.logo!, fit: BoxFit.cover)
                    : Image.asset('assets/logo.jpg', fit: BoxFit.cover, errorBuilder: (_, __, ___) => const Icon(Icons.restaurant)),
              ),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: InkWell(
                onTap: () => _openLocation(),
                borderRadius: BorderRadius.circular(12),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Row(
                      children: [
                        Text('Deliver to', style: TextStyle(fontWeight: FontWeight.w800, fontSize: 13)),
                        Icon(Icons.keyboard_arrow_down_rounded, size: 18),
                      ],
                    ),
                    Text(
                      cart.hasLocation ? cart.locationLabel : 'Select your location',
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                      style: TextStyle(
                        color: cart.hasLocation ? AppTheme.textSecondary : AppTheme.primary,
                        fontSize: 12,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(width: 8),
            _iconBtn(
              Icons.shopping_cart_outlined,
              badge: cart.itemCount,
              onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const CartScreen())),
            ),
          ],
        ),
      ),
    );
  }

  Widget _iconBtn(IconData icon, {required VoidCallback onTap, int badge = 0}) {
    return Stack(
      children: [
        IconButton(
          style: IconButton.styleFrom(
            backgroundColor: Colors.white,
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
          ),
          onPressed: onTap,
          icon: Icon(icon, color: AppTheme.textPrimary),
        ),
        if (badge > 0)
          Positioned(
            right: 6,
            top: 6,
            child: CircleAvatar(
              radius: 8,
              backgroundColor: AppTheme.primary,
              child: Text('$badge', style: const TextStyle(fontSize: 9, color: Colors.white, fontWeight: FontWeight.w700)),
            ),
          ),
      ],
    );
  }

  Widget _hoursBanner(Restaurant restaurant) {
    final open = restaurant.isAcceptingOrders;
    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 0, 16, 8),
      child: Container(
        width: double.infinity,
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
        decoration: BoxDecoration(
          color: open ? const Color(0xFFFFF7ED) : const Color(0xFFFEE2E2),
          borderRadius: BorderRadius.circular(14),
          border: Border.all(color: open ? AppTheme.primary.withValues(alpha: 0.35) : Colors.red.shade200),
        ),
        child: Row(
          children: [
            Icon(
              open ? Icons.access_time_filled_rounded : Icons.lock_clock_rounded,
              color: open ? AppTheme.primary : Colors.red.shade700,
              size: 22,
            ),
            const SizedBox(width: 10),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    open ? 'Open for orders' : 'Currently closed',
                    style: TextStyle(
                      fontWeight: FontWeight.w800,
                      color: open ? AppTheme.textPrimary : Colors.red.shade800,
                    ),
                  ),
                  Text(
                    open
                        ? 'Ordering hours: ${restaurant.hoursLabel}'
                        : restaurant.closedMessage,
                    style: const TextStyle(fontSize: 12, color: AppTheme.textSecondary, fontWeight: FontWeight.w600),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _orderTypeToggle(CartProvider cart) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 6, 16, 12),
      child: Container(
        padding: const EdgeInsets.all(4),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(32),
          border: Border.all(color: AppTheme.border),
          boxShadow: [
            BoxShadow(color: Colors.black.withValues(alpha: 0.03), blurRadius: 10, offset: const Offset(0, 3)),
          ],
        ),
        child: Row(
          children: [
            _toggleChip(
              label: 'Delivery',
              icon: Icons.delivery_dining_rounded,
              selected: cart.orderType == OrderType.delivery,
              selectedColor: AppTheme.yellow,
              onTap: () {
                cart.setOrderType(OrderType.delivery);
                cart.saveLocation();
              },
            ),
            _toggleChip(
              label: 'Pick-up',
              icon: Icons.storefront_rounded,
              selected: cart.orderType == OrderType.pickup,
              selectedColor: AppTheme.primarySoft,
              onTap: () {
                cart.setOrderType(OrderType.pickup);
                cart.saveLocation();
              },
            ),
          ],
        ),
      ),
    );
  }

  Widget _toggleChip({
    required String label,
    required IconData icon,
    required bool selected,
    required Color selectedColor,
    required VoidCallback onTap,
  }) {
    return Expanded(
      child: GestureDetector(
        onTap: onTap,
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 180),
          padding: const EdgeInsets.symmetric(vertical: 12),
          decoration: BoxDecoration(
            color: selected ? selectedColor : Colors.transparent,
            borderRadius: BorderRadius.circular(28),
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(icon, size: 18, color: AppTheme.textPrimary),
              const SizedBox(width: 6),
              Flexible(child: Text(label, maxLines: 1, overflow: TextOverflow.ellipsis, style: const TextStyle(fontWeight: FontWeight.w800))),
            ],
          ),
        ),
      ),
    );
  }

  Widget _banners(List<BannerItem> banners) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8),
      child: CarouselSlider.builder(
        itemCount: banners.length,
        itemBuilder: (_, i, __) => Container(
          margin: const EdgeInsets.symmetric(horizontal: 4),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(18),
            boxShadow: [
              BoxShadow(color: Colors.black.withValues(alpha: 0.08), blurRadius: 12, offset: const Offset(0, 4)),
            ],
          ),
          child: ClipRRect(
            borderRadius: BorderRadius.circular(18),
            child: CachedNetworkImage(
              imageUrl: banners[i].image,
              fit: BoxFit.cover,
              width: double.infinity,
              placeholder: (_, __) => Container(color: AppTheme.primarySoft),
              errorWidget: (_, __, ___) => Container(color: AppTheme.primarySoft, child: const Icon(Icons.image)),
            ),
          ),
        ),
        options: CarouselOptions(height: 170, autoPlay: true, enlargeCenterPage: true, viewportFraction: 0.9),
      ),
    );
  }

  Widget _categoryCard(Category cat, HomeData home) {
    return Material(
      color: Colors.white,
      borderRadius: BorderRadius.circular(16),
      elevation: 0,
      child: InkWell(
        onTap: () => Navigator.push(
          context,
          MaterialPageRoute(
            builder: (_) => CategoryProductsScreen(home: home, initialCategoryId: cat.id),
          ),
        ),
        borderRadius: BorderRadius.circular(16),
        child: Ink(
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.circular(16),
            boxShadow: [
              BoxShadow(color: Colors.black.withValues(alpha: 0.05), blurRadius: 10, offset: const Offset(0, 3)),
            ],
          ),
          padding: const EdgeInsets.all(8),
          child: Column(
            children: [
              Expanded(
                child: ClipRRect(
                  borderRadius: BorderRadius.circular(12),
                  child: cat.image != null
                      ? CachedNetworkImage(imageUrl: cat.image!, fit: BoxFit.cover, width: double.infinity)
                      : Container(width: double.infinity, color: AppTheme.primarySoft, child: const Icon(Icons.fastfood, color: AppTheme.primary)),
                ),
              ),
              const SizedBox(height: 6),
              Text(
                cat.name,
                maxLines: 2,
                overflow: TextOverflow.ellipsis,
                textAlign: TextAlign.center,
                style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 11),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
