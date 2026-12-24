import 'dart:convert';

int asInt(dynamic value, [int fallback = 0]) {
  if (value == null || value == '') return fallback;
  if (value is int) return value;
  if (value is num) return value.toInt();
  return int.tryParse(value.toString().trim()) ?? fallback;
}

int? asIntOrNull(dynamic value) {
  if (value == null || value == '') return null;
  if (value is int) return value;
  if (value is num) return value.toInt();
  return int.tryParse(value.toString().trim());
}

double asDouble(dynamic value, [double fallback = 0]) {
  if (value == null || value == '') return fallback;
  if (value is num) return value.toDouble();
  final cleaned = value
      .toString()
      .replaceAll(',', '')
      .replaceAll('Rs.', '')
      .replaceAll('Rs', '')
      .trim();
  return double.tryParse(cleaned) ?? fallback;
}

double? asDoubleOrNull(dynamic value) {
  if (value == null || value == '') return null;
  if (value is num) return value.toDouble();
  final cleaned = value.toString().replaceAll(',', '').trim();
  return double.tryParse(cleaned);
}

bool asBool(dynamic value, [bool fallback = true]) {
  if (value == null) return fallback;
  if (value is bool) return value;
  if (value is num) return value != 0;
  final s = value.toString().toLowerCase().trim();
  if (s == 'true' || s == '1' || s == 'yes') return true;
  if (s == 'false' || s == '0' || s == 'no') return false;
  return fallback;
}

String asString(dynamic value, [String fallback = '']) {
  if (value == null) return fallback;
  return value.toString();
}

Map<String, dynamic> asMap(dynamic value) {
  if (value is Map<String, dynamic>) return value;
  if (value is Map) {
    return value.map((k, v) => MapEntry(k.toString(), v));
  }
  return <String, dynamic>{};
}

List<dynamic> asList(dynamic value) {
  if (value is List) return value;
  if (value is String && value.trim().isNotEmpty) {
    try {
      final decoded = jsonDecode(value);
      if (decoded is List) return decoded;
    } catch (_) {}
  }
  return const [];
}

List<dynamic> normalizeVariants(dynamic raw) {
  return asList(raw).map((v) {
    if (v is! Map) return v;
    final m = asMap(v);
    if (m.containsKey('price')) m['price'] = asDouble(m['price']);
    return m;
  }).toList();
}

String formatPrice(dynamic value) => asDouble(value).toStringAsFixed(0);

class ProductAddon {
  final int id;
  final String name;
  final double price;

  ProductAddon({required this.id, required this.name, required this.price});

  factory ProductAddon.fromJson(Map<String, dynamic> json) => ProductAddon(
    id: asInt(json['id']),
    name: asString(json['name']),
    price: asDouble(json['price']),
  );

  Map<String, dynamic> toJson() => {'id': id, 'name': name, 'price': price};
}

class Product {
  final int id;
  final String name;
  final String description;
  final double price;
  final String? image;
  final String? restaurantId;
  final int categoryId;
  final int? subcategoryId;
  final String? subcategory;
  final List<int> soldOutBranches;
  final String? vegNonveg;
  final bool isAvailable;
  final List<dynamic> variants;
  final List<dynamic> options;
  final List<ProductAddon> addons;

  Product({
    required this.id,
    required this.name,
    required this.description,
    required this.price,
    this.image,
    this.restaurantId,
    required this.categoryId,
    this.subcategoryId,
    this.subcategory,
    this.soldOutBranches = const [],
    this.vegNonveg,
    required this.isAvailable,
    required this.variants,
    required this.options,
    required this.addons,
  });

  factory Product.fromJson(Map<String, dynamic> json) {
    final map = asMap(json);
    return Product(
      id: asInt(map['id']),
      name: asString(map['name']),
      description: asString(map['description']),
      price: asDouble(map['price']),
      image: map['image']?.toString(),
      restaurantId: map['restaurant_id']?.toString(),
      categoryId: asInt(map['category_id']),
      subcategoryId: asIntOrNull(map['subcategory_id']),
      subcategory: map['subcategory']?.toString(),
      soldOutBranches: asList(map['sold_out_branches']).map((e) => asInt(e)).toList(),
      vegNonveg: map['veg_nonveg']?.toString(),
      isAvailable: asBool(map['is_available']),
      variants: normalizeVariants(map['variants']),
      options: asList(map['options']),
      addons: asList(
        map['addons'],
      ).whereType<Map>().map((e) => ProductAddon.fromJson(asMap(e))).toList(),
    );
  }

