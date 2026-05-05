class Banner {
  final int id;
  final int userId;
  final String path;
  final String name;
  final int status;

  final String? linkType;
  final int? linkId;
  final String? linkUrl;

  Banner({
    required this.id,
    required this.userId,
    required this.path,
    required this.name,
    required this.status,
    this.linkType,
    this.linkId,
    this.linkUrl,
  });

  factory Banner.fromJson(Map<String, dynamic> json) {
    return Banner(
      id: _parseInt(json['id']),
      userId: _parseInt(json['user_id']),
      path: json['path']?.toString() ?? '',
      name: json['name']?.toString() ?? '',
      status: _parseInt(json['status']),
      linkType: json['link_type']?.toString(),
      linkId: json['link_id'] != null ? _parseInt(json['link_id']) : null,
      linkUrl: json['link_url']?.toString(),
    );
  }
}

class Store {
  final int id;
  final String name;
  final String? email;
  final String? phone;
  final int? stateId;
  final int? cityId;
  final String? address;

  final double totalBalance;
  final double paidBalance;
  final double holdBalance;
  final double confirmedBalance;

  final bool active;
  final bool areasActive;
  final bool storeActive;
  final bool canEdit;

  final String? brand;
  final String? note;
  final String? storeNameEn;
  final String? storeLogo;
  final String? storeBackground;

  final String? storeAddress;
  final String? storeOutlet;
  final String? pickupPoints;

  final String? metaTitle;
  final String? metaDescription;

  final double storeCommission;
  final String? expireDate;

  final String? facebookLink;
  final String? telegramLink;
  final String? whatsappLink;

  final String createdAt;
  final String updatedAt;

  final List<Banner> banners;

  Store({
    required this.id,
    required this.name,
    this.email,
    this.phone,
    this.stateId,
    this.cityId,
    this.address,
    required this.totalBalance,
    required this.paidBalance,
    required this.holdBalance,
    required this.confirmedBalance,
    required this.active,
    required this.areasActive,
    required this.storeActive,
    required this.canEdit,
    this.brand,
    this.note,
    this.storeNameEn,
    this.storeLogo,
    this.storeBackground,
    this.storeAddress,
    this.storeOutlet,
    this.pickupPoints,
    this.metaTitle,
    this.metaDescription,
    required this.storeCommission,
    this.expireDate,
    this.facebookLink,
    this.telegramLink,
    this.whatsappLink,
    required this.createdAt,
    required this.updatedAt,
    this.banners = const [],
  });

  factory Store.fromJson(Map<String, dynamic> json) {
    return Store(
      id: _parseInt(json['id']),
      name: json['name']?.toString() ?? '',
      email: json['email']?.toString(),
      phone: json['phone']?.toString(),
      stateId: json['state_id'] != null ? _parseInt(json['state_id']) : null,
      cityId: json['city_id'] != null ? _parseInt(json['city_id']) : null,
      address: json['address']?.toString(),
      totalBalance: _parseDouble(json['total_balance']),
      paidBalance: _parseDouble(json['paid_balance']),
      holdBalance: _parseDouble(json['hold_balance']),
      confirmedBalance: _parseDouble(json['confirmed_balance']),
      active: _parseBool(json['active']),
      areasActive: _parseBool(json['areas_active']),
      storeActive: _parseBool(json['store_active']),
      canEdit: _parseBool(json['can_edit']),
      brand: json['brand']?.toString(),
      note: json['note']?.toString(),
      storeNameEn: json['store_name_en']?.toString(),
      storeLogo: json['store_logo']?.toString(),
      storeBackground: json['store_background']?.toString(),
      storeAddress: json['store_address']?.toString(),
      storeOutlet: json['store_outlet']?.toString(),
      pickupPoints: json['pickup_points']?.toString(),
      metaTitle: json['meta_title']?.toString(),
      metaDescription: json['meta_description']?.toString(),
      storeCommission: _parseDouble(json['store_commission']),
      expireDate: json['expire_date']?.toString(),
      facebookLink: json['facebook_link']?.toString(),
      telegramLink: json['telegram_link']?.toString(),
      whatsappLink: json['whatsapp_link']?.toString(),
      createdAt: json['created_at']?.toString() ?? '',
      updatedAt: json['updated_at']?.toString() ?? '',
      banners: (json['banners'] as List<dynamic>?)
              ?.map((item) => Banner.fromJson(item as Map<String, dynamic>))
              .toList() ??
          [],
    );
  }
}

