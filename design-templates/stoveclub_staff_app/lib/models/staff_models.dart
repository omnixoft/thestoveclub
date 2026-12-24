class StaffUser {
  final int id;
  final String name;
  final String email;
  final String? phone;
  final List<String> roles;
  final String? restaurantId;
  final String? restaurantName;
  final int? branchId;
  final String? branchName;
  final String? branchPhone;
  final String? branchAddress;
  final String? operatingHours;
  final bool isClosed;
  final bool isOnline;

  /// Owners only: they have no branch of their own and pick one for each order.
  final List<({int id, String name})> branches;

  StaffUser({
    required this.id,
    required this.name,
    required this.email,
    this.phone,
    required this.roles,
    this.restaurantId,
    this.restaurantName,
    this.branchId,
    this.branchName,
    this.branchPhone,
    this.branchAddress,
    this.operatingHours,
    this.isClosed = false,
    required this.isOnline,
    this.branches = const [],
  });

  String get primaryRole => roles.isNotEmpty ? roles.first : 'staff';

  factory StaffUser.fromJson(Map<String, dynamic> json) {
    return StaffUser(
      id: (json['id'] as num).toInt(),
      name: (json['name'] ?? '').toString(),
      email: (json['email'] ?? '').toString(),
      phone: json['phone']?.toString(),
      roles: (json['roles'] as List<dynamic>? ?? []).map((e) => e.toString()).toList(),
      restaurantId: json['restaurant_id']?.toString(),
      restaurantName: json['restaurant_name']?.toString(),
      branchId: (json['branch_id'] as num?)?.toInt(),
      branchName: json['branch_name']?.toString(),
      branchPhone: json['branch_phone']?.toString(),
      branchAddress: json['branch_address']?.toString(),
      operatingHours: json['operating_hours']?.toString(),
      isClosed: json['is_closed'] == true || json['is_closed'] == 1,
      isOnline: json['is_online'] == true || json['is_online'] == 1,
      branches: [
        for (final b in json['branches'] as List? ?? []) (id: (b['id'] as num).toInt(), name: b['name'].toString()),
      ],
    );
  }
}

class StaffOrderItem {
  final int id;
  final int? productId;
  final String name;
  final double price;
  final int quantity;
  final double totalPrice;
  final String? variant;
  final String? option;
  final String? instructions;

  StaffOrderItem({
    required this.id,
    this.productId,
    required this.name,
    required this.price,
    required this.quantity,
    required this.totalPrice,
    this.variant,
    this.option,
    this.instructions,
  });

  factory StaffOrderItem.fromJson(Map<String, dynamic> json) {
    return StaffOrderItem(
      id: (json['id'] as num).toInt(),
      productId: (json['product_id'] as num?)?.toInt(),
      name: (json['name'] ?? '').toString(),
      price: (json['price'] as num?)?.toDouble() ?? 0,
      quantity: (json['quantity'] as num?)?.toInt() ?? 1,
      totalPrice: (json['total_price'] as num?)?.toDouble() ?? 0,
      variant: json['variant']?.toString(),
      option: json['option']?.toString(),
      instructions: json['instructions']?.toString(),
    );
  }
}

class StaffOrder {
  final int id;
  final String orderId;
  final String status;
  final String orderType;
  final String? orderSource;
  final String? paymentMethod;
  final String paymentStatus;
  final double subtotal;
  final double deliveryCharges;
  final double total;
  final String? customerName;
  final String? customerPhone;
  final String? address;
  final String? note;
  final int? tableId;
  final String? tableName;
  final int? riderId;
  final String? riderName;
  final String? createdAt;
  final List<StaffOrderItem> items;

  StaffOrder({
    required this.id,
    required this.orderId,
    required this.status,
    required this.orderType,
    this.orderSource,
    this.paymentMethod,
    required this.paymentStatus,
    required this.subtotal,
    required this.deliveryCharges,
    required this.total,
    this.customerName,
    this.customerPhone,
    this.address,
    this.note,
    this.tableId,
    this.tableName,
    this.riderId,
    this.riderName,
    this.createdAt,
    required this.items,
  });

