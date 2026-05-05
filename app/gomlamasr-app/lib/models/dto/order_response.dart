class OrderResponse {
  final int id;
  final String orderId;

  final int? userId;
  final int? customerId;

  final String? name;
  final String? phone;
  final String? phone2;

  final String? address;
  final String? street;
  final String? home;
  final String? flat;
  final int? stateId;
  final int? cityId;

  final double subtotal;
  final double shipping;
  final double overweightPrice;

  final double total;
  final double totalWithCommission;
  final double commission;

  final double totalOrderPrice;
  final double totalOrderProductWithCommission;
  final double totalOrderProductWithCommissionAndMarketer;

  final String? brand;
  final String? shippingCompany;
  final String? comment;
  final String? note;

  final Status status;
  final String? receiptUrl;
  final List<OrderProduct> orderProducts;

  final DateTime? createdAt;
  final DateTime? updatedAt;
  final DateTime? deletedAt;

  OrderResponse({
    required this.id,
    required this.orderId,
    required this.subtotal,
    required this.shipping,
    required this.overweightPrice,
    required this.totalOrderPrice,
    required this.totalOrderProductWithCommission,
    required this.totalOrderProductWithCommissionAndMarketer,
    required this.total,
    required this.totalWithCommission,
    required this.commission,
    required this.status,
    this.receiptUrl,
    required this.orderProducts,
    this.userId,
    this.customerId,
    this.name,
    this.phone,
    this.phone2,
    this.address,
    this.street,
    this.home,
    this.flat,
    this.stateId,
    this.cityId,
    this.brand,
    this.shippingCompany,
    this.comment,
    this.note,
    this.createdAt,
    this.updatedAt,
    this.deletedAt,
  });

  static double _d(dynamic v) => v == null ? 0.0 : (v as num).toDouble();
  static int? _i(dynamic v) => v == null ? null : (v as num).toInt();
  static DateTime? _dt(dynamic v) => (v == null || v.toString().isEmpty)
      ? null
      : DateTime.tryParse(v.toString());

  factory OrderResponse.fromJson(Map<String, dynamic> json) {
    final products = (json['order_products'] as List? ?? [])
        .map((e) => OrderProduct.fromJson(e as Map<String, dynamic>))
        .toList();

    return OrderResponse(
      id: (json['id'] as num).toInt(),
      orderId: (json['order_id'] ?? '').toString(),
      userId: _i(json['user_id']),
      customerId: _i(json['customer_id']),
      name: json['name']?.toString(),
      phone: json['phone']?.toString(),
      phone2: json['phone_2']?.toString(),
      address: json['address']?.toString(),
      street: json['street']?.toString(),
      home: json['home']?.toString(),
      flat: json['flat']?.toString(),
      stateId: _i(json['state_id']),
      cityId: _i(json['city_id']),
      subtotal: _d(json['subtotal']),
      shipping: _d(json['shipping']),
      overweightPrice: _d(json['overweight_price']),
      total: _d(json['total']),
      totalWithCommission: _d(json['totalWithCommission']),
      commission: _d(json['commission']),
      totalOrderPrice: _d(json['total_order_price']),
      totalOrderProductWithCommission:
          _d(json['total_order_product_with_commission']),
      totalOrderProductWithCommissionAndMarketer:
          _d(json['total_order_product_with_commission_and_marketer']),
      brand: json['brand']?.toString(),
      shippingCompany: json['shipping_company']?.toString(),
      comment: json['comment']?.toString(),
      note: json['note']?.toString(),
      status: Status.fromJson(json['status'] ?? const {}),
      receiptUrl: json['receipt_url']?.toString(),
      orderProducts: products,
      createdAt: _dt(json['created_at']),
      updatedAt: _dt(json['updated_at']),
      deletedAt: _dt(json['deleted_at']),
    );
  }
}

class OrderProduct {
  final int id;
  final int orderId;
  final int productId;

  final int quantity;
  final int returnQuantity;
  final int realQuantity;
  final int hasDecrement;

  final double price;
  final double productPrice;
  final double subtotal;

  final double siteCommission;
  final double commission;
  final double totalCommission;

  final String totalProductPrice; // sometimes like "63.00 £"
  final double totalProductPriceWithSiteCommission;
  final double totalProductPriceWithSiteCommissionAndMarketer;

  final DateTime? createdAt;
  final DateTime? updatedAt;
  final DateTime? deletedAt;

  final String? imageUrl;

  OrderProduct({
    required this.id,
    required this.orderId,
    required this.productId,
    required this.quantity,
    required this.returnQuantity,
    required this.realQuantity,
    required this.hasDecrement,
    required this.price,
    required this.productPrice,
    required this.subtotal,
    required this.siteCommission,
    required this.commission,
    required this.totalCommission,
    required this.totalProductPrice,
    required this.totalProductPriceWithSiteCommission,
    required this.totalProductPriceWithSiteCommissionAndMarketer,
    this.createdAt,
    this.updatedAt,
    this.deletedAt,
    this.imageUrl,
  });

  static double _d(dynamic v) => v == null ? 0.0 : (v as num).toDouble();
  static DateTime? _dt(dynamic v) => (v == null || v.toString().isEmpty)
      ? null
      : DateTime.tryParse(v.toString());