/* ===========================
   🔥 SAFE PARSING HELPERS
=========================== */

bool _parseBool(dynamic value) {
  if (value is bool) return value;
  if (value is int) return value == 1;
  if (value is String) {
    return value == '1' || value.toLowerCase() == 'true';
  }
  return false;
}

int _parseInt(dynamic value) {
  if (value is int) return value;
  if (value is String) return int.tryParse(value) ?? 0;
  return 0;
}

double _parseDouble(dynamic value) {
  if (value is double) return value;
  if (value is int) return value.toDouble();
  if (value is String) return double.tryParse(value) ?? 0.0;
  return 0.0;
}

// class Store {
//   final int id;
//   final String name;
//   final String? email;
//   final String? phone;
//   final int? stateId;
//   final int? cityId;
//   final String? address;

//   final double totalBalance;
//   final double paidBalance;
//   final double holdBalance;
//   final double confirmedBalance;

//   final bool active;
//   final bool areasActive;
//   final bool storeActive;
//   final bool canEdit;

//   final String? brand;
//   final String? note;
//   final String? storeNameEn;
//   final String? storeLogo;
//   final String? storeBackground;

//   final String? storeAddress;
//   final String? storeOutlet;
//   final String? pickupPoints;

//   final String? metaTitle;
//   final String? metaDescription;

//   final double storeCommission;
//   final String? expireDate;

//   final String? facebookLink;
//   final String? telegramLink;
//   final String? whatsappLink;

//   final String createdAt;
//   final String updatedAt;

//   Store({
//     required this.id,
//     required this.name,
//     this.email,
//     this.phone,
//     this.stateId,
//     this.cityId,
//     this.address,
//     required this.totalBalance,
//     required this.paidBalance,
//     required this.holdBalance,
//     required this.confirmedBalance,
//     required this.active,
//     required this.areasActive,
//     required this.storeActive,
//     required this.canEdit,
//     this.brand,
//     this.note,
//     this.storeNameEn,
//     this.storeLogo,
//     this.storeBackground,
//     this.storeAddress,
//     this.storeOutlet,
//     this.pickupPoints,
//     this.metaTitle,
//     this.metaDescription,
//     required this.storeCommission,
//     this.expireDate,
//     this.facebookLink,
//     this.telegramLink,
//     this.whatsappLink,
//     required this.createdAt,
//     required this.updatedAt,
//   });

//   factory Store.fromJson(Map<String, dynamic> json) {
//     return Store(
//       id: json['id'],
//       name: json['name'],
//       email: json['email'],
//       phone: json['phone'],
//       stateId: json['state_id'],
//       cityId: json['city_id'],
//       address: json['address'],
//       totalBalance: (json['total_balance'] ?? 0).toDouble(),
//       paidBalance: (json['paid_balance'] ?? 0).toDouble(),
//       holdBalance: (json['hold_balance'] ?? 0).toDouble(),
//       confirmedBalance: (json['confirmed_balance'] ?? 0).toDouble(),
//       active: json['active'] ?? false,
//       areasActive: json['areas_active'] ?? false,
//       storeActive: json['store_active'] ?? false,
//       canEdit: json['can_edit'] ?? false,
//       brand: json['brand'],
//       note: json['note'],
//       storeNameEn: json['store_name_en'],
//       storeLogo: json['store_logo'],
//       storeBackground: json['store_background'],
//       storeAddress: json['store_address'],
//       storeOutlet: json['store_outlet'],
//       pickupPoints: json['pickup_points'],
//       metaTitle: json['meta_title'],
//       metaDescription: json['meta_description'],
//       storeCommission: (json['store_commission'] ?? 0).toDouble(),
//       expireDate: json['expire_date'],
//       facebookLink: json['facebook_link'],
//       telegramLink: json['telegram_link'],
//       whatsappLink: json['whatsapp_link'],
//       createdAt: json['created_at'],
//       updatedAt: json['updated_at'],
//     );
//   }
// }