  /// "Rs. 800", or "From Rs. 600" when the dish comes in sizes.
  String get priceLabel {
    final sizes = variants.whereType<Map>().map((v) => asDouble(v['price'])).toList()..sort();
    return sizes.isEmpty
        ? 'Rs. ${price.toStringAsFixed(0)}'
        : 'From Rs. ${sizes.first.toStringAsFixed(0)}';
  }

  Map<String, dynamic> toJson() => {
    'id': id,
    'name': name,
    'description': description,
    'price': price,
    'image': image,
    'restaurant_id': restaurantId,
    'category_id': categoryId,
    'subcategory_id': subcategoryId,
    'veg_nonveg': vegNonveg,
    'is_available': isAvailable,
    'variants': variants,
    'options': options,
    'addons': addons.map((a) => a.toJson()).toList(),
  };
}

class Category {
  final int id;
  final String name;
  final String? image;
  final int sortOrder;

  Category({
    required this.id,
    required this.name,
    this.image,
    required this.sortOrder,
  });

  factory Category.fromJson(Map<String, dynamic> json) {
    final map = asMap(json);
    return Category(
      id: asInt(map['id']),
      name: asString(map['name']),
      image: map['image']?.toString(),
      sortOrder: asInt(map['sort_order']),
    );
  }
}

class BannerItem {
  final int id;
  final String title;
  final String image;

  BannerItem({required this.id, required this.title, required this.image});

  factory BannerItem.fromJson(Map<String, dynamic> json) {
    final map = asMap(json);
    return BannerItem(
      id: asInt(map['id']),
      title: asString(map['title']),
      image: asString(map['image']),
    );
  }
}

class Restaurant {
  final String id;
  final String name;
  final String? logo;
  final String phone;
  final String address;
  final String currency;
  final bool isClosed;
  final String? openingTime;
  final String? closingTime;
  final String? offUntil;
  final String? closedFrom;

  /// Why orders are refused right now, as the server says it. Null when open.
  final String? serverClosedMessage;

  Restaurant({
    required this.id,
    required this.name,
    this.logo,
    required this.phone,
    required this.address,
    required this.currency,
    this.isClosed = false,
    this.openingTime,
    this.closingTime,
    this.offUntil,
    this.closedFrom,
    this.serverClosedMessage,
  });

  factory Restaurant.fromJson(Map<String, dynamic> json) {
    final map = asMap(json);
    return Restaurant(
      id: asString(map['id']),
      name: asString(map['name']),
      logo: map['logo']?.toString(),
      phone: asString(map['phone']),
      address: asString(map['address']),
      currency: asString(map['currency'], 'PKR'),
      isClosed: asBool(map['is_closed'], false),
      openingTime: map['opening_time']?.toString(),
      closingTime: map['closing_time']?.toString(),
      offUntil: map['off_until']?.toString(),
      closedFrom: map['closed_from']?.toString(),
      serverClosedMessage: map['closed_message']?.toString(),
    );
  }

  /// Pakistan time — same overnight logic as website cart.
  bool get isAcceptingOrders {
    if (isClosed || serverClosedMessage != null) return false;
    if (offUntil != null && offUntil!.isNotEmpty) {
      try {
        final until = DateTime.parse(offUntil!).toLocal();
        final today = DateTime.now();
        final untilDay = DateTime(until.year, until.month, until.day);
        final todayDay = DateTime(today.year, today.month, today.day);
        if (!todayDay.isAfter(untilDay)) return false;
      } catch (_) {}
    }
    if (closedFrom != null && closedFrom!.isNotEmpty) {
      try {
        final from = DateTime.parse(closedFrom!).toLocal();
        if (!DateTime.now().isBefore(from)) return false;
      } catch (_) {}
    }

    final open = openingTime;
    final close = closingTime;
    if (open == null || close == null || open.isEmpty || close.isEmpty) {
      return true;
    }

    final now = DateTime.now().toUtc().add(
      const Duration(hours: 5),
    ); // Asia/Karachi approx
    final current = _minutesOfDay(now.hour, now.minute);
    final openM = _parseHm(open);
    final closeM = _parseHm(close);
    if (openM == null || closeM == null) return true;

    if (openM < closeM) {
      return current >= openM && current <= closeM;
    }
    // Overnight e.g. 19:00 → 02:00
    return current >= openM || current <= closeM;
  }