  factory OrderProduct.fromJson(Map<String, dynamic> json) {
    return OrderProduct(
      id: (json['id'] as num).toInt(),
      orderId: (json['order_id'] as num).toInt(),
      productId: (json['product_id'] as num).toInt(),

      quantity: (json['quantity'] ?? 0) as int,
      returnQuantity: (json['return_quantity'] ?? 0) as int,
      realQuantity: (json['real_quantity'] ?? 0) as int,
      hasDecrement: (json['has_decrement'] ?? 0) as int,

      price: _d(json['price']),
      productPrice: _d(json['product_price']),
      subtotal: _d(json['subtotal']),

      siteCommission: _d(json['site_commission']),
      commission: _d(json['commission']), // handles null
      totalCommission: _d(json['total_commission']),

      totalProductPrice: json['total_product_price']?.toString() ?? '0',
      totalProductPriceWithSiteCommission:
          _d(json['total_product_price_with_site_commission']),
      totalProductPriceWithSiteCommissionAndMarketer:
          _d(json['total_product_price_with_site_commission_and_marketer']),

      createdAt: _dt(json['created_at']),
      updatedAt: _dt(json['updated_at']),
      deletedAt: _dt(json['deleted_at']),

      imageUrl: json['image_url']?.toString(),
    );
  }
}

class Status {
  final int code;
  final String text;
  final String color;

  Status({required this.code, required this.text, required this.color});

  factory Status.fromJson(Map<String, dynamic> json) {
    return Status(
      code: (json['code'] ?? 0) as int,
      text: (json['text'] ?? '').toString(),
      color: (json['color'] ?? '#000000').toString(),
    );
  }
}

// class OrderResponse {
//   final int id;
//   final String orderId;
//   final double subtotal;
//   final double shipping;
//   final double overweightPrice; // 👈 أضفنا ده
//   final double totalOrderPrice;
//   final double totalOrderProductWithCommission; // 👈 أضفنا ده
//   final Status status;
//   final List<OrderProduct> orderProducts;

//   final String createdAt; // 👈 أضفنا ده
//   final String updatedAt; // 👈 اختياري لكن مهم

//   OrderResponse({
//     required this.id,
//     required this.orderId,
//     required this.subtotal,
//     required this.shipping,
//     required this.overweightPrice, // 👈 هنا
//     required this.totalOrderPrice,
//     required this.totalOrderProductWithCommission, // 👈 هنا
//     required this.status,
//     required this.orderProducts,
//     required this.createdAt, // 👈 هنا
//     required this.updatedAt, // 👈 هنا
//   });

//   factory OrderResponse.fromJson(Map<String, dynamic> json) {
//     return OrderResponse(
//       id: json['id'],
//       orderId: json['order_id'],
//       subtotal: (json['subtotal'] ?? 0).toDouble(),
//       shipping: (json['shipping'] ?? 0).toDouble(),
//       totalOrderPrice: (json['total_order_price'] ?? 0).toDouble(),
//       overweightPrice: (json['overweight_price'] ?? 0).toDouble(),
//       totalOrderProductWithCommission:
//           (json['total_order_product_with_commission'] ?? 0).toDouble(),
//       status: Status.fromJson(json['status']),
//       orderProducts: (json['order_products'] as List)
//           .map((e) => OrderProduct.fromJson(e))
//           .toList(),
//       createdAt: json['created_at'] ?? '', // 👈 هنا
//       updatedAt: json['updated_at'] ?? '', // 👈 هنا
//     );
//   }
// }

// class OrderProduct {
//   final int id;
//   final int productId;
//   final int quantity;
//   final int returnQuantity;
//   final int realQuantity;
//   final int hasDecrement;
//   final double price;
//   final double productPrice;
//   final double subtotal;
//   final double siteCommission;
//   final double commission;
//   final double totalCommission;
//   final String totalProductPrice; // String من السيرفر
//   final double totalProductPriceWithSiteCommission;
//   final double totalProductPriceWithSiteCommissionAndMarketer;
//   final String? imageUrl; // لو هتضيف صورة المنتج

//   OrderProduct({
//     required this.id,
//     required this.productId,
//     required this.quantity,
//     required this.returnQuantity,
//     required this.realQuantity,
//     required this.hasDecrement,
//     required this.price,
//     required this.productPrice,
//     required this.subtotal,
//     required this.siteCommission,
//     required this.commission,
//     required this.totalCommission,
//     required this.totalProductPrice,
//     required this.totalProductPriceWithSiteCommission,
//     required this.totalProductPriceWithSiteCommissionAndMarketer,
//     this.imageUrl,
//   });

//   factory OrderProduct.fromJson(Map<String, dynamic> json) {
//     return OrderProduct(
//       id: json['id'],
//       productId: json['product_id'],
//       quantity: json['quantity'] ?? 0,
//       returnQuantity: json['return_quantity'] ?? 0,
//       realQuantity: json['real_quantity'] ?? 0,
//       hasDecrement: json['has_decrement'] ?? 0,
//       price: (json['price'] ?? 0).toDouble(),
//       productPrice: (json['product_price'] ?? 0).toDouble(),
//       subtotal: (json['subtotal'] ?? 0).toDouble(),
//       siteCommission: (json['site_commission'] ?? 0).toDouble(),
//       commission: (json['commission'] ?? 0).toDouble(),
//       totalCommission: (json['total_commission'] ?? 0).toDouble(),
//       totalProductPrice: json['total_product_price']?.toString() ?? '0',
//       totalProductPriceWithSiteCommission:
//           (json['total_product_price_with_site_commission'] ?? 0).toDouble(),
//       totalProductPriceWithSiteCommissionAndMarketer:
//           (json['total_product_price_with_site_commission_and_marketer'] ?? 0)
//               .toDouble(),
//       imageUrl: json['image_url'], // لو حطيت رابط الصورة في JSON
//     );
//   }
// }

// class Status {
//   final int code;
//   final String text;
//   final String color;

//   Status({required this.code, required this.text, required this.color});

//   factory Status.fromJson(Map<String, dynamic> json) {
//     return Status(
//       code: json['code'] ?? 0,
//       text: json['text'] ?? '',
//       color: json['color'] ?? '#000000',
//     );
//   }
// }