  factory StaffOrder.fromJson(Map<String, dynamic> json) {
    return StaffOrder(
      id: (json['id'] as num).toInt(),
      orderId: (json['order_id'] ?? '').toString(),
      status: (json['status'] ?? 'pending').toString(),
      orderType: (json['order_type'] ?? 'delivery').toString(),
      orderSource: json['order_source']?.toString(),
      paymentMethod: json['payment_method']?.toString(),
      paymentStatus: (json['payment_status'] ?? 'unpaid').toString(),
      subtotal: (json['subtotal'] as num?)?.toDouble() ?? 0,
      deliveryCharges: (json['delivery_charges'] as num?)?.toDouble() ?? 0,
      total: (json['total'] as num?)?.toDouble() ?? 0,
      customerName: json['customer_name']?.toString(),
      customerPhone: json['customer_phone']?.toString(),
      address: json['address']?.toString(),
      note: json['note']?.toString(),
      tableId: (json['table_id'] as num?)?.toInt(),
      tableName: json['table_name']?.toString(),
      riderId: (json['rider_id'] as num?)?.toInt(),
      riderName: json['rider_name']?.toString(),
      createdAt: json['created_at']?.toString(),
      items: (json['items'] as List<dynamic>? ?? [])
          .map((e) => StaffOrderItem.fromJson(e as Map<String, dynamic>))
          .toList(),
    );
  }
}

class StaffTable {
  final int id;
  final String tableName;
  final int seats;
  final String status;
  final String? customerName;
  final String? customerPhone;
  final String? note;
  final int? branchId;

  StaffTable({
    required this.id,
    required this.tableName,
    required this.seats,
    required this.status,
    this.customerName,
    this.customerPhone,
    this.note,
    this.branchId,
  });

  factory StaffTable.fromJson(Map<String, dynamic> json) {
    return StaffTable(
      id: (json['id'] as num).toInt(),
      tableName: (json['table_name'] ?? '').toString(),
      branchId: (json['branch_id'] as num?)?.toInt(),
      seats: (json['seats'] as num?)?.toInt() ?? 4,
      status: (json['status'] ?? 'available').toString(),
      customerName: json['customer_name']?.toString(),
      customerPhone: json['customer_phone']?.toString(),
      note: json['note']?.toString(),
    );
  }
}

class RiderInfo {
  final int id;
  final String name;
  final String? phone;
  final bool isOnline;
  final bool checkedIn;
  final int activeDeliveries;
  final bool isAvailable;

  RiderInfo({
    required this.id,
    required this.name,
    this.phone,
    required this.isOnline,
    required this.checkedIn,
    required this.activeDeliveries,
    required this.isAvailable,
  });

  factory RiderInfo.fromJson(Map<String, dynamic> json) {
    return RiderInfo(
      id: (json['id'] as num).toInt(),
      name: (json['name'] ?? '').toString(),
      phone: json['phone']?.toString(),
      isOnline: json['is_online'] == true,
      checkedIn: json['checked_in'] == true,
      activeDeliveries: (json['active_deliveries'] as num?)?.toInt() ?? 0,
      isAvailable: json['is_available'] == true,
    );
  }
}

class InventoryItemModel {
  final int id;
  final String name;
  final String category;
  final String unit;
  final double currentQuantity;
  final double minimumQuantity;
  final double averageCostPerUnit;
  final bool isLowStock;

  InventoryItemModel({
    required this.id,
    required this.name,
    required this.category,
    required this.unit,
    required this.currentQuantity,
    required this.minimumQuantity,
    required this.averageCostPerUnit,
    required this.isLowStock,
  });

  factory InventoryItemModel.fromJson(Map<String, dynamic> json) {
    return InventoryItemModel(
      id: (json['id'] as num).toInt(),
      name: (json['name'] ?? '').toString(),
      category: (json['category'] ?? 'dry').toString(),
      unit: (json['unit'] ?? 'kg').toString(),
      currentQuantity: (json['current_quantity'] as num?)?.toDouble() ?? 0,
      minimumQuantity: (json['minimum_quantity'] as num?)?.toDouble() ?? 0,
      averageCostPerUnit: (json['average_cost_per_unit'] as num?)?.toDouble() ?? 0,
      isLowStock: json['is_low_stock'] == true,
    );
  }
}

class AppNotificationModel {
  final int id;
  final String type;
  final String title;
  final String body;
  final String? readAt;
  final String? createdAt;

  AppNotificationModel({
    required this.id,
    required this.type,
    required this.title,
    required this.body,
    this.readAt,
    this.createdAt,
  });

  bool get isUnread => readAt == null;

  factory AppNotificationModel.fromJson(Map<String, dynamic> json) {
    return AppNotificationModel(
      id: (json['id'] as num).toInt(),
      type: (json['type'] ?? '').toString(),
      title: (json['title'] ?? '').toString(),
      body: (json['body'] ?? '').toString(),
      readAt: json['read_at']?.toString(),
      createdAt: json['created_at']?.toString(),
    );
  }
}