  String get hoursLabel {
    final open = _formatHm(openingTime);
    final close = _formatHm(closingTime);
    if (open == null || close == null) return 'Hours not set';
    return '$open - $close';
  }

  String get closedMessage {
    if (serverClosedMessage != null) return serverClosedMessage!;
    if (isClosed) return 'Restaurant is temporarily closed.';
    return 'Orders only available between $hoursLabel.';
  }

  static int? _parseHm(String raw) {
    final parts = raw.trim().split(':');
    if (parts.length < 2) return null;
    final h = int.tryParse(parts[0]);
    final m = int.tryParse(parts[1]);
    if (h == null || m == null) return null;
    return h * 60 + m;
  }

  static int _minutesOfDay(int h, int m) => h * 60 + m;

  static String? _formatHm(String? raw) {
    if (raw == null || raw.isEmpty) return null;
    final parts = raw.trim().split(':');
    if (parts.length < 2) return raw;
    final h = int.tryParse(parts[0]) ?? 0;
    final m = int.tryParse(parts[1]) ?? 0;
    final period = h >= 12 ? 'PM' : 'AM';
    final hour12 = h % 12 == 0 ? 12 : h % 12;
    return '${hour12.toString().padLeft(2, '0')}:${m.toString().padLeft(2, '0')} $period';
  }
}

class City {
  final int id;
  final String name;

  City({required this.id, required this.name});

  factory City.fromJson(Map<String, dynamic> json) {
    final map = asMap(json);
    return City(id: asInt(map['id']), name: asString(map['name']));
  }

  @override
  bool operator ==(Object other) => other is City && other.id == id;

  @override
  int get hashCode => id.hashCode;
}

class DeliveryArea {
  final int id;
  final String name;
  final double deliveryFee;
  final String deliveryTime;
  final int? cityId;
  final double? latitude;
  final double? longitude;

  DeliveryArea({
    required this.id,
    required this.name,
    required this.deliveryFee,
    required this.deliveryTime,
    this.cityId,
    this.latitude,
    this.longitude,
  });

  factory DeliveryArea.fromJson(Map<String, dynamic> json) {
    final map = asMap(json);
    return DeliveryArea(
      id: asInt(map['id']),
      name: asString(map['name']),
      deliveryFee: asDouble(map['delivery_fee']),
      deliveryTime: asString(map['delivery_time'], '30-45 Mins'),
      cityId: asIntOrNull(map['city_id']),
      latitude: asDoubleOrNull(map['latitude']),
      longitude: asDoubleOrNull(map['longitude']),
    );
  }

  @override
  bool operator ==(Object other) => other is DeliveryArea && other.id == id;

  @override
  int get hashCode => id.hashCode;
}

class AreaCoord {
  final int id;
  final String name;
  final int cityId;
  final double latitude;
  final double longitude;

  AreaCoord({
    required this.id,
    required this.name,
    required this.cityId,
    required this.latitude,
    required this.longitude,
  });

  factory AreaCoord.fromJson(Map<String, dynamic> json) {
    final map = asMap(json);
    return AreaCoord(
      id: asInt(map['id']),
      name: asString(map['name']),
      cityId: asInt(map['city_id']),
      latitude: asDouble(map['latitude']),
      longitude: asDouble(map['longitude']),
    );
  }
}

class OrderSummary {
  final String orderId;
  final String status;
  final String paymentStatus;
  final String orderType;
  final double subtotal;
  final double deliveryCharges;
  final double total;
  final String? createdAt;
  final String? address;
  final String? customerName;
  final String? customerPhone;
  final String? restaurantName;
  final String? branchName;
  final List<Map<String, dynamic>> items;

  OrderSummary({
    required this.orderId,
    required this.status,
    required this.paymentStatus,
    required this.orderType,
    required this.total,
    this.subtotal = 0,
    this.deliveryCharges = 0,
    this.createdAt,
    this.address,
    this.customerName,
    this.customerPhone,
    this.restaurantName,
    this.branchName,
    this.items = const [],
  });

