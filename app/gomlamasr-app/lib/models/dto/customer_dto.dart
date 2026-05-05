class CustomerDto {
  final int id;
  final String? name;
  final String phone;
  final String? phone2;
  final String? email; // ✅ NEW
  final int? stateId;
  final int? cityId;
  final String? stateName; // ✅ NEW - من nested state object
  final String? cityName; // ✅ NEW - من nested city object
  final num? cityPrice; // ✅ NEW - سعر الشحن من nested city
  final String? street;
  final String? address;
  final String? home;
  final String? flat;
  final String? note;
  final int? storeId;
  final String? imageUrl;
  final String? token;
  final String? createdAt; // ✅ NEW
  final String? updatedAt; // ✅ NEW

  CustomerDto({
    required this.id,
    required this.phone,
    this.name,
    this.phone2,
    this.email, // ✅ NEW
    this.stateId,
    this.cityId,
    this.stateName, // ✅ NEW
    this.cityName, // ✅ NEW
    this.cityPrice, // ✅ NEW
    this.street,
    this.address,
    this.home,
    this.flat,
    this.note,
    this.storeId,
    this.imageUrl,
    this.token,
    this.createdAt, // ✅ NEW
    this.updatedAt, // ✅ NEW
  });

  factory CustomerDto.fromJson(Map<String, dynamic> json) {
    // ✅ التعامل مع nested state و city objects
    final stateObj = json['state'];
    final cityObj = json['city'];

    String? extractedStateName;
    if (stateObj is Map) {
      extractedStateName =
          (stateObj['name_ar'] ?? stateObj['name'] ?? stateObj['name_en'])
              ?.toString();
    }

    String? extractedCityName;
    num? extractedCityPrice;
    if (cityObj is Map) {
      extractedCityName =
          (cityObj['name_ar'] ?? cityObj['name_en'])?.toString();
      final priceRaw = cityObj['price'];
      if (priceRaw is num) {
        extractedCityPrice = priceRaw;
      } else if (priceRaw != null) {
        extractedCityPrice = num.tryParse(priceRaw.toString());
      }
    }

    return CustomerDto(
      id: json['id'] is int
          ? json['id']
          : int.tryParse(json['id']?.toString() ?? '0') ?? 0,
      name: json['name']?.toString(),
      phone: (json['phone'] ?? '').toString(),
      phone2: json['phone_2']?.toString(),
      email: json['email']?.toString(), // ✅ NEW
      stateId: json['state_id'] is int
          ? json['state_id']
          : (json['state_id'] != null
              ? int.tryParse(json['state_id'].toString())
              : null),
      cityId: json['city_id'] is int
          ? json['city_id']
          : (json['city_id'] != null
              ? int.tryParse(json['city_id'].toString())
              : null),
      stateName: extractedStateName, // ✅ NEW
      cityName: extractedCityName, // ✅ NEW
      cityPrice: extractedCityPrice, // ✅ NEW
      street: json['street']?.toString(),
      address: json['address']?.toString(),
      home: json['home']?.toString(),
      flat: json['flat']?.toString(),
      note: json['note']?.toString(),
      storeId: json['store_id'] is int
          ? json['store_id']
          : (json['store_id'] != null
              ? int.tryParse(json['store_id'].toString())
              : null),
      imageUrl: json['image_url']?.toString() ?? json['image']?.toString(),
      token: json['token']?.toString(),
      createdAt: json['created_at']?.toString(), // ✅ NEW
      updatedAt: json['updated_at']?.toString(), // ✅ NEW
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'phone': phone,
      'phone_2': phone2,
      'email': email, // ✅ NEW
      'state_id': stateId,
      'city_id': cityId,
      'state_name': stateName, // ✅ NEW
      'city_name': cityName, // ✅ NEW
      'city_price': cityPrice, // ✅ NEW
      'street': street,
      'address': address,
      'home': home,
      'flat': flat,
      'note': note,
      'store_id': storeId,
      'image_url': imageUrl,
      'token': token,
      'created_at': createdAt, // ✅ NEW
      'updated_at': updatedAt, // ✅ NEW
    };
  }

  CustomerDto copyWith({
    int? id,
    String? name,
    String? phone,
    String? phone2,
    String? email, // ✅ NEW
    int? stateId,
    int? cityId,
    String? stateName, // ✅ NEW
    String? cityName, // ✅ NEW
    num? cityPrice, // ✅ NEW
    String? street,
    String? address,
    String? home,
    String? flat,
    String? note,
    int? storeId,
    String? imageUrl,
    String? token,
    String? createdAt, // ✅ NEW
    String? updatedAt, // ✅ NEW
  }) {
    return CustomerDto(
      id: id ?? this.id,
      phone: phone ?? this.phone,
      name: name ?? this.name,
      phone2: phone2 ?? this.phone2,
      email: email ?? this.email, // ✅ NEW
      stateId: stateId ?? this.stateId,
      cityId: cityId ?? this.cityId,
      stateName: stateName ?? this.stateName, // ✅ NEW
      cityName: cityName ?? this.cityName, // ✅ NEW
      cityPrice: cityPrice ?? this.cityPrice, // ✅ NEW
      street: street ?? this.street,
      address: address ?? this.address,
      home: home ?? this.home,
      flat: flat ?? this.flat,
      note: note ?? this.note,
      storeId: storeId ?? this.storeId,
      imageUrl: imageUrl ?? this.imageUrl,
      token: token ?? this.token,
      createdAt: createdAt ?? this.createdAt, // ✅ NEW
      updatedAt: updatedAt ?? this.updatedAt, // ✅ NEW
    );
  }
}