  factory OrderSummary.fromJson(Map<String, dynamic> json) {
    final map = asMap(json);
    return OrderSummary(
      orderId: asString(map['order_id']),
      status: asString(map['status'], 'pending'),
      paymentStatus: asString(map['payment_status']),
      orderType: asString(map['order_type'], 'delivery'),
      subtotal: asDouble(map['subtotal']),
      deliveryCharges: asDouble(map['delivery_charges'] ?? map['delivery_fee']),
      total: asDouble(map['total']),
      createdAt: map['created_at']?.toString(),
      address: map['address']?.toString(),
      customerName: map['customer_name']?.toString(),
      customerPhone: map['customer_phone']?.toString(),
      restaurantName: map['restaurant_name']?.toString(),
      branchName: map['branch_name']?.toString(),
      items: asList(map['items']).whereType<Map>().map(asMap).toList(),
    );
  }
}

class Branch {
  final int id;
  final String name;
  final String location;

  Branch({required this.id, required this.name, required this.location});

  factory Branch.fromJson(Map<String, dynamic> json) {
    final map = asMap(json);
    return Branch(
      id: asInt(map['id']),
      name: asString(map['name']),
      location: asString(map['location'] ?? map['Location']),
    );
  }

  @override
  bool operator ==(Object other) => other is Branch && other.id == id;

  @override
  int get hashCode => id.hashCode;
}

class HomeData {
  final Restaurant restaurant;
  final List<BannerItem> banners;
  final List<Category> categories;
  final List<Product> products;
  final List<Product> popularProducts;
  final List<City> cities;
  final List<Branch> branches;

  HomeData({
    required this.restaurant,
    required this.banners,
    required this.categories,
    required this.products,
    required this.popularProducts,
    required this.cities,
    required this.branches,
  });

  factory HomeData.fromJson(Map<String, dynamic> json) {
    final map = asMap(json);
    return HomeData(
      restaurant: Restaurant.fromJson(asMap(map['restaurant'])),
      banners: asList(
        map['banners'],
      ).whereType<Map>().map((e) => BannerItem.fromJson(asMap(e))).toList(),
      categories: asList(
        map['categories'],
      ).whereType<Map>().map((e) => Category.fromJson(asMap(e))).toList(),
      products: asList(
        map['products'],
      ).whereType<Map>().map((e) => Product.fromJson(asMap(e))).toList(),
      popularProducts: asList(
        map['popular_products'],
      ).whereType<Map>().map((e) => Product.fromJson(asMap(e))).toList(),
      cities: asList(
        map['cities'],
      ).whereType<Map>().map((e) => City.fromJson(asMap(e))).toList(),
      branches: asList(
        map['branches'],
      ).whereType<Map>().map((e) => Branch.fromJson(asMap(e))).toList(),
    );
  }
}

class CartItem {
  final Product product;
  int quantity;
  Map<String, dynamic>? variant;
  String? option;
  List<ProductAddon> selectedAddons;

  CartItem({
    required this.product,
    this.quantity = 1,
    this.variant,
    this.option,
    List<ProductAddon>? selectedAddons,
  }) : selectedAddons = selectedAddons ?? [];

  double get unitPrice {
    double price = product.price;
    if (variant != null && variant!['price'] != null) {
      price = asDouble(variant!['price'], product.price);
    }
    for (final addon in selectedAddons) {
      price += addon.price;
    }
    return price;
  }

  double get totalPrice => unitPrice * quantity;

  String get cartKey {
    final addonIds = selectedAddons.map((a) => a.id).toList()..sort();
    final vName = variant?['name'] ?? '';
    return '${product.id}_${vName}_${option ?? ''}_${addonIds.join('_')}';
  }

  Map<String, dynamic> toJson() => {
    'product': product.toJson(),
    'quantity': quantity,
    'variant': variant,
    'option': option,
    'selected_addons': selectedAddons.map((a) => a.toJson()).toList(),
  };

  factory CartItem.fromJson(Map<String, dynamic> json) => CartItem(
    product: Product.fromJson(asMap(json['product'])),
    quantity: asInt(json['quantity'], 1),
    variant: json['variant'] is Map ? asMap(json['variant']) : null,
    option: json['option']?.toString(),
    selectedAddons: asList(
      json['selected_addons'],
    ).whereType<Map>().map((e) => ProductAddon.fromJson(asMap(e))).toList(),
  );

  Map<String, dynamic> toOrderJson() => {
    'product_id': product.id,
    'name': product.name,
    'price': unitPrice,
    'qty': quantity,
    'variant': variant == null ? null : jsonEncode(variant),
    'option': option,
    'addons': jsonEncode(
      selectedAddons
          .map((a) => {'id': a.id, 'name': a.name, 'price': a.price})
          .toList(),
    ),
    if (product.restaurantId != null) 'restaurant_id': product.restaurantId,
  };
}