// ==========================================================

// class CustomerDto {
//   final int id;
//   final String? name;
//   final String phone;
//   final String? phone2;
//   final int? stateId;
//   final int? cityId;
//   final String? street;
//   final String? address;
//   final String? home;
//   final String? flat;
//   final String? note;
//   final int? storeId;
//   final String? imageUrl; // ✅ NEW
//   final String? token; // ✅ NEW

//   CustomerDto({
//     required this.id,
//     required this.phone,
//     this.name,
//     this.phone2,
//     this.stateId,
//     this.cityId,
//     this.street,
//     this.address, // ✅ NEW
//     this.home,
//     this.flat,
//     this.note,
//     this.storeId,
//     this.imageUrl, // ✅ NEW
//     this.token, // ✅ NEW
//   });

//   factory CustomerDto.fromJson(Map<String, dynamic> json) {
//     return CustomerDto(
//       id: json['id'],
//       name: json['name'],
//       phone: json['phone'],
//       phone2: json['phone_2'],
//       stateId: json['state_id'],
//       cityId: json['city_id'],
//       street: json['street'],
//       address: json['address'], // ✅ NEW
//       home: json['home'],
//       flat: json['flat'],
//       note: json['note'],
//       storeId: json['store_id'] is int
//           ? json['store_id']
//           : (json['store_id'] != null
//               ? int.tryParse(json['store_id'].toString())
//               : null),
//       imageUrl: json['image_url'] ?? json['image'], // ✅ عدّل حسب API
//       token: json['token'], // ✅ NEW
//     );
//   }

//   Map<String, dynamic> toJson() {
//     return {
//       'id': id,
//       'name': name,
//       'phone': phone,
//       'phone_2': phone2,
//       'state_id': stateId,
//       'city_id': cityId,
//       'street': street,
//       'address': address, // ✅ NEW
//       'home': home,
//       'flat': flat,
//       'note': note,
//       'store_id': storeId,
//       'image_url': imageUrl, // ✅ NEW
//       'token': token, // ✅ NEW
//     };
//   }

//   CustomerDto copyWith({
//     int? id,
//     String? name,
//     String? phone,
//     String? phone2,
//     int? stateId,
//     int? cityId,
//     String? street,
//     String? address,
//     String? home,
//     String? flat,
//     String? note,
//     int? storeId,
//     String? imageUrl, // ✅ NEW
//     String? token, // ✅ NEW
//   }) {
//     return CustomerDto(
//       id: id ?? this.id,
//       phone: phone ?? this.phone,
//       name: name ?? this.name,
//       phone2: phone2 ?? this.phone2,
//       stateId: stateId ?? this.stateId,
//       cityId: cityId ?? this.cityId,
//       street: street ?? this.street,
//       address: address ?? this.address, // ✅ NEW
//       home: home ?? this.home,
//       flat: flat ?? this.flat,
//       note: note ?? this.note,
//       storeId: storeId ?? this.storeId,
//       imageUrl: imageUrl ?? this.imageUrl, // ✅ NEW
//       token: token ?? this.token, // ✅ NEW
//     );
//   }
// }
